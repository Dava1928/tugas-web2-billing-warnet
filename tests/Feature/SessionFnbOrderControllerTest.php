<?php

namespace Tests\Feature;

use App\Models\BillingSession;
use App\Models\FnbItem;
use App\Models\SessionFnbOrder;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SessionFnbOrderControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('password');
            $table->string('role');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('billing_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code')->unique();
            $table->unsignedBigInteger('computer_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('member_id')->nullable();
            $table->unsignedBigInteger('billing_package_id')->nullable();
            $table->string('customer_name');
            $table->string('billing_type');
            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();
            $table->integer('duration_minutes');
            $table->integer('pc_total_cost');
            $table->integer('fnb_total_cost');
            $table->integer('grand_total');
            $table->string('payment_status');
            $table->string('session_status');
            $table->timestamps();
        });

        Schema::create('fnb_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->integer('price');
            $table->integer('stock');
            $table->timestamps();
        });

        Schema::create('session_fnb_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('billing_session_id');
            $table->unsignedBigInteger('fnb_item_id');
            $table->integer('quantity');
            $table->integer('unit_price');
            $table->integer('subtotal');
            $table->string('order_status');
            $table->timestamps();
        });
    }

    public function test_store_checks_stock_and_updates_session_totals(): void
    {
        $operator = $this->createOperator();
        $session = $this->createSession($operator);
        $item = $this->createItem(stock: 3);

        $this->actingAs($operator)
            ->post(route('billing.fnb.store', $session), [
                'fnb_item_id' => $item->id,
                'quantity' => 2,
            ])
            ->assertRedirect(route('billing.show', $session->id))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('session_fnb_orders', [
            'billing_session_id' => $session->id,
            'fnb_item_id' => $item->id,
            'quantity' => 2,
            'unit_price' => 1500,
            'subtotal' => 3000,
            'order_status' => 'pending',
        ]);
        $this->assertSame(1, $item->fresh()->stock);
        $this->assertSame(3000, $session->fresh()->fnb_total_cost);
        $this->assertSame(8000, $session->fresh()->grand_total);

        $this->post(route('billing.fnb.store', $session), [
            'fnb_item_id' => $item->id,
            'quantity' => 2,
        ])
            ->assertRedirect(route('billing.show', $session->id))
            ->assertSessionHas('error');

        $this->assertSame(1, $item->fresh()->stock);
        $this->assertSame(1, SessionFnbOrder::count());
        $this->assertSame(8000, $session->fresh()->grand_total);
    }

    public function test_pending_orders_restore_stock_and_delivered_orders_cannot_be_cancelled(): void
    {
        $operator = $this->createOperator();
        $session = $this->createSession($operator);
        $item = $this->createItem(stock: 3);
        $order = $this->createOrder($session, $item, quantity: 2, orderStatus: 'pending');
        $item->stock = 1;
        $item->save();
        $session->fnb_total_cost = 3000;
        $session->grand_total = 8000;
        $session->save();

        $this->actingAs($operator)
            ->delete(route('billing.fnb.destroy', [$session->id, $order->id]))
            ->assertRedirect(route('billing.show', $session->id))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('session_fnb_orders', ['id' => $order->id]);
        $this->assertSame(3, $item->fresh()->stock);
        $this->assertSame(0, $session->fresh()->fnb_total_cost);
        $this->assertSame(5000, $session->fresh()->grand_total);

        $deliveredOrder = $this->createOrder($session->fresh(), $item, quantity: 1, orderStatus: 'pending');
        $item->stock = 2;
        $item->save();

        $this->patch(route('billing.fnb.deliver', [$session->id, $deliveredOrder->id]))
            ->assertRedirect(route('billing.show', $session->id))
            ->assertSessionHas('success');

        $this->delete(route('billing.fnb.destroy', [$session->id, $deliveredOrder->id]))
            ->assertRedirect(route('billing.show', $session->id))
            ->assertSessionHas('error');

        $this->assertSame('delivered', $deliveredOrder->fresh()->order_status);
        $this->assertSame(2, $item->fresh()->stock);
    }

    public function test_completed_sessions_reject_new_orders_and_orders_cannot_be_changed_from_another_session(): void
    {
        $operator = $this->createOperator();
        $session = $this->createSession($operator);
        $otherSession = $this->createSession($operator);
        $otherSession->session_status = 'completed';
        $otherSession->save();
        $item = $this->createItem(stock: 5);
        $order = $this->createOrder($otherSession, $item, quantity: 1, orderStatus: 'pending');

        $this->actingAs($operator)
            ->post(route('billing.fnb.store', $otherSession), [
                'fnb_item_id' => $item->id,
                'quantity' => 1,
            ])
            ->assertRedirect(route('billing.show', $otherSession->id))
            ->assertSessionHas('error');

        $this->patch(route('billing.fnb.deliver', [$session->id, $order->id]))
            ->assertNotFound();

        $this->delete(route('billing.fnb.destroy', [$session->id, $order->id]))
            ->assertNotFound();

        $this->assertSame(5, $item->fresh()->stock);
        $this->assertSame('pending', $order->fresh()->order_status);
        $this->assertSame(1, SessionFnbOrder::count());
    }

    private function createOperator(): User
    {
        return User::create([
            'name' => 'Operator',
            'email' => 'operator@example.test',
            'password' => 'password',
            'role' => 'operator',
        ]);
    }

    private function createSession(User $operator): BillingSession
    {
        return BillingSession::create([
            'invoice_code' => 'INV-'.uniqid(),
            'computer_id' => 1,
            'user_id' => $operator->id,
            'customer_name' => 'Tamu',
            'billing_type' => 'open',
            'start_time' => now(),
            'duration_minutes' => 0,
            'pc_total_cost' => 5000,
            'fnb_total_cost' => 0,
            'grand_total' => 5000,
            'payment_status' => 'unpaid',
            'session_status' => 'active',
        ]);
    }

    private function createItem(int $stock): FnbItem
    {
        return FnbItem::create([
            'name' => 'Kopi',
            'category' => 'minuman',
            'price' => 1500,
            'stock' => $stock,
        ]);
    }

    private function createOrder(
        BillingSession $session,
        FnbItem $item,
        int $quantity,
        string $orderStatus
    ): SessionFnbOrder {
        return SessionFnbOrder::create([
            'billing_session_id' => $session->id,
            'fnb_item_id' => $item->id,
            'quantity' => $quantity,
            'unit_price' => $item->price,
            'subtotal' => $item->price * $quantity,
            'order_status' => $orderStatus,
        ]);
    }
}

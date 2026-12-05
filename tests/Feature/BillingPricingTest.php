<?php

namespace Tests\Feature;

use App\Models\BillingPackage;
use App\Models\BillingSession;
use App\Models\Computer;
use App\Models\PcCategory;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class BillingPricingTest extends TestCase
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
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('pc_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('hourly_rate');
            $table->integer('member_hourly_rate')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('computers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pc_category_id');
            $table->string('pc_number')->unique();
            $table->string('specs')->nullable();
            $table->string('status');
            $table->timestamps();
        });

        Schema::create('billing_packages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pc_category_id');
            $table->string('name');
            $table->integer('duration_minutes');
            $table->integer('price');
            $table->boolean('is_active');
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

        Schema::create('fnb_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->integer('price');
            $table->integer('stock');
            $table->timestamps();
        });
    }

    public function test_member_package_is_discounted_while_guest_keeps_regular_package_price(): void
    {
        $operator = $this->createUser('operator');
        $member = $this->createUser('member');
        $category = $this->createCategory();
        $package = $this->createPackage($category);
        $guestComputer = $this->createComputer($category, 'PC-01');
        $memberComputer = $this->createComputer($category, 'PC-02');

        $this->actingAs($operator)
            ->post(route('billing.start'), [
                'computer_id' => $guestComputer->id,
                'customer_type' => 'guest',
                'customer_name' => 'Pelanggan Tamu',
                'billing_type' => 'package',
                'billing_package_id' => $package->id,
            ])
            ->assertRedirect(route('billing.index'))
            ->assertSessionHas('success');

        $this->post(route('billing.start'), [
            'computer_id' => $memberComputer->id,
            'customer_type' => 'member',
            'member_id' => $member->id,
            'billing_type' => 'package',
            'billing_package_id' => $package->id,
        ])
            ->assertRedirect(route('billing.index'))
            ->assertSessionHas('success');

        $this->assertSame(
            13000,
            BillingSession::where('computer_id', $guestComputer->id)->value('pc_total_cost')
        );
        $this->assertSame(
            10400,
            BillingSession::where('computer_id', $memberComputer->id)->value('pc_total_cost')
        );
        $this->assertSame(
            $member->id,
            BillingSession::where('computer_id', $memberComputer->id)->value('member_id')
        );
    }

    public function test_member_open_billing_checkout_uses_member_hourly_rate(): void
    {
        $operator = $this->createUser('operator');
        $member = $this->createUser('member');
        $category = $this->createCategory();
        $memberComputer = $this->createComputer($category, 'PC-01', 'in_use');
        $guestComputer = $this->createComputer($category, 'PC-02', 'in_use');
        $memberSession = $this->createOpenSession($operator, $memberComputer, $member);
        $guestSession = $this->createOpenSession($operator, $guestComputer);

        $this->actingAs($operator)
            ->post(route('billing.checkout', $memberSession))
            ->assertRedirect(route('billing.index'))
            ->assertSessionHas('success');

        $this->post(route('billing.checkout', $guestSession))
            ->assertRedirect(route('billing.index'))
            ->assertSessionHas('success');

        $this->assertSame(1500, $memberSession->fresh()->pc_total_cost);
        $this->assertSame(2000, $guestSession->fresh()->pc_total_cost);
        $this->assertSame(1500, $memberSession->fresh()->grand_total);
        $this->assertSame(2000, $guestSession->fresh()->grand_total);
    }

    public function test_billing_index_exposes_regular_and_member_prices(): void
    {
        $operator = $this->createUser('operator');
        $category = $this->createCategory();
        $this->createPackage($category);
        $this->createComputer($category, 'PC-01');

        $this->actingAs($operator)
            ->get(route('billing.index'))
            ->assertOk()
            ->assertSee('data-rate="5000"', false)
            ->assertSee('data-member-rate="4000"', false)
            ->assertSee('"member_price":10400', false)
            ->assertSee('modalMemberDiscountBadge', false);
    }

    public function test_member_session_detail_exposes_the_member_rate_to_the_live_argometer(): void
    {
        $operator = $this->createUser('operator');
        $member = $this->createUser('member');
        $category = $this->createCategory();
        $computer = $this->createComputer($category, 'PC-01', 'in_use');
        $session = $this->createOpenSession($operator, $computer, $member);

        $this->actingAs($operator)
            ->get(route('billing.show', $session))
            ->assertOk()
            ->assertSee('data-customer-type="member"', false)
            ->assertSee('data-rate="5000"', false)
            ->assertSee('data-member-rate="4000"', false)
            ->assertSee('data-hourly-rate="4000"', false);
    }

    public function test_category_rates_cannot_change_while_sessions_are_active(): void
    {
        $admin = $this->createUser('admin');
        $operator = $this->createUser('operator');
        $category = $this->createCategory();
        $computer = $this->createComputer($category, 'PC-01', 'in_use');
        $this->createOpenSession($operator, $computer);

        $this->actingAs($admin)
            ->put(route('pc-categories.update', $category), [
                'name' => $category->name,
                'hourly_rate' => 5500,
                'member_hourly_rate' => 4500,
                'description' => $category->description,
            ])
            ->assertSessionHasErrors(['hourly_rate', 'member_hourly_rate']);

        $this->assertSame(5000, $category->fresh()->hourly_rate);
        $this->assertSame(4000, $category->fresh()->member_hourly_rate);
    }

    private function createUser(string $role): User
    {
        static $userNumber = 0;
        $userNumber++;

        return User::create([
            'name' => ucfirst($role),
            'email' => $role.'-'.$userNumber.'@example.test',
            'password' => 'password',
            'role' => $role,
        ]);
    }

    private function createCategory(): PcCategory
    {
        return PcCategory::create([
            'name' => 'Reguler',
            'hourly_rate' => 5000,
            'member_hourly_rate' => 4000,
            'description' => 'Kategori untuk pengujian tarif.',
        ]);
    }

    private function createComputer(PcCategory $category, string $number, string $status = 'available'): Computer
    {
        return Computer::create([
            'pc_category_id' => $category->id,
            'pc_number' => $number,
            'status' => $status,
        ]);
    }

    private function createPackage(PcCategory $category): BillingPackage
    {
        return BillingPackage::create([
            'pc_category_id' => $category->id,
            'name' => 'Paket 3 Jam Reguler',
            'duration_minutes' => 180,
            'price' => 13000,
            'is_active' => true,
        ]);
    }

    private function createOpenSession(
        User $operator,
        Computer $computer,
        ?User $member = null
    ): BillingSession {
        return BillingSession::create([
            'invoice_code' => 'INV-'.Str::upper(Str::random(10)),
            'computer_id' => $computer->id,
            'user_id' => $operator->id,
            'member_id' => $member?->id,
            'customer_name' => $member?->name ?? 'Pelanggan Tamu',
            'billing_type' => 'open',
            'start_time' => now()->subMinutes(20),
            'duration_minutes' => 0,
            'pc_total_cost' => 0,
            'fnb_total_cost' => 0,
            'grand_total' => 0,
            'payment_status' => 'unpaid',
            'session_status' => 'active',
        ]);
    }
}

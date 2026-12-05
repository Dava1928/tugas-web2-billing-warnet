document.addEventListener('DOMContentLoaded', function () {
    const printButtons = document.querySelectorAll('[data-action="print-page"], [data-action="print"]');

    printButtons.forEach((button) => {
        button.addEventListener('click', function () {
            window.print();
        });
    });
});

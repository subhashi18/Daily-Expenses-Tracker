// Client-side form validation (add and edit)
const form = document.querySelector('.expense-form');
if (form) {
    form.addEventListener('submit', (event) => {
        const title = form.elements.title.value.trim();
        const amount = Number(form.elements.amount.value);
        const date = form.elements.expense_date.value;
        let message = '';

        if (!title) message = 'Enter a title.';
        else if (amount <= 0) message = 'Amount must be greater than 0.';
        else if (!date) message = 'Select a date.';

        if (message) {
            event.preventDefault();
            form.querySelector('.error').textContent = message;
        }
    });
}

// Delete confirmation
document.querySelectorAll('.delete-form').forEach((f) => {
    f.addEventListener('submit', (event) => {
        if (!confirm('Delete this expense?')) event.preventDefault();
    });
});

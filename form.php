<form method="post" class="expense-form" novalidate>
    <label>Expense title
        <input type="text" name="title" maxlength="100" value="<?= e($data['title']) ?>">
    </label>
    <label>Category
        <select name="category">
            <?php foreach (CATEGORIES as $c): ?>
                <option <?= $data['category'] === $c ? 'selected' : '' ?>><?= $c ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Amount (Rs.)
        <input type="number" name="amount" step="0.01" min="0.01" value="<?= e($data['amount']) ?>">
    </label>
    <label>Date
        <input type="date" name="expense_date" value="<?= e($data['expense_date']) ?>">
    </label>
    <p class="error" role="alert"><?= e($error) ?></p>
    <button type="submit"><?= e($button) ?></button>
</form>

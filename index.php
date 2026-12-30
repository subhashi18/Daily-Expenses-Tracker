<?php
require 'db.php';
require 'functions.php';

$data = ['title' => '', 'category' => 'Food', 'amount' => '', 'expense_date' => ''];
$error = '';
$button = 'Add Expense';

// CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = read_form();
    $error = validate($data);
    if ($error === '') {
        $stmt = $conn->prepare('INSERT INTO expenses (title, category, amount, expense_date) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssds', $data['title'], $data['category'], $data['amount'], $data['expense_date']);
        $stmt->execute();
        header('Location: index.php'); // stops duplicate inserts on refresh
        exit;
    }
}

// READ
$expenses = $conn->query('SELECT * FROM expenses ORDER BY expense_date DESC, id DESC')->fetch_all(MYSQLI_ASSOC);
$total = $conn->query('SELECT COALESCE(SUM(amount), 0) AS total FROM expenses')->fetch_assoc()['total'];

require 'header.php';
?>
<section class="summary">
    <h2>Total Spent</h2>
    <p>Rs. <?= number_format($total, 2) ?></p>
</section>

<section class="card">
    <h2>Add an expense</h2>
    <?php require 'form.php'; ?>
</section>

<section class="card">
    <h2>Your expenses</h2>
    <div class="table-wrap">
    <table>
        <thead>
            <tr><th>Date</th><th>Title</th><th>Category</th><th class="num">Amount (Rs.)</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php if (!$expenses): ?>
            <tr><td colspan="5">No expenses yet. Add your first one above.</td></tr>
        <?php endif; ?>
        <?php foreach ($expenses as $row): ?>
            <tr>
                <td><?= e($row['expense_date']) ?></td>
                <td><?= e($row['title']) ?></td>
                <td><?= e($row['category']) ?></td>
                <td class="num"><?= number_format($row['amount'], 2) ?></td>
                <td class="actions">
                    <a href="edit.php?id=<?= (int)$row['id'] ?>">Edit</a>
                    <form method="post" action="delete.php" class="delete-form">
                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                        <button type="submit" class="delete">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</section>
<?php require 'footer.php'; ?>

<?php
require 'db.php';
require 'functions.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM expenses WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) {
    header('Location: index.php');
    exit;
}

$error = '';
$button = 'Save changes';

// UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = read_form();
    $error = validate($data);
    if ($error === '') {
        $stmt = $conn->prepare('UPDATE expenses SET title = ?, category = ?, amount = ?, expense_date = ? WHERE id = ?');
        $stmt->bind_param('ssdsi', $data['title'], $data['category'], $data['amount'], $data['expense_date'], $id);
        $stmt->execute();
        header('Location: index.php');
        exit;
    }
}

require 'header.php';
?>
<section class="card">
    <h2>Edit expense</h2>
    <?php require 'form.php'; ?>
    <p><a href="index.php">Cancel</a></p>
</section>
<?php require 'footer.php'; ?>

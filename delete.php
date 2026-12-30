<?php
require 'db.php';

// DELETE (POST only, so a link visit cannot remove data)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $conn->prepare('DELETE FROM expenses WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: index.php');
exit;

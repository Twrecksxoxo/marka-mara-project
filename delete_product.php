<?php
require_once '../includes/functions.php';
if (!is_admin()) {
    redirect('../index.php');
}
if (!isset($_GET['id'])) {
    redirect('index.php');
}
$id = intval($_GET['id']);
global $conn;
$stmt = $conn->prepare('DELETE FROM products WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
redirect('index.php');
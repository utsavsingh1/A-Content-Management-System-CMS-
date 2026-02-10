<?php
include 'config.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT image_path FROM content WHERE id=?");
$stmt->execute([$id]);
$content = $stmt->fetch(PDO::FETCH_ASSOC);

if($content['image_path'] && file_exists($content['image_path'])) {
    unlink($content['image_path']);
}

$stmt = $pdo->prepare("DELETE FROM content WHERE id=?");
$stmt->execute([$id]);

header('Location: index.php');
exit;
?>

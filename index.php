<?php
include 'config.php';

$stmt = $pdo->query("SELECT * FROM content ORDER BY created_at DESC");
$contents = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Content Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Content Management System</h1>
        <a href="add.php" class="btn">Add New Content</a>
        
        <div class="content-grid">
            <?php foreach($contents as $content): ?>
            <div class="content-card">
                <?php if($content['image_path']): ?>
                    <img src="<?php echo htmlspecialchars($content['image_path']); ?>" alt="<?php echo htmlspecialchars($content['title']); ?>">
                <?php endif; ?>
                <h3><?php echo htmlspecialchars($content['title']); ?></h3>
                <p><?php echo htmlspecialchars($content['description']); ?></p>
                <div class="actions">
                    <a href="edit.php?id=<?php echo $content['id']; ?>">Edit</a>
                    <a href="delete.php?id=<?php echo $content['id']; ?>" onclick="return confirm('Delete this content?')">Delete</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>

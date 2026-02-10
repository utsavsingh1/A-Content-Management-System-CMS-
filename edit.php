<?php
include 'config.php';

$id = $_GET['id'];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $image_path = $_POST['old_image'];
    
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = 'uploads/';
        if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        
        $file_ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $file_name = uniqid() . '.' . $file_ext;
        $image_path = $upload_dir . $file_name;
        
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
        
        if($_POST['old_image'] && file_exists($_POST['old_image'])) {
            unlink($_POST['old_image']);
        }
    }
    
    $stmt = $pdo->prepare("UPDATE content SET title=?, description=?, image_path=? WHERE id=?");
    $stmt->execute([$title, $description, $image_path, $id]);
    
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM content WHERE id=?");
$stmt->execute([$id]);
$content = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Content</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Edit Content</h1>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="title" value="<?php echo htmlspecialchars($content['title']); ?>" required>
            <textarea name="description" required><?php echo htmlspecialchars($content['description']); ?></textarea>
            <?php if($content['image_path']): ?>
                <img src="<?php echo htmlspecialchars($content['image_path']); ?>" style="max-width:200px">
            <?php endif; ?>
            <input type="file" name="image" accept="image/*">
            <input type="hidden" name="old_image" value="<?php echo htmlspecialchars($content['image_path']); ?>">
            <button type="submit">Update Content</button>
            <a href="index.php" class="btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>

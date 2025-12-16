<?php
$pageTitle = "Upload File";
require_once 'header.php';

if ($_FILES) {
    $file = $_FILES['file'];
    $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowed)) {
        echo '<div class="error">Only JPG, PNG, PDF allowed!</div>';
    } elseif ($file['size'] > 2000000) {
        echo '<div class="error">File too large! Max 2MB</div>';
    } else {
        if (!is_dir('uploads')) mkdir('uploads');
        $newName = time() . "." . $ext;
        move_uploaded_file($file['tmp_name'], "uploads/$newName");
        echo '<div class="success">File uploaded: ' . $newName . '</div>';
    }
}
?>

<h2>Upload File</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file" required accept=".jpg,.jpeg,.png,.pdf">
    <button type="submit">Upload File</button>
</form>

<?php require_once 'footer.php'; ?>
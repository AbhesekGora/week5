<?php
$pageTitle = "Add Student";
require_once 'header.php';

if ($_POST) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $skills = trim($_POST['skills']);
    
    $name = ucwords(strtolower($name));
    $skills = str_replace(' ', '', $skills);
    
    $file = fopen("students.txt", "a");
    fwrite($file, "$name|$email|$skills\n");
    fclose($file);
    
    echo '<div class="success">Student saved!</div>';
}
?>

<h2>Add Student</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="skills" placeholder="Skills (PHP,HTML,CSS)" required>
    <button type="submit">Save Student</button>
</form>

<?php require_once 'footer.php'; ?>
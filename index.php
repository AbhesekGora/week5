<?php
$pageTitle = "Home";
require_once 'header.php';
?>

<div class="welcome-container">
    <h2>Welcome!</h2>
    <p>Manage student information and portfolios easily.</p>

    <ul>
        <li><a href="add_student.php">Add new student</a></li>
        <li><a href="upload.php">Upload portfolio file</a></li>
        <li><a href="students.php">View all students</a></li>
    </ul>
</div>

<?php require_once 'footer.php'; ?>
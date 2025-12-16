<?php
$pageTitle = "View Students";
require_once 'header.php';
?>

<h2>Student List</h2>

<?php
if (!file_exists('students.txt')) {
    echo '<p>No students found.</p>';
} else {
    $students = file('students.txt');
    
    foreach ($students as $student) {
        $data = explode('|', $student);
        echo '<div class="student-card">';
        echo '<h3>' . $data[0] . '</h3>';
        echo '<p>Email: ' . $data[1] . '</p>';
        echo '<p>Skills: ' . $data[2] . '</p>';
        echo '</div>';
    }
}
?>

<?php require_once 'footer.php'; ?>
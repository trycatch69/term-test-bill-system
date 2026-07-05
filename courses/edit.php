<?php

include '../config/db.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM courses WHERE id='$id'"
)
);

if(isset($_POST['update'])){

mysqli_query(
$conn,
"
UPDATE courses
SET

course_code='{$_POST['course_code']}',
course_name='{$_POST['course_name']}',
credits='{$_POST['credits']}',
year_no='{$_POST['year_no']}',
semester_no='{$_POST['semester_no']}',
session_name='{$_POST['session_name']}'

WHERE id='$id'
"
);

header("Location:index.php");
exit;
}

include '../includes/header.php';
?>
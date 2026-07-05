<?php

include '../config/db.php';

if(isset($_POST['save'])){

$course_id = $_POST['course_id'];

$term_no = $_POST['term_no'];

$exam_date = $_POST['exam_date'];

$time_from = $_POST['time_from'];

$time_to = $_POST['time_to'];

mysqli_query(
$conn,
"
INSERT INTO exams

(
course_id,
term_no,
exam_date,
time_from,
time_to
)

VALUES

(
'$course_id',
'$term_no',
'$exam_date',
'$time_from',
'$time_to'
)
"
);

header("Location:index.php");

}

$courses = mysqli_query(
$conn,
"SELECT * FROM courses"
);
?>
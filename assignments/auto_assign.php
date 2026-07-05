<?php

include '../config/db.php';

/*
|--------------------------------------------------------------------------
| DELETE OLD ASSIGNMENTS
|--------------------------------------------------------------------------
*/

mysqli_query(
$conn,
"DELETE FROM teacher_assignments"
);

/*
|--------------------------------------------------------------------------
| GET EXAMS
|--------------------------------------------------------------------------
*/

$exams = mysqli_query(
$conn,
"SELECT * FROM exams ORDER BY id ASC"
);

/*
|--------------------------------------------------------------------------
| GET TEACHERS
|--------------------------------------------------------------------------
*/

$teachers = [];

$result = mysqli_query(
$conn,
"SELECT * FROM teachers ORDER BY id ASC"
);

while($row=mysqli_fetch_assoc($result)){
    $teachers[] = $row;
}

$total_teachers = count($teachers);

$teacher_index = 0;

/*
|--------------------------------------------------------------------------
| ASSIGN 2 TEACHERS PER EXAM
|--------------------------------------------------------------------------
*/

while($exam=mysqli_fetch_assoc($exams)){

    $teacher1 =
    $teachers[$teacher_index % $total_teachers];

    $teacher2 =
    $teachers[($teacher_index+1) % $total_teachers];

    mysqli_query(
    $conn,
    "
    INSERT INTO teacher_assignments
    (
    exam_id,
    teacher_id
    )
    VALUES
    (
    {$exam['id']},
    {$teacher1['id']}
    )
    "
    );

    mysqli_query(
    $conn,
    "
    INSERT INTO teacher_assignments
    (
    exam_id,
    teacher_id
    )
    VALUES
    (
    {$exam['id']},
    {$teacher2['id']}
    )
    "
    );

    $teacher_index += 2;
}

echo "<h2>104 Teacher Assignments Generated Successfully</h2>";

echo "<a href='index.php'>View Assignment</a>";
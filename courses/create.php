<?php

include '../config/db.php';

if(isset($_POST['save'])){

$course_code = $_POST['course_code'];
$course_name = $_POST['course_name'];
$credits = $_POST['credits'];
$year_no = $_POST['year_no'];
$semester_no = $_POST['semester_no'];
$session_name = $_POST['session_name'];

mysqli_query(
$conn,
"
INSERT INTO courses
(
course_code,
course_name,
credits,
year_no,
semester_no,
session_name
)

VALUES
(
'$course_code',
'$course_name',
'$credits',
'$year_no',
'$semester_no',
'$session_name'
)
"
);

header("Location:index.php");
exit;
}

include '../includes/header.php';
?>

<div class="container mt-4">

<h3>Add Course</h3>

<form method="post">

<input type="text"
name="course_code"
placeholder="Course Code"
class="form-control mb-2"
required>

<input type="text"
name="course_name"
placeholder="Course Name"
class="form-control mb-2"
required>

<input type="number"
step="0.5"
name="credits"
placeholder="Credit"
class="form-control mb-2">

<select
name="year_no"
class="form-control mb-2">

<option value="1">1st Year</option>
<option value="2">2nd Year</option>
<option value="3">3rd Year</option>
<option value="4">4th Year</option>

</select>

<select
name="semester_no"
class="form-control mb-2">

<option value="1">1st Semester</option>
<option value="2">2nd Semester</option>

</select>

<input
type="text"
name="session_name"
placeholder="2024-2025"
class="form-control mb-2">

<button
name="save"
class="btn btn-success">

Save Course

</button>

</form>

</div>

<?php include '../includes/footer.php'; ?>
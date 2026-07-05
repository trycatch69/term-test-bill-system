<?php

include '../config/db.php';

if(isset($_POST['save'])){

$name = $_POST['teacher_name'];
$short = $_POST['short_name'];
$designation = $_POST['designation'];
$rate = $_POST['rate'];

$sql = "
INSERT INTO teachers
(
teacher_name,
short_name,
designation,
rate
)
VALUES
(
'$name',
'$short',
'$designation',
'$rate'
)
";

mysqli_query($conn,$sql);

header("Location:index.php");
exit;
}

include '../includes/header.php';
?>

<div class="container mt-4">

<h3>Add Teacher</h3>

<form method="post">

<div class="mb-3">
<label>Teacher Name</label>

<input
type="text"
name="teacher_name"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Short Name</label>

<input
type="text"
name="short_name"
class="form-control">
</div>

<div class="mb-3">
<label>Designation</label>

<input
type="text"
name="designation"
class="form-control">
</div>

<div class="mb-3">
<label>Rate</label>

<input
type="number"
name="rate"
class="form-control">
</div>

<button
type="submit"
name="save"
class="btn btn-success">

Save Teacher

</button>

</form>

</div>

<?php include '../includes/footer.php'; ?>
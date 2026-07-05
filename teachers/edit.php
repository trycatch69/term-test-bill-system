<?php

include '../config/db.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM teachers WHERE id='$id'"
)
);

if(isset($_POST['update'])){

$name = $_POST['teacher_name'];
$short = $_POST['short_name'];
$designation = $_POST['designation'];
$rate = $_POST['rate'];

mysqli_query(
$conn,
"
UPDATE teachers
SET

teacher_name='$name',
short_name='$short',
designation='$designation',
rate='$rate'

WHERE id='$id'
"
);

header("Location:index.php");
exit;
}

include '../includes/header.php';
?>

<form method="post">

<div class="container mt-4">

<h3>Edit Teacher</h3>

<input
type="text"
name="teacher_name"
class="form-control mb-2"
value="<?= $data['teacher_name']; ?>">

<input
type="text"
name="short_name"
class="form-control mb-2"
value="<?= $data['short_name']; ?>">

<input
type="text"
name="designation"
class="form-control mb-2"
value="<?= $data['designation']; ?>">

<input
type="number"
name="rate"
class="form-control mb-2"
value="<?= $data['rate']; ?>">

<button
type="submit"
name="update"
class="btn btn-primary">

Update

</button>

</div>

</form>

<?php include '../includes/footer.php'; ?>
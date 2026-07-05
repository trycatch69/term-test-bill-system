<?php

include '../config/db.php';

$result = mysqli_query(
$conn,
"SELECT * FROM courses
ORDER BY year_no DESC, semester_no DESC"
);

include '../includes/header.php';
?>

<a href="import_csv.php"
class="btn btn-success">

Import CSV

</a>

<div class="container mt-4">

<div class="d-flex justify-content-between">

<h3>Course List</h3>

<a href="create.php"
class="btn btn-primary">
Add Course
</a>

</div>

<table class="table table-bordered mt-3">

<tr>

<th>ID</th>
<th>Course Code</th>
<th>Course Name</th>
<th>Credit</th>
<th>Year</th>
<th>Semester</th>
<th>Session</th>
<th>Action</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['id']; ?></td>
<td><?= $row['course_code']; ?></td>
<td><?= $row['course_name']; ?></td>
<td><?= $row['credits']; ?></td>
<td><?= $row['year_no']; ?></td>
<td><?= $row['semester_no']; ?></td>
<td><?= $row['session_name']; ?></td>

<td>

<a href="edit.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete Course?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

<?php include '../includes/footer.php'; ?>
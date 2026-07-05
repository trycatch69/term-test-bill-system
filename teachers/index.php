<?php

include '../config/db.php';

$result = mysqli_query(
$conn,
"SELECT * FROM teachers ORDER BY teacher_name ASC"
);

include '../includes/header.php';
?>

<div class="container mt-4">

<div class="d-flex justify-content-between">

<h3>Teacher List</h3>

<a href="create.php"
class="btn btn-primary">
Add Teacher
</a>

</div>

<table class="table table-bordered mt-3">

<tr>
<th>ID</th>
<th>Name</th>
<th>Short Name</th>
<th>Designation</th>
<th>Rate</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= $row['teacher_name']; ?></td>

<td><?= $row['short_name']; ?></td>

<td><?= $row['designation']; ?></td>

<td><?= $row['rate']; ?></td>

<td>

<a href="edit.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete Teacher?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>



<?php include '../includes/footer.php'; ?>
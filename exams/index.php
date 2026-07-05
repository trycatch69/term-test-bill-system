<?php

include '../config/db.php';

$sql = "

SELECT

e.*,
c.course_code,
c.year_no,
c.semester_no

FROM exams e

LEFT JOIN courses c
ON c.id=e.course_id

ORDER BY
c.year_no DESC,
e.exam_date ASC

";

$result = mysqli_query($conn,$sql);

include '../includes/header.php';

?>

<div class="container mt-4">

<div class="d-flex justify-content-between">

<h3>Exam Schedule</h3>

<a href="create.php"
class="btn btn-primary">

Create Exam

</a>

</div>

<table class="table table-bordered mt-3">

<tr>

<th>Date</th>
<th>Course</th>
<th>Term</th>
<th>From</th>
<th>To</th>

<th>Action</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td>
<?= date('d-F-Y',strtotime($row['exam_date'])) ?>
</td>

<td>
<?= $row['course_code'] ?>
</td>

<td>
<?= $row['term_no'] ?>
</td>

<td>
<?= $row['time_from'] ?>
</td>

<td>
<?= $row['time_to'] ?>
</td>

<td>

<a href="edit.php?id=<?= $row['id'] ?>">
Edit
</a>

</td>

</tr>

<?php } ?>

</table>
<a href="auto_generate.php"
class="btn btn-success">
Generate Schedule
</a>
</div>
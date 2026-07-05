<?php

include '../config/db.php';

$sql = "

SELECT

e.exam_date,
e.term_no,

c.course_code,

e.time_from,
e.time_to,

t.teacher_name

FROM teacher_assignments ta

LEFT JOIN exams e
ON e.id=ta.exam_id

LEFT JOIN teachers t
ON t.id=ta.teacher_id

LEFT JOIN courses c
ON c.id=e.course_id

ORDER BY
e.exam_date,
e.time_from

";

$result = mysqli_query($conn,$sql);

include '../includes/header.php';
?>

<div class="container mt-4">

<h3>Teacher Assignment List</h3>

<a href="auto_assign.php"
class="btn btn-success mb-3">

Generate Assignments

</a>

<table class="table table-bordered">

<tr>

<th>Date</th>
<th>Course</th>
<th>Term</th>
<th>From</th>
<th>To</th>
<th>Teacher</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td>
<?= date('d-F-Y',
strtotime($row['exam_date'])) ?>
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
<?= $row['teacher_name'] ?>
</td>

</tr>

<?php } ?>

</table>

</div>

<?php include '../includes/footer.php'; ?>
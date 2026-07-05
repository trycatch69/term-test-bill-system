<?php

include '../config/db.php';
include '../includes/header.php';

$sql = "
SELECT
t.id,
t.teacher_name,
COUNT(ta.id) total_duty,
COUNT(ta.id) * t.rate total_bill

FROM teachers t

LEFT JOIN teacher_assignments ta
ON ta.teacher_id = t.id

GROUP BY t.id

ORDER BY t.teacher_name
";

$result = mysqli_query($conn,$sql);
?>

<h3>Teacher Remuneration Bills</h3>

<table class="table table-bordered">

<tr>
<th>Teacher</th>
<th>Duties</th>
<th>Total Bill</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['teacher_name']; ?></td>

<td><?= $row['total_duty']; ?></td>

<td><?= number_format($row['total_bill'],2); ?></td>

<td>

<a href="teacher_bill_individual.php?id=<?= $row['id']; ?>"
class="btn btn-primary"
target="_blank">

Print Bill

</a>

</td>

</tr>

<?php } ?>

</table>

<?php include '../includes/footer.php'; ?>
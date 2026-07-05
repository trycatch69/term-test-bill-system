<?php

include '../config/db.php';

$sql = "

SELECT

t.id,
t.teacher_name,
t.short_name,
t.rate,

COUNT(ta.id) total_duty,

COUNT(ta.id) * t.rate total_bill

FROM teachers t

LEFT JOIN teacher_assignments ta
ON ta.teacher_id = t.id

GROUP BY t.id

ORDER BY t.teacher_name

";

$result = mysqli_query($conn,$sql);

include '../includes/header.php';

?>

<div class="container mt-4">

<h3>Teacher Bill Report</h3>
<button
onclick="window.print()"
class="btn btn-success mb-3">

Print Bill

</button>


<table class="table table-bordered">

<tr>

<th>Teacher</th>
<th>Short Name</th>
<th>Duty</th>
<th>Rate</th>
<th>Total Bill</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['teacher_name']; ?></td>

<td><?= $row['short_name']; ?></td>

<td><?= $row['total_duty']; ?></td>

<td><?= $row['rate']; ?></td>

<td><?= $row['total_bill']; ?></td>

</tr>

<?php } ?>

</table>


</div>

<?php include '../includes/footer.php'; ?>
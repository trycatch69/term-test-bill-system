<?php

include '../config/db.php';

$teacher_id = $_GET['id'] ?? 0;

$teacher = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM teachers WHERE id='$teacher_id'"
    )
);

if(!$teacher){
    die("Teacher not found");
}

$rate = !empty($teacher['rate']) ? $teacher['rate'] : 600;

$sql = "
SELECT
    e.exam_date,
    c.course_code,
    e.time_from,
    e.time_to

FROM teacher_assignments ta

INNER JOIN exams e
    ON e.id = ta.exam_id

INNER JOIN courses c
    ON c.id = e.course_id

WHERE ta.teacher_id = '$teacher_id'

ORDER BY
e.exam_date,
e.time_from
";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Teacher Remuneration Bill</title>

<style>

body{
    font-family:Arial, sans-serif;
    background:#fff;
    margin:0;
    padding:0;
}

.bill-container{
    width:210mm;
    min-height:297mm;
    margin:auto;
    padding:15mm;
}

.text-center{
    text-align:center;
}

.info-table{
    width:100%;
    margin-bottom:15px;
}

.info-table td{
    padding:4px;
    font-size:14px;
}

.bill-table{
    width:100%;
    border-collapse:collapse;
}

.bill-table th,
.bill-table td{
    border:1px solid #000;
    padding:5px;
    font-size:13px;
}

.bill-table th{
    text-align:center;
}

.footer-sign{
    margin-top:60px;
}

.left{
    float:left;
    width:40%;
    text-align:center;
}

.right{
    float:right;
    width:40%;
    text-align:center;
}

.clear{
    clear:both;
}

.print-btn{
    padding:10px 20px;
    background:#198754;
    color:#fff;
    border:none;
    cursor:pointer;
    margin-bottom:20px;
}

@media print{

.print-btn{
    display:none;
}

body{
    margin:0;
}

}

</style>

</head>

<body>

<div class="bill-container">

<button
class="print-btn"
onclick="window.print()">
Print Bill
</button>

<h2 class="text-center">
Shahjalal University of Science & Technology, Sylhet
</h2>

<h3 class="text-center">
Office of the Controller of Examinations
</h3>

<h3 class="text-center">
Teacher Remuneration Bill Form
</h3>

<table class="info-table">

<tr>

<td width="15%">
<b>Name</b>
</td>

<td width="35%">
<?= $teacher['teacher_name']; ?>
</td>

<td width="20%">
<b>Bank Account</b>
</td>

<td width="30%">
<?= $teacher['bank_account'] ?? ''; ?>
</td>

</tr>

<tr>

<td>
<b>Designation</b>
</td>

<td>
<?= $teacher['designation'] ?? ''; ?>
</td>

<td>
<b>Department</b>
</td>

<td>
PME Department
</td>

</tr>

</table>

<table class="bill-table">

<tr>

<th rowspan="2">
Date
</th>

<th rowspan="2">
Course Code
</th>

<th colspan="2">
Time
</th>

<th rowspan="2">
Hour
</th>

<th rowspan="2">
Rate
</th>

<th rowspan="2">
Amount
</th>

<th rowspan="2">
Teacher Signature
</th>

</tr>

<tr>

<th>
From
</th>

<th>
To
</th>

</tr>

<?php

$total = 0;
$totalDuty = 0;

while($row=mysqli_fetch_assoc($result))
{
    $amount = $rate;

    $total += $amount;
    $totalDuty++;
?>

<tr>

<td>
<?= date('d-F-Y',strtotime($row['exam_date'])) ?>
</td>

<td>
<?= $row['course_code'] ?>
</td>

<td>
<?= date('H:i',strtotime($row['time_from'])) ?>
</td>

<td>
<?= date('H:i',strtotime($row['time_to'])) ?>
</td>

<td align="center">
1
</td>

<td align="center">
<?= $rate ?>
</td>

<td align="center">
<?= number_format($amount) ?>
</td>

<td>

</td>

</tr>

<?php } ?>

<tr>

<td colspan="4" align="right">

<b>Total Duty</b>

</td>

<td align="center">

<b>
<?= $totalDuty ?>
</b>

</td>

<td>

</td>

<td align="center">

<b>
<?= number_format($total) ?>
</b>

</td>

<td>

</td>

</tr>

</table>

<br>

<p>

<b>Total Amount:</b>

<?= number_format($total) ?>

Taka Only

</p>

<br><br>

<div class="footer-sign">

<div class="left">

____________________________

<br>

Department Head Signature

</div>

<div class="right">

____________________________

<br>

Teacher Signature

</div>

<div class="clear"></div>

</div>

<br><br><br>

<div class="footer-sign">

<div class="left">

____________________________

<br>

Assistant Controller

</div>

<div class="right">

____________________________

<br>

Controller of Examinations

</div>

<div class="clear"></div>

</div>

</div>

</body>
</html>
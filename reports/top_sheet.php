<?php

include '../config/db.php';
include '../includes/header.php';

$sql = "
SELECT
    c.year_no,
    c.semester_no,
    e.exam_date,
    c.course_code,
    e.time_from,
    e.time_to,
    t.teacher_name

FROM teacher_assignments ta

INNER JOIN exams e
    ON e.id = ta.exam_id

INNER JOIN courses c
    ON c.id = e.course_id

INNER JOIN teachers t
    ON t.id = ta.teacher_id

ORDER BY
    c.year_no DESC,
    c.semester_no DESC,
    e.exam_date ASC,
    c.course_code ASC,
    e.time_from ASC
";

$result = mysqli_query($conn,$sql);

?>

<div class="container-fluid">

<div class="mb-3">

<button onclick="window.print()" class="btn btn-dark">
Print Top Sheet
</button>
<a href="top_sheet_excel.php" class="btn btn-success">
    Export Excel
</a>
<a href="top_sheet_word.php" class="btn btn-primary">
    Export Word
</a>

</div>

<table class="table table-bordered border-dark">

    <thead>

        <tr>

            <th rowspan="2" class="text-center align-middle">
                পরীক্ষার তারিখ
            </th>

            <th rowspan="2" class="text-center align-middle">
                কোর্স নং
            </th>

            <th colspan="2" class="text-center">
                সময়
            </th>

            <th rowspan="2" class="text-center align-middle">
                পরীক্ষকের নাম
            </th>

            <th rowspan="2" class="text-center align-middle">
                পরীক্ষকের স্বাক্ষর
            </th>

        </tr>

        <tr>

            <th class="text-center">
                হতে
            </th>

            <th class="text-center">
                পর্যন্ত
            </th>

        </tr>

    </thead>

    <tbody>

<?php

$currentGroup = '';

while($row = mysqli_fetch_assoc($result))
{
    $group = $row['year_no'].'-'.$row['semester_no'];

    if($currentGroup != $group)
    {
        $currentGroup = $group;

        $yearText = '';

        if($row['year_no'] == 1)
            $yearText = '1st Year';
        elseif($row['year_no'] == 2)
            $yearText = '2nd Year';
        elseif($row['year_no'] == 3)
            $yearText = '3rd Year';
        elseif($row['year_no'] == 4)
            $yearText = '4th Year';

        $semesterText =
            ($row['semester_no'] == 1)
            ? '1st Semester'
            : '2nd Semester';

        echo "
        <tr>
            <td colspan='6'
                class='text-center fw-bold fs-4'>
                {$yearText} {$semesterText}
            </td>
        </tr>
        ";
    }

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

    <td>
        <?= $row['teacher_name'] ?>
    </td>

    <td style="width:200px;"></td>

</tr>

<?php } ?>

    </tbody>

</table>

</div>

<style>

table{
    background:#fff;
}

table th{
    text-align:center;
    vertical-align:middle;
}

@media print{

    .btn{
        display:none;
    }

    .sidebar{
        display:none !important;
    }

    .topbar{
        display:none !important;
    }

    .main{
        margin-left:0 !important;
    }

    body{
        background:#fff;
    }

}

</style>

<?php include '../includes/footer.php'; ?>
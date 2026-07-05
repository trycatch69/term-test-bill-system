<?php

include '../config/db.php';

require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

$spreadsheet = new Spreadsheet();

$sheet = $spreadsheet->getActiveSheet();

$sheet->setTitle('Top Sheet');

/*
|--------------------------------------------------------------------------
| Header
|--------------------------------------------------------------------------
*/

$sheet->mergeCells('A1:F1');

$sheet->setCellValue(
'A1',
'PME Term Test Top Sheet'
);

$sheet->getStyle('A1')->getFont()
->setBold(true)
->setSize(16);

$sheet->getStyle('A1')
->getAlignment()
->setHorizontal(
Alignment::HORIZONTAL_CENTER
);

$rowNo = 3;

/*
|--------------------------------------------------------------------------
| Table Header
|--------------------------------------------------------------------------
*/

$sheet->setCellValue('A'.$rowNo,'Exam Date');
$sheet->setCellValue('B'.$rowNo,'Course Code');
$sheet->setCellValue('C'.$rowNo,'Time From');
$sheet->setCellValue('D'.$rowNo,'Time To');
$sheet->setCellValue('E'.$rowNo,'Teacher Name');
$sheet->setCellValue('F'.$rowNo,'Signature');

$sheet->getStyle('A'.$rowNo.':F'.$rowNo)
->getFont()
->setBold(true);

$rowNo++;

/*
|--------------------------------------------------------------------------
| Data
|--------------------------------------------------------------------------
*/

$sql = "
SELECT

c.year_no,
c.semester_no,

e.exam_date,
e.time_from,
e.time_to,

c.course_code,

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
e.exam_date,
c.course_code
";

$result = mysqli_query($conn,$sql);

$currentGroup = '';

while($row=mysqli_fetch_assoc($result))
{
    $group =
    $row['year_no'].'-'.$row['semester_no'];

    if($currentGroup != $group)
    {
        $currentGroup = $group;

        $yearText = '';

        if($row['year_no']==4)
            $yearText='4th Year';

        elseif($row['year_no']==3)
            $yearText='3rd Year';

        elseif($row['year_no']==2)
            $yearText='2nd Year';

        else
            $yearText='1st Year';

        $semesterText =
        ($row['semester_no']==1)
        ? '1st Semester'
        : '2nd Semester';

        $sheet->mergeCells(
        'A'.$rowNo.':F'.$rowNo
        );

        $sheet->setCellValue(
        'A'.$rowNo,
        $yearText.' '.$semesterText
        );

        $sheet->getStyle(
        'A'.$rowNo
        )->getFont()->setBold(true);

        $sheet->getStyle(
        'A'.$rowNo
        )->getAlignment()->setHorizontal(
        Alignment::HORIZONTAL_CENTER
        );

        $rowNo++;
    }

    $sheet->setCellValue(
    'A'.$rowNo,
    date(
    'd-F-Y',
    strtotime($row['exam_date'])
    )
    );

    $sheet->setCellValue(
    'B'.$rowNo,
    $row['course_code']
    );

    $sheet->setCellValue(
    'C'.$rowNo,
    date(
    'H:i',
    strtotime($row['time_from'])
    )
    );

    $sheet->setCellValue(
    'D'.$rowNo,
    date(
    'H:i',
    strtotime($row['time_to'])
    )
    );

    $sheet->setCellValue(
    'E'.$rowNo,
    $row['teacher_name']
    );

    $sheet->setCellValue(
    'F'.$rowNo,
    ''
    );

    $rowNo++;
}

/*
|--------------------------------------------------------------------------
| Width
|--------------------------------------------------------------------------
*/

$sheet->getColumnDimension('A')->setWidth(20);
$sheet->getColumnDimension('B')->setWidth(20);
$sheet->getColumnDimension('C')->setWidth(12);
$sheet->getColumnDimension('D')->setWidth(12);
$sheet->getColumnDimension('E')->setWidth(45);
$sheet->getColumnDimension('F')->setWidth(25);

/*
|--------------------------------------------------------------------------
| Download
|--------------------------------------------------------------------------
*/

$fileName =
'PME_Top_Sheet.xlsx';

header(
'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
);

header(
'Content-Disposition: attachment;filename="'.$fileName.'"'
);

header('Cache-Control: max-age=0');

$writer =
new Xlsx($spreadsheet);

$writer->save('php://output');

exit;
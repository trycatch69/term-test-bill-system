<?php

include '../config/db.php';

require '../vendor/autoload.php';

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

$phpWord = new PhpWord();

$section = $phpWord->addSection();

$section->addText(
    'Term Test Top Sheet',
    ['bold' => true, 'size' => 16],
    ['alignment' => 'center']
);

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
e.exam_date,
c.course_code
";

$result = mysqli_query($conn,$sql);

$table = $section->addTable([
    'borderSize' => 6,
    'borderColor' => '000000'
]);

$table->addRow();

$table->addCell(2500)->addText('Exam Date');
$table->addCell(2000)->addText('Course Code');
$table->addCell(1500)->addText('From');
$table->addCell(1500)->addText('To');
$table->addCell(5000)->addText('Teacher Name');
$table->addCell(3000)->addText('Signature');

$currentGroup = '';

while($row = mysqli_fetch_assoc($result))
{
    $group =
    $row['year_no'].'-'.$row['semester_no'];

    if($currentGroup != $group)
    {
        $currentGroup = $group;

        $yearText='';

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

        $table->addRow();

        $table->addCell(
            15500,
            ['gridSpan'=>6]
        )->addText(
            $yearText.' '.$semesterText,
            ['bold'=>true]
        );
    }

    $table->addRow();

    $table->addCell(2500)
    ->addText(
        date(
        'd-F-Y',
        strtotime($row['exam_date'])
        )
    );

    $table->addCell(2000)
    ->addText($row['course_code']);

    $table->addCell(1500)
    ->addText(
        date(
        'H:i',
        strtotime($row['time_from'])
        )
    );

    $table->addCell(1500)
    ->addText(
        date(
        'H:i',
        strtotime($row['time_to'])
        )
    );

    $table->addCell(5000)
    ->addText($row['teacher_name']);

    $table->addCell(3000)
    ->addText('');
}

$fileName = 'PME_Top_Sheet.docx';

header(
'Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document'
);

header(
'Content-Disposition: attachment; filename="'.$fileName.'"'
);

header('Cache-Control: max-age=0');

$objWriter =
IOFactory::createWriter(
$phpWord,
'Word2007'
);

$objWriter->save('php://output');

exit;
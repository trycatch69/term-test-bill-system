<?php
include '../config/db.php';

require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if(isset($_POST['upload']))
{
    $file = $_FILES['excel']['tmp_name'];

    $spreadsheet = IOFactory::load($file);

    $sheet = $spreadsheet->getActiveSheet();

    $rows = $sheet->toArray();

    foreach($rows as $key => $row)
    {
        if($key == 0){
            continue;
        }

        $course_code = mysqli_real_escape_string($conn,$row[0]);
        $course_name = mysqli_real_escape_string($conn,$row[1]);
        $credits     = $row[2];
        $year_no     = $row[3];
        $semester_no = $row[4];
        $session     = mysqli_real_escape_string($conn,$row[5]);

        mysqli_query($conn,"
            INSERT INTO courses
            (
                course_code,
                course_name,
                credits,
                year_no,
                semester_no,
                session_name
            )
            VALUES
            (
                '$course_code',
                '$course_name',
                '$credits',
                '$year_no',
                '$semester_no',
                '$session'
            )
        ");
    }

    echo "Courses Imported Successfully";
}
?>

<form method="post" enctype="multipart/form-data">

    <input type="file" name="excel" required>

    <button type="submit" name="upload">
        Upload Excel
    </button>

</form>
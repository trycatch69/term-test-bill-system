<?php

include '../config/db.php';

if(isset($_POST['upload']))
{
    if($_FILES['csv']['error'] == 0)
    {
        $file = fopen($_FILES['csv']['tmp_name'], 'r');

        // Skip header row
        fgetcsv($file);

        $success = 0;

        while(($row = fgetcsv($file, 1000, ",")) !== FALSE)
        {
            $course_code = mysqli_real_escape_string($conn, trim($row[0]));
            $course_name = mysqli_real_escape_string($conn, trim($row[1]));
            $credits = trim($row[2]);
            $year_no = trim($row[3]);
            $semester_no = trim($row[4]);
            $session_name = mysqli_real_escape_string($conn, trim($row[5]));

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
                    '$session_name'
                )
            ");

            $success++;
        }

        fclose($file);

        echo "<div class='alert alert-success'>
                $success courses imported successfully.
              </div>";
    }
}

include '../includes/header.php';
?>

<div class="container mt-4">

    <div class="card">
        <div class="card-header">
            Import Courses CSV
        </div>

        <div class="card-body">

            <form method="post" enctype="multipart/form-data">

                <input type="file"
                       name="csv"
                       accept=".csv"
                       class="form-control mb-3"
                       required>

                <button type="submit"
                        name="upload"
                        class="btn btn-success">

                    Upload CSV

                </button>

            </form>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>
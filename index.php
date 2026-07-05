<?php

include 'config/db.php';

/*
|--------------------------------------------------------------------------
| Dashboard Statistics
|--------------------------------------------------------------------------
*/

$teacher = ['total' => 0];
$course  = ['total' => 0];
$exam    = ['total' => 0];

$result = mysqli_query($conn,"SELECT COUNT(*) as total FROM teachers");
if($result){
    $teacher = mysqli_fetch_assoc($result);
}

$result = mysqli_query($conn,"SELECT COUNT(*) as total FROM courses");
if($result){
    $course = mysqli_fetch_assoc($result);
}

$result = mysqli_query($conn,"SELECT COUNT(*) as total FROM exams");
if($result){
    $exam = mysqli_fetch_assoc($result);
}

include 'includes/header.php';

?>

<div class="row">

    <div class="col-md-4 mb-4">

        <div class="card dashboard-card bg-blue position-relative">

            <div class="card-body">

                <i class="fa fa-users card-icon"></i>

                <h5>Total Teachers</h5>

                <h1><?= $teacher['total']; ?></h1>

            </div>

        </div>

    </div>

    <div class="col-md-4 mb-4">

        <div class="card dashboard-card bg-green position-relative">

            <div class="card-body">

                <i class="fa fa-book card-icon"></i>

                <h5>Total Courses</h5>

                <h1><?= $course['total']; ?></h1>

            </div>

        </div>

    </div>

    <div class="col-md-4 mb-4">

        <div class="card dashboard-card bg-orange position-relative">

            <div class="card-body">

                <i class="fa fa-calendar card-icon"></i>

                <h5>Total Exams</h5>

                <h1><?= $exam['total']; ?></h1>

            </div>

        </div>

    </div>

</div>

<div class="row">

    <div class="col-md-12">

        <div class="card shadow-sm">

            <div class="card-header">

                <strong>Quick Actions</strong>

            </div>

            <div class="card-body">

                <a href="teachers/index.php" class="btn btn-success me-2">
                    <i class="fa fa-users"></i> Manage Teachers
                </a>

                <a href="courses/index.php" class="btn btn-primary me-2">
                    <i class="fa fa-book"></i> Manage Courses
                </a>

                <a href="exams/index.php" class="btn btn-warning me-2">
                    <i class="fa fa-calendar"></i> Exam Schedule
                </a>

                <a href="exams/auto_generate.php" class="btn btn-dark me-2">
                    <i class="fa fa-gear"></i> Generate Schedule
                </a>

                <a href="assignments/auto_assign.php" class="btn btn-info me-2">
                    <i class="fa fa-user-check"></i> Generate Assignments
                </a>

                <a href="reports/top_sheet.php" class="btn btn-secondary me-2">
                    <i class="fa fa-file-lines"></i> Top Sheet
                </a>

                <a href="reports/teacher_bill.php" class="btn btn-danger">
                    <i class="fa fa-money-bill"></i> Teacher Bill
                </a>

                <a href="reports/teacher_bill_list.php" class="btn btn-danger">
                    <i class="fa fa-money-bill"></i> Teacher Remuneration Bill
</a>


            </div>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>
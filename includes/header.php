<?php
header('Content-Type: text/html; charset=utf-8');
include_once __DIR__ . '/../config/config.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Term Test Bill Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:250px;
    height:100%;
    background:#1e293b;
    overflow-y:auto;
}

.sidebar .logo{
    color:white;
    font-size:22px;
    font-weight:bold;
    padding:20px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,.1);
}

.sidebar a{
    display:block;
    color:#cbd5e1;
    text-decoration:none;
    padding:14px 20px;
    transition:.3s;
}

.sidebar a:hover{
    background:#334155;
    color:#fff;
}

.main{
    margin-left:250px;
}

.topbar{
    background:#fff;
    padding:15px 25px;
    box-shadow:0 2px 10px rgba(0,0,0,.05);
}

.dashboard-card{
    border:none;
    border-radius:15px;
    color:white;
    overflow:hidden;
}

.bg-blue{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
}

.bg-green{
    background:linear-gradient(135deg,#16a34a,#15803d);
}

.bg-orange{
    background:linear-gradient(135deg,#ea580c,#c2410c);
}

.card-icon{
    font-size:40px;
    opacity:.3;
    position:absolute;
    right:20px;
    top:15px;
}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">
TTBMS
</div>

<a href="<?= BASE_URL ?>index.php">
<i class="fa fa-gauge"></i> Dashboard
</a>

<a href="<?= BASE_URL ?>teachers/index.php">
<i class="fa fa-users"></i> Teachers
</a>

<a href="<?= BASE_URL ?>courses/index.php">
<i class="fa fa-book"></i> Courses
</a>

<a href="<?= BASE_URL ?>exams/index.php">
<i class="fa fa-calendar"></i> Exam Schedule
</a>

<a href="<?= BASE_URL ?>assignments/index.php">
<i class="fa fa-user-check"></i> Assignments
</a>

<a href="<?= BASE_URL ?>reports/top_sheet.php">
<i class="fa fa-file-lines"></i> Top Sheet
</a>

<a href="<?= BASE_URL ?>reports/teacher_bill.php">
<i class="fa fa-money-bill"></i> Teacher Bill
</a>

<a href="<?= BASE_URL ?>reports/teacher_bill_list.php">
<i class="fa fa-money-bill"></i> Remuneration Bill
</a>

</div>

<div class="main">

<div class="topbar">

<h4 class="mb-0">
Term Test Bill Management System
</h4>

</div>

<div class="container-fluid mt-4">
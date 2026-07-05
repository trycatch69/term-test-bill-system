<?php

include '../config/db.php';

function bn_number($number)
{
    $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    $bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

    return str_replace($en, $bn, $number);
}

$teacher_id = $_GET['id'] ?? 0;

$teacher = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM teachers WHERE id='$teacher_id'"
    )
);

if (!$teacher) {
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

WHERE ta.teacher_id='$teacher_id'

ORDER BY
e.exam_date,
e.time_from
";

$result = mysqli_query($conn, $sql);

$totalDuty = 0;
$totalAmount = 0;


function numberToBanglaWords($number)
{
    $words = [

        0 => '',
        1 => 'এক',
        2 => 'দুই',
        3 => 'তিন',
        4 => 'চার',
        5 => 'পাঁচ',
        6 => 'ছয়',
        7 => 'সাত',
        8 => 'আট',
        9 => 'নয়',
        10 => 'দশ',
        11 => 'এগারো',
        12 => 'বারো',
        13 => 'তেরো',
        14 => 'চৌদ্দ',
        15 => 'পনেরো',
        16 => 'ষোল',
        17 => 'সতেরো',
        18 => 'আঠারো',
        19 => 'উনিশ',
        20 => 'বিশ',
        30 => 'ত্রিশ',
        40 => 'চল্লিশ',
        50 => 'পঞ্চাশ',
        60 => 'ষাট',
        70 => 'সত্তর',
        80 => 'আশি',
        90 => 'নব্বই',
        100 => 'একশ',
        1000 => 'হাজার',
        100000 => 'লক্ষ'
    ];

    if ($number < 21) {
        return $words[$number];
    }

    if ($number < 100) {

        $tens = floor($number / 10) * 10;
        $unit = $number % 10;

        return $words[$tens] . ' ' . $words[$unit];
    }

    if ($number < 1000) {

        $hundreds = floor($number / 100);
        $rest = $number % 100;

        return $words[$hundreds] . 'শত ' .
            numberToBanglaWords($rest);
    }

    if ($number < 100000) {

        $thousands = floor($number / 1000);
        $rest = $number % 1000;

        return numberToBanglaWords($thousands)
            . ' হাজার '
            . numberToBanglaWords($rest);
    }

    if ($number < 10000000) {

        $lakhs = floor($number / 100000);
        $rest = $number % 100000;

        return numberToBanglaWords($lakhs)
            . ' লক্ষ '
            . numberToBanglaWords($rest);
    }

    return $number;
}

?>
<!DOCTYPE html>
<html lang="bn">

<head>

    <meta charset="UTF-8">

    <title>Teacher Remuneration Bill</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Noto Sans Bengali", "SolaimanLipi", sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 20px;
        }

        .container {
            width: 210mm;
            min-height: 297mm;
            margin: auto;
            background: #fff;
            padding: 15mm;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2,
        .header h3,
        .header h4 {
            margin: 5px 0;
        }

        .info-table {
            width: 100%;
            margin-bottom: 15px;
        }

        .info-table td {
            padding: 4px;
            border: none;
            font-size: 14px;
        }

        .bill-table {
            width: 100%;
            border-collapse: collapse;
        }

        .bill-table th,
        .bill-table td {
            border: 1px solid #000;
            padding: 5px;
            font-size: 13px;
        }

        .bill-table th {
            text-align: center;
        }

        .total-row {
            font-weight: bold;
        }

        .signature {
            margin-top: 60px;
        }

        .signature-left {
            float: left;
            width: 40%;
            text-align: center;
        }

        .signature-right {
            float: right;
            width: 40%;
            text-align: center;
        }

        .clear {
            clear: both;
        }

        .print-btn {
            background: #198754;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            margin-bottom: 15px;
        }

        @media print {

            .print-btn {
                display: none;
            }

            body {
                background: #fff;
                padding: 0;
            }

            .container {
                width: 100%;
                border: none;
            }

        }
    </style>

</head>

<body>

    <div class="container">

        <button
            class="print-btn"
            onclick="window.print()">
            Print Bill
        </button>

        <div class="header">
            <h3>
                শাহজালাল বিজ্ঞান ও প্রযুক্তি বিশ্ববিদ্যালয়, সিলেট
            </h3>

            <h4>
                পরীক্ষা নিয়ন্ত্রকের দপ্তর
            </h4>

            <h4>
                শিক্ষকদের টার্ম টেস্টের পারিতোষিকের বিল ফরম
            </h4>
        </div>
        <table class="info-table">

            <tr>
                <td width="15%">
                    <b>নাম</b>
                </td>

                <td width="35%">
                    <?= htmlspecialchars($teacher['teacher_name']) ?>
                </td>

            </tr>

            <tr>

                <td>
                    <b>পদবী</b>
                </td>

                <td>
                    <?= htmlspecialchars($teacher['designation'] ?? '') ?>
                </td>

            </tr>
            <tr>
                <td>
                    <b>বিভাগ</b>
                </td>

                <td>
                    পি.এম.ই. বিভাগ
                </td>

                <td width="20%">
                    <b>ব্যাংক হিসাব নম্বর</b>
                </td>

                <td width="30%">
                    <?= htmlspecialchars($teacher['bank_account'] ?? '') ?>
                </td>
            </tr>
            <!-- <tr>
                স্নাতক (সম্মান)/স্নাতকোত্তর ঃ .. .. .. .. বর্ষ ঃ .. .. .. সেমিস্টার পরীক্ষা ঃ .. .. .. .. .. .. সেশন ঃ .. .. .. .. .. .. ..
            </tr> -->
            <tr>
                <td colspan="4">
                    <b>স্নাতক (সম্মান)/স্নাতকোত্তর</b> .. .. .. ..
                    &nbsp;&nbsp;&nbsp;
                    <b>বর্ষ</b> .. .. ..
                    &nbsp;&nbsp;&nbsp;
                    <b>সেমিস্টার পরীক্ষা</b> .. .. .. .. ..
                    &nbsp;&nbsp;&nbsp;
                    <b>সেশন</b> .. .. .. .. ..
                </td>
            </tr>
        </table>
        <table class="bill-table">

            <tr>

                <th rowspan="2">
                    পরীক্ষার তারিখ
                </th>

                <th rowspan="2">
                    কোর্স নং
                </th>

                <th colspan="2">
                    সময়
                </th>

                <th rowspan="2">
                    ঘন্টার পরিমাণ
                </th>

                <th rowspan="2">
                    টাকার পরিমাণ
                </th>

                <th rowspan="2">
                    পরিদর্শকের স্বাক্ষর ও তারিখ
                </th>

            </tr>

            <tr>

                <th>হতে</th>

                <th>পর্যন্ত</th>

            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                <?php

                $amount = $rate;

                $totalDuty++;
                $totalAmount += $amount;

                ?>

                <tr>

                    <td>
                        <?= date('d-F-Y', strtotime($row['exam_date'])) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['course_code']) ?>
                    </td>

                    <td>
                        <?= date('H:i', strtotime($row['time_from'])) ?>
                    </td>

                    <td>
                        <?= date('H:i', strtotime($row['time_to'])) ?>
                    </td>

                    <td align="center">
                        ১
                    </td>

                    <td align="center">
                        <!-- <?= number_format($amount) ?> -->
                        ৬০০
                    </td>

                    <td></td>

                </tr>

            <?php endwhile; ?>

            <tr class="total-row">

                <td colspan="4" align="right">

                    মোট

                </td>

                <td align="center">
                    <?= bn_number(number_format($totalDuty)) ?>
                </td>

                <td align="center" style="fo">
                    <?= bn_number(number_format($totalAmount)) ?>
                </td>

                <td></td>

            </tr>

        </table>


        <p>

            <b>কথায় :</b>

            <!-- <?= number_format($totalAmount) ?> -->
            <?= numberToBanglaWords($totalAmount) ?>
            টাকা মাত্র।

        </p>

        <div class="signature">

            <!-- <div class="signature-left"> -->
            <!-- <br> -->
            বিভাগীয় প্রধানের স্বাক্ষর ও সীল

            <!-- </div> -->

            <!-- <div class="signature-right">

                <br><br><br>

                _________________________

                <br>

                শিক্ষকের স্বাক্ষর

            </div> -->

            <div class="clear"></div>

        </div>

        <br>

        <div>

            অনুগ্রহপূর্বক ড./জনাব ....................................................................................................................................... কে<br>
            মোট (অঙ্কে) ............................
            কথায় টাকা ......................................................................................................মাত্র
            প্রদান করা যেতে পারে।

        </div>
        <br>

        <table width="100%">
            <tr>
                <td width="40%">
                    বিল সহকারী
                </td>
                <!-- <td width="40%";>বুঝে পেলাম<br><span style="border: 2px solid black; padding: 2px; margin: 5px 0;">রাজস্ব টিকেট</span><br>স্বাক্ষর
                </td> -->
                <td width="40%">
                    বুঝে পেলাম
                    <br>

                    <span style="
        border:2px solid #000;
        padding:4px 10px;
        display:inline-block;
        margin:4px 0;
    ">
                        রাজস্ব টিকেট
                    </span>

                    <br>

                    স্বাক্ষর
                </td>

                <td width="20%">
                    সহকারী পরীক্ষা নিয়ন্ত্রক<br>
                    শাবিপ্রবি, সিলেট।
                </td>
            </tr>
            <!-- <tr>
                <td align="center">
                    স্বাক্ষর
                </td>
            </tr> -->

        </table>

        <br><br>

        <div style="font-size:12px; text-align: center;">

            <b>বি: দ্র:</b>

            ৪০০.০০ টাকার ঊর্ধ্বে রাজস্ব টিকেট ব্যতীত
            বিল পরিশোধ করা যাবে না।

        </div>

    </div>

</body>

</html>
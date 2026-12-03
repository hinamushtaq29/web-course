<?php
/**
 * Week 01 - Exercise 1: XAMPP & PHP Environment Verification
 * Verifies that Apache and PHP are running properly on localhost.
 */

$courseTitle = "Web Programming";
$weekNumber = 1;
$phpVersion = phpversion();
$serverSoftware = $_SERVER['SERVER_SOFTWARE'] ?? 'PHP Development Server';
$currentDateTime = date("l, d F Y - h:i:s A");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($courseTitle); ?> - Week <?php echo $weekNumber; ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f9;
            color: #222;
            margin: 0;
            padding: 32px 16px;
        }
        .container {
            max-width: 720px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #dce1e7;
            border-radius: 8px;
            padding: 24px 28px;
        }
        h1 {
            margin-top: 0;
            color: #1f4e79;
        }
        .status-badge {
            display: inline-block;
            background-color: #e6f4ea;
            color: #137333;
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: bold;
            margin-bottom: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 16px 0 24px;
        }
        th, td {
            text-align: left;
            padding: 10px 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        th {
            width: 35%;
            color: #4b5563;
        }
        .nav-links a {
            display: inline-block;
            margin-right: 12px;
            margin-top: 8px;
            padding: 8px 14px;
            background-color: #1f4e79;
            color: #ffffff;
            text-decoration: none;
            border-radius: 4px;
        }
        .nav-links a:hover {
            background-color: #163a59;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo htmlspecialchars($courseTitle); ?> — Week <?php echo $weekNumber; ?></h1>
        <div class="status-badge">XAMPP &amp; PHP Server is Running</div>

        <table>
            <tr>
                <th>PHP Version</th>
                <td><?php echo htmlspecialchars($phpVersion); ?></td>
            </tr>
            <tr>
                <th>Server Software</th>
                <td><?php echo htmlspecialchars($serverSoftware); ?></td>
            </tr>
            <tr>
                <th>Server Date &amp; Time</th>
                <td><?php echo htmlspecialchars($currentDateTime); ?></td>
            </tr>
            <tr>
                <th>Document Root</th>
                <td><?php echo htmlspecialchars($_SERVER['DOCUMENT_ROOT'] ?? 'N/A'); ?></td>
            </tr>
        </table>

        <h2>Week 01 Exercises</h2>
        <div class="nav-links">
            <a href="student_profile.php">Exercise 2: Student Profile</a>
            <a href="simple_calculator.php">Exercise 3: Simple Calculator</a>
        </div>
    </div>
</body>
</html>

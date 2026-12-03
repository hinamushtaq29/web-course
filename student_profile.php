<?php
/**
 * Week 01 - Exercise 2: PHP Variables, Constants, and Arrays
 * Demonstrates storing and rendering structured data with PHP.
 */

define("COURSE_NAME", "Web Programming");
define("ASSIGNMENT_NO", "Assignment #01");

$studentInfo = [
    "Name" => "ashir553300",
    "Roll Number" => "CS-2026-001",
    "Semester" => "Fall 2026",
    "Topic" => "XAMPP Setup & PHP Basics",
    "Repository" => "web-course"
];

$weeklyTopics = [
    "Installing and configuring XAMPP",
    "Running PHP scripts inside htdocs",
    "PHP syntax, variables, and arrays",
    "Version control using Git and GitHub"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Course Profile - PHP Exercise</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f9;
            color: #222;
            margin: 0;
            padding: 32px 16px;
        }
        .card {
            max-width: 680px;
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
        dl {
            display: grid;
            grid-template-columns: 160px 1fr;
            gap: 10px 16px;
            margin: 16px 0 24px;
        }
        dt {
            font-weight: bold;
            color: #4b5563;
        }
        dd {
            margin: 0;
        }
        ul {
            padding-left: 20px;
            line-height: 1.7;
        }
        .back-link {
            display: inline-block;
            margin-top: 16px;
            color: #1f4e79;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1><?php echo COURSE_NAME . " — " . ASSIGNMENT_NO; ?></h1>
        <p>This page demonstrates PHP constants, associative arrays, and loops.</p>

        <h2>Course Details</h2>
        <dl>
            <?php foreach ($studentInfo as $label => $value): ?>
                <dt><?php echo htmlspecialchars($label); ?>:</dt>
                <dd><?php echo htmlspecialchars($value); ?></dd>
            <?php endforeach; ?>
        </dl>

        <h2>Topics Covered in Week 01</h2>
        <ul>
            <?php foreach ($weeklyTopics as $topic): ?>
                <li><?php echo htmlspecialchars($topic); ?></li>
            <?php endforeach; ?>
        </ul>

        <a class="back-link" href="index.php">&larr; Back to Home</a>
    </div>
</body>
</html>

<?php
// Assuming you have a database connection set up already
include("include/dbconnect.php");

// Get the regno from the URL
$regno = $_GET['regno'];


// Query to fetch marks of the student
$query_marks = "select * from cw_test where regno='$regno'";
$marks_result = mysqli_query($connect, $query_marks);


$query_marks1 = "select * from cw_student where regno='$regno'";
$marks_result1 = mysqli_query($connect, $query_marks1);
$fetch=mysqli_fetch_array($marks_result1);
$dept=$fetch['dept'];
$course=$fetch['course'];
$sem=$fetch['semester'];
$name=$fetch['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Results</title>
    <link rel="stylesheet" href="styles.css"> <!-- Your CSS file -->
    <style>
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 20px;
    background-color: #f4f4f4;
}

.container {
    max-width: 800px;
    margin: auto;
    background-color: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

h1 {
    text-align: center;
    color: #333;
}

h3 {
    margin-top: 30px;
    color: #333;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 10px;
    text-align: center;
    border: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
}

td {
    background-color: #f9f9f9;
}

p {
    font-size: 18px;
}

    </style>
</head>
<body>
    <div class="container">
        <h1>Student Results</h1>
        <h3>Student Information</h3>
        <p><strong>Reg No:</strong> <?php echo $regno; ?></p>
        <p><strong>Name:</strong> <?php echo $name; ?></p>
        <p><strong>Department:</strong> <?php echo $dept; ?></p>
        <p><strong>Course:</strong> <?php echo $course; ?></p>
        <p><strong>Semester:</strong> <?php echo $sem; ?></p>
        
        <h3>Subjects and Marks</h3>
        <?php if (mysqli_num_rows($marks_result) > 0): ?>
            <table border="1">
                <tr>
                    <th>Subject</th>
                    <th>Marks</th>
		<th>Exam</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($marks_result)): ?>
                    <tr>
                        <td><?php echo $row['subject']; ?></td>
                        <td><?php echo $row['marks']; ?></td>
			<td><?php echo $row['type_test']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>No marks found for this student.</p>
        <?php endif; ?>
    </div>
</body>
</html>

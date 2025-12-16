<!DOCTYPE html>
<html>
<head>
    <title>Student Form</title>
</head>
<body>

<h2>Student Marks</h2>

<!-- Part 1: Marks Form -->
<form method="post">
    <label>Enter Marks:</label>
    <input type="number" name="marks" required>
    <br><br>
    <input type="submit" name="check" value="Check Result">
</form>

<?php
// Part 1: Check Pass or Fail
if (isset($_POST['check'])) {
    $marks = $_POST['marks'];

    if ($marks >= 50) {
        echo "<p>Result: Pass</p>";
    } else {
        echo "<p>Result: Fail</p>";
    }
}
?>

<hr>

<h2>Student Information</h2>

<!-- Part 2: Name and Age Form -->
<form method="post">
    <label>Name:</label>
    <input type="text" name="name" value="Saud Faisal Al-Anzi" readonly>
    <br><br>

    <label>Age:</label>
    <input type="number" name="age" value="24" readonly>
    <br><br>

    <input type="submit" name="submit" value="Submit">
</form>

<?php
// Part 2: Process Form Data
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];

    echo "<p>Hello $name, you are $age years old</p>";
}
?>

</body>
</html>

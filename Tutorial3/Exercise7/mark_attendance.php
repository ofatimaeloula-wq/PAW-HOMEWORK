<?php
// Exercise 7 - Server side: save the attendance
// Implemented by: Sebbah Malak, Ouraghi Oula - ISIL Group 4

$intStudentId = intval($_POST["studentId"]);
$intSessionId = intval($_POST["sessionId"]);
$strStatus = $_POST["status"];

// Accept only the two possible values
if ($strStatus != "present" && $strStatus != "absent") {
    echo "Invalid status";
    exit();
}

$dbLocalhost = mysqli_connect("localhost", "root", "", "attendance")
    or die("Could not connect: " . mysqli_connect_error());

// Check if the attendance is already recorded
$dbRecords = mysqli_query($dbLocalhost, "SELECT * FROM attendance
    WHERE student_id = '$intStudentId' AND session_id = '$intSessionId'")
    or die("Problem reading table: " . mysqli_error($dbLocalhost));

if (mysqli_num_rows($dbRecords) > 0) {
    // Already recorded -> update it
    mysqli_query($dbLocalhost, "UPDATE attendance SET status = '$strStatus'
        WHERE student_id = '$intStudentId' AND session_id = '$intSessionId'")
        or die("Problem updating: " . mysqli_error($dbLocalhost));
} else {
    // Not recorded yet -> insert it
    mysqli_query($dbLocalhost, "INSERT INTO attendance (student_id, session_id, status)
        VALUES ('$intStudentId', '$intSessionId', '$strStatus')")
        or die("Problem inserting: " . mysqli_error($dbLocalhost));
}

echo ucfirst($strStatus) . " ✓";
?>

<?php
// ===== Part A (steps 1 to 3): implemented by [BOUHENOUCHE IKRAM GROUPE 2] =====

// 1. Connect to the attendance database
$dbLocalhost = mysqli_connect("localhost", "root", "")
    or die("Could not connect: " . mysqli_connect_error());
mysqli_select_db($dbLocalhost, "attendance")
    or die("Could not find database: " . mysqli_error($dbLocalhost));

// 2. Extract the username and password submitted through the form
$strUsername = isset($_POST["username"]) ? $_POST["username"] : "";
$strPassword = isset($_POST["password"]) ? $_POST["password"] : "";

if ($strUsername == "" || $strPassword == "") {
    echo "<p>Please fill in all fields.</p>"; 
    echo "<a href='login.php'>Back to login</a>";
    exit();
}

$strUsername = mysqli_real_escape_string($dbLocalhost, $strUsername);

// 3. Search for the corresponding user in user_account
$dbRecords = mysqli_query($dbLocalhost,
    "SELECT * FROM user_account WHERE username='$strUsername'")
    or die("Problem reading table: " . mysqli_error($dbLocalhost));
$intRecords = mysqli_num_rows($dbRecords);


if ($intRecords == 1) {
    $arrRecords = mysqli_fetch_array($dbRecords);

// ===== Part B (steps 4 to 6): implemented by [OURAGHI FATIMA EL OULA GROUPE 4] =====

    // 4. Verify the password against the stored hash
    if (password_verify($strPassword, $arrRecords["password"])) {

        // 5. Credentials are correct
        session_start();
        session_regenerate_id(true);

        $_SESSION["user_id"]  = $arrRecords["user_id"];
        $_SESSION["username"] = $arrRecords["username"];
        $_SESSION["role"]     = $arrRecords["role"];

        if ($arrRecords["role"] == "student") {
            header("Location: student.php");
        } elseif ($arrRecords["role"] == "prof") {
            header("Location: professor.php");
        } elseif ($arrRecords["role"] == "admin") {
            header("Location: admin.php");
        }
        exit();
    }
}

// 6. Wrong username or wrong password
echo "<p>Incorrect username or password.</p>";
echo "<a href='login.php'>Try again</a>";
?>    

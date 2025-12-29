<?php
$USER = "np02cs4a240020";
$PASS = "4aj0TinMda";
$DB = "np02cs4a240020";
$conn = mysqli_connect("localhost", $USER, $PASS, $DB) or die("Connection failed!");

if (isset($_POST['id'], $_POST['name'], $_POST['email'], $_POST['course'])) {

    $id     = $_POST['id'];
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $course = $_POST['course'];

    switch ($course) {
        case "1":
            $course = "BIBM";
            break;
        case "2":
            $course = "CS";
            break;
        case "3":
            $course = "BHM";
            break;
        default:
            $course = "";
    }

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE school_db SET name = ?, email = ?, course = ? WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $course, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>


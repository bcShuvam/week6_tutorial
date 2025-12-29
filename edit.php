<?php
include 'header.php';

$USER = "root";
$PASS = "";
$DB = "STUDENTS";
$conn = mysqli_connect("localhost", $USER, $PASS, $DB) or die("Connection failed!");

$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($id) {
    // Prepared statement to fetch record
    $stmt = mysqli_prepare($conn, "SELECT * FROM school_db WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    
    if ($row) {
        // Convert course name back to ID for form
        $course_id = "";
        switch ($row['course']) {
            case "BIBM":
                $course_id = "1";
                break;
            case "CS":
                $course_id = "2";
                break;
            case "BHM":
                $course_id = "3";
                break;
        }
    } else {
        echo "Record not found!";
        mysqli_close($conn);
        exit;
    }
} else {
    echo "Invalid ID!";
    mysqli_close($conn);
    exit;
}
?>

<div id="main-content">
    <h2>Update Record</h2>
    <form class="post-form" action="updatedata.php" method="post">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>" />
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>"/>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="text" name="email" value="<?php echo htmlspecialchars($row['email']); ?>"/>
        </div>
        <div class="form-group">
            <label>Course</label>
            <select name="course">
                <option value="" <?php echo ($course_id == "") ? "selected disabled" : ""; ?>>Select Course</option>
                <option value="1" <?php echo ($course_id == "1") ? "selected" : ""; ?>>BIBM</option>
                <option value="2" <?php echo ($course_id == "2") ? "selected" : ""; ?>>CS</option>
                <option value="3" <?php echo ($course_id == "3") ? "selected" : ""; ?>>BHM</option>
            </select>
        </div>
        <input class="submit" type="submit" value="Update"/>
    </form>
</div>
<?php mysqli_close($conn); ?>
</div>
</body>
</html>

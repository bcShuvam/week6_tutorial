<?php
include 'header.php';

$USER = "np02cs4a240020";
$PASS = "4aj0TinMda";
$DB = "np02cs4a240020";
$conn = mysqli_connect("localhost", $USER, $PASS, $DB) or die("Connection failed!");

$id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : null);

if (isset($_POST['deletebtn']) && $id) {
    $stmt = mysqli_prepare($conn, "DELETE FROM school_db WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    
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

<div id="main-content">
    <h2>Delete Record</h2>
    <form class="post-form" action="" method="post">
        <div class="form-group">
            <label>Id</label>
            <input type="text" name="id" value="<?php echo isset($id) ? htmlspecialchars($id) : ''; ?>" />
        </div>
        <input class="submit" type="submit" name="deletebtn" value="Delete" />
    </form>
</div>
</div>
</body>
</html>

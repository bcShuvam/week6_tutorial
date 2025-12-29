<?php include 'header.php'; ?>
<div id="main-content">
    <h2>Edit Record</h2>

    <form class="post-form" action="updatedata.php" method="post">
        <div class="form-group">
            <label for="">Name</label>
            <input type="text" name="name" value="" />
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="text" name="email" value="" />
        </div>
        <div class="form-group">
        <label>Course</label>
        <select name="course">
            <option value="" selected disabled>Select Course</option>
                <option value="1">BIBM</option>
                <option value="2">CS</option>
                <option value="3">BHM</option>
        </select>
        </div>
    <input class="submit" type="submit" value="Update"  />
    </form>
</div>
</div>
</body>
</html>

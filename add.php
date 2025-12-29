<?php include 'header.php'; ?>
<div id="main-content">
    <h2>Add New Record</h2>
    <form class="post-form" action="savedata.php" method="post">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" />
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="text" name="email" />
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
        <input class="submit" type="submit" value="Save"  />
    </form>
</div>
</div>
</body>
</html>

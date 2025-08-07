    <?php include "./header.php" ?>
    <div class="form-box">
        <h1 class="page-title">Register Customer</h1>
        <form action="./insert.php" method="POST" name="user_form" enctype="multipart/form-data" novalidate>
            <div class="field-group">
                <label for="fname">Fullname</label>
                <input type="text" id="fname" name="fullname" value="">
            </div>
            <div class="field-group">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone" value="">
            </div>
            <div class="field-group">
                <label for="email">E-Mail</label>
                <input type="text" id="email" name="email" value="">
            </div>
            <div class="field-group">
                <label for="pwd">Password</label>
                <input type="password" id="pwd" name="password" value="">
            </div>
            <div class="field-group">
                <label for="cpwd">Confirm Password</label>
                <input type="password" id="cpwd" name="cpassword" value="">
            </div>
            <div class="field-group">
                <label for="addr">Address</label>
                <input type="text" id="addr" name="address" value="">
            </div>
            <div class="field-group checkbox-field">
                <input type="checkbox" id="agree" name="agree" value="1">
                <label for="agree">I agree with the <a href="#" title="">Terms &amp; Conditions</a></label>
            </div>
            <button type="submit" name="submit" class="btn btn--secondary">Register Now</button>
        </form>
        <a href="./index.php" title="Back to Home" class="text-link">&larr;Back to Home</a>
    </div>
    <?php include "./footer.php" ?>
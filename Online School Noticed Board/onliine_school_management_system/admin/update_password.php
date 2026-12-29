<?php
if (isset($_POST['save'])) {
    $op = $_POST['op'] ?? '';
    $np = $_POST['np'] ?? '';
    $cp = $_POST['cp'] ?? '';

    if ($np === '' || $cp === '' || $op === '') {
        $err = "<font color='red'>fill all the fileds first</font>";
    } else {
        $row = d1_fetch_one('SELECT admin_id FROM admin WHERE user = ? AND pass = ?', [$admin, $op]);
        if ($row !== null) {
            if ($np === $cp) {
                d1_execute('UPDATE admin SET pass = ? WHERE user = ?', [$np, $admin]);
                $err = "<font color='blue'>Password updated </font>";
            } else {
                $err = "<font color='red'>New  password not matched with Confirm Password </font>";
            }
        } else {
            $err = "<font color='red'>Wrong Old Password </font>";
        }
    }
}
?>
<h2>UPDATE PASSWORD</h2>
<form method="post">

	<div class="row">
		<div class="col-sm-4"></div>
		<div class="col-sm-4"><?php echo @$err;?></div>
	</div>



	<div class="row">
		<div class="col-sm-4">Old Password</div>
		<div class="col-sm-5">
		<input type="password" name="op" class="form-control"/></div>
	</div>

	<div class="row">
		<div class="col-sm-4">New Password</div>
		<div class="col-sm-5">
		<input type="password" name="np" class="form-control"/></div>
	</div>

	<div class="row">
		<div class="col-sm-4">Confirm Password</div>
		<div class="col-sm-5">
		<input type="password" name="cp" class="form-control"/></div>
	</div>
	<div class="row" style="margin-top:10px">
		<div class="col-sm-2"></div>
		<div class="col-sm-8">


		<input type="submit" value="Update Password" name="save" class="btn btn-success"/>
		<input type="reset" class="btn btn-success"/>
		</div>
	</div>
</form>

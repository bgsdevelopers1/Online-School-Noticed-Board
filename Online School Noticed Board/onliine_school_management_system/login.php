<?php
$e = '';
if (isset($_POST['save'])) {
    $e = trim($_POST['e'] ?? '');
    $p = $_POST['p'] ?? '';

    if ($e === '' || $p === '') {
        $err = "<div class='alert alert-danger' style='padding:8px 12px;margin-bottom:12px;'>Please fill in both Email ID and Password.</div>";
    } else {
        $pass = md5($p);
        $userRow = d1_fetch_one('SELECT email FROM user WHERE LOWER(email) = LOWER(?) AND pass = ?', [$e, $pass]);

        if ($userRow !== null) {
            $_SESSION['user'] = $userRow['email'];
            header('location:user/');
            exit;
        }

        $adminRow = d1_fetch_one('SELECT user FROM admin WHERE LOWER(user) = LOWER(?) AND pass = ?', [$e, $p]);
        if ($adminRow !== null) {
            $_SESSION['admin'] = $adminRow['user'];
            header('location:admin/index.php');
            exit;
        }

        $err = "<div class='alert alert-danger' style='padding:8px 12px;margin-bottom:12px;'>Invalid email or password.</div>";
    }
}
?>
<h2><b>LOGIN FORM</b></h2>
<form method="post">
	<div class="row">
		<div class="col-sm-4"></div>
		<div class="col-sm-5"><?php echo @$err; ?></div>
	</div>

	<div class="row" style="margin-bottom:12px">
		<div class="col-sm-4"><label for="login-email">Email ID</label></div>
		<div class="col-sm-5">
			<input id="login-email" type="email" name="e" value="<?php echo e($e); ?>" placeholder="Enter your email" class="form-control" required/>
		</div>
	</div>

	<div class="row" style="margin-bottom:12px">
		<div class="col-sm-4"><label for="login-password">Password</label></div>
		<div class="col-sm-5">
			<input id="login-password" type="password" name="p" placeholder="Enter your password" class="form-control" required/>
		</div>
	</div>

	<div class="row" style="margin-top:12px">
		<div class="col-sm-4"></div>
		<div class="col-sm-5">
			<input type="submit" value="Login" name="save" class="btn btn-success"/>
			<a href="admin/login.php" class="btn btn-link">Admin Login</a>
		</div>
	</div>
</form>

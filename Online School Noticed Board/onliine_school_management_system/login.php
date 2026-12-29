<?php
if (isset($_POST['save'])) {
    $e = trim($_POST['e'] ?? '');
    $p = $_POST['p'] ?? '';

    if ($e === '' || $p === '') {
        $err = "<font color='red'>fill all the fileds first</font>";
    } else {
        $pass = md5($p);
        $userRow = d1_fetch_one('SELECT email FROM user WHERE email = ? AND pass = ?', [$e, $pass]);

        if ($userRow !== null) {
            $_SESSION['user'] = $e;
            header('location:user/');
            exit;
        } else {
            $err = "<font color='red'>Invalid login details</font>";
        }
    }
}
?>
<h2><b>LOGIN FORM</B></h2>
<form method="post">

	<div class="row">
		<div class="col-sm-4"></div>
		<div class="col-sm-4"><?php echo @$err;?></div>
	</div>



	<div class="row">
		<div class="col-sm-4">Email ID</div>
		<div class="col-sm-5">
		<input type="email" name="e" class="form-control"/></div>
	</div>

	<div class="row">
		<div class="col-sm-4">Password</div>
		<div class="col-sm-5">
		<input type="password" name="p" class="form-control"/></div>
	</div>
	<div class="row" style="margin-top:10px">
		<div class="col-sm-2"></div>
		<div class="col-sm-8">
		<input type="submit" value="Login" name="save" class="btn btn-success"/>

		</div>
	</div>
</form>

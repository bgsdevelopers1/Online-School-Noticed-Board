<?php
if (isset($_POST['save'])) {
    $email = trim($_POST['e'] ?? '');
    $mob = trim($_POST['mob'] ?? '');
    $msg = trim($_POST['msg'] ?? '');
    if ($email === '' || $mob === '' || $msg === '') {
        $err = "<div class='alert alert-danger' style='padding:8px 12px;margin-bottom:12px;'>Please fill in all fields.</div>";
    } else {
        $err = "<div class='alert alert-success' style='padding:8px 12px;margin-bottom:12px;'>Thank you! Your query has been received.</div>";
    }
}
?>
<h2><b>CONTACT US</b></h2>
<form method="post">
	<div class="row">
		<div class="col-md-10">
			<div class="row">
				<div class="col-sm-4"></div>
				<div class="col-sm-6"><?php echo @$err; ?></div>
			</div>

			<div class="row" style="margin-bottom:12px">
				<div class="col-sm-4">Enter Your Email</div>
				<div class="col-sm-6">
					<input type="email" name="e" placeholder="Enter your email" class="form-control" required/>
				</div>
			</div>

			<div class="row" style="margin-bottom:12px">
				<div class="col-sm-4">Enter Your Mobile</div>
				<div class="col-sm-6">
					<input type="text" name="mob" placeholder="Enter your mobile number" class="form-control" required/>
				</div>
			</div>

			<div class="row" style="margin-bottom:12px">
				<div class="col-sm-4">Enter Your Message</div>
				<div class="col-sm-6">
					<textarea name="msg" placeholder="Enter your message" class="form-control" rows="3" required></textarea>
				</div>
			</div>

			<div class="row" style="margin-top:10px">
				<div class="col-sm-4"></div>
				<div class="col-sm-6">
					<input type="submit" value="Send Query" name="save" class="btn btn-success"/>
				</div>
			</div>
		</div>
	</div>
</form>

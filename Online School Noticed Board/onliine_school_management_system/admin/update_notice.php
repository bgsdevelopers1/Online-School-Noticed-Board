<?php
$noticeId = $_GET['notice_id'] ?? '';

if (isset($_POST['update'])) {
    $sub = trim($_POST['sub'] ?? '');
    $details = trim($_POST['details'] ?? '');
    d1_execute('UPDATE notice SET subject = ?, Description = ? WHERE notice_id = ?', [$sub, $details, $noticeId]);
    $err = "<font color='blue'>Notice updated </font>";
}

$res = d1_fetch_one('SELECT * FROM notice WHERE notice_id = ?', [$noticeId]) ?? [
    'subject' => '',
    'Description' => '',
];
?>
<h2>UPDATE NOTICE</h2>
<form method="post">

	<div class="row">
		<div class="col-sm-4"></div>
		<div class="col-sm-4"><?php echo @$err;?></div>
	</div>



	<div class="row">
		<div class="col-sm-4">Enter Subject</div>
		<div class="col-sm-5">
		<input type="text" name="sub" value="<?php echo e($res['subject']); ?>" class="form-control"/></div>
	</div>


	<div class="row" style="margin-top:10px">
		<div class="col-sm-2"></div>
		<div class="col-sm-8">
	</div>

	<div class="row">
		<div class="col-sm-4">Enter Details</div>
		<div class="col-sm-5">
		<textarea name="details" class="form-control"><?php echo e($res['Description']); ?></textarea></div>
	</div>


	<div class="row" style="margin-top:10px">
		<div class="col-sm-2"></div>
		<div class="col-sm-8">
	</div>

	<div class="row">
		<div class="col-sm-4">Select User</div>
		<div class="col-sm-5">
		<select name="user[]" multiple="multiple" class="form-control">
			<?php
			$users = d1_query('SELECT name, email FROM user');
			foreach ($users as $r) {
				echo "<option value='" . e($r['email']) . "'>" . e($r['name']) . "</option>";
			}
			?>
		</select>
		</div>
	</div>

	<div class="row" style="margin-top:10px">
		<div class="col-sm-2"></div>
		<div class="col-sm-8">
	</div>

		<div class="row" style="margin-top:10px">
		<div class="col-sm-2"></div>
		<div class="col-sm-4">
		<input type="submit" value="Update Notice" name="update" class="btn btn-success"/>
		<input type="reset" class="btn btn-success"/>
		</div>
	</div>
</form>

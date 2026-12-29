<?php
if (isset($_POST['add'])) {
    $sub = trim($_POST['sub'] ?? '');
    $details = trim($_POST['details'] ?? '');
    $userList = $_POST['user'] ?? [];

    if ($details === '' || $sub === '' || empty($userList) || !is_array($userList)) {
        $err = "<font color='red'>fill all the fileds first</font>";
    } else {
        $now = date('Y-m-d H:i:s');
        foreach ($userList as $v) {
            d1_execute(
                'INSERT INTO notice (user, subject, Description, Date) VALUES (?, ?, ?, ?)',
                [$v, $sub, $details, $now]
            );
        }
        $err = "<font color='green'>Notice added Successfully</font>";
    }
}
?>
<h2>Add New Notice</h2>
<form method="post">
	
	<div class="row">
		<div class="col-sm-4"></div>
		<div class="col-sm-4"><?php echo @$err;?></div>
	</div>
	
	
	
	<div class="row">
		<div class="col-sm-4">Enter Subject</div>
		<div class="col-sm-5">
		<input type="text" name="sub" class="form-control"/></div>
	</div>
	
	
	<div class="row" style="margin-top:10px">
		<div class="col-sm-2"></div>
		<div class="col-sm-8">
	</div>	
	
	<div class="row">
		<div class="col-sm-4">Enter Details</div>
		<div class="col-sm-5">
		<textarea name="details" class="form-control"></textarea></div>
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
		<input type="submit" value="Add New Notice" name="add" class="btn btn-success"/>
		<input type="reset" class="btn btn-success"/>
		</div>
	</div>
</form>

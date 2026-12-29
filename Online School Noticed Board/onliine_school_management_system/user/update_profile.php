<?php
if (isset($_POST['update'])) {
    $n = trim($_POST['n'] ?? '');
    $mob = trim($_POST['mob'] ?? '');
    $gen = trim($_POST['gen'] ?? '');
    $yy = trim($_POST['yy'] ?? '');
    $mm = trim($_POST['mm'] ?? '');
    $dd = trim($_POST['dd'] ?? '');
    $hobArr = $_POST['hob'] ?? [];

    $dob = $yy . '-' . $mm . '-' . $dd;
    $hob = is_array($hobArr) ? implode(',', $hobArr) : '';

    d1_execute(
        'UPDATE user SET name = ?, mobile = ?, gender = ?, hobbies = ?, dob = ? WHERE email = ?',
        [$n, $mob, $gen, $hob, $dob, $_SESSION['user']]
    );

    $err = "<font color='blue'>Profie updated successfully !!</font>";
}

$res = d1_fetch_one('SELECT * FROM user WHERE email = ?', [$_SESSION['user']]) ?? [
    'name' => '',
    'email' => $_SESSION['user'],
    'mobile' => '',
    'gender' => '',
    'hobbies' => '',
    'dob' => '',
];
?>
<h2 align="center"><B>UPDATE YOUR PROFILE</B></h2>

		<form method="post">
			<table class="table table-bordered">
	<Tr>
		<Td colspan="2"><?php echo @$err;?></Td>
	</Tr>

				<tr>
					<td>Enter Your name</td>
					<Td><input class="form-control" value="<?php echo e($res['name']);?>"  type="text" name="n"/></td>
				</tr>
				<tr>
					<td>Enter Your email </td>
					<Td><input class="form-control" type="email" readonly="true" value="<?php echo e($res['email']);?>"  name="e"/></td>
				</tr>


				<tr>
					<td>Enter Your Mobile </td>
					<Td><input class="form-control" type="text" value="<?php echo e((string)$res['mobile']);?>"  name="mob"/></td>
				</tr>

				<tr>
					<td>Select Your Gender</td>
					<Td>
				Male<input type="radio" <?php if($res['gender']=="m"){echo "checked";} ?> name="gen" value="m"/>
				Female<input type="radio" <?php if($res['gender']=="f"){echo "checked";} ?> name="gen" value="f"/>
					</td>
				</tr>

				<tr>
					<td>Choose Your hobbies</td>
					<Td>
					<?php
					$arrr=explode(",",$res['hobbies']);
					?>


					Reading<input value="reading" <?php if(in_array("reading",$arrr)){echo "checked";} ?> type="checkbox" name="hob[]"/>
					Singing<input value="singin" <?php if(in_array("singin",$arrr)){echo "checked";} ?> type="checkbox" name="hob[]"/>
					Playing<input value="playing" <?php if(in_array("playing",$arrr)){echo "checked";} ?> type="checkbox" name="hob[]"/>
					</td>
				</tr>


				<tr>
					<td>Enter Your DOB</td>
					<?php
					$dobDate = substr((string)$res['dob'], 0, 10);
					$arrr1 = explode('-', $dobDate);
					$dobY = isset($arrr1[0]) ? (int)$arrr1[0] : 0;
					$dobM = isset($arrr1[1]) ? (int)$arrr1[1] : 0;
					$dobD = isset($arrr1[2]) ? (int)$arrr1[2] : 0;
					?>
					<Td>
					<select class="form-control" style="width:100px;float:left" name="yy">
					<option value="">Year</option>
					<?php
					for($i=1950;$i<=2016;$i++)
					{
					?>
					<option <?php if($dobY==$i){echo "selected";} ?>><?php echo $i; ?></option>
					<?php }
					?>

					</select>

					<select class="form-control" style="width:100px;float:left" name="mm">
					<option value="">Month</option>
					<?php
					for($i=1;$i<=12;$i++)
					{
					?>
					<option <?php if($dobM==$i){echo "selected";} ?>><?php echo $i; ?></option>
					<?php }
					?>

					</select>


					<select class="form-control" style="width:100px;float:left" name="dd">
					<option value="">Date</option>
					<?php
					for($i=1;$i<=31;$i++)
					{
					?>
					<option <?php if($dobD==$i){echo "selected";} ?>><?php echo $i; ?></option>
					<?php }
					?>

					</select>

					</td>
				</tr>

				<tr>


<Td colspan="2" align="center">
<input type="submit" class="btn btn-default" value="Update My Profile" name="update"/>
<input type="reset" class="btn btn-default" value="Reset"/>

					</td>
				</tr>
			</table>
		</form>

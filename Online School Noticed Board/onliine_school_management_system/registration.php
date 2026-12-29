<?php
require_once('connection.php');

if (isset($_POST['save'])) {
    $n = trim($_POST['n'] ?? '');
    $e = trim($_POST['e'] ?? '');
    $p = $_POST['p'] ?? '';
    $mob = trim($_POST['mob'] ?? '');
    $gen = trim($_POST['gen'] ?? '');
    $hobArr = $_POST['hob'] ?? [];
    $yy = trim($_POST['yy'] ?? '');
    $mm = trim($_POST['mm'] ?? '');
    $dd = trim($_POST['dd'] ?? '');

    $existing = d1_fetch_one('SELECT id FROM user WHERE email = ?', [$e]);

    if ($existing !== null) {
        $err = "<font color='red'>This user already exists</font>";
    } else {
        $dob = $yy . '-' . $mm . '-' . $dd;
        $hob = is_array($hobArr) ? implode(',', $hobArr) : '';
        $imageName = isset($_FILES['img']['name']) ? basename($_FILES['img']['name']) : '';
        $pass = md5($p);

        d1_execute(
            'INSERT INTO user (name, email, pass, mobile, gender, hobbies, image, dob, regid) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$n, $e, $pass, $mob, $gen, $hob, $imageName, $dob, (string)time()]
        );

        if ($imageName !== '' && isset($_FILES['img']['tmp_name']) && is_uploaded_file($_FILES['img']['tmp_name'])) {
            $userDir = 'images/' . basename($e);
            if (!is_dir($userDir)) {
                mkdir($userDir, 0755, true);
            }
            move_uploaded_file($_FILES['img']['tmp_name'], $userDir . '/' . $imageName);
        }

        $err = "<font color='blue'>Registration successfull !!</font>";
    }
}
?>
<h2><b>REGISTRATION FORM</b></h2>
		<form method="post" enctype="multipart/form-data">
			<table class="table table-bordered">
	<Tr>
		<Td colspan="2"><?php echo @$err;?></Td>
	</Tr>

				<tr>
					<td>Your Name</td>
					<Td><input  type="text"  class="form-control" name="n" required/></td>
				</tr>
				<tr>
					<td>Your Email </td>
					<Td><input type="email"  class="form-control" name="e" required/></td>
				</tr>

				<tr>
					<td>Your Password </td>
					<Td><input type="password"  class="form-control" name="p" required/></td>
				</tr>

				<tr>
					<td>Your Mobile No. </td>
					<Td><input  class="form-control" type="number" name="mob" required/></td>
				</tr>

				<tr>
					<td>Select Your Gender</td>
					<Td>
				Male<input type="radio" name="gen" value="m" required/>
				Female<input type="radio" name="gen" value="f"/>
					</td>
				</tr>

				<tr>
					<td>Choose Your Hobbies</td>
					<Td>
					Reading<input value="reading" type="checkbox" name="hob[]"/>
					Singing<input value="singin" type="checkbox" name="hob[]"/>

					Playing<input value="playing" type="checkbox" name="hob[]"/>
					</td>
				</tr>


				<tr>
					<td>Upload  Your Image </td>
					<Td><input class="form-control" type="file" name="img" required/></td>
				</tr>

				<tr>
					<td>Date of Birth</td>
					<Td>
					<select name="yy" required>
					<option value="">Year</option>
					<?php
					for($i=1950;$i<=2016;$i++)
					{
					echo "<option>".$i."</option>";
					}
					?>

					</select>

					<select name="mm" required>
					<option value="">Month</option>
					<?php
					for($i=1;$i<=12;$i++)
					{
					echo "<option>".$i."</option>";
					}
					?>

					</select>


					<select name="dd" required>
					<option value="">Date</option>
					<?php
					for($i=1;$i<=31;$i++)
					{
					echo "<option>".$i."</option>";
					}
					?>

					</select>

					</td>
				</tr>

				<tr>


<Td colspan="2" align="center">
<input type="submit" class="btn btn-success" value="Save" name="save"/>
<input type="reset" class="btn btn-success" value="Reset"/>

					</td>
				</tr>
			</table>
		</form>
	</body>
</html>

<?php
$user = $_SESSION['user'];
if (isset($_POST['update'])) {
    $img = isset($_FILES['f']['name']) ? basename($_FILES['f']['name']) : '';
    if ($img !== '' && isset($_FILES['f']['tmp_name']) && is_uploaded_file($_FILES['f']['tmp_name'])) {
        d1_execute('UPDATE user SET image = ? WHERE email = ?', [$img, $user]);

        $userDir = '../images/' . basename($user);
        if (!is_dir($userDir)) {
            mkdir($userDir, 0755, true);
        }
        move_uploaded_file($_FILES['f']['tmp_name'], $userDir . '/' . $img);
        $err = "<font color='blue'>Profie Pic updated successfully !!</font>";
    } else {
        $err = "<font color='red'>Please choose an image file</font>";
    }
}
?>
<h2 align="center">Update Your Image</h2>

		<form method="post" enctype="multipart/form-data">
			<table class="table table-bordered">
	<Tr>
		<Td colspan="2"><?php echo @$err;?></Td>
	</Tr>
				
				<tr>
					<td>Choose Your pic</td>
					<Td><input class="form-control"  type="file" name="f"/></td>
				</tr>
				
				<tr>
					
					
<Td colspan="2" align="center">
<input type="submit" class="btn btn-default" value="Update My Profile Pic" name="update"/>
				
					</td>
				</tr>
			</table>
		</form>

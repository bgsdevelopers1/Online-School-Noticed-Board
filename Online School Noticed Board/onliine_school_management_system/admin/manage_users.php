<?php
$users = d1_query('SELECT * FROM user ORDER BY id ASC');
if (empty($users)) {
    echo "<h2 style='color:red'>No any user exists !!!</h2>";
} else {
?>
<script>
	function DeleteUser(id)
	{
		if(confirm("You want to delete this record ?"))
		{
		window.location.href="delete_user.php?id="+id;
		}
	}
</script>
<h2 style="color:#00FFCC">All Users</h2>

<table class="table table-bordered">
	<Tr class="success">
		<th>Sr.No</th>
		<th>User Name</th>
		<th>Email</th>
		<th>Mobile</th>
		<th>Gender</th>
		<th>Delete</th>
	</Tr>
		<?php
$i = 1;
foreach ($users as $row) {
    echo "<Tr>";
    echo "<td>" . $i . "</td>";
    echo "<td>" . e($row['name']) . "</td>";
    echo "<td>" . e($row['email']) . "</td>";
    echo "<td>" . e((string)$row['mobile']) . "</td>";
    echo "<td>" . e($row['gender']) . "</td>";
    ?>
<Td><a href="javascript:DeleteUser('<?php echo e((string)$row['id']); ?>')" style='color:Red'><span class='glyphicon glyphicon-trash'></span></a></td>
<?php
    echo "</Tr>";
    $i++;
}
		?>
		
</table>
<?php } ?>

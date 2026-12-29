<script>
	function DeleteNotice(id)
	{
		if(confirm("You want to delete this record ?"))
		{
		window.location.href="delete_notice.php?id="+id;
		}
	}
</script>
<?php
$notices = d1_query('SELECT * FROM notice ORDER BY notice_id ASC');
?>
<h2 style="color:#00FFCC">All Notice</h2>

<table class="table table-bordered">
	<tr>
		<th colspan="7"><a href="index.php?page=add_notice">Add New notice</a></th>
	</tr>
	<Tr class="success">
		<th>Sr.No</th>
		<th>Subject</th>
		<th>Details</th>
		<th>User</th>
		<th>Date</th>
		<th>Delete</th>
		<th>Update</th>
	</Tr>
		<?php
$i = 1;
foreach ($notices as $row) {
    echo "<Tr>";
    echo "<td>" . $i . "</td>";
    echo "<td>" . e($row['subject']) . "</td>";
    echo "<td>" . e($row['Description']) . "</td>";
    echo "<td>" . e($row['user']) . "</td>";
    echo "<td>" . e($row['Date']) . "</td>";
    ?>
<Td><a href="javascript:DeleteNotice('<?php echo e((string)$row['notice_id']); ?>')" style='color:Red'><span class='glyphicon glyphicon-trash'></span></a></td>
<?php
    echo "<Td><a href='index.php?page=update_notice&notice_id=" . e((string)$row['notice_id']) . "' style='color:green'><span class='glyphicon glyphicon-edit'></span></a></td>";
    echo "</Tr>";
    $i++;
}
		?>
		
</table>

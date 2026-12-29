<?php
$notices = d1_query('SELECT * FROM notice WHERE user = ? ORDER BY notice_id ASC', [$_SESSION['user']]);
if (empty($notices)) {
    echo "<h2 style='color:red'>No any notice for You !!!</h2>";
} else {
?>
<h2>All Notification</h2>

<table class="table table-bordered">
	<Tr class="success">
		<th>Sr.No</th>
		<th>Subject</th>
		<th>Details</th>
		<th>Date</th>
		</Tr>
		<?php
$i = 1;
foreach ($notices as $row) {
    echo "<Tr>";
    echo "<td>" . $i . "</td>";
    echo "<td>" . e($row['subject']) . "</td>";
    echo "<td>" . e($row['Description']) . "</td>";
    echo "<td>" . e($row['Date']) . "</td>";
    echo "</Tr>";
    $i++;
}
		?>

</table>
<?php } ?>

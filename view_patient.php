<?php
include("config.php");
$id = intval($_GET['id']);
$p = $conn->query("SELECT * FROM Patients WHERE patient_id=$id")->fetch_assoc();
if(!$p){ echo "<p>Patient not found.</p>"; exit; }
echo "<table>
<tr><th>ID</th><td>{$p['patient_id']}</td></tr>
<tr><th>Name</th><td>{$p['first_name']} {$p['last_name']}</td></tr>
<tr><th>Age</th><td>{$p['age']}</td></tr>
<tr><th>Gender</th><td>{$p['gender']}</td></tr>
<tr><th>Phone</th><td>{$p['phone']}</td></tr>
<tr><th>Address</th><td>{$p['address']}</td></tr>
<tr><th>Admission Date</th><td>{$p['admission_date']}</td></tr>
</table>";
?>

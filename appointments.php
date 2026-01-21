<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Appointments — Lifeline HMS</title>
<link rel="icon" type="image/png" href="favicon.png">

<style>
:root {
  --bg:#071018;
  --panel:#0d1720;
  --muted:#93a3ad;
  --accent:#06b6d4;
  --card:#0f1a23;
  font-family:Inter,system-ui;
}
body {
  margin:0;
  background:var(--bg);
  color:#e6eef3;
  font-family:inherit;
}
.container {
  padding:30px;
}
h1 {
  display:flex;
  justify-content:space-between;
  align-items:center;
}
.back-btn {
  background:none;
  border:1px solid var(--accent);
  color:var(--accent);
  padding:8px 14px;
  border-radius:8px;
  text-decoration:none;
  font-weight:600;
}
.back-btn:hover {background:var(--accent); color:#042028;}

.form-row {
  display:flex;
  flex-wrap:wrap;
  gap:10px;
  background:var(--panel);
  padding:15px;
  border-radius:12px;
  margin-bottom:20px;
}
input, select {
  background:var(--card);
  border:1px solid rgba(255,255,255,0.05);
  color:#fff;
  padding:10px;
  border-radius:8px;
  flex:1;
  min-width:140px;
}
button {
  background:var(--accent);
  border:none;
  padding:10px 16px;
  border-radius:8px;
  cursor:pointer;
  color:#042028;
  font-weight:600;
}
button:hover {opacity:0.9;}
.card {
  background:var(--panel);
  padding:15px;
  border-radius:12px;
}
table {
  width:100%;
  border-collapse:collapse;
  margin-top:15px;
}
th, td {
  padding:10px;
  text-align:left;
  border-bottom:1px dashed rgba(255,255,255,0.05);
}
th {
  color:var(--muted);
  font-size:13px;
  text-transform:uppercase;
}
.filter-row {
  display:flex;
  flex-wrap:wrap;
  gap:10px;
  margin-bottom:15px;
  background:var(--panel);
  padding:12px;
  border-radius:10px;
}
.filter-row input, .filter-row select {flex:1; min-width:140px;}
</style>
</head>
<body>
<div class="container">
  <h1>
    Appointment Management
    <a href="dashboard.html" class="back-btn">← Back to Dashboard</a>
  </h1>

<!-- ADD APPOINTMENT FORM -->
<form class="form-row" method="POST" action="">
  <select name="patient_id" required>
    <option value="">Select Patient</option>
    <?php
    $presult = $conn->query("SELECT patient_id, first_name, last_name FROM patients");
    while($p = $presult->fetch_assoc()) {
        echo "<option value='{$p['patient_id']}'>{$p['first_name']} {$p['last_name']}</option>";
    }
    ?>
  </select>

  <select name="doctor_id" required>
    <option value="">Select Doctor</option>
    <?php
    $dresult = $conn->query("SELECT doctor_id, name FROM doctors");
    while($d = $dresult->fetch_assoc()) {
        echo "<option value='{$d['doctor_id']}'>{$d['name']}</option>";
    }
    ?>
  </select>

  <input type="date" name="appointment_date" required>
  
  <select name="status" required>
    <option>Scheduled</option>
    <option>Completed</option>
    <option>Cancelled</option>
  </select>

  <button type="submit" name="add">Add Appointment</button>
</form>

<?php
// ADD APPOINTMENT
if (isset($_POST['add'])) {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $status = $_POST['status'];

    $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, status)
            VALUES ('$patient_id', '$doctor_id', '$appointment_date', '$status')";
    if ($conn->query($sql)) {
        echo "<script>window.location.href='appointments.php';</script>";
    } else {
        echo "<p style='color:red;'>Error: ".$conn->error."</p>";
    }
}

// DELETE APPOINTMENT
if (isset($_GET['del'])) {
    $appointment_id = $_GET['del'];
    $conn->query("DELETE FROM appointments WHERE appointment_id=$appointment_id");
    echo "<script>window.location.href='appointments.php';</script>";
}
?>

<!-- FILTERS -->
<div class="filter-row">
  <input type="text" id="searchInput" placeholder="🔍 Live search by patient, doctor, status, or date...">
  <select id="statusFilter">
    <option value="">All Status</option>
    <option>Scheduled</option>
    <option>Completed</option>
    <option>Cancelled</option>
  </select>
  <input type="date" id="fromDate">
  <input type="date" id="toDate">
  <button type="button" id="applyFilter">Apply Filter</button>
  <button type="button" id="resetFilter">Reset</button>
</div>

<!-- APPOINTMENT TABLE -->
<div class="card">
<h2>Appointment List</h2>
<table id="appointmentTable">
<thead>
<tr>
  <th>ID</th>
  <th>Patient</th>
  <th>Doctor</th>
  <th>Date</th>
  <th>Status</th>
  <th>Action</th>
</tr>
</thead>
<tbody>
<?php
$result = $conn->query("
  SELECT 
    a.appointment_id, 
    CONCAT(p.first_name, ' ', p.last_name) AS patient_name, 
    d.name AS doctor_name, 
    a.appointment_date, 
    a.status
  FROM appointments a
  LEFT JOIN patients p ON a.patient_id = p.patient_id
  LEFT JOIN doctors d ON a.doctor_id = d.doctor_id
  ORDER BY a.appointment_date DESC
");
while($row = $result->fetch_assoc()) {
  echo "<tr>
  <td>{$row['appointment_id']}</td>
  <td>{$row['patient_name']}</td>
  <td>{$row['doctor_name']}</td>
  <td>{$row['appointment_date']}</td>
  <td>{$row['status']}</td>
  <td><a href='?del={$row['appointment_id']}' style='color:#06b6d4;text-decoration:none;'>Delete</a></td>
  </tr>";
}
?>
</tbody>
</table>
</div>
</div>

<script>
// LIVE SEARCH + FILTERS
const searchInput = document.getElementById('searchInput');
const statusFilter = document.getElementById('statusFilter');
const fromDate = document.getElementById('fromDate');
const toDate = document.getElementById('toDate');
const applyFilter = document.getElementById('applyFilter');
const resetFilter = document.getElementById('resetFilter');
const table = document.getElementById('appointmentTable');
const rows = table.getElementsByTagName('tr');

function filterTable() {
  const search = searchInput.value.toLowerCase();
  const status = statusFilter.value;
  const from = fromDate.value ? new Date(fromDate.value) : null;
  const to = toDate.value ? new Date(toDate.value) : null;

  for (let i = 1; i < rows.length; i++) {
    const cells = rows[i].getElementsByTagName('td');
    if (cells.length === 0) continue;

    const patient = cells[1].innerText.toLowerCase();
    const doctor = cells[2].innerText.toLowerCase();
    const date = new Date(cells[3].innerText);
    const stat = cells[4].innerText;

    const matchSearch =
      patient.includes(search) ||
      doctor.includes(search) ||
      stat.toLowerCase().includes(search) ||
      cells[3].innerText.includes(search);

    const matchStatus = !status || stat === status;
    const matchDate =
      (!from || date >= from) && (!to || date <= to);

    rows[i].style.display = matchSearch && matchStatus && matchDate ? '' : 'none';
  }
}

searchInput.addEventListener('keyup', filterTable);
applyFilter.addEventListener('click', filterTable);
resetFilter.addEventListener('click', () => {
  searchInput.value = '';
  statusFilter.value = '';
  fromDate.value = '';
  toDate.value = '';
  filterTable();
});
</script>
</body>
</html>

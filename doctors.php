<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Doctors — Lifeline HMS</title>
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
.container {padding:30px;}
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
  padding:12px 10px;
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
    Doctor Management
    <a href="dashboard.html" class="back-btn">← Back to Dashboard</a>
  </h1>

<!-- ADD DOCTOR FORM -->
<form class="form-row" method="POST" action="">
  <input type="text" name="name" placeholder="Doctor Name" required>
  <input type="text" name="specialization" placeholder="Specialization" required>
  <input type="text" name="phone" placeholder="Contact No" required>
  <input type="email" name="email" placeholder="Email" required>
  
  <select name="department_id" required>
    <option value="">Select Department</option>
    <?php
    $dept_result = $conn->query("SELECT department_id, name FROM departments");
    while($dept = $dept_result->fetch_assoc()) {
        echo "<option value='{$dept['department_id']}'>{$dept['name']}</option>";
    }
    ?>
  </select>

  <button type="submit" name="add">Add Doctor</button>
</form>

<?php
// ADD DOCTOR
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $department_id = $_POST['department_id'];

    $sql = "INSERT INTO doctors (name, specialization, phone, email, department_id)
            VALUES ('$name', '$specialization', '$phone', '$email', '$department_id')";
    if ($conn->query($sql)) {
        echo "<script>window.location.href='doctors.php';</script>";
    } else {
        echo "<p style='color:red;'>Error: ".$conn->error."</p>";
    }
}

// DELETE DOCTOR
if (isset($_GET['del'])) {
    $doctor_id = $_GET['del'];
    $conn->query("DELETE FROM doctors WHERE doctor_id=$doctor_id");
    echo "<script>window.location.href='doctors.php';</script>";
}
?>

<!-- FILTER SECTION -->
<div class="filter-row">
  <input type="text" id="searchInput" placeholder="🔍 Live search by name, specialization, department...">
  <select id="deptFilter">
    <option value="">All Departments</option>
    <?php
    $dept_result2 = $conn->query("SELECT name FROM departments");
    while($dept2 = $dept_result2->fetch_assoc()) {
        echo "<option value='{$dept2['name']}'>{$dept2['name']}</option>";
    }
    ?>
  </select>
  <button type="button" id="applyFilter">Apply Filter</button>
  <button type="button" id="resetFilter">Reset</button>
</div>

<!-- DOCTOR TABLE -->
<div class="card">
<h2>Doctor List</h2>
<table id="doctorTable">
<thead>
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Specialization</th>
  <th>Phone</th>
  <th>Email</th>
  <th>Department</th>
  <th>Action</th>
</tr>
</thead>
<tbody>
<?php
$result = $conn->query("SELECT d.doctor_id, d.name, d.specialization, d.phone, d.email, dept.name AS department 
                        FROM doctors d 
                        LEFT JOIN departments dept ON d.department_id = dept.department_id
                        ORDER BY d.doctor_id");
while($row = $result->fetch_assoc()) {
  echo "<tr>
  <td>{$row['doctor_id']}</td>
  <td>{$row['name']}</td>
  <td>{$row['specialization']}</td>
  <td>{$row['phone']}</td>
  <td>{$row['email']}</td>
  <td>{$row['department']}</td>
  <td><a href='?del={$row['doctor_id']}' style='color:#06b6d4;text-decoration:none;'>Delete</a></td>
  </tr>";
}
?>
</tbody>
</table>
</div>
</div>

<script>
// LIVE SEARCH & FILTERS
const searchInput = document.getElementById('searchInput');
const deptFilter = document.getElementById('deptFilter');
const applyFilter = document.getElementById('applyFilter');
const resetFilter = document.getElementById('resetFilter');
const table = document.getElementById('doctorTable');
const rows = table.getElementsByTagName('tr');

function filterTable() {
  const search = searchInput.value.toLowerCase();
  const dept = deptFilter.value.toLowerCase();

  for (let i = 1; i < rows.length; i++) {
    const cells = rows[i].getElementsByTagName('td');
    if (cells.length === 0) continue;

    const name = cells[1].innerText.toLowerCase();
    const spec = cells[2].innerText.toLowerCase();
    const phone = cells[3].innerText.toLowerCase();
    const email = cells[4].innerText.toLowerCase();
    const department = cells[5].innerText.toLowerCase();

    const matchSearch =
      name.includes(search) || spec.includes(search) ||
      phone.includes(search) || email.includes(search) ||
      department.includes(search);

    const matchDept = !dept || department === dept;

    rows[i].style.display = matchSearch && matchDept ? '' : 'none';
  }
}

searchInput.addEventListener('keyup', filterTable);
applyFilter.addEventListener('click', filterTable);
resetFilter.addEventListener('click', () => {
  searchInput.value = '';
  deptFilter.value = '';
  filterTable();
});
</script>
</body>
</html>

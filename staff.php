<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff — Lifeline HMS</title>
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
.top-bar {
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:20px;
}
.search-bar {
  display:flex;
  gap:10px;
}
.search-bar input {
  background:var(--card);
  border:1px solid rgba(255,255,255,0.05);
  color:#fff;
  padding:10px;
  border-radius:8px;
  width:200px;
}
button, .btn {
  background:var(--accent);
  border:none;
  padding:10px 16px;
  border-radius:8px;
  cursor:pointer;
  color:#042028;
  font-weight:600;
  text-decoration:none;
}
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
.card {
  background:var(--panel);
  padding:15px;
  border-radius:12px;
}
table {
  width:100%;
  border-collapse:collapse;
  margin-top:10px;
}
th, td {
  padding:10px;
  border-bottom:1px dashed rgba(255,255,255,0.05);
  text-align:left;
}
th {
  color:var(--muted);
  font-size:13px;
  text-transform:uppercase;
}
</style>
</head>
<body>
<div class="container">
<div class="top-bar">
  <h1>Staff Management</h1>
  <a href="dashboard.html" class="btn">← Back to Dashboard</a>
</div>

<!-- ADD STAFF FORM -->
<form class="form-row" method="POST" action="">
  <input type="text" name="staff_name" placeholder="Staff Name" required>
  <input type="text" name="role" placeholder="Role (e.g. Nurse, Technician)" required>
  <input type="text" name="phone" placeholder="Phone Number" required>

  <select name="department_id" required>
    <option value="">Select Department</option>
    <?php
    $dept_result = $conn->query("SELECT department_id, name FROM departments");
    while($dept = $dept_result->fetch_assoc()) {
      echo "<option value='{$dept['department_id']}'>{$dept['name']}</option>";
    }
    ?>
  </select>

  <button type="submit" name="add">Add Staff</button>
</form>

<?php
// ADD STAFF
if (isset($_POST['add'])) {
    $staff_name = $_POST['staff_name'];
    $role = $_POST['role'];
    $phone = $_POST['phone'];
    $department_id = $_POST['department_id'];

    $sql = "INSERT INTO staff (staff_name, role, phone, department_id)
            VALUES ('$staff_name', '$role', '$phone', '$department_id')";

    if ($conn->query($sql)) {
        echo "<script>window.location.href='staff.php';</script>";
    } else {
        echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
    }
}

// DELETE STAFF
if (isset($_GET['del'])) {
    $staff_id = $_GET['del'];
    $conn->query("DELETE FROM staff WHERE staff_id=$staff_id");
    echo "<script>window.location.href='staff.php';</script>";
}
?>

<!-- SEARCH FILTER BAR -->
<div class="search-bar">
  <input type="text" id="searchInput" placeholder="Search by name or role...">
  <button type="button" onclick="filterTable()">Search</button>
  <button type="button" onclick="resetFilter()">Reset</button>
</div>

<!-- STAFF TABLE -->
<div class="card">
<h2>Staff List</h2>
<table id="staffTable">
<thead>
<tr>
  <th>Staff ID</th>
  <th>Name</th>
  <th>Role</th>
  <th>Phone</th>
  <th>Department ID</th>
  <th>Department Name</th>
  <th>Actions</th>
</tr>
</thead>
<tbody>
<?php
$result = $conn->query("
  SELECT s.*, d.name 
  FROM staff s
  LEFT JOIN departments d ON s.department_id = d.department_id
  ORDER BY s.staff_id ASC
");
while($row = $result->fetch_assoc()) {
  echo "<tr>
    <td>{$row['staff_id']}</td>
    <td>{$row['staff_name']}</td>
    <td>{$row['role']}</td>
    <td>{$row['phone']}</td>
    <td>{$row['department_id']}</td>
    <td>{$row['name']}</td>
    <td><a href='?del={$row['staff_id']}' style='color:#f55;text-decoration:none;'>Delete</a></td>
  </tr>";
}
?>
</tbody>
</table>
</div>
</div>

<script>
function filterTable() {
  let input = document.getElementById("searchInput").value.toLowerCase();
  let rows = document.querySelectorAll("#staffTable tbody tr");
  rows.forEach(row => {
    let name = row.cells[1].textContent.toLowerCase();
    let role = row.cells[2].textContent.toLowerCase();
    row.style.display = (name.includes(input) || role.includes(input)) ? "" : "none";
  });
}
function resetFilter() {
  document.getElementById("searchInput").value = "";
  filterTable();
}
</script>

</body>
</html>

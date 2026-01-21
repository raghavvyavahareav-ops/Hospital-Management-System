<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rooms — Lifeline HMS</title>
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
  position:relative;
}
h1 {
  margin-bottom:20px;
}
.top-bar {
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:20px;
}
.back-btn {
  background:var(--accent);
  border:none;
  color:#042028;
  padding:10px 16px;
  border-radius:8px;
  font-weight:600;
  cursor:pointer;
  text-decoration:none;
  transition:0.2s;
}
.back-btn:hover {
  opacity:0.9;
}
.form-row, .filter-row {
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
button.reset {
  background:#1c2a33;
  color:#06b6d4;
  border:1px solid rgba(255,255,255,0.05);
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
.status {
  font-weight:600;
  padding:4px 8px;
  border-radius:6px;
}
.status-true {
  color:#0f0;
}
.status-false {
  color:#f55;
}
</style>
</head>
<body>
<div class="container">

<div class="top-bar">
  <h1>Room Management</h1>
  <a href="dashboard.html" class="back-btn">← Back to Dashboard</a>
</div>

<!-- ADD ROOM FORM -->
<form class="form-row" method="POST" action="">
  <input type="text" name="room_type" placeholder="Room Type (e.g. ICU, General Ward)" required>
  <select name="availability">
    <option value="1">Available</option>
    <option value="0">Occupied / Not Available</option>
  </select>
  <button type="submit" name="add">Add Room</button>
</form>

<?php
// ADD ROOM
if (isset($_POST['add'])) {
    $room_type = $_POST['room_type'];
    $availability = $_POST['availability'];
    $sql = "INSERT INTO rooms (room_type, availability) VALUES ('$room_type', '$availability')";
    if ($conn->query($sql)) {
        echo "<script>window.location.href='rooms.php';</script>";
    } else {
        echo "<p style='color:red;'>Error: ".$conn->error."</p>";
    }
}

// TOGGLE AVAILABILITY
if (isset($_GET['toggle'])) {
    $room_id = $_GET['toggle'];
    $conn->query("UPDATE rooms SET availability = NOT availability WHERE room_id = $room_id");
    echo "<script>window.location.href='rooms.php';</script>";
}

// DELETE ROOM
if (isset($_GET['del'])) {
    $room_id = $_GET['del'];
    $conn->query("DELETE FROM rooms WHERE room_id=$room_id");
    echo "<script>window.location.href='rooms.php';</script>";
}
?>

<!-- FILTER + SEARCH BAR -->
<div class="filter-row">
  <input type="text" id="searchInput" placeholder="Search Room ID or Type">
  <select id="availabilityFilter">
    <option value="">Filter by Availability</option>
    <option value="Available">Available</option>
    <option value="Occupied">Occupied</option>
  </select>
  <button type="button" id="resetBtn" class="reset">Reset Filters</button>
</div>

<!-- ROOM TABLE -->
<div class="card">
<h2>Rooms List</h2>
<table id="roomsTable">
<thead>
<tr>
  <th>Room ID</th>
  <th>Room Type</th>
  <th>Availability</th>
  <th>Actions</th>
</tr>
</thead>
<tbody>
<?php
$result = $conn->query("SELECT * FROM rooms ORDER BY room_id ASC");
while($row = $result->fetch_assoc()) {
  $statusText = $row['availability'] ? "Available" : "Occupied";
  $statusClass = $row['availability'] ? "status-true" : "status-false";
  echo "<tr>
    <td>{$row['room_id']}</td>
    <td>{$row['room_type']}</td>
    <td><span class='status {$statusClass}'>$statusText</span></td>
    <td>
      <a href='?toggle={$row['room_id']}' style='color:#06b6d4;text-decoration:none;margin-right:10px;'>Toggle</a>
      <a href='?del={$row['room_id']}' style='color:#f55;text-decoration:none;'>Delete</a>
    </td>
  </tr>";
}
?>
</tbody>
</table>
</div>
</div>

<!-- JS: Live Search & Filter -->
<script>
const searchInput = document.getElementById('searchInput');
const availabilityFilter = document.getElementById('availabilityFilter');
const resetBtn = document.getElementById('resetBtn');
const rows = document.querySelectorAll('#roomsTable tbody tr');

function filterTable() {
  const searchText = searchInput.value.toLowerCase();
  const availability = availabilityFilter.value.toLowerCase();

  rows.forEach(row => {
    const roomID = row.cells[0].textContent.toLowerCase();
    const roomType = row.cells[1].textContent.toLowerCase();
    const status = row.cells[2].textContent.toLowerCase();
    const matchSearch = roomID.includes(searchText) || roomType.includes(searchText);
    const matchStatus = availability === '' || status.includes(availability);
    row.style.display = matchSearch && matchStatus ? '' : 'none';
  });
}

searchInput.addEventListener('input', filterTable);
availabilityFilter.addEventListener('change', filterTable);
resetBtn.addEventListener('click', () => {
  searchInput.value = '';
  availabilityFilter.value = '';
  filterTable();
});
</script>

</body>
</html>

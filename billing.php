<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Billing — Lifeline HMS</title>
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
  text-align:left;
  border-bottom:1px dashed rgba(255,255,255,0.05);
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
  <h1>Billing Management</h1>
  <a href="dashboard.html" class="back-btn">← Back to Dashboard</a>
</div>

<!-- ADD BILL FORM -->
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

  <input type="number" step="0.01" name="total_amount" placeholder="Total Amount" required>

  <select name="payment_status" required>
    <option>Pending</option>
    <option>Paid</option>
  </select>

  <input type="date" name="bill_date" required>

  <button type="submit" name="add">Add Bill</button>
</form>

<?php
// ADD BILL
if (isset($_POST['add'])) {
    $patient_id = $_POST['patient_id'];
    $total_amount = $_POST['total_amount'];
    $payment_status = $_POST['payment_status'];
    $bill_date = $_POST['bill_date'];

    $sql = "INSERT INTO billing (patient_id, total_amount, payment_status, bill_date)
            VALUES ('$patient_id', '$total_amount', '$payment_status', '$bill_date')";
    if ($conn->query($sql)) {
        echo "<script>window.location.href='billing.php';</script>";
    } else {
        echo "<p style='color:red;'>Error: ".$conn->error."</p>";
    }
}

// DELETE BILL
if (isset($_GET['del'])) {
    $bill_id = $_GET['del'];
    $conn->query("DELETE FROM billing WHERE bill_id=$bill_id");
    echo "<script>window.location.href='billing.php';</script>";
}
?>

<!-- FILTER + SEARCH BAR -->
<div class="filter-row">
  <input type="text" id="searchInput" placeholder="Search Bill ID or Patient Name">
  <select id="statusFilter">
    <option value="">Filter by Payment Status</option>
    <option value="Paid">Paid</option>
    <option value="Pending">Pending</option>
  </select>
  <button type="button" id="resetBtn" class="reset">Reset Filters</button>
</div>

<!-- BILL TABLE -->
<div class="card">
<h2>Billing Records</h2>
<table id="billingTable">
<thead>
<tr>
  <th>Bill ID</th>
  <th>Patient</th>
  <th>Total Amount</th>
  <th>Payment Status</th>
  <th>Bill Date</th>
  <th>Action</th>
</tr>
</thead>
<tbody>
<?php
$result = $conn->query("
  SELECT 
    b.bill_id, 
    CONCAT(p.first_name, ' ', p.last_name) AS patient_name, 
    b.total_amount, 
    b.payment_status, 
    b.bill_date
  FROM billing b
  LEFT JOIN patients p ON b.patient_id = p.patient_id
  ORDER BY b.bill_date DESC
");

while($row = $result->fetch_assoc()) {
  echo "<tr>
  <td>{$row['bill_id']}</td>
  <td>{$row['patient_name']}</td>
  <td>₹{$row['total_amount']}</td>
  <td>{$row['payment_status']}</td>
  <td>{$row['bill_date']}</td>
  <td><a href='?del={$row['bill_id']}' style='color:#06b6d4;text-decoration:none;'>Delete</a></td>
  </tr>";
}
?>
</tbody>
</table>
</div>
</div>

<!-- JS: Search & Filter -->
<script>
const searchInput = document.getElementById('searchInput');
const statusFilter = document.getElementById('statusFilter');
const resetBtn = document.getElementById('resetBtn');
const rows = document.querySelectorAll('#billingTable tbody tr');

function filterTable() {
  const searchText = searchInput.value.toLowerCase();
  const status = statusFilter.value.toLowerCase();

  rows.forEach(row => {
    const billID = row.cells[0].textContent.toLowerCase();
    const patient = row.cells[1].textContent.toLowerCase();
    const payStatus = row.cells[3].textContent.toLowerCase();
    const matchSearch = billID.includes(searchText) || patient.includes(searchText);
    const matchStatus = status === '' || payStatus === status;
    row.style.display = matchSearch && matchStatus ? '' : 'none';
  });
}

searchInput.addEventListener('input', filterTable);
statusFilter.addEventListener('change', filterTable);
resetBtn.addEventListener('click', () => {
  searchInput.value = '';
  statusFilter.value = '';
  filterTable();
});
</script>

</body>
</html>

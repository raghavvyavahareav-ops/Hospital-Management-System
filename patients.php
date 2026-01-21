<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patients — Lifeline HMS</title>
<link rel="icon" type="image/png" href="favicon.png">
<style>
:root {
  --bg:#071018; --panel:#0d1720; --muted:#93a3ad; --accent:#06b6d4; --card:#0f1a23;
  font-family:Inter, system-ui;
}
body {margin:0; background:var(--bg); color:#e6eef3;}
.container {padding:30px;}
.topbar {display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;}
.topbar h1 {margin:0;}
button, select, input {font-family:inherit;}
button {
  background:var(--accent); border:none; padding:10px 16px;
  border-radius:8px; cursor:pointer; color:#042028; font-weight:600;
}
button:hover {opacity:0.9;}
.form-row {
  display:flex; flex-wrap:wrap; gap:10px;
  background:var(--panel); padding:15px; border-radius:12px; margin-bottom:20px;
}
input, select {
  background:var(--card); border:1px solid rgba(255,255,255,0.05);
  color:#fff; padding:10px; border-radius:8px; flex:1; min-width:140px;
}
.card {
  background:var(--panel); padding:20px; border-radius:12px;
}
.filter-row {
  display:flex; gap:10px; margin-bottom:10px; flex-wrap:wrap;
}
table {width:100%; border-collapse:collapse; margin-top:15px;}
th, td {
  padding:12px 10px; text-align:left;
  border-bottom:1px dashed rgba(255,255,255,0.08);
}
th {color:var(--muted); font-size:13px; text-transform:uppercase; letter-spacing:0.5px;}
tr:hover {background:rgba(255,255,255,0.03);}
a.link {color:var(--accent); text-decoration:none;}
a.link:hover {text-decoration:underline;}

/* Modal Styles */
.modal {
  display:none; position:fixed; top:0; left:0; width:100%; height:100%;
  background:rgba(0,0,0,0.7); justify-content:center; align-items:center; z-index:100;
}
.modal-content {
  background:var(--panel); border-radius:12px; width:90%; max-width:1000px;
  padding:20px; max-height:90vh; overflow:auto;
}
.modal-header {display:flex; justify-content:space-between; align-items:center;}
.close {cursor:pointer; font-size:20px; color:#f55;}
.tabs {display:flex; border-bottom:1px solid rgba(255,255,255,0.1); margin-top:10px;}
.tab-btn {
  padding:10px 16px; cursor:pointer; border:none; background:none;
  color:var(--muted); font-weight:600;
}
.tab-btn.active {color:var(--accent); border-bottom:2px solid var(--accent);}
.tab-content {display:none; padding:15px 0;}
.tab-content.active {display:block;}
</style>
</head>
<body>
<div class="container">
  <div class="topbar">
    <h1>Patient Management</h1>
    <button onclick="window.location.href='dashboard.html'">← Back to Dashboard</button>
  </div>

  <!-- ADD PATIENT FORM -->
  <form class="form-row" method="POST">
    <input type="text" name="first_name" placeholder="First Name" required>
    <input type="text" name="last_name" placeholder="Last Name" required>
    <input type="number" name="age" placeholder="Age" required>
    <select name="gender" required>
      <option value="Male">Male</option>
      <option value="Female">Female</option>
    </select>
    <input type="text" name="phone" placeholder="Contact No" required>
    <input type="text" name="address" placeholder="Address" required>
    <input type="date" name="admission_date" required>
    <button type="submit" name="add">Add Patient</button>
  </form>

  <?php
  // ADD DATA
  if (isset($_POST['add'])) {
      $first_name = $_POST['first_name'];
      $last_name = $_POST['last_name'];
      $age = $_POST['age'];
      $gender = $_POST['gender'];
      $phone = $_POST['phone'];
      $address = $_POST['address'];
      $admission_date = $_POST['admission_date'];
      $conn->query("INSERT INTO Patients (first_name, last_name, age, gender, phone, address, admission_date)
                    VALUES ('$first_name','$last_name',$age,'$gender','$phone','$address','$admission_date')");
  }

  // DELETE DATA
  if (isset($_GET['del'])) {
      $pid = intval($_GET['del']);
      $conn->query("DELETE FROM Patients WHERE patient_id=$pid");
  }
  ?>

  <!-- PATIENT LIST -->
  <div class="card">
    <h2>Patient List</h2>
<!-- Filter Row -->
<div class="filter-row">
  <input type="text" id="searchInput" placeholder="Search by name or address..." style="flex:2;">
  <select id="sortSelect">
    <option value="">Sort By</option>
    <option value="nameAsc">Name (A–Z)</option>
    <option value="nameDesc">Name (Z–A)</option>
    <option value="ageAsc">Age (Low–High)</option>
    <option value="ageDesc">Age (High–Low)</option>
    <option value="dateAsc">Admission (Oldest)</option>
    <option value="dateDesc">Admission (Newest)</option>
  </select>
  <button type="button" onclick="applyFilter()">Apply</button>
  <button type="button" onclick="resetFilter()" style="background:#475569;">Reset</button>
</div>
    <table id="patientsTable">
      <thead>
        <tr>
          <th>ID</th><th>First</th><th>Last</th><th>Age</th><th>Gender</th>
          <th>Phone</th><th>Address</th><th>Admission Date</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $result = $conn->query("SELECT * FROM Patients ORDER BY patient_id");
      while ($r = $result->fetch_assoc()) {
        echo "<tr>
        <td>{$r['patient_id']}</td>
        <td>{$r['first_name']}</td>
        <td>{$r['last_name']}</td>
        <td>{$r['age']}</td>
        <td>{$r['gender']}</td>
        <td>{$r['phone']}</td>
        <td>{$r['address']}</td>
        <td>{$r['admission_date']}</td>
        <td>
          <a href='#' class='link' onclick='viewPatient({$r['patient_id']})'>View</a> | 
          <a href='?del={$r['patient_id']}' class='link' style='color:#f55;'>Delete</a>
        </td>
        </tr>";
      }
      ?>
      </tbody>
    </table>
  </div>
</div>

<!-- VIEW MODAL -->
<div id="viewModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h2>Patient Details</h2>
      <span class="close" onclick="closeModal()">&times;</span>
    </div>

    <!-- Tabs -->
    <div class="tabs">
      <button class="tab-btn active" data-tab="info">Info</button>
      <button class="tab-btn" data-tab="appointments">Appointments</button>
      <button class="tab-btn" data-tab="prescriptions">Prescriptions</button>
      <button class="tab-btn" data-tab="treatments">Treatments</button>
      <button class="tab-btn" data-tab="admissions">Admissions</button>
      <button class="tab-btn" data-tab="billing">Billing</button>
    </div>

    <!-- Tab contents -->
    <div id="info" class="tab-content active"></div>
    <div id="appointments" class="tab-content"></div>
    <div id="prescriptions" class="tab-content"></div>
    <div id="treatments" class="tab-content"></div>
    <div id="admissions" class="tab-content"></div>
    <div id="billing" class="tab-content"></div>
  </div>
</div>

<script>
// Modal Control
function viewPatient(id){
  fetch('view_patient.php?id='+id)
  .then(res=>res.text())
  .then(html=>{
    document.getElementById('info').innerHTML = html;
    document.getElementById('viewModal').style.display='flex';

    // Load sub-tabs
    loadTabData(id,'appointments');
    loadTabData(id,'prescriptions');
    loadTabData(id,'treatments');
    loadTabData(id,'admissions');
    loadTabData(id,'billing');
  });
}
function closeModal(){ document.getElementById('viewModal').style.display='none'; }

// Tab switching
document.querySelectorAll('.tab-btn').forEach(btn=>{
  btn.addEventListener('click',()=>{
    document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(c=>c.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById(btn.dataset.tab).classList.add('active');
  });
});

function loadTabData(id,tab){
  fetch('view_patient_tab.php?id='+id+'&tab='+tab)
  .then(res=>res.text())
  .then(html=>{document.getElementById(tab).innerHTML=html});
}
// ----- Filter / Sort Logic -----
const searchInput = document.getElementById('searchInput');
const sortSelect = document.getElementById('sortSelect');
const table = document.getElementById('patientsTable');
const rows = Array.from(table.querySelectorAll('tbody tr'));

// Live update as user types
searchInput.addEventListener('input', applyFilter);
sortSelect.addEventListener('change', applyFilter);

function applyFilter() {
  const search = searchInput.value.toLowerCase();
  const sort = sortSelect.value;
  const tbody = table.querySelector('tbody');

  // Filter rows by search term
  let filtered = rows.filter(row => row.innerText.toLowerCase().includes(search));

  // Sort logic
  filtered.sort((a, b) => {
    const get = (r, i) => r.children[i].innerText.toLowerCase();
    switch (sort) {
      case 'nameAsc': return get(a,1).localeCompare(get(b,1));
      case 'nameDesc': return get(b,1).localeCompare(get(a,1));
      case 'ageAsc': return parseInt(get(a,3)||0) - parseInt(get(b,3)||0);
      case 'ageDesc': return parseInt(get(b,3)||0) - parseInt(get(a,3)||0);
      case 'dateAsc': return new Date(get(a,7)||0) - new Date(get(b,7)||0);
      case 'dateDesc': return new Date(get(b,7)||0) - new Date(get(a,7)||0);
      default: return 0;
    }
  });

  // Refresh table
  tbody.innerHTML = '';
  filtered.forEach(r => tbody.appendChild(r));
}

// Reset filters
function resetFilter() {
  searchInput.value = '';
  sortSelect.value = '';
  const tbody = table.querySelector('tbody');
  tbody.innerHTML = '';
  rows.forEach(r => tbody.appendChild(r));
}

</script>
</body>
</html>

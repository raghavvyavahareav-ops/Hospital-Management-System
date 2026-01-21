<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Prescriptions — Lifeline HMS</title>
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
button {
  background:var(--accent);
  border:none;
  padding:10px 16px;
  border-radius:8px;
  cursor:pointer;
  color:#042028;
  font-weight:600;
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
  margin-top:15px;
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
.search-bar {
  display:flex;
  gap:10px;
  align-items:center;
  margin-bottom:20px;
}
.search-bar input {
  flex:1;
}
.back-btn {
  display:inline-block;
  background:transparent;
  color:var(--accent);
  border:1px solid var(--accent);
  padding:8px 14px;
  border-radius:8px;
  text-decoration:none;
  font-weight:600;
  margin-bottom:20px;
}
.back-btn:hover {
  background:var(--accent);
  color:#042028;
}

/* MODAL */
.modal {
  display:none;
  position:fixed;
  z-index:1000;
  left:0; top:0;
  width:100%; height:100%;
  background:rgba(0,0,0,0.7);
  justify-content:center;
  align-items:center;
}
.modal-content {
  background:var(--panel);
  padding:25px;
  border-radius:12px;
  width:420px;
  max-width:90%;
  box-shadow:0 0 20px rgba(0,0,0,0.4);
}
.modal-content h3 {
  margin-top:0;
  color:var(--accent);
}
.modal-content p {
  margin:8px 0;
  color:#d0dce3;
}
.close-btn {
  background:#f55;
  color:#fff;
  border:none;
  padding:6px 10px;
  border-radius:6px;
  float:right;
  cursor:pointer;
}
</style>
</head>
<body>
<div class="container">
  <a href="dashboard.html" class="back-btn">← Back to Dashboard</a>
  <h1>Prescription Management</h1>

  <!-- ADD PRESCRIPTION FORM -->
  <form class="form-row" method="POST" action="">
    <select name="patient_id" required>
      <option value="">Select Patient</option>
      <?php
      $patients = $conn->query("SELECT patient_id, first_name, last_name FROM patients ORDER BY first_name");
      while($p = $patients->fetch_assoc()) {
          echo "<option value='{$p['patient_id']}'>{$p['first_name']} {$p['last_name']} (ID: {$p['patient_id']})</option>";
      }
      ?>
    </select>

    <select name="doctor_id" required>
      <option value="">Select Doctor</option>
      <?php
      $doctors = $conn->query("SELECT doctor_id, name FROM doctors ORDER BY name");
      while($d = $doctors->fetch_assoc()) {
          echo "<option value='{$d['doctor_id']}'>{$d['name']} (ID: {$d['doctor_id']})</option>";
      }
      ?>
    </select>

    <select name="medicine_id" required>
      <option value="">Select Medicine</option>
      <?php
      $medicines = $conn->query("SELECT medicine_id, name FROM medicines ORDER BY name");
      while($m = $medicines->fetch_assoc()) {
          echo "<option value='{$m['medicine_id']}'>{$m['name']} (ID: {$m['medicine_id']})</option>";
      }
      ?>
    </select>

    <input type="number" name="room_id" placeholder="Room ID (optional)">
    <input type="number" name="appointment_id" placeholder="Appointment ID (optional)">
    <input type="text" name="dosage" placeholder="Dosage (e.g. 1 tablet twice a day)" required>
    <input type="date" name="start_date" required>
    <input type="date" name="end_date" required>
    <button type="submit" name="add">Add Prescription</button>
  </form>

  <?php
  // ADD PRESCRIPTION
  if (isset($_POST['add'])) {
      $patient_id = $_POST['patient_id'];
      $doctor_id = $_POST['doctor_id'];
      $medicine_id = $_POST['medicine_id'];
      $room_id = $_POST['room_id'] ?: "NULL";
      $appointment_id = $_POST['appointment_id'] ?: "NULL";
      $dosage = $_POST['dosage'];
      $start_date = $_POST['start_date'];
      $end_date = $_POST['end_date'];

      $sql = "INSERT INTO prescriptions (patient_id, doctor_id, medicine_id, room_id, appointment_id, dosage, start_date, end_date)
              VALUES ('$patient_id', '$doctor_id', '$medicine_id', $room_id, $appointment_id, '$dosage', '$start_date', '$end_date')";

      if ($conn->query($sql)) {
          echo "<script>window.location.href='prescription.php';</script>";
      } else {
          echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
      }
  }

  // DELETE PRESCRIPTION
  if (isset($_GET['del'])) {
      $prescription_id = $_GET['del'];
      $conn->query("DELETE FROM prescriptions WHERE prescription_id=$prescription_id");
      echo "<script>window.location.href='prescription.php';</script>";
  }
  ?>

  <!-- SEARCH/FILTER BAR -->
  <div class="search-bar">
    <input type="text" id="searchInput" placeholder="Search by patient, doctor, or medicine...">
    <button type="button" onclick="resetFilter()">Reset Filter</button>
  </div>

  <!-- PRESCRIPTIONS TABLE -->
  <div class="card">
    <h2>Prescription List</h2>
    <table id="prescriptionTable">
      <thead>
        <tr>
          <th>ID</th>
          <th>Patient</th>
          <th>Doctor</th>
          <th>Medicine</th>
          <th>Dosage</th>
          <th>Start</th>
          <th>End</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $result = $conn->query("
        SELECT p.*, 
               CONCAT(pt.first_name, ' ', pt.last_name) AS patient_name,
               d.name AS doctor_name,
               m.name AS medicine_name
        FROM prescriptions p
        LEFT JOIN patients pt ON p.patient_id = pt.patient_id
        LEFT JOIN doctors d ON p.doctor_id = d.doctor_id
        LEFT JOIN medicines m ON p.medicine_id = m.medicine_id
        ORDER BY p.prescription_id ASC
      ");

      while($row = $result->fetch_assoc()) {
        $json = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
        echo "<tr>
          <td>{$row['prescription_id']}</td>
          <td>{$row['patient_name']}</td>
          <td>{$row['doctor_name']}</td>
          <td>{$row['medicine_name']}</td>
          <td>{$row['dosage']}</td>
          <td>{$row['start_date']}</td>
          <td>{$row['end_date']}</td>
          <td>
            <a href='javascript:void(0);' onclick='viewDetails($json)' style='color:#06b6d4;margin-right:10px;'>View</a>
            <a href='?del={$row['prescription_id']}' style='color:#f55;text-decoration:none;'>Delete</a>
          </td>
        </tr>";
      }
      ?>
      </tbody>
    </table>
  </div>
</div>

<!-- MODAL -->
<div class="modal" id="detailsModal">
  <div class="modal-content">
    <button class="close-btn" onclick="closeModal()">×</button>
    <h3>Prescription Details</h3>
    <p><strong>Patient:</strong> <span id="mPatient"></span></p>
    <p><strong>Doctor:</strong> <span id="mDoctor"></span></p>
    <p><strong>Doctor ID:</strong> <span id="mDoctorID"></span></p>
    <p><strong>Medicine:</strong> <span id="mMedicine"></span></p>
    <p><strong>Room ID:</strong> <span id="mRoomID"></span></p>
    <p><strong>Appointment ID:</strong> <span id="mAppID"></span></p>
    <p><strong>Dosage:</strong> <span id="mDosage"></span></p>
    <p><strong>Start Date:</strong> <span id="mStart"></span></p>
    <p><strong>End Date:</strong> <span id="mEnd"></span></p>
  </div>
</div>

<script>
const searchInput = document.getElementById("searchInput");
searchInput.addEventListener("keyup", () => {
  const filter = searchInput.value.toLowerCase();
  document.querySelectorAll("#prescriptionTable tbody tr").forEach(row => {
    const text = row.textContent.toLowerCase();
    row.style.display = text.includes(filter) ? "" : "none";
  });
});
function resetFilter() {
  searchInput.value = "";
  document.querySelectorAll("#prescriptionTable tbody tr").forEach(r => r.style.display = "");
}

// MODAL JS
function viewDetails(data) {
  document.getElementById("mPatient").innerText = data.patient_name || "—";
  document.getElementById("mDoctor").innerText = data.doctor_name || "—";
  document.getElementById("mDoctorID").innerText = data.doctor_id || "—";
  document.getElementById("mMedicine").innerText = data.medicine_name || "—";
  document.getElementById("mRoomID").innerText = data.room_id || "—";
  document.getElementById("mAppID").innerText = data.appointment_id || "—";
  document.getElementById("mDosage").innerText = data.dosage;
  document.getElementById("mStart").innerText = data.start_date;
  document.getElementById("mEnd").innerText = data.end_date;
  document.getElementById("detailsModal").style.display = "flex";
}
function closeModal() {
  document.getElementById("detailsModal").style.display = "none";
}
window.onclick = e => {
  if (e.target == document.getElementById("detailsModal")) closeModal();
};
</script>

</body>
</html>

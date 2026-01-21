<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patient Portal — Lifeline HMS</title>
  <link rel="icon" type="image/png" href="favicon.png">

<style>
:root {
  --bg:#071018;--panel:#0d1720;--card:#0f1a23;
  --accent:#06b6d4;--muted:#93a3ad;--text:#e6eef3;
  font-family:Inter,system-ui;
}
body {margin:0;background:var(--bg);color:var(--text);}
.container {max-width:900px;margin:40px auto;padding:25px;}
h1,h2{text-align:center;color:var(--accent);}
.card {
  background:var(--panel);padding:20px;margin-top:20px;border-radius:12px;
  box-shadow:0 0 10px rgba(0,0,0,0.3);
}
input,button {
  padding:10px;border-radius:8px;border:none;font-size:15px;
}
input {
  background:var(--card);color:#fff;border:1px solid rgba(255,255,255,0.1);
}
button {
  background:var(--accent);color:#042028;font-weight:600;cursor:pointer;
  transition:0.2s;
}
button:hover {opacity:0.9;}
table {width:100%;border-collapse:collapse;margin-top:10px;}
th,td {padding:10px;border-bottom:1px dashed rgba(255,255,255,0.05);}
th {color:var(--muted);text-transform:uppercase;font-size:13px;}
.success {text-align:center;color:var(--accent);margin-bottom:10px;}
.error {text-align:center;color:#ff5555;margin-bottom:10px;}
.logout{float:right;color:var(--muted);text-decoration:none;}
.logout:hover{color:var(--accent);}
</style>
</head>
<body>
<div class="container">

<?php
session_start();

// LOGIN SECTION
if (!isset($_SESSION['patient_id'])) {
    if (isset($_POST['login'])) {
        $patient_id = $_POST['patient_id'];
        $check = $conn->query("SELECT * FROM patients WHERE patient_id='$patient_id'");
        if ($check->num_rows > 0) {
            $_SESSION['patient_id'] = $patient_id;
            header("Location: patient_portal.php");
            exit();
        } else {
            echo "<div class='error'>❌ Invalid Patient ID</div>";
        }
    }
    ?>
    <h1>Patient Login</h1>
    <form method="POST" style="display:flex;justify-content:center;gap:10px;margin-top:30px;">
        <input type="number" name="patient_id" placeholder="Enter your Patient ID" required>
        <button type="submit" name="login">Login</button>
    </form>
    <?php
    exit();
}

// LOGOUT OPTION
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: patient_portal.php");
    exit();
}

$pid = $_SESSION['patient_id'];
$patient = $conn->query("SELECT * FROM patients WHERE patient_id='$pid'")->fetch_assoc();
?>

<h1>Welcome, <?php echo $patient['first_name'].' '.$patient['last_name']; ?> 👋</h1>
<a href="?logout=true" class="logout">Logout</a>

<!-- APPOINTMENTS -->
<div class="card">
<h2>Your Appointments</h2>
<table>
<thead><tr><th>Date</th><th>Doctor</th><th>Status</th></tr></thead>
<tbody>
<?php
$apps = $conn->query("SELECT a.appointment_date, a.status, d.name AS doctor_name
                      FROM appointments a
                      JOIN doctors d ON a.doctor_id = d.doctor_id
                      WHERE a.patient_id='$pid' ORDER BY a.appointment_date DESC");
if ($apps->num_rows > 0) {
    while($row = $apps->fetch_assoc()) {
        echo "<tr>
        <td>{$row['appointment_date']}</td>
        <td>{$row['doctor_name']}</td>
        <td>{$row['status']}</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='3'>No appointments found.</td></tr>";
}
?>
</tbody>
</table>
</div>

<!-- PRESCRIPTIONS -->
<div class="card">
<h2>Your Prescriptions</h2>
<table>
<thead><tr><th>Doctor</th><th>Medicine</th><th>Dosage</th><th>Start</th><th>End</th></tr></thead>
<tbody>
<?php
$pres = $conn->query("SELECT p.dosage, p.start_date, p.end_date,
                             d.name AS doctor_name, m.name AS med_name
                      FROM prescriptions p
                      JOIN doctors d ON p.doctor_id = d.doctor_id
                      JOIN medicines m ON p.medicine_id = m.medicine_id
                      WHERE p.patient_id='$pid'");
if ($pres->num_rows > 0) {
    while($row = $pres->fetch_assoc()) {
        echo "<tr>
        <td>{$row['doctor_name']}</td>
        <td>{$row['med_name']}</td>
        <td>{$row['dosage']}</td>
        <td>{$row['start_date']}</td>
        <td>{$row['end_date']}</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No prescriptions found.</td></tr>";
}
?>
</tbody>
</table>
</div>

<!-- BILLING -->
<div class="card">
<h2>Your Bills</h2>
<table>
<thead><tr><th>Bill Date</th><th>Total</th><th>Status</th></tr></thead>
<tbody>
<?php
$bills = $conn->query("SELECT bill_date, total_amount, payment_status
                       FROM billing WHERE patient_id='$pid' ORDER BY bill_date DESC");
if ($bills->num_rows > 0) {
    while($row = $bills->fetch_assoc()) {
        echo "<tr>
        <td>{$row['bill_date']}</td>
        <td>₹{$row['total_amount']}</td>
        <td>{$row['payment_status']}</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='3'>No billing records found.</td></tr>";
}
?>
</tbody>
</table>
</div>

</div>
</body>
</html>

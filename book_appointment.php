<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Appointment — Lifeline HMS</title>
  <link rel="icon" type="image/png" href="favicon.png">

<style>
:root{
  --bg:#071018;--panel:#0d1720;--accent:#06b6d4;--card:#0f1a23;
  --text:#e6eef3;--muted:#93a3ad;
}
body{margin:0;background:var(--bg);color:var(--text);font-family:Inter,system-ui;}
.container{max-width:700px;margin:60px auto;padding:30px;background:var(--panel);border-radius:16px;}
h1{text-align:center;margin-bottom:30px;color:var(--accent);}
form{display:flex;flex-direction:column;gap:15px;}
input,select,button{
  padding:12px;border-radius:8px;border:none;
  font-size:15px;
}
input,select{background:var(--card);color:#fff;border:1px solid rgba(255,255,255,0.05);}
button{
  background:var(--accent);color:#042028;font-weight:600;cursor:pointer;
  transition:0.2s;
}
button:hover{opacity:0.9;}
.success{
  background:rgba(6,182,212,0.15);padding:10px;border-radius:8px;text-align:center;
  color:var(--accent);margin-bottom:15px;
}
</style>
</head>
<body>

<div class="container">
  <h1>Book an Appointment</h1>

  <?php
  if (isset($_POST['book'])) {
      $patient_id = $_POST['patient_id'];
      $doctor_id = $_POST['doctor_id'];
      $appointment_date = $_POST['appointment_date'];
      $status = 'Scheduled';

      $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, status)
              VALUES ('$patient_id', '$doctor_id', '$appointment_date', '$status')";
      
      if ($conn->query($sql)) {
          echo "<div class='success'>✅ Appointment booked successfully!</div>";
      } else {
          echo "<div class='success' style='color:#ff5555;'>❌ Error: " . $conn->error . "</div>";
      }
  }
  ?>

  <form method="POST" action="">
    <input type="number" name="patient_id" placeholder="Enter your Patient ID" required>
    
    <select name="doctor_id" required>
      <option value="">Select Doctor</option>
      <?php
        $doctors = $conn->query("SELECT doctor_id, name, specialization FROM doctors");
        while ($doc = $doctors->fetch_assoc()) {
          echo "<option value='{$doc['doctor_id']}'>{$doc['name']} ({$doc['specialization']})</option>";
        }
      ?>
    </select>
    
    <input type="date" name="appointment_date" required>
    
    <button type="submit" name="book">Book Appointment</button>
  </form>
</div>

</body>
</html>

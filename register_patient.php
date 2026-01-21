<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patient Registration — Lifeline HMS</title>
  <link rel="icon" type="image/png" href="favicon.png">

<style>
:root {
  --bg:#071018;--panel:#0d1720;--card:#0f1a23;
  --accent:#06b6d4;--muted:#93a3ad;--text:#e6eef3;
  font-family:Inter,system-ui;
}
body {margin:0;background:var(--bg);color:var(--text);}
.container {max-width:600px;margin:60px auto;padding:30px;}
h1{text-align:center;color:var(--accent);}
form {background:var(--panel);padding:25px;border-radius:12px;box-shadow:0 0 10px rgba(0,0,0,0.3);}
input,select,button {
  width:100%;padding:10px;margin:8px 0;border-radius:8px;border:none;
  font-size:15px;box-sizing:border-box;
}
input,select {
  background:var(--card);color:#fff;border:1px solid rgba(255,255,255,0.1);
}
button {
  background:var(--accent);color:#042028;font-weight:600;cursor:pointer;transition:0.2s;
}
button:hover {opacity:0.9;}
.success {color:#06b6d4;text-align:center;margin-top:10px;}
.error {color:#ff5555;text-align:center;margin-top:10px;}
.link{text-align:center;margin-top:20px;}
a{color:var(--accent);text-decoration:none;}
a:hover{text-decoration:underline;}
</style>
</head>
<body>
<div class="container">
<h1>🩺 Patient Registration</h1>

<?php
if (isset($_POST['register'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $admission_date = date('Y-m-d'); // auto sets to today

    $sql = "INSERT INTO patients (first_name, last_name, age, gender, phone, address, admission_date)
            VALUES ('$first_name', '$last_name', '$age', '$gender', '$phone', '$address', '$admission_date')";

    if ($conn->query($sql)) {
        $new_id = $conn->insert_id;
        echo "<div class='success'>✅ Registration successful! Your Patient ID is <b>$new_id</b>.<br>Use this ID to log in to the <a href='patient_portal.php'>Patient Portal</a>.</div>";
    } else {
        echo "<div class='error'>❌ Error: " . $conn->error . "</div>";
    }
}
?>

<form method="POST">
  <input type="text" name="first_name" placeholder="First Name" required>
  <input type="text" name="last_name" placeholder="Last Name" required>
  <input type="number" name="age" placeholder="Age" required>
  <select name="gender" required>
    <option value="">Select Gender</option>
    <option>Male</option>
    <option>Female</option>
    <option>Other</option>
  </select>
  <input type="text" name="phone" placeholder="Phone Number" required>
  <input type="text" name="address" placeholder="Address">
  <button type="submit" name="register">Register</button>
</form>

<div class="link">
  Already registered? <a href="patient_portal.php">Login here</a>
</div>
</div>
</body>
</html>

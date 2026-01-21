<?php
include("config.php");
$id = intval($_GET['id']);
$tab = $_GET['tab'];

switch($tab){
  case 'appointments':
    $sql = "SELECT A.appointment_id, D.name AS doctor, A.appointment_date, A.status
            FROM Appointments A JOIN Doctors D ON A.doctor_id=D.doctor_id
            WHERE A.patient_id=$id";
    $title="Appointments"; break;

  case 'prescriptions':
    $sql = "SELECT PR.prescription_id, D.name AS doctor, M.name AS medicine, PR.dosage, PR.start_date, PR.end_date
            FROM Prescriptions PR
            JOIN Doctors D ON PR.doctor_id=D.doctor_id
            JOIN Medicines M ON PR.medicine_id=M.medicine_id
            WHERE PR.patient_id=$id";
    $title="Prescriptions"; break;

  case 'treatments':
    $sql = "SELECT T.treatment_id, D.name AS doctor, T.description, T.treatment_date
            FROM Treatments T
            JOIN Doctors D ON T.doctor_id=D.doctor_id
            WHERE T.patient_id=$id";
    $title="Treatments"; break;

  case 'admissions':
    $sql = "SELECT A.admission_id, R.room_type, A.admission_date, A.discharge_date
            FROM Admissions A JOIN Rooms R ON A.room_id=R.room_id
            WHERE A.patient_id=$id";
    $title="Admissions"; break;

  case 'billing':
    $sql = "SELECT B.bill_id, B.total_amount, B.payment_status, B.bill_date
            FROM Billing B WHERE B.patient_id=$id";
    $title="Billing"; break;

  default: echo "<p>Invalid tab</p>"; exit;
}

$res = $conn->query($sql);
if(!$res || $res->num_rows==0){ echo "<p>No $title found.</p>"; exit; }

echo "<h3>$title</h3><table border='1' cellpadding='6' cellspacing='0'>";
$firstRow = $res->fetch_assoc();
echo "<tr>";
foreach(array_keys($firstRow) as $k){ echo "<th>".ucwords(str_replace('_',' ',$k))."</th>"; }
echo "</tr><tr>";
foreach($firstRow as $v){ echo "<td>$v</td>"; }
echo "</tr>";
while($r=$res->fetch_assoc()){
  echo "<tr>";
  foreach($r as $v){ echo "<td>$v</td>"; }
  echo "</tr>";
}
echo "</table>";
?>


<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../config/db.php");

$totalAppointments =
$conn->query("SELECT * FROM appointments")->num_rows;

$result =
$conn->query("SELECT * FROM appointments ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>

<head>
<title>Admin Dashboard</title>

<link rel="stylesheet"
href="../css/admin.css">
</head>

<body>

<div class="navbar">
    <h2>Carolly Luke & Company Advocates</h2>

    <a href="logout.php"
       class="logout-btn">
       Logout
    </a>
</div>

<div class="container">

<div class="dashboard-cards">

<div class="card">
    <h3>Total Appointments</h3>
    <p><?php echo $totalAppointments; ?></p>
</div>

</div>

<div class="table-container">

<h2>Booked Appointments</h2>

<br>
<input
type="text"
id="searchInput"
placeholder="Search client..."
onkeyup="searchTable()">

<br><br>

<table>

<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Service</th>
<th>Date</th>
<th>Time</th>
</tr>

<?php while($row=$result->fetch_assoc()) { ?>

<tr>
<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['service']; ?></td>
<td><?php echo $row['appointment_date']; ?></td>
<td><?php echo $row['appointment_time']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>
<script>
function searchTable(){

let input =
document.getElementById("searchInput");

let filter =
input.value.toUpperCase();

let table =
document.querySelector("table");

let tr =
table.getElementsByTagName("tr");

for(let i=1;i<tr.length;i++){

let td =
tr[i].getElementsByTagName("td")[0];

if(td){

let txt =
td.textContent;

tr[i].style.display =
txt.toUpperCase().includes(filter)
? ""
: "none";

}
}
}
</script>

</body>

</html>
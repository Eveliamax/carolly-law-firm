<?php
include("config/db.php");

if(isset($_POST['submit'])){

$name=$_POST['fullname'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$service=$_POST['service'];
$date=$_POST['date'];
$time=$_POST['time'];
$notes=$_POST['notes'];

$sql="INSERT INTO appointments(
fullname,
email,
phone,
service,
appointment_date,
appointment_time,
notes
)

VALUES(
'$name',
'$email',
'$phone',
'$service',
'$date',
'$time',
'$notes'
)";

$conn->query($sql);

echo "Appointment booked successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/appointment.css">
<title>Book Appointment</title>
</head>

<body>

<header>
    <h1>Book a Legal Consultation</h1>
</header>

<div class="appointment-container">

    <h2>Appointment Form</h2>

    <form method="POST">

        <input type="text" name="fullname" placeholder="Full Name" required>

        <input type="email" name="email" placeholder="Email Address" required>

        <input type="text" name="phone" placeholder="Phone Number" required>

        <select name="service" required>
            <option value="">Select Service</option>
            <option>Family Law</option>
            <option>Corporate Law</option>
            <option>Property Law</option>
            <option>Litigation</option>
        </select>

        <input type="date" name="date" required>

        <input type="time" name="time" required>

        <textarea name="notes" placeholder="Additional details (optional)"></textarea>

        <button type="submit" name="submit">Book Appointment</button>

    </form>

    <p class="note">
        
    </p>

</div>

</body>
</html>
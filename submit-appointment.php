<?php
include "config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$owner_name = $_POST['owner_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];

$pet_name = $_POST['pet_name'];
$pet_category = $_POST['pet_category'];
$breed = $_POST['breed'];
$pet_size = $_POST['pet_size'];

$pet_count = $_POST['pet_count'];
$multi_pet_note = $_POST['multi_pet_note'];

$main_service = $_POST['main_service'];

$addons = "";
if(isset($_POST['addons'])){
$addons = implode(", ", $_POST['addons']);
}

$appointment_date = $_POST['appointment_date'];
$appointment_time = $_POST['appointment_time'];

$notes = $_POST['notes'];

$sql = "INSERT INTO appointments
(owner_name,email,phone,pet_name,pet_category,breed,pet_size,pet_count,multi_pet_note,main_service,addons,appointment_date,appointment_time,notes,status)

VALUES
('$owner_name','$email','$phone','$pet_name','$pet_category','$breed','$pet_size','$pet_count','$multi_pet_note','$main_service','$addons','$appointment_date','$appointment_time','$notes','Pending')";

if(mysqli_query($conn,$sql)){

echo "<script>
alert('Appointment booked successfully!');
window.location.href='book-appointment.php';
</script>";

}else{

echo "Error: " . mysqli_error($conn);

}

}
?>
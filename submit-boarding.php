<?php
// submit_boarding.php
include "includes/db.php"; // make sure this has $conn = mysqli_connect(...)

if($_SERVER["REQUEST_METHOD"] !== "POST"){
  header("Location: boarding.php");
  exit;
}

function clean($v){
  return trim(htmlspecialchars($v ?? ""));
}

$owner_name = clean($_POST["owner_name"]);
$phone = clean($_POST["phone"]);
$email = clean($_POST["email"]);
$city = clean($_POST["city"]);

$pet_name = clean($_POST["pet_name"]);
$pet_type = clean($_POST["pet_type"]);
$breed = clean($_POST["breed"]);
$age = clean($_POST["age"]);
$gender = clean($_POST["gender"]);
$notes = clean($_POST["notes"]);

$boarding_type = clean($_POST["boarding_type"]);
$emergency_contact = clean($_POST["emergency_contact"]);
$checkin_date = clean($_POST["checkin_date"]);
$checkout_date = clean($_POST["checkout_date"]);
$vaccinated = isset($_POST["vaccinated_confirm"]) ? "Yes" : "No";

$status = "Pending"; // Admin will Accept/Reject later

$sql = "INSERT INTO boarding_requests
(owner_name, phone, email, city, pet_name, pet_type, breed, age, gender, notes,
boarding_type, emergency_contact, checkin_date, checkout_date, vaccinated_confirm, status, created_at)
VALUES
(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW())";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param(
  $stmt,
  "ssssssssssssssss",
  $owner_name, $phone, $email, $city,
  $pet_name, $pet_type, $breed, $age, $gender, $notes,
  $boarding_type, $emergency_contact, $checkin_date, $checkout_date, $vaccinated, $status
);

if(mysqli_stmt_execute($stmt)){
  header("Location: boarding.php?success=1");
  exit;
} else {
  header("Location: boarding.php?success=0");
  exit;
}
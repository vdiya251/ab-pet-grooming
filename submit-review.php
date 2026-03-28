<?php
include "includes/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.php");
    exit;
}

$customer_name = trim($_POST['customer_name'] ?? '');
$pet_name = trim($_POST['pet_name'] ?? '');
$service_type = trim($_POST['service_type'] ?? '');
$rating = trim($_POST['rating'] ?? '');
$review_text = trim($_POST['review_text'] ?? '');

if ($customer_name === '' || $service_type === '' || $rating === '' || $review_text === '') {
    header("Location: contact.php?review=error");
    exit;
}

$status = "Pending";

$stmt = $conn->prepare("INSERT INTO reviews (customer_name, pet_name, service_type, rating, review_text, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
$stmt->bind_param("ssssss", $customer_name, $pet_name, $service_type, $rating, $review_text, $status);

if ($stmt->execute()) {
    header("Location: contact.php?review=success");
} else {
    header("Location: contact.php?review=error");
}
exit;
?>
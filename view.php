<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM contacts WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
?>

<h2>Message Details</h2>

<p><b>Name:</b> <?php echo $data['name']; ?></p>
<p><b>Email:</b> <?php echo $data['email']; ?></p>
<p><b>Phone:</b> <?php echo $data['phone']; ?></p>
<p><b>Company:</b> <?php echo $data['company']; ?></p>
<p><b>Country:</b> <?php echo $data['country']; ?></p>
<p><b>Job Title:</b> <?php echo $data['job_title']; ?></p>
<p><b>Details:</b> <?php echo $data['job_details']; ?></p>

<a href="dashboard.php">Back</a>
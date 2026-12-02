<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE contacts SET name=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $email, $id);
    $stmt->execute();

    header("Location: dashboard.php");
}

$stmt = $conn->prepare("SELECT * FROM contacts WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
?>

<h2>Edit Contact</h2>

<form method="POST">
    <input type="text" name="name" value="<?php echo $data['name']; ?>">
    <input type="email" name="email" value="<?php echo $data['email']; ?>">
    <button type="submit">Update</button>
</form>

<a href="dashboard.php">Back</a>
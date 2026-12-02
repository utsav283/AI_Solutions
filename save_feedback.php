<?php

$conn = new mysqli("localhost", "root", "", "ai_solutions");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$company = $_POST['company'];
$rating = $_POST['rating'];
$feedback = $_POST['feedback'];

$sql = "INSERT INTO feedbacks (name, company, rating, feedback)
VALUES ('$name', '$company', '$rating', '$feedback')";

if ($conn->query($sql) === TRUE) {

    echo "
    <script>
        alert('Feedback submitted successfully!');
        window.location.href='feedback.php';
    </script>
    ";

} else {
    echo "Error: " . $conn->error;
}

$conn->close();

?>
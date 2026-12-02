<?php
require 'db.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $company = $_POST['company'];
    $country = $_POST['country'];
    $job     = $_POST['job'];
    $details = $_POST['details'];

    if ($name && $email && $details) {

        $stmt = $conn->prepare("
            INSERT INTO contacts 
            (name, email, phone, company, country, job_title, job_details)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param("sssssss",
            $name, $email, $phone, $company, $country, $job, $details
        );

        if ($stmt->execute()) {
            $success = "Message saved successfully!";
        } else {
            $error = "Error saving data.";
        }

        $stmt->close();

    } else {
        $error = "Please fill required fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI-Solutions | Contact</title>
<link rel="stylesheet" href="contact.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">AI-Solutions</div>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="solutions.php">Solutions</a></li>
        <li><a href="casestudies.php">Case Studies</a></li>
        <li><a href="feedback.php">Feedback</a></li>
        <li><a href="gallery.php">Gallery & Events</a></li>
    </ul>
    <a href="contact.php" class="nav-btn active">Contact Us</a>
</nav>

<!-- HERO -->
<section class="contact-hero">
    <h1>Contact Us</h1>
    <p>Have a question or want to work with us? Send us a message.</p>
</section>

<!-- FORM -->
<section class="section">
<div class="contact-form">

    <form method="POST">

        <div class="form-grid">

            <div class="form-group">
                <label>Name *</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone">
            </div>

            <div class="form-group">
                <label>Company</label>
                <input type="text" name="company">
            </div>

            <div class="form-group">
                <label>Country</label>
                <input type="text" name="country">
            </div>

            <div class="form-group">
                <label>Job Title</label>
                <input type="text" name="job">
            </div>

            <div class="form-group full">
                <label>Job Details *</label>
                <textarea name="details" rows="5" required></textarea>
            </div>

        </div>

        <button type="submit" class="submit-btn">Send Message</button>

    </form>
</div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-logo">AI-Solutions</div>
    <p>© <?php echo date('Y'); ?> AI-Solutions. All rights reserved.</p>
</footer>

<!-- CHATBOT -->
<div class="chatbot-toggle" onclick="toggleChat()">💬</div>

<div class="chatbot-window" id="chatWindow">
    <div class="chatbot-header">
        <div class="dot"></div>
        AI Assistant
    </div>

    <div class="chatbot-messages" id="chatMessages">
        <div class="chat-msg">
            <div class="chat-avatar">AI</div>
            <div class="chat-bubble">Hi! Need help with contacting us?</div>
        </div>
    </div>

    <div class="chatbot-input">
        <input type="text" id="chatInput" placeholder="Type..." onkeypress="handleKey(event)">
        <button onclick="sendMessage()">➤</button>
    </div>
</div>

<script>
function toggleChat() {
    document.getElementById("chatWindow").classList.toggle("open");
}

function handleKey(e) {
    if (e.key === "Enter") sendMessage();
}

function sendMessage() {
    const input = document.getElementById("chatInput");
    const messages = document.getElementById("chatMessages");
    const text = input.value.trim();

    if (!text) return;

    messages.innerHTML += `
    <div class="chat-msg user">
        <div class="chat-avatar">U</div>
        <div class="chat-bubble">${text}</div>
    </div>`;

    input.value = "";

    setTimeout(() => {
        messages.innerHTML += `
        <div class="chat-msg">
            <div class="chat-avatar">AI</div>
            <div class="chat-bubble">Please fill the form and our team will contact you shortly.</div>
        </div>`;
        messages.scrollTop = messages.scrollHeight;
    }, 500);
}
</script>

</body>
</html>
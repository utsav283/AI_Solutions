<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI-Solutions | Feedback</title>
    <link rel="stylesheet" href="feedback.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">AI-Solutions</div>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="solutions.php">Solutions</a></li>
        <li><a href="casestudies.php">Case Studies</a></li>
        <li><a href="feedback.php" class="active">Feedback</a></li>
        <li><a href="gallery.php">Gallery & Events</a></li>
    </ul>
    <a href="contact.php" class="nav-btn">Contact Us</a>
</nav>

<!-- HERO -->
<section class="feedback-hero">
    <h1>Customer Feedback</h1>
    <p>See what our clients say about our AI-powered solutions</p>
</section>

<!-- FEEDBACK CARDS -->
<section class="section">
    <h2 class="section-title">Client Testimonials</h2>
    <p class="section-subtitle">Trusted by companies worldwide</p>

    <div class="card-grid">

        <div class="feedback-card">
            <div class="stars">★★★★★</div>
            <p>"The AI assistant completely transformed our internal support system. Highly recommended."</p>
            <span class="client">— John D, NHS</span>
        </div>

        <div class="feedback-card">
            <div class="stars">★★★★★</div>
            <p>"Fast delivery, excellent communication and powerful results. Great experience."</p>
            <span class="client">— Sarah M, Retail Co.</span>
        </div>

        <div class="feedback-card">
            <div class="stars">★★★★☆</div>
            <p>"Automation saved us hours every week. The dashboard is simple and effective."</p>
            <span class="client">— Ali K, FinTech Ltd</span>
        </div>

        <div class="feedback-card">
            <div class="stars">★★★★★</div>
            <p>"Professional team and outstanding AI solutions. We saw results immediately."</p>
            <span class="client">— Emma R, Logistics Inc</span>
        </div>

    </div>
</section>

<!-- FEEDBACK FORM -->
<section class="section-alt">
    <h2 class="section-title">Leave Your Feedback</h2>
    <p class="section-subtitle">We value your opinion</p>

   <form class="feedback-form" method="POST" action="save_feedback.php">

    <input type="text" name="name" placeholder="Your Name" required>

    <input type="text" name="company" placeholder="Company">

    <select name="rating" required>
        <option value="">Rating</option>
        <option>★★★★★</option>
        <option>★★★★☆</option>
        <option>★★★☆☆</option>
    </select>

    <textarea name="feedback" placeholder="Your Feedback" required></textarea>

    <button type="submit">Submit Feedback</button>

</form>
</section>

<!-- CTA -->
<div class="cta-banner">
    <h2>Want to work with us?</h2>
    <p>Contact our team today and let’s build something amazing together.</p>
    <a href="contact.php" class="btn-white">Get in Touch</a>
</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-logo">AI-Solutions</div>
    <p>© <?php echo date('Y'); ?> AI-Solutions</p>
</footer>

</body>
</html>
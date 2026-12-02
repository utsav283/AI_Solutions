<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI-Solutions | Gallery & Events</title>
    <link rel="stylesheet" href="gallery.css">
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
        <li><a href="gallery.php" class="active">Gallery & Events</a></li>
    </ul>
    <a href="contact.php" class="nav-btn">Contact Us</a>
</nav>

<!-- HERO -->
<section class="gallery-events-hero">
    <h1>Gallery & Events</h1>
    <p>Explore our promotional photo gallery and discover upcoming events where you can meet the AI-Solutions team.</p>
</section>

<!-- MAIN CONTENT -->
<section class="section">

    <!-- PAGE TABS -->
    <div class="page-tabs">
        <div class="page-tab active" onclick="showSection('gallery', this)">📷 Gallery</div>
        <div class="page-tab" onclick="showSection('events', this)">📅 Events</div>
    </div>

    <!-- ===================== GALLERY SECTION ===================== -->
    <div id="gallerySection">

        <h2 class="section-title">Photo Gallery</h2>
        <p class="section-subtitle">Highlights from our promotional events and company milestones</p>

        <!-- FILTER TABS -->
        <div class="filter-tabs">
            <div class="filter-tab active" onclick="filterGallery('all', this)">All</div>
            <div class="filter-tab" onclick="filterGallery('summit', this)">Summits</div>
            <div class="filter-tab" onclick="filterGallery('webinar', this)">Webinars</div>
            <div class="filter-tab" onclick="filterGallery('expo', this)">Expos</div>
            <div class="filter-tab" onclick="filterGallery('office', this)">Office</div>
        </div>

        <!-- GALLERY GRID — 6 PHOTOS -->
        <div class="gallery-grid" id="galleryGrid">

            <!-- PHOTO 1 -->
            <div class="gallery-item" data-category="summit"
                 onclick="openLightbox('images/photo1.jpg', 'AI Innovation Summit 2024', 'Sunderland, UK — Our flagship annual event showcasing the latest in AI workplace technology.')">
                <img src="847913.jpg" alt="AI Innovation Summit 2024"/>
                <div class="gallery-overlay">
                    <h4>AI Innovation Summit 2024</h4>
                    <p>📍 Sunderland, UK</p>
                </div>
            </div>

            <!-- PHOTO 2 -->
            <div class="gallery-item" data-category="expo"
                 onclick="openLightbox('images/photo2.jpg', 'Tech For Business Expo 2024', 'London, Exhibition Hall B — AI-Solutions booth demo day attracting 500+ visitors.')">
                <img src="011024_TEX_006_websize-1.jpg" alt="Tech For Business Expo 2024"/>
                <div class="gallery-overlay">
                    <h4>Tech For Business Expo 2024</h4>
                    <p>📍 London, UK</p>
                </div>
            </div>

            <!-- PHOTO 3 -->
            <div class="gallery-item" data-category="webinar"
                 onclick="openLightbox('images/photo3.jpg', 'Digital Employee Experience Webinar', 'Online — 1,200+ attendees joined our live panel on AI-driven HR solutions.')">
                <img src="onlineevent.jpg" alt="Digital Employee Experience Webinar"/>
                <div class="gallery-overlay">
                    <h4>DEX Webinar 2024</h4>
                    <p>💻 Online Event</p>
                </div>
            </div>

            <!-- PHOTO 4 -->
            <div class="gallery-item" data-category="office"
                 onclick="openLightbox('images/photo4.jpg', 'Team Product Launch Day', 'Sunderland HQ — Celebrating the launch of our new AI analytics platform with the full team.')">
                <img src="productlaunch.jpg" alt="Team Product Launch Day"/>
                <div class="gallery-overlay">
                    <h4>Product Launch Day</h4>
                    <p>📍 Sunderland HQ</p>
                </div>
            </div>

            <!-- PHOTO 5 -->
            <div class="gallery-item" data-category="summit"
                 onclick="openLightbox('images/photo5.jpg', 'Future of Work Summit', 'Edinburgh — A two-day summit exploring how AI is redefining the modern workplace.')">
                <img src="1723570033963.jpg" alt="Future of Work Summit"/>
                <div class="gallery-overlay">
                    <h4>Future of Work Summit</h4>
                    <p>📍 Edinburgh, UK</p>
                </div>
            </div>

            <!-- PHOTO 6 -->
            <div class="gallery-item" data-category="office"
                 onclick="openLightbox('images/photo6.jpg', '3 Year Company Anniversary', 'Sunderland HQ — Celebrating 3 years of AI-Solutions with our incredible team.')">
                <img src="sddefault.jpg" alt="3 Year Company Anniversary"/>
                <div class="gallery-overlay">
                    <h4>3 Year Anniversary</h4>
                    <p>📍 Sunderland HQ</p>
                </div>
            </div>

        </div>
    </div>

    <!-- ===================== EVENTS SECTION ===================== -->
    <div id="eventsSection" style="display:none;">

        <h2 class="section-title">Upcoming Events</h2>
        <p class="section-subtitle">Meet the AI-Solutions team at our next event — register your place today</p>

        <div class="events-grid">

            <div class="event-item">
                <div class="event-date-box">
                    <span class="day">14</span>
                    <span class="month">Jul</span>
                </div>
                <div class="event-details">
                    <h3>AI Innovation Summit 2025</h3>
                    <p>Our flagship annual event showcasing cutting-edge AI solutions and the future of digital employee experience.</p>
                    <div class="event-meta">
                        <span class="event-badge">📍 Sunderland</span>
                        <span class="event-badge">🎟 Free entry</span>
                        <span class="event-badge">👥 In-person</span>
                    </div>
                    <a href="contact.php" class="register-btn">Register Now</a>
                </div>
            </div>

            <div class="event-item">
                <div class="event-date-box">
                    <span class="day">29</span>
                    <span class="month">Aug</span>
                </div>
                <div class="event-details">
                    <h3>Digital Employee Experience Webinar</h3>
                    <p>Expert panel discussion on the latest AI-driven tools for transforming HR and employee support systems.</p>
                    <div class="event-meta">
                        <span class="event-badge">💻 Online</span>
                        <span class="event-badge">🎟 Free</span>
                        <span class="event-badge">⏱ 2 hours</span>
                    </div>
                    <a href="contact.php" class="register-btn">Register Now</a>
                </div>
            </div>

            <div class="event-item">
                <div class="event-date-box">
                    <span class="day">10</span>
                    <span class="month">Oct</span>
                </div>
                <div class="event-details">
                    <h3>Tech For Business Expo 2025</h3>
                    <p>Visit our booth at Exhibition Hall B for live demos of our latest AI products and meet the team.</p>
                    <div class="event-meta">
                        <span class="event-badge">📍 London</span>
                        <span class="event-badge">🎟 Ticketed</span>
                        <span class="event-badge">👥 In-person</span>
                    </div>
                    <a href="contact.php" class="register-btn">Register Now</a>
                </div>
            </div>

            <div class="event-item">
                <div class="event-date-box">
                    <span class="day">22</span>
                    <span class="month">Nov</span>
                </div>
                <div class="event-details">
                    <h3>AI Analytics Masterclass 2025</h3>
                    <p>A deep-dive online masterclass covering the latest AI analytics tools and how to implement them.</p>
                    <div class="event-meta">
                        <span class="event-badge">💻 Online</span>
                        <span class="event-badge">🎟 Free</span>
                        <span class="event-badge">⏱ 3 hours</span>
                    </div>
                    <a href="contact.php" class="register-btn">Register Now</a>
                </div>
            </div>

        </div>

        <!-- PAST EVENTS -->
        <div style="margin-top:60px;">
            <h2 class="section-title">Past Events</h2>
            <p class="section-subtitle">Events we have hosted and attended over the years</p>

            <div class="past-event">
                <div class="past-icon">🎤</div>
                <div>
                    <h4>AI Innovation Summit 2024</h4>
                    <p>Sunderland · July 2024 · 300+ attendees</p>
                </div>
                <span class="past-badge">Completed</span>
            </div>

            <div class="past-event">
                <div class="past-icon">🏢</div>
                <div>
                    <h4>Tech For Business Expo 2024</h4>
                    <p>London · October 2024 · 500+ visitors to booth</p>
                </div>
                <span class="past-badge">Completed</span>
            </div>

            <div class="past-event">
                <div class="past-icon">💻</div>
                <div>
                    <h4>Digital Employee Experience Webinar 2024</h4>
                    <p>Online · August 2024 · 1,200+ attendees</p>
                </div>
                <span class="past-badge">Completed</span>
            </div>

            <div class="past-event">
                <div class="past-icon">🚀</div>
                <div>
                    <h4>StartUp Expo 2024</h4>
                    <p>Birmingham · May 2024 · Award winner</p>
                </div>
                <span class="past-badge">Completed</span>
            </div>
        </div>

        <!-- NEWSLETTER -->
        <div style="margin-top:60px;">
            <div class="newsletter-box">
                <h3>Never Miss an Event</h3>
                <p>Sign up to our newsletter and be the first to hear about upcoming events, webinars and summits.</p>
                <div class="newsletter-form">
                    <input type="email" placeholder="Enter your email address"/>
                    <a href="#" class="btn-primary" style="white-space:nowrap; padding:12px 20px;">Subscribe</a>
                </div>
            </div>
        </div>

    </div>

</section>

<!-- CTA BANNER -->
<div class="cta-banner">
    <h2>Want to collaborate at our next event?</h2>
    <p>Get in touch with our team to discuss sponsorship, speaking opportunities or partnerships.</p>
    <a href="contact.php" class="btn-white">Contact Our Team</a>
</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-logo">AI-Solutions</div>
    <p>© <?php echo date('Y'); ?> AI-Solutions, Sunderland. All rights reserved.</p>
    <div class="footer-links">
        <a href="#">Privacy</a>
        <a href="#">Terms</a>
        <a href="admin/login.php">Admin</a>
    </div>
</footer>

<!-- LIGHTBOX -->
<div class="lightbox" id="lightbox" onclick="closeLightbox(event)">
    <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
    <div class="lightbox-content">
        <img id="lightboxImg" src="" alt=""/>
        <div class="lightbox-info">
            <h4 id="lightboxTitle"></h4>
            <p id="lightboxDesc"></p>
        </div>
    </div>
</div>

<!-- CHATBOT BUBBLE -->
<div class="chatbot-toggle" onclick="toggleChat()">💬</div>
<div class="chatbot-window" id="chatWindow">
    <div class="chatbot-header">
        <div class="dot"></div>
        AI-Solutions Assistant
    </div>
    <div class="chatbot-messages" id="chatMessages">
        <div class="chat-msg">
            <div class="chat-avatar">AI</div>
            <div class="chat-bubble">Hello! How can I help you today?</div>
        </div>
    </div>
    <div class="chatbot-input">
        <input type="text" id="chatInput" placeholder="Type a message..." onkeypress="handleKey(event)"/>
        <button onclick="sendMessage()">&#9658;</button>
    </div>
</div>

<!-- JAVASCRIPT -->
<script>
    // PAGE TABS
    function showSection(section, btn) {
        document.querySelectorAll('.page-tab').forEach(t => t.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('gallerySection').style.display = section === 'gallery' ? 'block' : 'none';
        document.getElementById('eventsSection').style.display  = section === 'events'  ? 'block' : 'none';
    }

    // GALLERY FILTER
    function filterGallery(category, btn) {
        document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('.gallery-item').forEach(item => {
            item.style.display = (category === 'all' || item.dataset.category === category) ? 'block' : 'none';
        });
    }

    // LIGHTBOX
    function openLightbox(imgSrc, title, desc) {
        document.getElementById('lightboxImg').src   = imgSrc;
        document.getElementById('lightboxTitle').textContent = title;
        document.getElementById('lightboxDesc').textContent  = desc;
        document.getElementById('lightbox').classList.add('open');
    }

    function closeLightbox(e) {
        if (!e || e.target === document.getElementById('lightbox') || e.target.classList.contains('lightbox-close')) {
            document.getElementById('lightbox').classList.remove('open');
        }
    }

    // CHATBOT
    function toggleChat() {
        document.getElementById('chatWindow').classList.toggle('open');
    }

    function handleKey(e) {
        if (e.key === 'Enter') sendMessage();
    }

    function sendMessage() {
        const input    = document.getElementById('chatInput');
        const messages = document.getElementById('chatMessages');
        const text     = input.value.trim();
        if (!text) return;

        messages.innerHTML += `
            <div class="chat-msg user">
                <div class="chat-avatar">U</div>
                <div class="chat-bubble">${text}</div>
            </div>`;
        input.value = '';

        const responses = {
            'hello':   'Hi there! How can I assist you today?',
            'hi':      'Hello! Welcome to AI-Solutions. How can I help?',
            'event':   'We have exciting upcoming events in July, August, October and November 2025. Click the Events tab to register!',
            'gallery': 'Our gallery showcases highlights from summits, expos, webinars and office events. Click on any photo to view it!',
            'contact': 'You can reach us via our Contact Us page and our team will get back to you shortly.',
            'default': 'Thanks for your message! Please use our Contact Us form for detailed enquiries.'
        };

        const key = Object.keys(responses).find(k => text.toLowerCase().includes(k)) || 'default';

        setTimeout(() => {
            messages.innerHTML += `
                <div class="chat-msg">
                    <div class="chat-avatar">AI</div>
                    <div class="chat-bubble">${responses[key]}</div>
                </div>`;
            messages.scrollTop = messages.scrollHeight;
        }, 600);

        messages.scrollTop = messages.scrollHeight;
    }
</script>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI-Solutions | Case Studies</title>
    <link rel="stylesheet" href="casestudies.css">
    
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">AI-Solutions</div>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="solutions.php">Solutions</a></li>
        <li><a href="casestudies.php" class="active">Case Studies</a></li>
        <li><a href="feedback.php">Feedback</a></li>
        <li><a href="gallery.php">Gallery & Events</a></li>
    </ul>
    <a href="contact.php" class="nav-btn">Contact Us</a>
</nav>

<!-- HERO -->
<section class="cases-hero">
    <h1>Case Studies & Articles</h1>
    <p>Real results from real clients. Explore how AI-Solutions has transformed businesses across multiple industries.</p>
</section>

<!-- CASE STUDIES SECTION -->
<section class="section">
    <h2 class="section-title">Case Studies</h2>
    <p class="section-subtitle">How we have helped businesses solve real challenges with AI</p>

    <!-- FILTER TABS -->
    <div class="filter-tabs">
        <div class="filter-tab active" onclick="filterCards('all', this)">All</div>
        <div class="filter-tab" onclick="filterCards('healthcare', this)">Healthcare</div>
        <div class="filter-tab" onclick="filterCards('retail', this)">Retail</div>
        <div class="filter-tab" onclick="filterCards('finance', this)">Finance</div>
        <div class="filter-tab" onclick="filterCards('logistics', this)">Logistics</div>
        <div class="filter-tab" onclick="filterCards('education', this)">Education</div>
    </div>

    <div class="card-grid" id="caseGrid">

        <!-- CASE 1 -->
        <div class="case-card" data-category="healthcare">
            <div class="case-card-banner" style="background: linear-gradient(135deg, #0f172a, #164e63);">
                🏥
            </div>
            <div class="case-card-body">
                <span class="case-tag tag-healthcare">Healthcare</span>
                <h3>NHS — AI Triage Assistant</h3>
                <p>Implemented an AI-powered triage assistant that intelligently routes patients based on symptoms, dramatically reducing wait times across multiple NHS trusts.</p>
                <div class="case-stats">
                    <div class="case-stat">
                        <span class="num">30%</span>
                        <span class="lbl">Less wait time</span>
                    </div>
                    <div class="case-stat">
                        <span class="num">12K</span>
                        <span class="lbl">Patients/month</span>
                    </div>
                    <div class="case-stat">
                        <span class="num">98%</span>
                        <span class="lbl">Accuracy</span>
                    </div>
                </div>
                <a class="read-more">Read full case study →</a>
            </div>
        </div>

        <!-- CASE 2 -->
        <div class="case-card" data-category="retail">
            <div class="case-card-banner" style="background: linear-gradient(135deg, #451a03, #92400e);">
                🛒
            </div>
            <div class="case-card-body">
                <span class="case-tag tag-retail">Retail</span>
                <h3>Retail Co. — Inventory AI</h3>
                <p>Deployed a machine learning model to predict stock demand in real time, eliminating overstock and reducing waste across 200+ store locations nationwide.</p>
                <div class="case-stats">
                    <div class="case-stat">
                        <span class="num">22%</span>
                        <span class="lbl">Cost reduction</span>
                    </div>
                    <div class="case-stat">
                        <span class="num">200+</span>
                        <span class="lbl">Stores</span>
                    </div>
                    <div class="case-stat">
                        <span class="num">£2M</span>
                        <span class="lbl">Saved</span>
                    </div>
                </div>
                <a class="read-more">Read full case study →</a>
            </div>
        </div>

        <!-- CASE 3 -->
        <div class="case-card" data-category="finance">
            <div class="case-card-banner" style="background: linear-gradient(135deg, #0c1445, #1e3a8a);">
                💰
            </div>
            <div class="case-card-body">
                <span class="case-tag tag-finance">Finance</span>
                <h3>FinTech Ltd — Smart Reporting</h3>
                <p>Replaced five manual weekly reports with an AI-powered dashboard that auto-generates insights and alerts finance teams to anomalies in real time.</p>
                <div class="case-stats">
                    <div class="case-stat">
                        <span class="num">8hrs</span>
                        <span class="lbl">Saved/week</span>
                    </div>
                    <div class="case-stat">
                        <span class="num">5</span>
                        <span class="lbl">Reports replaced</span>
                    </div>
                    <div class="case-stat">
                        <span class="num">99%</span>
                        <span class="lbl">Uptime</span>
                    </div>
                </div>
                <a class="read-more">Read full case study →</a>
            </div>
        </div>

        <!-- CASE 4 -->
        <div class="case-card" data-category="logistics">
            <div class="case-card-banner" style="background: linear-gradient(135deg, #2e1065, #5b21b6);">
                🚚
            </div>
            <div class="case-card-body">
                <span class="case-tag tag-logistics">Logistics</span>
                <h3>LogiCorp — Route Optimisation</h3>
                <p>Built an AI route optimisation engine that analyses traffic, weather and delivery windows in real time, cutting fuel costs and improving delivery times.</p>
                <div class="case-stats">
                    <div class="case-stat">
                        <span class="num">18%</span>
                        <span class="lbl">Fuel savings</span>
                    </div>
                    <div class="case-stat">
                        <span class="num">40%</span>
                        <span class="lbl">Faster delivery</span>
                    </div>
                    <div class="case-stat">
                        <span class="num">500+</span>
                        <span class="lbl">Routes/day</span>
                    </div>
                </div>
                <a class="read-more">Read full case study →</a>
            </div>
        </div>

        <!-- CASE 5 -->
        <div class="case-card" data-category="education">
            <div class="case-card-banner" style="background: linear-gradient(135deg, #431407, #9a3412);">
                🎓
            </div>
            <div class="case-card-body">
                <span class="case-tag tag-education">Education</span>
                <h3>EduTech — Personalised Learning</h3>
                <p>Developed an AI-driven personalised learning platform that adapts course content based on individual student progress, improving completion rates significantly.</p>
                <div class="case-stats">
                    <div class="case-stat">
                        <span class="num">45%</span>
                        <span class="lbl">Completion rate</span>
                    </div>
                    <div class="case-stat">
                        <span class="num">10K</span>
                        <span class="lbl">Students</span>
                    </div>
                    <div class="case-stat">
                        <span class="num">4.9★</span>
                        <span class="lbl">Rating</span>
                    </div>
                </div>
                <a class="read-more">Read full case study →</a>
            </div>
        </div>

        <!-- CASE 6 -->
        <div class="case-card" data-category="finance">
            <div class="case-card-banner" style="background: linear-gradient(135deg, #052e16, #166534);">
                🏦
            </div>
            <div class="case-card-body">
                <span class="case-tag tag-finance">Finance</span>
                <h3>BankSecure — Fraud Detection</h3>
                <p>Deployed a real-time AI fraud detection system that analyses thousands of transactions per second, flagging suspicious activity before damage occurs.</p>
                <div class="case-stats">
                    <div class="case-stat">
                        <span class="num">94%</span>
                        <span class="lbl">Fraud caught</span>
                    </div>
                    <div class="case-stat">
                        <span class="num">£5M</span>
                        <span class="lbl">Fraud prevented</span>
                    </div>
                    <div class="case-stat">
                        <span class="num">0.1s</span>
                        <span class="lbl">Response time</span>
                    </div>
                </div>
                <a class="read-more">Read full case study →</a>
            </div>
        </div>

    </div>
</section>

<!-- ARTICLES SECTION -->
<section class="section-alt">
    <h2 class="section-title">Latest Articles</h2>
    <p class="section-subtitle">Insights, news and thought leadership from the AI-Solutions team</p>

    <!-- FEATURED ARTICLE -->
    <div class="featured-article">
        <div class="featured-banner">🧠</div>
        <div class="featured-body">
            <div class="featured-label">⭐ Featured Article</div>
            <h2>The Future of AI in the Digital Workplace</h2>
            <p>How artificial intelligence is reshaping how employees work, collaborate and innovate — and what businesses need to do right now to stay ahead of the curve.</p>
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:20px;">
                <span style="font-size:12px; color:#94a3b8;">📅 April 2025</span>
                <span style="font-size:12px; color:#94a3b8;">⏱ 8 min read</span>
            </div>
            <a href="#" class="btn-primary" style="display:inline-block;">Read Article →</a>
        </div>
    </div>

    <!-- ARTICLE GRID -->
    <div class="card-grid">

        <div class="article-card">
            <div class="article-banner" style="background: linear-gradient(135deg, #e0f2fe, #bae6fd);">🤖</div>
            <div class="article-body">
                <div class="article-meta">
                    <span class="case-tag tag-healthcare" style="margin:0;">Healthcare</span>
                    <span class="article-date">March 2025</span>
                </div>
                <h3>How AI is Revolutionising Patient Care in the NHS</h3>
                <p>A deep dive into the AI tools now being used by NHS trusts to improve patient outcomes and reduce administrative burdens.</p>
                <a href="#" class="read-more">Read more →</a>
            </div>
        </div>

        <div class="article-card">
            <div class="article-banner" style="background: linear-gradient(135deg, #fef3c7, #fde68a);">📊</div>
            <div class="article-body">
                <div class="article-meta">
                    <span class="case-tag tag-retail" style="margin:0;">Retail</span>
                    <span class="article-date">February 2025</span>
                </div>
                <h3>5 Ways AI Is Changing Retail Forever</h3>
                <p>From inventory management to personalised shopping experiences, AI is transforming every corner of the retail industry.</p>
                <a href="#" class="read-more">Read more →</a>
            </div>
        </div>

        <div class="article-card">
            <div class="article-banner" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe);">💡</div>
            <div class="article-body">
                <div class="article-meta">
                    <span class="case-tag tag-finance" style="margin:0;">Finance</span>
                    <span class="article-date">January 2025</span>
                </div>
                <h3>AI-Powered Fraud Detection: What You Need to Know</h3>
                <p>As fraud becomes more sophisticated, AI is the only tool fast enough to keep up. Here is what the latest systems can do.</p>
                <a href="#" class="read-more">Read more →</a>
            </div>
        </div>

        <div class="article-card">
            <div class="article-banner" style="background: linear-gradient(135deg, #f3e8ff, #e9d5ff);">🚀</div>
            <div class="article-body">
                <div class="article-meta">
                    <span class="case-tag tag-logistics" style="margin:0;">Logistics</span>
                    <span class="article-date">December 2024</span>
                </div>
                <h3>The Rise of Autonomous Supply Chains</h3>
                <p>How AI and automation are combining to create self-optimising supply chains that reduce costs and improve reliability.</p>
                <a href="#" class="read-more">Read more →</a>
            </div>
        </div>

        <div class="article-card">
            <div class="article-banner" style="background: linear-gradient(135deg, #ffedd5, #fed7aa);">🎓</div>
            <div class="article-body">
                <div class="article-meta">
                    <span class="case-tag tag-education" style="margin:0;">Education</span>
                    <span class="article-date">November 2024</span>
                </div>
                <h3>Personalised Learning: The AI Classroom of Tomorrow</h3>
                <p>AI is making it possible to tailor education to every student's unique needs, pace and learning style at scale.</p>
                <a href="#" class="read-more">Read more →</a>
            </div>
        </div>

        <div class="article-card">
            <div class="article-banner" style="background: linear-gradient(135deg, #dcfce7, #bbf7d0);">🌍</div>
            <div class="article-body">
                <div class="article-meta">
                    <span class="case-tag tag-healthcare" style="margin:0;">Innovation</span>
                    <span class="article-date">October 2024</span>
                </div>
                <h3>AI for Good: How Technology Is Solving Global Challenges</h3>
                <p>From climate change to healthcare access, AI is being used to tackle some of the world's most pressing problems.</p>
                <a href="#" class="read-more">Read more →</a>
            </div>
        </div>

    </div>
</section>

<!-- CTA BANNER -->
<div class="cta-banner">
    <h2>Want results like these for your business?</h2>
    <p>Get in touch with our team today and let us build a solution tailored to your needs.</p>
    <a href="contact.php" class="btn-white">Start Your Project</a>
</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-logo">AI-Solutions</div>
    <p>© <?php echo date('Y'); ?> AI-Solutions,. All rights reserved.</p>
    
</footer>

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
    // CHATBOT
    function toggleChat() {
        const win = document.getElementById('chatWindow');
        win.classList.toggle('open');
    }

    function handleKey(e) {
        if (e.key === 'Enter') sendMessage();
    }

    function sendMessage() {
        const input = document.getElementById('chatInput');
        const messages = document.getElementById('chatMessages');
        const text = input.value.trim();
        if (!text) return;

        messages.innerHTML += `
            <div class="chat-msg user">
                <div class="chat-avatar">U</div>
                <div class="chat-bubble">${text}</div>
            </div>`;

        input.value = '';

        const responses = {
            'hello':    'Hi there! How can I assist you today?',
            'hi':       'Hello! Welcome to AI-Solutions. How can I help?',
            'case':     'We have case studies across healthcare, retail, finance, logistics and education. Scroll down to explore them all!',
            'article':  'Check out our latest articles below — covering AI trends across multiple industries.',
            'contact':  'You can reach us via our Contact Us page and our team will get back to you shortly.',
            'default':  'Thanks for your message! Please use our Contact Us form for detailed enquiries.'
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

    // FILTER TABS
    function filterCards(category, btn) {
        document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
        btn.classList.add('active');

        document.querySelectorAll('.case-card').forEach(card => {
            if (category === 'all' || card.dataset.category === category) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }
</script>

</body>
</html>
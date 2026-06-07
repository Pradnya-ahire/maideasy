<?php
include 'includes/auth.php';
$user = getCurrentUser();
$isLoggedIn = isLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Maid Finder - Home</title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>
    <header>
        <nav>
            <div class="logo">maidEasy</div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.html">About Us</a></li>
                <li><a href="reviews.php">Reviews</a></li>
                <?php if ($isLoggedIn): ?>
                    <?php if ($user['user_type'] == 'admin'): ?>
                        <li><a href="admin_dashboard.php">Admin Dashboard</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo $user['user_type'] == 'customer' ? 'dashboard_customer.php' : 'dashboard_maid.php'; ?>">Dashboard</a></li>
                    <?php endif; ?>

                    <li><a href="?logout=1">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
            <div class="help-icon" onclick="toggleHelp()" style="position: absolute; top: 10px; right: 20px; background: linear-gradient(135deg, #6a5acd, #8a2be2); color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 24px; font-weight: bold; z-index: 1001; box-shadow: 0 4px 8px rgba(0,0,0,0.3); transition: transform 0.2s;">?</div>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div>
                <img src ="images/mymaid.png">
            </div>
            <div>
            <h1>Welcome to maidEasy!!!</h1>
            <p>Find reliable maids for your household needs. Easy booking and trusted services.</p>
            <div class="hero-buttons">
                <a href="register.php" class="btn">+ Join as Maid</a>
                <a href="search.php" class="btn">Find Maid</a>
            </div>
            </div>
        </section>
        

        <section class="features">
            <h2>Why Choose maidEasy?</h2>
            <div class="feature-grid">
                <div class="feature">
                    <h3>1.Verified Maids</h3>
                    <p>All maids are thoroughly vetted for your peace of mind.</p>
                </div>
                <div class="feature">
                    <h3>2.Easy Booking</h3>
                    <p>Book your maid with just a few clicks.</p>
                </div>
                <div class="feature">
                    <h3>3.Flexible Services</h3>
                    <p>Choose from cooking, cleaning, babysitting, and more.</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-logo">
                <div class="logo">maidEasy</div>
            </div>
            <div class="footer-contact" id="contact">
                <h3>Contact Us</h3>
                <p>Email: info@maidfinder.com</p>
                <p>Phone: +1 (123) 456-7890</p>
                <p>Address: 123 Main St, Nashik City, Maharashtra 12345</p>
            </div>
            
            <div>
            <nav class="footer-nav">
                
                
                <ul>
                    <li><h2>Quick Links</h2></li>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="search.php">Services</a></li>
                    <li><a href="reviews.php">Blog</a></li>
                    <li><a href="tel:+11234567890">Call Us: +1 (123) 456-7890</a></li>
                    <li><a href="#" id="chatbot-link">Chatbot</a></li>
                </ul>
                    
            </nav>
            </div>
        
            <div class="footer-newsletter">
                <h3>Newsletter</h3>
                <form action="#" method="post">
                    <input type="email" placeholder="Enter your email" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>
            <div class="social-icons">
                <a href="https://linkedin.com" target="_blank" aria-label="LinkedIn" rel="noopener noreferrer">
                    <img src="images/linkedin.svg" alt="LinkedIn" />
                </a>
                <a href="https://twitter.com" target="_blank" aria-label="Twitter" rel="noopener noreferrer">
                    <img src="images/twitter.svg" alt="Twitter" />
                </a>
                <a href="https://instagram.com" target="_blank" aria-label="Instagram" rel="noopener noreferrer">
                    <img src="images/instagram.svg" alt="Instagram" />
                </a>
                <a href="https://facebook.com" target="_blank" aria-label="Facebook" rel="noopener noreferrer">
                    <img src="images/facebook.svg" alt="Facebook" />
                </a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2023 Maid Finder. All rights reserved.</p>
        </div>
    </footer>

    <div id="chatbot" style="display: none; position: fixed; bottom: 20px; right: 20px; width: 300px; height: 400px; background: white; border: 1px solid #ccc; border-radius: 10px; z-index: 1000; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <div id="chat-header" style="background: #6a5acd; color: white; padding: 10px; border-radius: 10px 10px 0 0; font-weight: bold;">Chatbot <span id="chat-close" style="float: right; cursor: pointer; font-size: 20px;">&times;</span></div>
        <div id="chat-messages" style="height: 300px; overflow-y: auto; padding: 10px; background: #f9f9f9;"></div>
        <input id="chat-input" type="text" placeholder="Type your message..." style="width: 70%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px;">
        <button id="chat-send" style="width: 25%; padding: 10px; background: #6a5acd; color: white; border: none; border-radius: 5px; cursor: pointer;">Send</button>
    </div>

    <div id="help-panel" style="display: none; position: fixed; top: 60px; right: 20px; width: 250px; background: white; border: 1px solid #ccc; border-radius: 10px; z-index: 1001; box-shadow: 0 0 10px rgba(0,0,0,0.1); padding: 20px;">
        <h3 style="margin-top: 0;">Help</h3>
        <p><a href="tel:+11234567890" style="display: block; padding: 10px; background: #6a5acd; color: white; text-decoration: none; text-align: center; border-radius: 5px; margin-bottom: 10px;">Call Us</a></p>
        <p><button onclick="openChatbot()" style="width: 100%; padding: 10px; background: #6a5acd; color: white; border: none; border-radius: 5px; cursor: pointer;">Open Chatbot</button></p>
        <button onclick="toggleHelp()" style="width: 100%; padding: 10px; background: #ccc; color: #333; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px;">Close</button>
    </div>

    <script src="js/script.js"></script>
    <script>
        document.getElementById('chatbot-link').onclick = function(e) {
            e.preventDefault();
            document.getElementById('chatbot').style.display = 'block';
        };

        document.getElementById('chat-close').onclick = function() {
            document.getElementById('chatbot').style.display = 'none';
        };

        document.getElementById('chat-input').onkeypress = function(e) {
            if (e.key === 'Enter') {
                document.getElementById('chat-send').click();
            }
        };

        document.getElementById('chat-send').onclick = function() {
            var input = document.getElementById('chat-input');
            var message = input.value.trim();
            if (message) {
                addMessage('You: ' + message);
                input.value = '';
                setTimeout(function() {
                    addMessage('Bot: ' + getBotResponse(message));
                }, 1000);
            }
        };

        function getBotResponse(message) {
            message = message.toLowerCase();
            if (message.includes('review') || message.includes('reviews')) {
                return 'You can add a review by logging in and visiting our Reviews page.';
            } else if (message.includes('booking') || message.includes('book')) {
                return 'You can book a maid by logging in and searching for available maids.';
            } else if (message.includes('upload') || message.includes('add') || message.includes('join')) {
                return 'To upload or add a maid profile, please register as a maid on our platform and complete your profile in the dashboard.';
            } else if (message.includes('contact') || message.includes('phone')) {
                return 'You can call us at +1 (123) 456-7890 or email info@maidfinder.com';
            } else if (message.includes('help')) {
                return 'How can I assist you? Ask about booking a maid, adding reviews, or contact info.';
            } else {
                return 'Thank you for your query. How can I assist you with maid services today?';
            }
        }

        function addMessage(msg) {
            var messages = document.getElementById('chat-messages');
            var p = document.createElement('p');
            p.textContent = msg;
            messages.appendChild(p);
            messages.scrollTop = messages.scrollHeight;
        }

        function toggleHelp() {
            var panel = document.getElementById('help-panel');
            panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
        }

        function openChatbot() {
            document.getElementById('chatbot').style.display = 'block';
            document.getElementById('help-panel').style.display = 'none';
        }
    </script>
</body>
</html>

<?php
if (isset($_GET['logout'])) {
    logout();
}
?>

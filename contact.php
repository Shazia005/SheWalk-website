<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SheWalk | Step Into Elegance</title>
    <link rel="stylesheet" href="style.css">
   
</head>
<body>

    <header>
        <a href="#" class="logo">SheWalk</a>
       <nav>
    <ul>
        <li><a href="project.php">Home</a></li>
        <li><a href="collection.php">Collection</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="contact.php">Contact</a></li>
    </ul>
</nav>
    </header>


    <section class="contact-header">
    <h1>Contact Us</h1>
    <p>We are here to help you find your perfect fit.</p>
</section>

<div class="container">
    <div class="contact-wrapper">
        <div class="contact-form-container">
            <form action="send_email.php" method="POST" class="main-contact-form">
                <div class="input-group">
                    <label>Full Name</label>
                    <input type="text" placeholder="Abid Hussain Khan" required>
                </div>
                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" placeholder="example@email.com" required>
                </div>
                <div class="input-group">
                    <label>Subject</label>
                    <select>
                        <option>Size Inquiry</option>
                        <option>Shipping Question</option>
                        <option>Custom Order</option>
                    </select>
                </div>
                <div class="input-group">
                    <label>Message</label>
                    <textarea rows="5" placeholder="How can we help you?"></textarea>
                </div>
                <button type="submit" class="hero-btn">Send Message</button>
            </form>
        </div>

        <div class="contact-info">
            <div class="info-item">
                <h3>Our Boutique</h3>
                <p>Gulberg III, Lahore, Pakistan</p>
            </div>
            <div class="info-item">
                <h3>Email Us</h3>
                <p>hello@shewalk.com</p>
            </div>
            <div class="info-item">
                <h3>Call Us</h3>
                <p>+92 300 1234567</p>
            </div>
            <div class="info-socials">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-pinterest"></i></a>
            </div>
        </div>
    </div>
</div>


   <footer class="main-footer">
    <div class="footer-container">
        <div class="footer-column branding">
            <h2 class="footer-logo">SheWalk</h2>
            <p>Luxury women's heels crafted with precision and passion. Each pair is designed to elevate your style and confidence.</p>
        </div>

        <div class="footer-column">
            <h3>QUICK LINKS</h3>
            <ul>
                <li><a href="#">Shop Collection</a></li>
                <li><a href="#">Our Story</a></li>
                <li><a href="#">Contact Us</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h3>CUSTOMER SERVICE</h3>
            <ul>
                <li><a href="#">Shipping Info</a></li>
                <li><a href="#">Returns</a></li>
                <li><a href="#">Size Guide</a></li>
                <li><a href="#">FAQ</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 SheWalk. All rights reserve.</p>
    </div>
</footer>

<script src="script.js"></script>

</body>
</html>
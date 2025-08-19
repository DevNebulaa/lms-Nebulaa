<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Learnify</title>
    <!-- Corrected the path of the CSS file -->
    <link rel="stylesheet" href="/css/contact us.css">
</head>
<body>
    <header>
        <div class="navbar">
            <h1 class="logo">Learnify</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="courses.php">Courses</a></li>
                    <li><a href="features.php">Features</a></li>
                    <li><a href="review.php">Reviews</a></li>
                    <li><a href="contact.php" class="active">Contact Us</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="contact-section">
        <h2>Contact Us</h2>
        <p>We’d love to hear from you! Reach out with any questions, feedback, or support needs, and our team will be happy to assist you.</p>

        <div class="contact-container">
            <div class="contact-info">
                <h3>Get in Touch</h3>
                <p><strong>Address:</strong> 123 Learnify Lane, New Delhi, India</p>
                <p><strong>Email:</strong> support@learnify.com</p>
                <p><strong>Phone:</strong> +91 9876543210</p>
            </div>

            <div class="contact-form">
                <h3>Send Us a Message</h3>
                <!-- Action attribute is now correctly set -->
                <form action="contact_us.php" method="POST">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required placeholder="Your name">

                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required placeholder="Your email">

                    <label for="subject">Subject:</label>
                    <input type="text" id="subject" name="subject" required placeholder="Subject">

                    <label for="message">Message:</label>
                    <textarea id="message" name="message" rows="5" required placeholder="Write your message here..."></textarea>

                    <button type="submit">Send Message</button>
                </form>
            </div>
        </div>

        <div class="map-container">
            <h3>Our Location</h3>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3105.090402602801!2d77.2167213!3d28.6139391!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd4e0bbf5d7d%3A0xa1e6ba7e31bb79cd!2sNew%20Delhi%2C%20Delhi%2C%20India!5e0!3m2!1sen!2sin!4v1602755593512!5m2!1sen!2sin" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 Learnify. All Rights Reserved.</p>
    </footer>
</body>
</html>

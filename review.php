<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews - Learnify</title>
    <!-- Corrected the path of the CSS (check your file structure) -->
    <link rel="stylesheet" href="/css/reviews.css">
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
                    <li><a href="review.php" class="active">Reviews</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </nav>
        </div>.
    </header>

    <section class="reviews-section">
        <h2>What Our Students Say</h2>
        <p>Here’s what our students have to say about their experience at Learnify!</p>
        
        <div class="reviews-container">
            <div class="review-card">
                <h3>Rajesh Kumar</h3>
                <p>“The Web Development course was amazing! I was able to build my own website from scratch within a few weeks. Highly recommend!”</p>
            </div>
            <div class="review-card">
                <h3>Anjali Sharma</h3>
                <p>“Learnify’s Data Science course is incredibly detailed and practical. It helped me land my first job in data analytics!”</p>
            </div>
            <div class="review-card">
                <h3>Ravi Patel</h3>
                <p>“The Digital Marketing course taught me everything I needed to know about SEO and social media marketing. Great learning experience!”</p>
            </div>
            <div class="review-card">
                <h3>Neha Gupta</h3>
                <p>“Loved the Mobile App Development course. I created my first Android app with no prior experience. Fantastic resources and support.”</p>
            </div>
        </div>

        <!-- Review Submission Form -->
        <div class="review-form">
            <h2>Submit Your Review</h2>
            <!-- Corrected the form action (you should specify a valid server-side script) -->
            <form action="submit_review.php" method="POST">
                <label for="name">Name:</label>
                <input type="text" id="Name" name="name" required placeholder="Enter your name">
                
                <label for="course">Course:</label>
                <select id="Course" name="course" required>
                    <option value="Web Development">Web Development</option>
                    <option value="Data Science">Data Science</option>
                    <option value="Digital Marketing">Digital Marketing</option>
                    <option value="Graphic Design">Graphic Design</option>
                    <option value="Mobile App Development">Mobile App Development</option>
                    <option value="Cybersecurity Basics">Cybersecurity Basics</option>
                </select>
                
                <label for="review">Review:</label>
                <textarea id="Review" name="review" rows="4" required placeholder="Write your review here..."></textarea>
                
                <button type="submit">Submit Review</button>
            </form>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 Learnify. All Rights Reserved.</p>
    </footer>
</body>
</html>

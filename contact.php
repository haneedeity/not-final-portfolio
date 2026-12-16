<?php
require_once 'includes/functions.php';
$page_title = "Contact Us";
include 'includes/header.php';
?>

<main>
    <section class="section-b">
        <div class="set-container hero-section">
            <h2 class="title text-light">Contact Us</h2>
            <p class="sub-title text-light">We would Be Happy To Assist You</p>
        </div>
    </section>

    <section class="contact-bg">
        <div class="set-container">
            <h2 class="section-title">Message Us</h2>
            <div class="container">
                <div class="form-container">
                    <form action="process_contact.php" method="post">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>

                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" required></textarea>
                        </div>

                        <button type="submit" class="form-button">Send Message</button>
                    </form>
                </div>

                <div class="contact-info">
                    <h3>Contact Information</h3>
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <p>123 Main Street, Angeles City, Pampanga</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <p>+63 912 345 6789</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <p>info@cmpolicarpiodental.com</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <p>Monday - Saturday: 9:00 AM - 6:00 PM</p>
                        <p>Sunday: Closed</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?> 
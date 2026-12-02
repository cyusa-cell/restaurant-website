<?php
$page_title = "Contact Us";
include 'includes/header.php';
include 'includes/db_connect.php';

$success = false;
$error = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Server-side validation
    if (empty($customer_name) || strlen($customer_name) < 2) {
        $error = "Please enter a valid full name.";
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (empty($subject) || strlen($subject) < 3) {
        $error = "Please enter a subject.";
    } elseif (empty($message) || strlen($message) < 10) {
        $error = "Please enter a message (at least 10 characters).";
    } else {
        // Insert into database using prepared statement
        $stmt = $conn->prepare("INSERT INTO messages (customer_name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $customer_name, $email, $subject, $message);

        if ($stmt->execute()) {
            $success = true;
        } else {
            $error = "Sorry, something went wrong. Please try again later.";
        }
        $stmt->close();
    }
}
?>

<section class="container">
    <div class="section-title">
        <h2>Contact Us</h2>
        <p style="color: #666;">We would love to hear from you. Send us a message or visit us!</p>
    </div>

    <div class="contact-grid">
        <!-- Contact Information -->
        <div class="contact-info">
            <h3>Get in Touch</h3>
            
            <div class="contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <strong>Address</strong><br>
                    KN 4 Ave, Nyarugenge<br>
                    Kigali, Rwanda
                </div>
            </div>

            <div class="contact-item">
                <i class="fas fa-phone"></i>
                <div>
                    <strong>Phone</strong><br>
                    +250 788 123 456<br>
                    +250 722 987 654
                </div>
            </div>

            <div class="contact-item">
                <i class="fas fa-envelope"></i>
                <div>
                    <strong>Email</strong><br>
                    info@kigaliflavors.rw<br>
                    reservations@kigaliflavors.rw
                </div>
            </div>

            <div class="contact-item">
                <i class="fas fa-clock"></i>
                <div>
                    <strong>Opening Hours</strong><br>
                    Mon – Fri: 11:00 – 22:00<br>
                    Sat – Sun: 10:00 – 23:00
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="form-container" style="margin: 0;">
            <?php if ($success): ?>
                <div class="success-message">
                    <strong>Message Sent Successfully!</strong><br>
                    Thank you, <?php echo htmlspecialchars($customer_name); ?>. 
                    We have received your message and will get back to you as soon as possible.
                </div>
                <div class="text-center">
                    <a href="contact.php" class="btn">Send Another Message</a>
                </div>
            <?php else: ?>
                <?php if ($error): ?>
                    <div class="error-box"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form id="contactForm" method="POST" action="contact.php" novalidate>
                    <div class="form-group">
                        <label for="customer_name">Full Name *</label>
                        <input type="text" id="customer_name" name="customer_name" 
                               value="<?php echo isset($_POST['customer_name']) ? htmlspecialchars($_POST['customer_name']) : ''; ?>" 
                               required>
                        <span class="error-message"></span>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                               required>
                        <span class="error-message"></span>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" id="subject" name="subject" 
                               value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>" 
                               required>
                        <span class="error-message"></span>
                    </div>

                    <div class="form-group">
                        <label for="message">Your Message *</label>
                        <textarea id="message" name="message" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        <span class="error-message"></span>
                    </div>

                    <button type="submit" class="btn" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
$conn->close();
include 'includes/footer.php';
?>

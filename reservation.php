<?php
$page_title = "Table Reservation";
include 'includes/header.php';
include 'includes/db_connect.php';

$success = false;
$error = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $reservation_date = $_POST['reservation_date'] ?? '';
    $reservation_time = $_POST['reservation_time'] ?? '';
    $guests = intval($_POST['guests'] ?? 0);

    // Server-side validation
    if (empty($customer_name) || strlen($customer_name) < 2) {
        $error = "Please enter a valid full name.";
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (empty($phone) || strlen(preg_replace('/\D/', '', $phone)) < 9) {
        $error = "Please enter a valid phone number.";
    } elseif (empty($reservation_date) || empty($reservation_time)) {
        $error = "Please select both date and time.";
    } elseif ($guests < 1 || $guests > 20) {
        $error = "Number of guests must be between 1 and 20.";
    } else {
        // Check if date is not in the past
        $today = date('Y-m-d');
        if ($reservation_date < $today) {
            $error = "Reservation date cannot be in the past.";
        } else {
            // Insert into database using prepared statement
            $stmt = $conn->prepare("INSERT INTO reservations (customer_name, email, phone, reservation_date, reservation_time, guests) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssi", $customer_name, $email, $phone, $reservation_date, $reservation_time, $guests);

            if ($stmt->execute()) {
                $success = true;
            } else {
                $error = "Sorry, something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }
}
?>

<section class="container">
    <div class="section-title">
        <h2>Table Reservation</h2>
        <p style="color: #666;">Reserve your table and enjoy a wonderful dining experience with us.</p>
    </div>

    <div class="form-container">
        <?php if ($success): ?>
            <div class="success-message">
                <strong>Reservation Successful!</strong><br>
                Thank you, <?php echo htmlspecialchars($customer_name); ?>. Your table for 
                <?php echo $guests; ?> guest(s) on 
                <?php echo date('F j, Y', strtotime($reservation_date)); ?> at 
                <?php echo date('g:i A', strtotime($reservation_time)); ?> has been booked.
                We look forward to welcoming you!
            </div>
            <div class="text-center">
                <a href="index.php" class="btn">Back to Home</a>
            </div>
        <?php else: ?>
            <?php if ($error): ?>
                <div class="error-box"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form id="reservationForm" method="POST" action="reservation.php" novalidate>
                <div class="form-group">
                    <label for="customer_name">Full Name *</label>
                    <input type="text" id="customer_name" name="customer_name" 
                           value="<?php echo isset($_POST['customer_name']) ? htmlspecialchars($_POST['customer_name']) : ''; ?>" 
                           required>
                    <span class="error-message"></span>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                               required>
                        <span class="error-message"></span>
                    </div>
                    <div class="form-group">
                        <label for="phone">Telephone Number *</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" 
                               placeholder="+250 7XX XXX XXX" required>
                        <span class="error-message"></span>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="reservation_date">Reservation Date *</label>
                        <input type="date" id="reservation_date" name="reservation_date" 
                               value="<?php echo isset($_POST['reservation_date']) ? htmlspecialchars($_POST['reservation_date']) : ''; ?>" 
                               required>
                        <span class="error-message"></span>
                    </div>
                    <div class="form-group">
                        <label for="reservation_time">Reservation Time *</label>
                        <input type="time" id="reservation_time" name="reservation_time" 
                               value="<?php echo isset($_POST['reservation_time']) ? htmlspecialchars($_POST['reservation_time']) : ''; ?>" 
                               required>
                        <span class="error-message"></span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="guests">Number of Guests *</label>
                    <input type="number" id="guests" name="guests" min="1" max="20" 
                           value="<?php echo isset($_POST['guests']) ? htmlspecialchars($_POST['guests']) : '2'; ?>" 
                           required>
                    <span class="error-message"></span>
                </div>

                <button type="submit" class="btn" style="width: 100%; margin-top: 0.5rem;">
                    <i class="fas fa-calendar-check"></i> Confirm Reservation
                </button>
            </form>
        <?php endif; ?>
    </div>
</section>

<?php
$conn->close();
include 'includes/footer.php';
?>

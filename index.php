<?php
include 'includes/config.php';
$pageTitle = "Contact Us";
include 'includes/header.php';

$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validation
    if (empty($name)) $errors[] = "Name is required";
    if (empty($email)) $errors[] = "Email is required";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if (empty($subject)) $errors[] = "Subject is required";
    if (empty($message)) $errors[] = "Message is required";

    // If no errors, save to database
    if (empty($errors)) {
        try {
            $query = "INSERT INTO contact_submissions (name, email, subject, message) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$name, $email, $subject, $message]);
            $success = true;
        } catch (PDOException $e) {
            $errors[] = "Error saving submission: " . $e->getMessage();
        }
    }
}
?>

<div class="contact-container">
    <div class="contact-info">
        <h2>Get In Touch</h2>
        <p>We'd love to hear from you! Send us a message and we'll respond as soon as possible</p>

        <div style="margin: 2rem 0;">
            <h3>Contact Information</h3>
            <p>📧 contact@example.com</p>
            <p>📞 +1 (555) 123-4567</p>
            <p>📍 123 Business Street, City, State 12345</p>
        </div>

        <div class="contact-form-container">
            <?php if ($success): ?>
                <div class="alert success">
                    <p>Thank you for your message! We'll get back to you soon.</p>
                </div>
            <?php endif; ?>

            <?php if(!empty($errors)): ?>
                <div class="alert error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form class="contact-form" method="POST" action="">
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="subject">Subject *</label>
                    <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea name="message" id="message" rows="5" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit" class="btn">Send Message</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php';
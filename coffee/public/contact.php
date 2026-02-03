<?php


$pageTitle = 'Contact Us';
$pageDescription = 'Get in touch with us. Visit our store or send us a message.';

require_once dirname(__DIR__) . '/includes/header.php';

$success = false;
$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');


        if (empty($name) || empty($email) || empty($message)) {
            $error = 'Please fill in all required fields.';
        } elseif (!validateEmail($email)) {
            $error = 'Please enter a valid email address.';
        } else {

            try {
                $pdo = getDbConnection();
                $stmt = $pdo->prepare(
                    "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)"
                );
                $stmt->execute([$name, $email, $subject, $message]);
                $success = true;
            } catch (Exception $e) {
                error_log("Contact form error: " . $e->getMessage());
                $error = 'An error occurred. Please try again later.';
            }
        }
    }
}
?>


<div class="page-header">
    <div class="container">
        <h1 class="page-title">Contact Us</h1>
        <nav class="breadcrumb">
            <a href="<?= WEB_ROOT ?>/public/index.php">Home</a>
            <span>/</span>
            <span>Contact</span>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="contact-grid">

            <div class="contact-info">
                <h3 style="margin-bottom: var(--space-6);">Get In Touch</h3>
                <p style="color: var(--color-gray-600); margin-bottom: var(--space-8);">
                    We'd love to hear from you! Whether you have a question about our menu,
                    want to place a bulk order, or just want to say hello, feel free to reach out.
                </p>

                <div class="contact-item">
                    <div class="contact-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                    </div>
                    <div>
                        <h4>Visit Us</h4>
                        <p>Brew and Beans</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path
                                d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z" />
                        </svg>
                    </div>
                    <div>
                        <h4>Call Us</h4>
                        <p>9840600376</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                            <polyline points="22,6 12,13 2,6" />
                        </svg>
                    </div>
                    <div>
                        <h4>Email Us</h4>
                        <p>nikista08@gmail.com</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                    </div>
                    <div>
                        <h4>Opening Hours</h4>
                        <p>Monday - Friday: 7AM - 9PM<br>
                            Saturday - Sunday: 8AM - 10PM</p>
                    </div>
                </div>
            </div>


            <div class="contact-form">
                <h3 style="margin-bottom: var(--space-6);">Send Us a Message</h3>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <strong>Thank you!</strong> Your message has been sent successfully. We'll get back to you soon.
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <?= h($error) ?>
                    </div>
                <?php endif; ?>

                <?php if (!$success): ?>
                    <form method="POST" action="">
                        <?= csrfField() ?>

                        <div class="form-group">
                            <label class="form-label" for="name">Your Name *</label>
                            <input type="text" id="name" name="name" class="form-input" placeholder="Name"
                                value="<?= h($_POST['name'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-input" placeholder="your@email.com"
                                value="<?= h($_POST['email'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" class="form-input" placeholder="How can we help?"
                                value="<?= h($_POST['subject'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="message">Your Message *</label>
                            <textarea id="message" name="message" class="form-input"
                                placeholder="Tell us what's on your mind..."
                                required><?= h($_POST['message'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                            Send Message
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <line x1="22" y1="2" x2="11" y2="13"></line>
                                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                            </svg>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
</section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
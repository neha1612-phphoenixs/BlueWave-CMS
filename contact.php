<?php
require_once __DIR__ . '/includes/functions.php';

$settings = getSiteSettings();
$successMessage = null;
$errorMessage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && filter_var($email, FILTER_VALIDATE_EMAIL) && $subject && $message) {
        $to = $settings['contact_email'];
        $headers = [
            'From' => sprintf('%s <%s>', $name, $email),
            'Reply-To' => $email,
            'Content-Type' => 'text/plain; charset=UTF-8',
        ];
        $mailBody = "New contact message from {$name} ({$email})\n\nSubject: {$subject}\n\n{$message}";

        if (@mail($to, $subject, $mailBody, $headers)) {
            $successMessage = 'Thank you for reaching out! We will respond shortly.';
        } else {
            $errorMessage = 'Oops! Something went wrong while sending your message. Please try again later.';
        }
    } else {
        $errorMessage = 'Please fill in all the fields with valid information.';
    }
}

include __DIR__ . '/includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <h1 class="fw-semibold mb-3">Contact Us</h1>
                <p class="text-muted mb-4">
                    We would love to hear from you. Fill out the form and our team will get back to you as soon as possible.
                </p>

                <?php if ($successMessage): ?>
                    <div class="alert alert-success"><?= e($successMessage); ?></div>
                <?php elseif ($errorMessage): ?>
                    <div class="alert alert-danger"><?= e($errorMessage); ?></div>
                <?php endif; ?>

                <form method="post" class="contact-form shadow-sm p-4 rounded bg-white">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="name" class="form-label fw-medium">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="col-12">
                            <label for="email" class="form-label fw-medium">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="col-12">
                            <label for="subject" class="form-label fw-medium">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                        </div>
                        <div class="col-12">
                            <label for="message" class="form-label fw-medium">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-theme w-100">
                                Send Message <i class="fa-solid fa-paper-plane ms-2"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-5 offset-lg-1">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-semibold mb-4">Get in Touch</h5>
                        <p class="d-flex align-items-start gap-3">
                            <span class="icon-circle">
                                <i class="fa-solid fa-location-dot"></i>
                            </span>
                            <?= e($settings['address']); ?>
                        </p>
                        <p class="d-flex align-items-start gap-3">
                            <span class="icon-circle">
                                <i class="fa-solid fa-phone"></i>
                            </span>
                            <?= e($settings['contact_phone']); ?>
                        </p>
                        <p class="d-flex align-items-start gap-3">
                            <span class="icon-circle">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <?= e($settings['contact_email']); ?>
                        </p>
                        <div class="mt-4">
                            <h6 class="fw-semibold mb-3">Connect with us</h6>
                            <div class="d-flex gap-3">
                                <?php foreach ($settings['social'] as $network => $url): ?>
                                    <a href="<?= e($url); ?>" class="btn btn-outline-theme btn-sm" target="_blank" rel="noopener">
                                        <i class="fa-brands fa-<?= e($network); ?>"></i>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3023.9353629135075!2d-73.98166732380417!3d40.75800573508907!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25854f24f21b7%3A0xf2f158b3b2a644d!2sTimes%20Square!5e0!3m2!1sen!2sus!4v1731240000000!5m2!1sen!2sus" class="w-100 rounded shadow-sm map-embed" height="300" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>


<?php

$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $con = new mysqli("localhost", "root", "", "creditcrmdb");
    if ($con->connect_error) {
        $errorMessage = 'Database connection failed.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if ($name === '' || $email === '' || $message === '') {
            $errorMessage = 'Please complete all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorMessage = 'Please enter a valid email address.';
        } else {
            $stmt = $con->prepare("INSERT INTO contact_messages (name, email, message, status) VALUES (?, ?, ?, 'New')");
            $stmt->bind_param("sss", $name, $email, $message);

            if ($stmt->execute()) {
                $successMessage = 'Your message has been sent successfully.';
            } else {
                $errorMessage = 'Unable to send your message right now.';
            }

            $stmt->close();
        }

        $con->close();
    }
}

include_once("header.php");
?>
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <h1 class="display-4 animated slideInDown mb-4">Contact Us</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <h1 class="display-6 mb-4 text-center">Contact Us</h1>
                    <p class="text-center mb-4">Get in touch with us for more information or to schedule a demo of CreditCRM.</p>

                    <?php if ($successMessage !== ''): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>
                    <?php if ($errorMessage !== ''): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>

                    <form action="contact.php" method="post">
                        <div class="mb-4">
                            <label for="name" class="form-label">Your Name</label>
                            <input type="text" class="form-control form-control-lg custom-input" id="name" name="name" placeholder="Enter your name" required>
                        </div>
                        <div class="mb-4">
                            <label for="email" class="form-label">Your Email</label>
                            <input type="email" class="form-control form-control-lg custom-input" id="email" name="email" placeholder="Enter your email" required>
                        </div>
                        <div class="mb-4">
                            <label for="message" class="form-label">Your Message</label>
                            <textarea class="form-control form-control-lg custom-input" id="message" name="message" rows="6" placeholder="Write your message here..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 custom-button" name="submit">Submit</button>
                    </form>
                </div>

                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <img src="./img/Contact.jpg" alt="Contact Us" class="img-fluid rounded shadow-sm">
                </div>
            </div>
        </div>
    </div>
<?php
include_once("footer.php");

<?php
include 'includes/header.php';

// Database Connection
include 'includes/db.php';

$msg = "";
if (isset($_POST['submit'])) {
    // Sanitize input
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);

    // Prepare SQL Insert
    $sql = "INSERT INTO messages (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";

    if ($conn->query($sql) === TRUE) {
        $msg = "<div class='alert alert-success bg-opacity-10 text-success border-success border-opacity-25'>Message sent successfully! I'll get back to you soon.</div>";
    } else {
        $msg = "<div class='alert alert-danger bg-opacity-10 text-danger border-danger border-opacity-25'>Error: " . $conn->error . "</div>";
    }
}
?>

<!-- Page Header -->
<section class="section-padding pb-0" style="padding-top: 150px;">
    <div class="container text-center">
        <h1 class="display-3 fw-bold mb-4">Get in <span class="text-gradient-primary">Touch</span></h1>
        <p class="lead text-muted mx-auto" style="max-width: 700px;">
            Have a project in mind or just want to say hi? I'd love to hear from you.
        </p>
    </div>
</section>

<!-- Contact Section -->
<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Info -->
            <div class="col-lg-5" data-aos="fade-right">
                <h3 class="mb-4">Contact Information</h3>
                <p class="text-muted mb-5">
                    Feel free to reach out via email or phone. I am available for internships and freelance projects.
                </p>

                <div class="glass-panel p-3 mb-4 d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3"
                        style="width: 50px; height: 50px;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 text-muted">Email</h6>
                        <a href="mailto:masiyvad07@gmail.com" class="text-white fw-bold">masiyvad07@gmail.com</a>
                    </div>
                </div>

                <div class="glass-panel p-3 mb-4 d-flex align-items-center">
                    <div class="bg-accent bg-opacity-10 text-accent rounded-circle d-flex align-items-center justify-content-center me-3"
                        style="width: 50px; height: 50px;">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 text-muted">Phone</h6>
                        <a href="tel:+918160976020" class="text-white fw-bold">+91 8160976020</a>
                    </div>
                </div>

                <div class="glass-panel p-3 mb-4 d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center me-3"
                        style="width: 50px; height: 50px;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 text-muted">Location</h6>
                        <span class="text-white fw-bold">Ahmedabad, India</span>
                    </div>
                </div>

                <div class="d-flex gap-3 mt-4">
                    <a href="https://github.com/DAKSHM77" target="_blank" class="btn btn-outline-glass"><i
                            class="fab fa-github me-2"></i> GitHub</a>
                    <a href="https://www.linkedin.com/in/dakshmasiyava" target="_blank" class="btn btn-outline-glass"><i
                            class="fab fa-linkedin me-2"></i> LinkedIn</a>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7" data-aos="fade-left">
                <div class="glass-panel p-5">
                    <?php echo $msg; ?>
                    <form action="" method="POST">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="text-muted mb-2">Name</label>
                                <input type="text" name="name" class="form-control form-control-glass" required>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted mb-2">Email</label>
                                <input type="email" name="email" class="form-control form-control-glass" required>
                            </div>
                            <div class="col-12">
                                <label class="text-muted mb-2">Subject</label>
                                <input type="text" name="subject" class="form-control form-control-glass" required>
                            </div>
                            <div class="col-12">
                                <label class="text-muted mb-2">Message</label>
                                <textarea name="message" rows="5" class="form-control form-control-glass"
                                    required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" name="submit" class="btn btn-primary-glass w-100">Send
                                    Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
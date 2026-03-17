<?php include '../includes/header.php'; ?>

<section class="min-vh-50 d-flex align-items-center position-relative overflow-hidden pt-5 mt-5">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h6 class="text-white ls-2 text-uppercase mb-3">Services</h6>
                <h1 class="display-3 text-white fw-bold mb-4">Consultation</h1>
                <p class="lead text-muted mb-4">
                    Expert advice to help you make informed decisions about your digital presence.
                </p>
                <a href="<?php echo $base_url; ?>contact.php" class="btn btn-neon">Book a Session</a>
            </div>
        </div>
    </div>
    <div class="glow-blob" style="opacity: 0.15; top: 0; right: 0;"></div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <div class="glass-card p-4">
                    <h4 class="text-white mb-4">Topics</h4>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-3 border-bottom border-secondary border-opacity-10 pb-2">Code Review</li>
                        <li class="mb-3 border-bottom border-secondary border-opacity-10 pb-2">UX Audit</li>
                        <li class="mb-3 border-bottom border-secondary border-opacity-10 pb-2">Tech Stack Strategy</li>
                        <li class="mb-3 border-bottom border-secondary border-opacity-10 pb-2">Career Guidance</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-8">
                <h3 class="text-white mb-4">Let's Solve Problems</h3>
                <p class="text-muted mb-5">Sometimes you just need a second pair of eyes or a fresh perspective. I bring
                    my experience to helps you overcome blockers and optimize your workflow.</p>

                <div class="glass-card p-5 text-center">
                    <h2 class="text-white mb-3">Hourly Rate: $50</h2>
                    <p class="text-muted">Available for video calls via Zoom or Google Meet.</p>
                    <a href="<?php echo $base_url; ?>contact.php"
                        class="btn btn-outline-light rounded-pill mt-3">Contact to Schedule</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
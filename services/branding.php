<?php include '../includes/header.php'; ?>

<section class="min-vh-50 d-flex align-items-center position-relative overflow-hidden pt-5 mt-5">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h6 class="text-neon-magenta ls-2 text-uppercase mb-3">Services</h6>
                <h1 class="display-3 text-white fw-bold mb-4">Branding</h1>
                <p class="lead text-muted mb-4">
                    Defining your visual identity to make a lasting impact.
                </p>
                <a href="<?php echo $base_url; ?>contact.php" class="btn btn-neon">Start a Project</a>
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
                    <h4 class="text-white mb-4">Deliverables</h4>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-3 border-bottom border-secondary border-opacity-10 pb-2">Logo Packages</li>
                        <li class="mb-3 border-bottom border-secondary border-opacity-10 pb-2">Brand Guidelines</li>
                        <li class="mb-3 border-bottom border-secondary border-opacity-10 pb-2">Typography Selection</li>
                        <li class="mb-3 border-bottom border-secondary border-opacity-10 pb-2">Color Palettes</li>
                        <li class="mb-3">Social Media Assets</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-8">
                <h3 class="text-white mb-4">Building a Brand</h3>
                <p class="text-muted mb-5">Your brand is more than just a logo. It's the feeling people get when they
                    interact with your business.</p>

                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="p-4 border border-secondary border-opacity-25 rounded mb-3">
                            <i class="fas fa-fingerprint fa-2x text-white"></i>
                        </div>
                        <h5 class="text-white">Unique</h5>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="p-4 border border-secondary border-opacity-25 rounded mb-3">
                            <i class="fas fa-infinity fa-2x text-white"></i>
                        </div>
                        <h5 class="text-white">Consistent</h5>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="p-4 border border-secondary border-opacity-25 rounded mb-3">
                            <i class="fas fa-heart fa-2x text-white"></i>
                        </div>
                        <h5 class="text-white">Memorable</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
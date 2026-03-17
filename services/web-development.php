<?php include '../includes/header.php'; ?>

<section class="min-vh-50 d-flex align-items-center position-relative overflow-hidden pt-5 mt-5">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h6 class="text-neon-violet ls-2 text-uppercase mb-3">Services</h6>
                <h1 class="display-3 text-white fw-bold mb-4">Web Development</h1>
                <p class="lead text-muted mb-4">
                    Building robust, scalable, and high-performance websites and applications.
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
                    <h4 class="text-white mb-4">Tech Stack</h4>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-dark border border-secondary fw-normal p-2">HTML5</span>
                        <span class="badge bg-dark border border-secondary fw-normal p-2">CSS3</span>
                        <span class="badge bg-dark border border-secondary fw-normal p-2">JavaScript</span>
                        <span class="badge bg-dark border border-secondary fw-normal p-2">PHP</span>
                        <span class="badge bg-dark border border-secondary fw-normal p-2">MySQL</span>
                        <span class="badge bg-dark border border-secondary fw-normal p-2">React</span>
                        <span class="badge bg-dark border border-secondary fw-normal p-2">WordPress</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <h3 class="text-white mb-4">Development Standards</h3>
                <p class="text-muted mb-5">
                    I write clean, semantic code that is easy to maintain and scale. Performance and accessibility are
                    at the forefront of every project.
                </p>

                <div class="glass-card p-4 mb-3">
                    <h5 class="text-white"><i class="fas fa-mobile-alt text-neon-cyan me-3"></i>Responsive Design</h5>
                    <p class="text-muted mb-0 ms-5 ps-1">Websites that look and function perfectly on desktops, tablets,
                        and phones.</p>
                </div>

                <div class="glass-card p-4 mb-3">
                    <h5 class="text-white"><i class="fas fa-rocket text-neon-violet me-3"></i>Performance</h5>
                    <p class="text-muted mb-0 ms-5 ps-1">Optimized assets and code for lightning-fast loading speeds.
                    </p>
                </div>

                <div class="glass-card p-4 mb-3">
                    <h5 class="text-white"><i class="fas fa-search text-neon-magenta me-3"></i>SEO Friendly</h5>
                    <p class="text-muted mb-0 ms-5 ps-1">Built with search engine best practices in mind to improve
                        visibility.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
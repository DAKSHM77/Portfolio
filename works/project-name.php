<?php include '../includes/header.php'; ?>

<!-- Project Hero -->
<section class="min-vh-50 d-flex align-items-center justify-content-center position-relative overflow-hidden pt-5 mt-5">
    <div class="container text-center py-5">
        <h6 class="text-neon-cyan ls-2 text-uppercase mb-3">Case Study</h6>
        <h1 class="display-3 text-white fw-bold mb-4">E-Commerce Redesign</h1>
        <p class="lead text-muted mx-auto" style="max-width: 700px;">
            A complete overhaul of a legacy e-commerce platform, focusing on user experience, mobile responsiveness, and
            conversion optimization.
        </p>
        <div class="mt-4">
            <span class="badge border border-secondary text-white fw-normal px-3 py-2 bg-transparent">Web Design</span>
            <span class="badge border border-secondary text-white fw-normal px-3 py-2 bg-transparent">Development</span>
            <span class="badge border border-secondary text-white fw-normal px-3 py-2 bg-transparent">Strategy</span>
        </div>
    </div>
    <div class="glow-blob" style="opacity: 0.1; top: 0;"></div>
</section>

<!-- Project Visual -->
<section class="pb-5">
    <div class="container">
        <img src="https://via.placeholder.com/1200x600/111/fff?text=Project+Hero+Shot"
            class="img-fluid rounded-4 shadow-lg border border-secondary border-opacity-25 w-100" alt="Project Hero">
    </div>
</section>

<!-- Content -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="glass-card p-5 mb-5">
                    <h3 class="text-white mb-4">Overview</h3>
                    <p class="text-muted mb-4">
                        The client approached me with an outdated website that was struggling to convert mobile
                        visitors. The goal was to create a seamless shopping experience that reflected their premium
                        brand identity.
                    </p>

                    <h4 class="text-white mt-5 mb-3">The Challenge</h4>
                    <p class="text-muted mb-4">
                        Legacy codebases, slow load times, and a confusing navigation structure were the main hurdles.
                        We needed to migrate to a modern stack without losing SEO rankings.
                    </p>

                    <h4 class="text-white mt-5 mb-3">The Solution</h4>
                    <p class="text-muted mb-4">
                        I implemented a headless architecture using React and Shopify. This allowed for lightning-fast
                        page loads and complete design freedom.
                    </p>

                    <div class="row g-4 mt-4">
                        <div class="col-md-6">
                            <h5 class="text-white mb-3">Tools Used</h5>
                            <ul class="list-unstyled text-muted">
                                <li class="mb-2"><i class="fas fa-check text-neon-cyan me-2"></i>React.js</li>
                                <li class="mb-2"><i class="fas fa-check text-neon-cyan me-2"></i>Tailwind CSS</li>
                                <li class="mb-2"><i class="fas fa-check text-neon-cyan me-2"></i>Shopify API</li>
                                <li class="mb-2"><i class="fas fa-check text-neon-cyan me-2"></i>Figma</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-white mb-3">The Outcome</h5>
                            <ul class="list-unstyled text-muted">
                                <li class="mb-2"><i class="fas fa-chart-line text-neon-violet me-2"></i>40% Increase in
                                    Mobile Sales</li>
                                <li class="mb-2"><i class="fas fa-tachometer-alt text-neon-violet me-2"></i>2x Faster
                                    Load Time</li>
                                <li class="mb-2"><i class="fas fa-smile text-neon-violet me-2"></i>Improved User
                                    Feedback</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="d-flex justify-content-between">
                    <a href="<?php echo $base_url; ?>works.php" class="text-white text-decoration-none"><i
                            class="fas fa-arrow-left me-2"></i>
                        Back to Works</a>
                    <a href="#" class="text-white text-decoration-none">Next Project <i
                            class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
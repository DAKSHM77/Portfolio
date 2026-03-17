<?php include 'includes/header.php'; ?>

<section class="min-vh-100 d-flex flex-column align-items-center justify-content-center text-center">
    <h1 class="display-1 fw-bold text-gradient mb-0" style="font-size: 10rem;">404</h1>
    <h2 class="text-white mb-4">Page Not Found</h2>
    <p class="text-muted mb-5">The page you are looking for might have been removed or temporarily unavailable.</p>
    <a href="<?php echo $base_url; ?>index.php" class="btn btn-neon">Back to Home</a>

    <!-- Background Glow -->
    <div class="glow-blob"
        style="top: 50%; left: 50%; transform: translate(-50%, -50%); opacity: 0.1; width: 600px; height: 600px;"></div>
</section>

<?php include 'includes/footer.php'; ?>
<!-- Footer -->
<footer class="py-5"
    style="border-top: 1px solid var(--glass-border); background: rgba(0,0,0,0.4); backdrop-filter: blur(10px);">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h4 class="text-white mb-3">Daksh<span class="text-primary">.dev</span></h4>
                <p class="text-muted">
                    Aspiring Web Developer & IT Student at L.D. College of Engineering.
                    Building scalable, interactive, and modern web solutions.
                </p>
            </div>
            <div class="col-md-2 offset-md-1">
                <h5 class="text-white mb-3">Menu</h5>
                <ul class="list-unstyled">
                    <li><a href="<?php echo $base_url; ?>index.php" class="text-muted hover-white">Home</a></li>
                    <li><a href="<?php echo $base_url; ?>about.php" class="text-muted hover-white">About</a></li>
                    <li><a href="<?php echo $base_url; ?>services.php" class="text-muted hover-white">Services</a></li>
                </ul>
            </div>
            <div class="col-md-2">
                <h5 class="text-white mb-3">Portfolio</h5>
                <ul class="list-unstyled">
                    <li><a href="<?php echo $base_url; ?>projects.php" class="text-muted hover-white">Projects</a></li>
                    <li><a href="<?php echo $base_url; ?>skills.php" class="text-muted hover-white">Skills</a></li>
                    <li><a href="<?php echo $base_url; ?>contact.php" class="text-muted hover-white">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-2">
                <h5 class="text-white mb-3">Socials</h5>
                <div class="d-flex gap-3">
                    <a href="https://github.com/DAKSHM77" target="_blank" class="text-muted hover-primary"><i
                            class="fab fa-github fa-lg"></i></a>
                    <a href="https://www.linkedin.com/in/dakshmasiyava" target="_blank"
                        class="text-muted hover-primary"><i class="fab fa-linkedin fa-lg"></i></a>
                    <a href="#" class="text-muted hover-primary"><i class="fas fa-envelope fa-lg"></i></a>
                </div>
            </div>
        </div>
        <div class="row mt-5 pt-4 border-top border-secondary border-opacity-10">
            <div class="col-12 text-center">
                <small class="text-muted">&copy; <?php echo date('Y'); ?> Daksh Masiyava. All rights reserved.</small>
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AOS Animation -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<!-- Main JS -->
<script src="<?php echo $base_url; ?>assets/js/main.js?v=<?php echo time(); ?>"></script>
</body>

</html>
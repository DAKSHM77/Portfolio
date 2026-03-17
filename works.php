<?php include 'includes/header.php'; ?>

<section class="py-5 mt-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-down">
            <h5 class="text-neon-cyan ls-2 text-uppercase">My Portfolio</h5>
            <h1 class="display-3 text-white fw-bold">Recent Works</h1>
        </div>

        <!-- Filter Buttons -->
        <div class="d-flex justify-content-center flex-wrap gap-3 mb-5" data-aos="fade-up">
            <button class="btn btn-outline-light rounded-pill px-4 filter-btn active" data-filter="all">All</button>
            <button class="btn btn-outline-light rounded-pill px-4 filter-btn" data-filter="web">Web Dev</button>
            <button class="btn btn-outline-light rounded-pill px-4 filter-btn" data-filter="design">UI/UX
                Design</button>
            <button class="btn btn-outline-light rounded-pill px-4 filter-btn" data-filter="app">Mobile Apps</button>
        </div>

        <!-- Gallery Grid -->
        <div class="row g-4" id="portfolio-grid">

            <!-- Project 1 (Web) -->
            <div class="col-md-6 col-lg-4 portfolio-item web" data-aos="fade-up">
                <div class="glass-card p-0 overflow-hidden position-relative h-100 group-hover">
                    <img src="https://via.placeholder.com/800x600/111/fff?text=E-Commerce+Project"
                        class="img-fluid w-100 h-100 object-fit-cover transition-transform" alt="Project 1">
                    <div
                        class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-90 d-flex flex-column justify-content-center align-items-center opacity-0 group-hover-opacity transition-opacity p-4 text-center">
                        <h4 class="text-white mb-2">Modern E-Commerce</h4>
                        <p class="text-muted small mb-3">Full Stack • PHP • Stripe</p>
                        <a href="<?php echo $base_url; ?>works/project-name.php" class="btn btn-neon btn-sm">View Case Study</a>
                    </div>
                </div>
            </div>

            <!-- Project 2 (Design) -->
            <div class="col-md-6 col-lg-4 portfolio-item design" data-aos="fade-up" data-aos-delay="100">
                <div class="glass-card p-0 overflow-hidden position-relative h-100 group-hover">
                    <img src="https://via.placeholder.com/800x600/222/fff?text=Finance+App+UI"
                        class="img-fluid w-100 h-100 object-fit-cover transition-transform" alt="Project 2">
                    <div
                        class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-90 d-flex flex-column justify-content-center align-items-center opacity-0 group-hover-opacity transition-opacity p-4 text-center">
                        <h4 class="text-white mb-2">Finance Dashboard</h4>
                        <p class="text-muted small mb-3">UI/UX • Figma</p>
                        <a href="<?php echo $base_url; ?>works/project-name.php" class="btn btn-neon btn-sm">View Case Study</a>
                    </div>
                </div>
            </div>

            <!-- Project 3 (App) -->
            <div class="col-md-6 col-lg-4 portfolio-item app" data-aos="fade-up" data-aos-delay="200">
                <div class="glass-card p-0 overflow-hidden position-relative h-100 group-hover">
                    <img src="https://via.placeholder.com/800x600/333/fff?text=Fitness+Tracker"
                        class="img-fluid w-100 h-100 object-fit-cover transition-transform" alt="Project 3">
                    <div
                        class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-90 d-flex flex-column justify-content-center align-items-center opacity-0 group-hover-opacity transition-opacity p-4 text-center">
                        <h4 class="text-white mb-2">FitTrack App</h4>
                        <p class="text-muted small mb-3">Flutter • Firebase</p>
                        <a href="<?php echo $base_url; ?>works/project-name.php" class="btn btn-neon btn-sm">View Case Study</a>
                    </div>
                </div>
            </div>

            <!-- Project 4 (Web) -->
            <div class="col-md-6 col-lg-4 portfolio-item web" data-aos="fade-up">
                <div class="glass-card p-0 overflow-hidden position-relative h-100 group-hover">
                    <img src="https://via.placeholder.com/800x600/444/fff?text=Corporate+Website"
                        class="img-fluid w-100 h-100 object-fit-cover transition-transform" alt="Project 4">
                    <div
                        class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-90 d-flex flex-column justify-content-center align-items-center opacity-0 group-hover-opacity transition-opacity p-4 text-center">
                        <h4 class="text-white mb-2">TechCorp Agency</h4>
                        <p class="text-muted small mb-3">WordPress • Custom Theme</p>
                        <a href="<?php echo $base_url; ?>works/project-name.php" class="btn btn-neon btn-sm">View Case Study</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
    /* Page specific styles for overlay */
    .group-hover:hover .group-hover-opacity {
        opacity: 1 !important;
    }

    .group-hover:hover img {
        transform: scale(1.1);
    }

    .transition-transform {
        transition: transform 0.5s ease;
    }

    .transition-opacity {
        transition: opacity 0.3s ease;
    }

    .filter-btn.active {
        background-color: var(--neon-cyan);
        border-color: var(--neon-cyan);
        color: #000;
    }
</style>

<script>
    // Simple Filter Script inline to ensure it runs after elements load
    document.addEventListener("DOMContentLoaded", function () {
        const filterBtns = document.querySelectorAll('.filter-btn');
        const items = document.querySelectorAll('.portfolio-item');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const filterValue = btn.getAttribute('data-filter');

                items.forEach(item => {
                    if (filterValue === 'all' || item.classList.contains(filterValue)) {
                        item.style.display = 'block';
                        // Add simple animation
                        item.classList.add('animate__animated', 'animate__fadeIn');
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
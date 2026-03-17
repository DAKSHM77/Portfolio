<?php include 'includes/header.php'; ?>

<section class="py-5 mt-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-down">
            <h5 class="text-neon-cyan ls-2 text-uppercase">Insights</h5>
            <h1 class="display-3 text-white fw-bold">Latest Articles</h1>
        </div>

        <div class="row g-4">
            <!-- Article 1 -->
            <div class="col-md-4" data-aos="fade-up">
                <article class="glass-card h-100 p-0 overflow-hidden d-flex flex-column">
                    <div class="position-relative">
                        <img src="https://via.placeholder.com/800x500/111/fff?text=Code+Snippet"
                            class="w-100 object-fit-cover" height="200" alt="Blog 1">
                        <div
                            class="position-absolute bottom-0 start-0 bg-black text-white px-3 py-1 small m-3 rounded-pill border border-secondary">
                            Web Dev
                        </div>
                    </div>
                    <div class="p-4 flex-grow-1 d-flex flex-column">
                        <small class="text-neon-cyan mb-2">Jan 05, 2024</small>
                        <h4 class="text-white mb-3">Mastering CSS Grid in 2024</h4>
                        <p class="text-muted mb-4 small">A comprehensive guide to building complex layouts with just a
                            few lines of CSS code.</p>
                        <a href="<?php echo $base_url; ?>blog/post-title.php"
                            class="text-white mt-auto small text-decoration-none hover-underline">Read More &rarr;</a>
                    </div>
                </article>
            </div>

            <!-- Article 2 -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <article class="glass-card h-100 p-0 overflow-hidden d-flex flex-column">
                    <div class="position-relative">
                        <img src="https://via.placeholder.com/800x500/222/fff?text=UI+Design"
                            class="w-100 object-fit-cover" height="200" alt="Blog 2">
                        <div
                            class="position-absolute bottom-0 start-0 bg-black text-white px-3 py-1 small m-3 rounded-pill border border-secondary">
                            Design
                        </div>
                    </div>
                    <div class="p-4 flex-grow-1 d-flex flex-column">
                        <small class="text-neon-violet mb-2">Dec 28, 2023</small>
                        <h4 class="text-white mb-3">The Psychology of Colors in Design</h4>
                        <p class="text-muted mb-4 small">How choosing the right color palette can influence user
                            behavior and conversion rates.</p>
                        <a href="<?php echo $base_url; ?>blog/post-title.php"
                            class="text-white mt-auto small text-decoration-none hover-underline">Read More &rarr;</a>
                    </div>
                </article>
            </div>

            <!-- Article 3 -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <article class="glass-card h-100 p-0 overflow-hidden d-flex flex-column">
                    <div class="position-relative">
                        <img src="https://via.placeholder.com/800x500/333/fff?text=Dark+Mode"
                            class="w-100 object-fit-cover" height="200" alt="Blog 3">
                        <div
                            class="position-absolute bottom-0 start-0 bg-black text-white px-3 py-1 small m-3 rounded-pill border border-secondary">
                            Trends
                        </div>
                    </div>
                    <div class="p-4 flex-grow-1 d-flex flex-column">
                        <small class="text-neon-magenta mb-2">Dec 15, 2023</small>
                        <h4 class="text-white mb-3">Why Dark Mode is Essential</h4>
                        <p class="text-muted mb-4 small">It's not just a trend anymore. It's a necessity for
                            accessibility and user preference.</p>
                        <a href="<?php echo $base_url; ?>blog/post-title.php"
                            class="text-white mt-auto small text-decoration-none hover-underline">Read More &rarr;</a>
                    </div>
                </article>
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
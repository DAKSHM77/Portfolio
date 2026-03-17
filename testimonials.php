<?php include 'includes/header.php'; ?>

<section class="min-vh-100 d-flex align-items-center justify-content-center">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-down">
            <h5 class="text-neon-cyan ls-2 text-uppercase">Feedback</h5>
            <h1 class="display-3 text-white fw-bold">Testimonials</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="zoom-in">
                <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <!-- Review 1 -->
                        <div class="carousel-item active">
                            <div class="glass-card p-5 text-center mx-3">
                                <div class="mb-4">
                                    <img src="https://via.placeholder.com/100x100/333/fff?text=Client"
                                        class="rounded-circle border border-2 border-white shadow-lg" alt="Client 1">
                                </div>
                                <p class="lead text-white font-italic mb-4">"Alex is a rare find. He combines technical
                                    expertise with a keen eye for design. Our website traffic increased by 200% after
                                    the redesign."</p>
                                <h5 class="text-neon-cyan mb-1">Sarah Jenkins</h5>
                                <small class="text-muted text-uppercase ls-1">Marketing Director, TechFlow</small>
                            </div>
                        </div>

                        <!-- Review 2 -->
                        <div class="carousel-item">
                            <div class="glass-card p-5 text-center mx-3">
                                <div class="mb-4">
                                    <img src="https://via.placeholder.com/100x100/444/fff?text=Client"
                                        class="rounded-circle border border-2 border-white shadow-lg" alt="Client 2">
                                </div>
                                <p class="lead text-white font-italic mb-4">"The attention to detail in the animations
                                    and user flow is incredible. It feels like using a native app inside a browser."</p>
                                <h5 class="text-neon-violet mb-1">Michael Chang</h5>
                                <small class="text-muted text-uppercase ls-1">Founder, StartUp Inc</small>
                            </div>
                        </div>

                        <!-- Review 3 -->
                        <div class="carousel-item">
                            <div class="glass-card p-5 text-center mx-3">
                                <div class="mb-4">
                                    <img src="https://via.placeholder.com/100x100/555/fff?text=Mentor"
                                        class="rounded-circle border border-2 border-white shadow-lg" alt="Client 3">
                                </div>
                                <p class="lead text-white font-italic mb-4">"One of the most dedicated freshers I've
                                    mentored. His ability to learn new technologies and apply them practically is
                                    outstanding."</p>
                                <h5 class="text-neon-magenta mb-1">David Ross</h5>
                                <small class="text-muted text-uppercase ls-1">Senior Architect, Google</small>
                            </div>
                        </div>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon p-3 rounded-circle bg-dark bg-opacity-50"
                            aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon p-3 rounded-circle bg-dark bg-opacity-50"
                            aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
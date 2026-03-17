<?php include '../includes/header.php'; ?>

<section
    class="min-vh-50 d-flex align-items-end justify-content-center position-relative overflow-hidden pt-5 mt-5 pb-5">
    <div class="container text-center position-relative z-2">
        <span class="badge bg-neon-cyan text-dark mb-3">Web Development</span>
        <h1 class="display-3 text-white fw-bold mb-4">Mastering CSS Grid in 2024</h1>
        <div class="d-flex justify-content-center align-items-center gap-3 text-muted small">
            <span><i class="far fa-calendar me-2"></i> Jan 05, 2024</span>
            <span><i class="far fa-clock me-2"></i> 5 min read</span>
        </div>
    </div>
</section>

<section class="pb-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <img src="https://via.placeholder.com/1000x500/111/fff?text=Blog+Header"
                    class="img-fluid rounded-4 shadow-lg border border-secondary border-opacity-25 w-100 mb-5"
                    alt="Blog Hero">

                <div class="text-muted blog-content">
                    <p class="lead text-white mb-4">CSS Grid Layout is a two-dimensional layout system for the web. It
                        lets you lay out items in rows and columns. It has many features that make building complex
                        layouts straightforward.</p>

                    <h3 class="text-white mt-5 mb-3">Why Grid?</h3>
                    <p>Before Grid, we had to rely on floats, positioning, and inline-block hackery. Flexbox helped a
                        lot, but it's one-dimensional. Grid gives us the power to control both dimensions.</p>

                    <h3 class="text-white mt-5 mb-3">Basic Concepts</h3>
                    <p>A grid consists of a container and items. You define the columns and rows on the container, and
                        place the items inside.</p>

                    <div class="bg-dark p-4 rounded border border-secondary border-opacity-25 my-4">
                        <code class="text-neon-cyan">
                             .container {<br>
                             &nbsp;&nbsp;display: grid;<br>
                             &nbsp;&nbsp;grid-template-columns: 1fr 1fr 1fr;<br>
                             &nbsp;&nbsp;gap: 20px;<br>
                             }
                         </code>
                    </div>

                    <h3 class="text-white mt-5 mb-3">Conclusion</h3>
                    <p>CSS Grid is powerful. Combine it with Flexbox for smaller components, and you have a complete
                        layout system.</p>
                </div>

                <hr class="border-secondary border-opacity-25 my-5">

                <div class="d-flex justify-content-between align-items-center">
                    <a href="<?php echo $base_url; ?>blog.php" class="btn btn-outline-light rounded-pill btn-sm"><i
                            class="fas fa-arrow-left me-2"></i> All Posts</a>

                    <div class="d-flex gap-3">
                        <a href="#" class="text-muted hover-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-muted hover-white"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="text-muted hover-white"><i class="fab fa-facebook"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
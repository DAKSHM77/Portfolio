/* Main JS */
$(document).ready(function () {

    // Initialize AOS (Animate On Scroll)
    AOS.init({
        duration: 800,
        easing: 'ease-out-cubic',
        once: true,
        offset: 50
    });

    // Navbar Scroll Effect
    $(window).scroll(function () {
        if ($(this).scrollTop() > 50) {
            $('.navbar').css({
                'background': 'rgba(5, 5, 5, 0.95)',
                'padding': '0.5rem 0',
                'box-shadow': '0 10px 30px rgba(0,0,0,0.5)'
            });
        } else {
            $('.navbar').css({
                'background': 'rgba(5, 5, 5, 0.8)',
                'padding': '1rem 0',
                'box-shadow': 'none'
            });
        }
    });

    // Smooth Scrolling for anchor links
    $('a[href^="#"]').on('click', function (event) {
        var target = $(this.getAttribute('href'));
        if (target.length) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 80
            }, 800);
        }
    });


    // Active Link Highlighting
    var path = window.location.pathname.split("/").pop();
    if (path == '') {
        path = 'index.php';
    }
    var targetLink = $('.nav-link[href="/' + path + '"]');
    targetLink.addClass('active');

    /* =========================================
       Gallery Image Zoom & Slider Logic
       ========================================= */
    const galleryImage = document.getElementById('galleryImage');
    const galleryModal = document.getElementById('galleryModal');
    const prevBtn = document.getElementById('prevGalleryBtn');
    const nextBtn = document.getElementById('nextGalleryBtn');

    let isZoomed = false;
    let currentImageIndex = 0; // Track current index

    if (galleryImage && galleryModal) {
        // Add cursor style class
        galleryImage.classList.add('zoomable-image');

        // Helper to reset zoom
        function resetZoom() {
            isZoomed = false;
            galleryImage.classList.remove('zoomed');
            galleryImage.style.transformOrigin = 'center center';
            galleryImage.style.transform = '';
        }

        // Helper to update image based on index
        function updateGalleryImage(newIndex) {
            if (!window.currentProjectGallery || window.currentProjectGallery.length === 0) return;

            // Handle wrapping
            if (newIndex < 0) {
                newIndex = window.currentProjectGallery.length - 1;
            } else if (newIndex >= window.currentProjectGallery.length) {
                newIndex = 0;
            }

            currentImageIndex = newIndex;

            // Fade out effect
            galleryImage.style.opacity = '0.5';

            setTimeout(() => {
                galleryImage.src = window.currentProjectGallery[currentImageIndex];
                galleryImage.style.opacity = '1';
                resetZoom(); // Always reset zoom on slide change
            }, 200);
        }

        // 1. Initialize Index on Click
        document.querySelectorAll('.gallery-item').forEach(item => {
            item.addEventListener('click', function () {
                const index = this.getAttribute('data-index');
                if (index !== null) {
                    currentImageIndex = parseInt(index);
                }
            });
        });

        // 2. Navigation Buttons
        if (prevBtn) {
            prevBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                updateGalleryImage(currentImageIndex - 1);
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                updateGalleryImage(currentImageIndex + 1);
            });
        }

        // 3. Keyboard Navigation (Left/Right Arrows)
        document.addEventListener('keydown', function (e) {
            // Only if modal is shown
            // Check for show class (Bootstrap 5) or display style
            if (galleryModal.classList.contains('show') || galleryModal.style.display === 'block') {
                if (e.key === 'ArrowLeft') {
                    updateGalleryImage(currentImageIndex - 1);
                } else if (e.key === 'ArrowRight') {
                    updateGalleryImage(currentImageIndex + 1);
                }
            }
        });

        // Reset zoom when modal is closed
        galleryModal.addEventListener('hidden.bs.modal', function () {
            resetZoom();
        });

        // Click to Toggle Zoom
        galleryImage.addEventListener('click', function (e) {
            if (!isZoomed) {
                // Zoom IN
                isZoomed = true;
                this.classList.add('zoomed');

                // Set initial transform origin based on click position
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                this.style.transformOrigin = `${x}px ${y}px`;

            } else {
                // Zoom OUT
                resetZoom();
            }
        });

        // Pan Image on Mouse Move (when zoomed)
        galleryImage.addEventListener('mousemove', function (e) {
            if (isZoomed) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                // Update transform origin to follow mouse for specific details
                this.style.transformOrigin = `${x}px ${y}px`;
            }
        });
    }

});

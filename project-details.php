<?php
include 'includes/header.php';

// Mock Data Source (In a real app, this would be a DB)
$projects = [
    'gearguard' => [
        'title' => 'GearGuard',
        'subtitle' => 'Industrial Asset Intelligence',
        'description' => 'GearGuard is a modern, full-stack Industrial Asset Management and Maintenance Tracking System designed to bridge the gap between physical machinery and digital oversight. Built with a focus on high-performance reliability and user-centric design, the platform streamlines the entire lifecycle of industrial equipment—from initial deployment to routine servicing and final decommissioning.',
        'tech_stack' => ['PHP', 'MySQL', 'Bootstrap 5', 'jQuery', 'Chart.js'],
        'features' => [
            'Smart Asset Lifecycle Tracking (Deployment to Decommissioning).',
            'Digital Oversight connecting Physical Machinery.',
            'Automated Maintenance & Routine Servicing Schedules.',
            'High-Performance Reliability Architecture.',
            'Role-Based Access for Industrial Teams.'
        ],
        'gallery' => [
            'assets/img/gearguard/Screenshot 2026-01-07 002234.png',
            'assets/img/gearguard/screencapture-localhost-gearguard2-dashboard-php-2026-01-06-23_22_42.png',
            'assets/img/gearguard/screencapture-localhost-gearguard2-equipment-list-php-2026-01-06-23_23_11.png',
            'assets/img/gearguard/screencapture-localhost-gearguard2-dashboard-php-2026-01-06-23_24_06.png',
            'assets/img/gearguard/screencapture-localhost-gearguard2-add-asset-php-2026-01-06-23_24_55.png',
            'assets/img/gearguard/screencapture-localhost-gearguard2-kanban-view-php-2026-01-06-23_27_43.png',
            'assets/img/gearguard/screencapture-localhost-gearguard2-calendar-view-php-2026-01-06-23_28_12.png',
            'assets/img/gearguard/screencapture-localhost-gearguard2-reports-php-2026-01-06-23_28_56.png',
            'assets/img/gearguard/screencapture-localhost-gearguard2-add-request-php-2026-01-06-23_29_15.png'
        ],
        'image_path' => 'assets/img/gearguard_cover.png',
        'image_gradient' => 'linear-gradient(45deg, #1a1a1a, #2a2a2a)',
        'icon' => 'fa-industry',
        'demo_url' => 'http://localhost/gearguard2/login.php'
    ],
    'eventms' => [
        'title' => 'Event Management System',
        'subtitle' => 'Platform for Seamless Event Organization',
        'description' => 'This Event Management System is a full-stack, role-based platform designed to manage the complete lifecycle of events. It enables organizers to create and manage events, administrators to review and approve listings, and students to discover, register, and attend events seamlessly. The system includes secure authentication, admin approval workflows, online registrations, payments, ticketing with QR codes, and analytics, making it suitable for real-world and commercial use.',
        'tech_stack' => ['PHP', 'MySQL', 'Ajax', 'CSS3', 'JavaScript'],
        'features' => [
            'Role-Based Ecosystem (Organizers, Admins, Students).',
            'Secure Admin Approval Workflows.',
            'Integrated Payments & Online Registrations.',
            'QR Code Ticketing for Seamless Entry.',
            'Commercial-Ready Analytics & Insights.'
        ],
        'gallery' => [
            'assets/img/event-management/Screenshot 2026-01-07 004922.png',
            'assets/img/event-management/Screenshot 2026-01-07 005454.png',
            'assets/img/event-management/screencapture-localhost-2098-health-student-dashboard-php-2026-01-07-00_47_49.png',
            'assets/img/event-management/screencapture-localhost-2098-health-admin-dashboard-php-2026-01-07-01_02_06.png',
            'assets/img/event-management/screencapture-localhost-2098-health-organizer-dashboard-php-2026-01-07-00_59_54.png',
            'assets/img/event-management/screencapture-localhost-2098-health-student-events-php-2026-01-07-00_56_48.png',
            'assets/img/event-management/screencapture-localhost-2098-health-student-ticket-php-2026-01-07-00_58_23.png',
            'assets/img/event-management/screencapture-localhost-2098-health-admin-users-php-2026-01-07-01_03_30.png',
            'assets/img/event-management/screencapture-localhost-2098-health-organizer-create-event-php-2026-01-07-01_00_15.png',
            'assets/img/event-management/screencapture-localhost-2098-health-admin-categories-php-2026-01-07-01_04_20.png',
            'assets/img/event-management/screencapture-localhost-2098-health-admin-events-php-2026-01-07-01_03_03.png',
            'assets/img/event-management/screencapture-localhost-2098-health-admin-organizations-php-2026-01-07-01_02_37.png',
            'assets/img/event-management/screencapture-localhost-2098-health-organizer-earnings-php-2026-01-07-01_01_30.png',
            'assets/img/event-management/screencapture-localhost-2098-health-organizer-my-events-php-2026-01-07-01_00_49.png',
            'assets/img/event-management/screencapture-localhost-2098-health-student-my-registrations-php-2026-01-07-00_57_41.png',
            'assets/img/event-management/screencapture-localhost-2098-health-student-events-php-2026-01-07-00_56_58 (1).png'
        ],
        'image_path' => 'assets/img/eventms_cover.png',
        'image_gradient' => 'linear-gradient(45deg, #0d1b2a, #1b263b)',
        'icon' => 'fa-calendar-check',
        'demo_url' => 'http://localhost/2098_health/login.php'
    ],
    'portfolio' => [
        'title' => 'Portfolio Website',
        'subtitle' => 'Modern Glassmorphism Design',
        'description' => 'This very website! A showcase of advanced CSS techniques, featuring a custom "Liquid Glass" aesthetic inspired by modern OS designs. It is built to be fast, responsive, and visually striking, serving as a testament to my front-end engineering skills.',
        'tech_stack' => ['HTML5', 'CSS3 (Variables, Flexbox, Grid)', 'JavaScript', 'PHP', 'AOS'],
        'features' => [
            'Custom "Liquid Glass" UI with neumorphic depth.',
            'Performance-optimized animations and transitions.',
            'Fully responsive layout for all devices.',
            'Dynamic PHP routing and component reusability.',
            'Contact form integration.'
        ],
        'gallery' => [
            'assets/img/portfolio/screencapture-localhost-portfolio-index-php-2026-01-07-00_01_25.png',
            'assets/img/portfolio/screencapture-localhost-portfolio-about-php-2026-01-07-00_01_47.png',
            'assets/img/portfolio/screencapture-localhost-portfolio-skills-php-2026-01-07-00_02_06.png',
            'assets/img/portfolio/screencapture-localhost-portfolio-projects-php-2026-01-07-00_02_26.png',
            'assets/img/portfolio/screencapture-localhost-portfolio-services-php-2026-01-07-00_02_42.png',
            'assets/img/portfolio/screencapture-localhost-portfolio-project-details-php-2026-01-07-00_03_02.png',
            'assets/img/portfolio/screencapture-localhost-portfolio-contact-php-2026-01-07-00_03_44.png'
        ],
        'image_path' => 'assets/img/portfolio_cover.png',
        'image_gradient' => 'linear-gradient(45deg, #000, #111)',
        'icon' => 'fa-laptop-code'
    ],
    'login' => [
        'title' => 'Login & Registration System',
        'subtitle' => 'Secure Authentication Module',
        'description' => 'A robust backend module for handling user authentication. It implements industry-standard security practices including password hashing, SQL injection prevention, and session hijacking protection. Designed to be a drop-in component for larger applications.',
        'tech_stack' => ['Core PHP', 'MySQL', 'Security'],
        'features' => [
            'Bcrypt password hashing.',
            'CSRF protection tokens.',
            'Session management and timeout logic.',
            'Input validation and sanitization.',
            'Remember Me functionality.'
        ],
        'image_gradient' => 'linear-gradient(45deg, #2c3e50, #34495e)',
        'icon' => 'fa-lock'
    ],
    'crud' => [
        'title' => 'CRUD Web App',
        'subtitle' => 'Dynamic Data Management',
        'description' => 'A foundational web application demonstrating Create, Read, Update, and Delete operations. It serves as a template for building data-driven applications, featuring a clean interface for managing database records efficiently.',
        'tech_stack' => ['PHP', 'MySQL', 'Bootstrap'],
        'features' => [
            'Intuitive data entry forms.',
            'Tabular data display with sorting and pagination.',
            'Modal-based editing workflow.',
            'Soft delete functionality.',
            'Search and filter capabilities.'
        ],
        'image_gradient' => 'linear-gradient(45deg, #2980b9, #2c3e50)',
        'icon' => 'fa-database'
    ],
    'positivious' => [
        'title' => 'Positivious',
        'subtitle' => 'Figma to HTML Conversion',
        'description' => 'A high-fidelity conversion of a Figma design into a fully functional, responsive HTML/CSS website. This project demonstrates strict attention to detail, ensuring that the final coded interface perfectly matches the original design specifications including typography, spacing, and color theory.',
        'tech_stack' => ['HTML5', 'CSS3', 'Figma', 'JavaScript'],
        'features' => [
            'Pixel-perfect implementation of Figma design.',
            'Responsive layout for all device sizes.',
            'Clean and semantic HTML structure.',
            'Interactive hover states and transitions.',
            'Cross-browser compatibility.'
        ],
        'gallery' => [
            'assets/img/positivious/Screenshot 2026-01-10 161109.png',
            'assets/img/positivious/Screenshot 2026-01-10 161131.png',
            'assets/img/positivious/Screenshot 2026-01-10 161150.png',
            'assets/img/positivious/Screenshot 2026-01-10 161209.png',
            'assets/img/positivious/Screenshot 2026-01-10 161234.png',
            'assets/img/positivious/Screenshot 2026-01-10 161256.png',
            'assets/img/positivious/Screenshot 2026-01-10 161318.png',
            'assets/img/positivious/Screenshot 2026-01-10 161340.png',
            'assets/img/positivious/Screenshot 2026-01-10 161407.png',
            'assets/img/positivious/cover.png',
            'assets/img/positivious/screencapture-file-C-Users-Hp-Desktop-Positivus-index-html-2026-01-10-16_04_31.png'
        ],
        'image_path' => 'assets/img/positivious_cover.png',
        'image_gradient' => 'linear-gradient(45deg, #1abc9c, #16a085)',
        'icon' => 'fa-palette',
        'demo_url' => 'file:///C:/Users/Hp/Desktop/Daksh%20Website%20Projects/figma-to-HTML/Positivus/index.html'
    ],
    'drcare' => [
        'title' => 'Dr.Care',
        'subtitle' => 'Medical Platform Layout',
        'description' => 'A health-focused web layout built using advanced CSS Flexbox techniques. The project emphasizes flexible containers and adaptive alignment to create a layout that gracefully accommodates dynamic content sizes while maintaining visual hierarchy.',
        'tech_stack' => ['HTML5', 'CSS3 (Flexbox)', 'Responsive Design'],
        'features' => [
            'Complex layout management using Flexbox.',
            'Responsive navigation and content areas.',
            'Visual hierarchy optimized for readability.',
            'Flexible card components.',
            'Mobile-first architectural approach.'
        ],
        'gallery' => [
            'assets/img/Dr.Care/Screenshot 2026-01-10 161449.png',
            'assets/img/Dr.Care/Screenshot 2026-01-10 161511.png',
            'assets/img/Dr.Care/Screenshot 2026-01-10 161528.png',
            'assets/img/Dr.Care/Screenshot 2026-01-10 161612.png',
            'assets/img/Dr.Care/Screenshot 2026-01-10 161630.png',
            'assets/img/Dr.Care/Screenshot 2026-01-10 161649.png',
            'assets/img/Dr.Care/Screenshot 2026-01-10 161707.png',
            'assets/img/Dr.Care/Screenshot 2026-01-10 161725.png',
            'assets/img/Dr.Care/Screenshot 2026-01-10 161750.png',
            'assets/img/Dr.Care/Screenshot 2026-01-10 161806.png',
            'assets/img/Dr.Care/screencapture-file-C-Users-Hp-Desktop-Daksh-Website-Projects-flex-projects-Dr-Care-home-html-2026-01-10-16_05_29.png'
        ],
        'image_path' => 'assets/img/drcare_cover.png',
        'image_gradient' => 'linear-gradient(45deg, #3498db, #2980b9)',
        'icon' => 'fa-user-md'
    ],
    'realestate' => [
        'title' => 'Real-Estate',
        'subtitle' => 'Property Listing Grid',
        'description' => 'A sophisticated real estate listing interface powered by CSS Grid. This project showcases the power of two-dimensional layout systems to create complex, magazine-style property displays that are both visually structured and highly responsive.',
        'tech_stack' => ['HTML5', 'CSS3 (Grid)', 'JavaScript'],
        'features' => [
            'Advanced Two-Dimensional Layouts with CSS Grid.',
            'Responsive grid tracks and areas.',
            'Image gallery integration for properties.',
            'Structured property detail cards.',
            'Modern and clean architectural design.'
        ],
        'gallery' => [
            'assets/img/real-Estate/Screenshot 2026-01-10 161905.png',
            'assets/img/real-Estate/Screenshot 2026-01-10 161923.png',
            'assets/img/real-Estate/Screenshot 2026-01-10 161944.png',
            'assets/img/real-Estate/Screenshot 2026-01-10 162008.png',
            'assets/img/real-Estate/Screenshot 2026-01-10 162031.png',
            'assets/img/real-Estate/Screenshot 2026-01-10 162058.png',
            'assets/img/real-Estate/Screenshot 2026-01-10 162116.png',
            'assets/img/real-Estate/Screenshot 2026-01-10 162136.png',
            'assets/img/real-Estate/Screenshot 2026-01-10 162239.png',
            'assets/img/real-Estate/screencapture-file-C-Users-Hp-Desktop-Daksh-Website-Projects-grid-projects-realEstate-grid-index-html-2026-01-10-16_08_49.png'
        ],
        'image_path' => 'assets/img/realestate_cover.png',
        'image_gradient' => 'linear-gradient(45deg, #e67e22, #d35400)',
        'icon' => 'fa-building'
    ],
    'furniture' => [
        'title' => 'Furniture Store',
        'subtitle' => 'PSD to HTML E-commerce',
        'description' => 'A classic workflow demonstration converting a Photoshop (PSD) design into a live web storefront. This project focuses on translating static visual assets into interactive web elements, establishing a solid foundation for e-commerce user interfaces.',
        'tech_stack' => ['HTML5', 'CSS3', 'PSD to HTML', 'JavaScript'],
        'features' => [
            'Faithful reproduction of PSD assets.',
            'E-commerce style product grids.',
            'Custom styled form elements.',
            'Interactive product hover effects.',
            'Structured markup for SEO.'
        ],
        'gallery' => [
            'assets/img/furniture/Screenshot 2026-01-10 162414.png',
            'assets/img/furniture/Screenshot 2026-01-10 162441.png',
            'assets/img/furniture/Screenshot 2026-01-10 162459.png',
            'assets/img/furniture/Screenshot 2026-01-10 162516.png',
            'assets/img/furniture/Screenshot 2026-01-10 163118.png',
            'assets/img/furniture/Screenshot 2026-01-10 163149.png',
            'assets/img/furniture/Screenshot 2026-01-10 163204.png',
            'assets/img/furniture/Screenshot 2026-01-10 163215.png',
            'assets/img/furniture/Screenshot 2026-01-10 163225.png',
            'assets/img/furniture/screencapture-file-C-Users-Hp-Desktop-Daksh-Website-Projects-PSD-to-HTML-furniture-website-index-html-2026-01-10-16_23_20.png'
        ],
        'image_path' => 'assets/img/furniture_cover.png',
        'image_gradient' => 'linear-gradient(45deg, #9b59b6, #8e44ad)',
        'icon' => 'fa-couch'
    ],
    'bmw' => [
        'title' => 'BMW Used Car Price Predictor',
        'subtitle' => 'Data Analytics & Machine Learning',
        'description' => 'This project was developed using a combination of data analytics, machine learning, and visualization tools to predict the prices of BMW used cars. It utilizes a dataset of BMW used cars to train a predictive model.',
        'tech_stack' => ['Python', 'Pandas', 'NumPy', 'Matplotlib', 'Scikit-learn', 'Power BI', 'Google Colab'],
        'features' => [
            'Cloud-based Python coding environment for data preprocessing and evaluation.',
            'Data loading, cleaning, and manipulation using Pandas and NumPy.',
            'Data visualization (scatter plots, feature importance) using Matplotlib.',
            'Machine learning model training (Random Forest Regressor) with Scikit-learn.',
            'Interactive 3-page dashboard built with Power BI Desktop for insights.'
        ],
        'gallery' => [
            'assets/img/BMW price predictor/Screenshot 2026-04-24 000909.png',
            'assets/img/BMW price predictor/Screenshot 2026-04-24 001010.png',
            'assets/img/BMW price predictor/Screenshot 2026-04-24 001355.png',
            'assets/img/BMW price predictor/Screenshot 2026-04-24 001930.png',
            'assets/img/BMW price predictor/Screenshot 2026-04-24 002054.png',
            'assets/img/BMW price predictor/Screenshot 2026-04-24 002136.png',
            'assets/img/BMW price predictor/Screenshot 2026-04-24 004802.png',
            'assets/img/BMW price predictor/Screenshot 2026-04-24 005305.png'
        ],
        'image_path' => 'assets/img/BMW price predictor/cover.png',
        'image_gradient' => 'linear-gradient(45deg, #2980b9, #2c3e50)',
        'icon' => 'fa-car'
    ]
];

// Get Project ID
$id = isset($_GET['id']) ? $_GET['id'] : '';
if (!array_key_exists($id, $projects)) {
    header("Location: projects.php");
    exit();
}

$project = $projects[$id];
?>

<!-- Hero / Header Section -->
<section class="position-relative pt-5 pb-5 overflow-hidden" style="margin-top: 100px;">
    <div class="container position-relative z-1">
        <a href="projects.php" class="btn btn-outline-glass mb-4"><i class="fas fa-arrow-left me-2"></i> Back to
            Projects</a>

        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-3 fw-bold mb-2 text-white">
                    <?php echo $project['title']; ?>
                </h1>
                <p class="h4 text-gradient-primary mb-4">
                    <?php echo $project['subtitle']; ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="section-padding pt-0">
    <div class="container">
        <div class="row g-5">
            <!-- Left Column: Image & Description -->
            <div class="col-lg-8">
                <!-- Project Visual -->
                <div class="glass-card p-0 overflow-hidden mb-5" data-aos="fade-up">
                    <?php if (isset($project['image_path'])): ?>
                        <div class="w-100 d-flex align-items-center justify-content-center overflow-hidden"
                            style="aspect-ratio: 21/9;">
                            <img src="<?php echo $project['image_path']; ?>" alt="<?php echo $project['title']; ?>"
                                class="w-100 h-100 object-fit-cover">
                        </div>
                    <?php else: ?>
                        <div class="w-100 d-flex align-items-center justify-content-center"
                            style="aspect-ratio: 21/9; background: <?php echo $project['image_gradient']; ?>;">
                            <i class="fas <?php echo $project['icon']; ?> fa-7x text-muted opacity-25"></i>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Description -->
                <div class="glass-panel mb-5" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="fw-bold mb-4">Project Overview</h3>
                    <p class="text-muted lead" style="font-size: 1.1rem; line-height: 1.8;">
                        <?php echo $project['description']; ?>
                    </p>
                </div>

                <!-- Key Features -->
                <div class="glass-panel" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="fw-bold mb-4">Key Features</h3>
                    <div class="row g-3">
                        <?php foreach ($project['features'] as $feature): ?>
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-check-circle text-accent mt-1 me-3"></i>
                                    <span class="text-muted">
                                        <?php echo $feature; ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Gallery Modal -->
            <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl">
                    <div class="modal-content bg-transparent border-0">
                        <div class="modal-body p-0 position-relative">
                            <button type="button"
                                class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3"
                                data-bs-dismiss="modal" aria-label="Close"></button>

                            <!-- Navigation Buttons -->
                            <button class="gallery-nav-btn prev-btn" id="prevGalleryBtn">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button class="gallery-nav-btn next-btn" id="nextGalleryBtn">
                                <i class="fas fa-chevron-right"></i>
                            </button>

                            <img src="" id="galleryImage" class="w-100 rounded-3 shadow-lg" alt="Full Viewing">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Tech Stack & Meta -->
            <div class="col-lg-4">
                <div class="glass-card" data-aos="fade-left">
                    <h4 class="fw-bold mb-4">Technologies</h4>
                    <div class="d-flex flex-wrap gap-2 mb-5">
                        <?php foreach ($project['tech_stack'] as $tech): ?>
                            <span
                                class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-10 py-2 px-3 rounded-pill">
                                <?php echo $tech; ?>
                            </span>
                        <?php endforeach; ?>
                    </div>

                    <h4 class="fw-bold mb-3">Project Status</h4>
                    <p class="text-success mb-4"><i class="fas fa-circle small me-2"></i> Completed</p>

                    <hr class="border-secondary border-opacity-25 my-4">

                    <a href="#" class="btn btn-primary-glass w-100 mb-3">
                        <i class="fab fa-github me-2"></i> View Code
                    </a>
                    <a href="<?php echo isset($project['demo_url']) ? $project['demo_url'] : '#'; ?>"
                        class="btn btn-outline-glass w-100" <?php echo isset($project['demo_url']) ? 'target="_blank"' : ''; ?>>
                        <i class="fas fa-external-link-alt me-2"></i> Live Demo
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

</section>

<!-- Full Width Project Gallery -->
<?php if (isset($project['gallery']) && !empty($project['gallery'])): ?>
    <section class="section-padding pt-0">
        <div class="container-fluid px-4">
            <div class="glass-panel p-4 p-md-5" data-aos="fade-up">
                <h3 class="display-5 fw-bold mb-5 text-center text-white">Project Gallery</h3>
                <div class="masonry-grid">
                    <?php foreach ($project['gallery'] as $index => $image): ?>
                        <div class="masonry-item" data-aos="fade-up" data-aos-delay="<?php echo $index * 50; ?>">
                            <div class="glass-card p-0 overflow-hidden gallery-item" style="cursor: pointer;"
                                data-bs-toggle="modal" data-bs-target="#galleryModal" data-index="<?php echo $index; ?>"
                                onclick="document.getElementById('galleryImage').src='<?php echo $image; ?>'">
                                <img src="<?php echo $image; ?>" alt="Project Screenshot" class="w-100 d-block hover-scale"
                                    style="transition: transform 0.4s ease;">

                                <!-- Hover Overlay -->
                                <div class="overlay d-flex align-items-center justify-content-center">
                                    <i class="fas fa-search-plus text-white fa-3x opacity-0"></i>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Hidden data for JS -->
    <script>
        window.currentProjectGallery = <?php echo json_encode($project['gallery']); ?>;
    </script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
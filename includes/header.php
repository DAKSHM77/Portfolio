<?php
// Define base URL for the project
$base_url = '/portfolio/';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daksh Masiyava | Future Full-Stack Developer</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css?v=<?php echo time(); ?>">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand text-white" href="<?php echo $base_url; ?>">
                Daksh<span class="text-primary">.dev</span>
            </a>
            <button class="navbar-toggler navbar-dark border-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center gap-2">
                    <li class="nav-item"><a
                            class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>"
                            href="<?php echo $base_url; ?>index.php">Home</a></li>
                    <li class="nav-item"><a
                            class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>"
                            href="<?php echo $base_url; ?>about.php">About</a></li>
                    <li class="nav-item"><a
                            class="nav-link <?php echo ($current_page == 'skills.php') ? 'active' : ''; ?>"
                            href="<?php echo $base_url; ?>skills.php">Skills</a></li>
                    <li class="nav-item"><a
                            class="nav-link <?php echo ($current_page == 'projects.php') ? 'active' : ''; ?>"
                            href="<?php echo $base_url; ?>projects.php">Projects</a></li>
                    <li class="nav-item"><a
                            class="nav-link <?php echo ($current_page == 'services.php') ? 'active' : ''; ?>"
                            href="<?php echo $base_url; ?>services.php">Services</a></li>
                    <li class="nav-item ms-lg-3">
                        <a href="<?php echo $base_url; ?>contact.php" class="btn btn-primary-glass">Contact Me</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Decorative Glow -->
    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2" style="top: 40%; right: -100px;"></div>
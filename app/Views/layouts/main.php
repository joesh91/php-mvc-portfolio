<?php

$pageTitle = is_string($pageTitle ?? null) && $pageTitle !== ''
    ? $pageTitle
    : 'My Portfolio';

$content = is_string($content ?? null) ? $content : '';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Personal portfolio website showcasing projects, skills and experience.">

    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Custom CSS -->
    <link
        rel="stylesheet"
        href="/assets/css/style.css"
    >
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">

            <a class="navbar-brand fw-bold" href="/">
                MyPortfolio<span class="brand-dot">.</span>
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/about">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/skills">Skills</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/projects">Projects</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/contact">Contact</a>
                    </li>

                    <li class="nav-item ms-lg-3">
                        <a
                            class="btn btn-outline-light btn-sm px-3"
                            href="/#contact"
                        >
                            Let's Talk
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

    <!-- Main page content -->
    <main>
        <?= $content ?>
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container text-center">

            <p class="mb-1">
                &copy; <?= date('Y') ?> My Portfolio.
                All rights reserved.
            </p>

            <p class="footer-small mb-0">
                Designed and developed with PHP and Bootstrap.
            </p>

        </div>
    </footer>

    <!-- Bootstrap JavaScript -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    ></script>

    <!-- Custom JavaScript -->
    <script src="/assets/js/script.js" defer></script>

</body>

<script src="/assets/js/script.js"></script>
</html>

<section class="inner-page-hero">
    <div class="container">
        <p class="section-label">MY RECENT WORK</p>
        <h1>My <span class="text-accent">Projects</span></h1>
        <p class="inner-page-description">
            Explore applications and projects I've developed.
        </p>
    </div>
</section>

<section class="section-padding">
    <div class="container">

        <div class="row g-4">

            <?php if (empty($projects)): ?>

                <div class="col-12">
                    <p class="section-description">
                        No projects have been added yet.
                        Please check back soon.
                    </p>
                </div>

            <?php else: ?>

                <?php foreach ($projects as $project): ?>

                    <?php
                    $title = (string) ($project['title'] ?? '');
                    $description = (string) ($project['description'] ?? '');
                    $technologies = (string) ($project['technologies'] ?? '');
                    $image = (string) ($project['image'] ?? '');
                    $projectUrl = (string) ($project['project_url'] ?? '');
                    $githubUrl = (string) ($project['github_url'] ?? '');

                    $safeImage = preg_match(
                        '#^/uploads/projects/[a-f0-9]{32}\.(jpg|png|webp)$#i',
                        $image
                    ) === 1;

                    $isValidProjectUrl = filter_var($projectUrl, FILTER_VALIDATE_URL)
                        && in_array(
                            strtolower((string) parse_url($projectUrl, PHP_URL_SCHEME)),
                            ['http', 'https'],
                            true
                        );

                    $isValidGithubUrl = filter_var($githubUrl, FILTER_VALIDATE_URL)
                        && in_array(
                            strtolower((string) parse_url($githubUrl, PHP_URL_SCHEME)),
                            ['http', 'https'],
                            true
                        );
                    ?>

                    <div class="col-md-6 col-lg-4">
                        <div class="project-card">

                            <?php if ($safeImage): ?>

                                <img
                                    src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"
                                    class="project-image"
                                    loading="lazy">

                            <?php else: ?>

                                <div class="project-image-placeholder">
                                    Project Image
                                </div>

                            <?php endif; ?>

                            <div class="project-card-body">

                                <h4>
                                    <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>
                                </h4>

                                <p>
                                    <?= nl2br(htmlspecialchars($description, ENT_QUOTES, 'UTF-8')) ?>
                                </p>

                                <?php if ($technologies !== ''): ?>
                                    <span class="project-tech">
                                        <?= htmlspecialchars($technologies, ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                <?php endif; ?>

                                <div class="mt-3 d-flex flex-wrap gap-3">

                                    <?php if ($isValidProjectUrl): ?>
                                        <a
                                            href="<?= htmlspecialchars($projectUrl, ENT_QUOTES, 'UTF-8') ?>"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="project-link">
                                            Live Demo
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($isValidGithubUrl): ?>
                                        <a
                                            href="<?= htmlspecialchars($githubUrl, ENT_QUOTES, 'UTF-8') ?>"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="project-link">
                                            GitHub
                                        </a>
                                    <?php endif; ?>

                                </div>

                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </div>
</section>

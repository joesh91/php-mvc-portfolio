<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-100">

            <div class="col-lg-7">

                <p class="hero-label">
                    HELLO, WELCOME TO MY PORTFOLIO
                </p>

                <h1 class="hero-title">
                    I'm <span class="text-accent">Shamal Gunathilake</span>,
                    <br>
                    an Aspiring Software Engineer.
                </h1>

                <p class="hero-description">
                    Exploring DevOps Engineering, Artificial Intelligence
                    and Machine Learning, while building software solutions
                    through modern engineering practices and AI-assisted development.
                </p>

                <div class="hero-buttons">

                    <a href="#projects" class="btn btn-primary-custom">
                        Explore My Work
                    </a>

                    <a href="#contact" class="btn btn-outline-custom">
                        Contact Me
                    </a>

                </div>

            </div>

            <div class="col-lg-5 mt-5 mt-lg-0">

                <div class="hero-card">

                    <div class="hero-card-icon">
                        &lt;/&gt;
                    </div>

                    <h3>Engineering Beyond Code</h3>

                    <p>
                        Building software, exploring infrastructure
                        and developing intelligent systems.
                    </p>

                    <div class="code-decoration">
                        <span>01</span> &nbsp; Linux &amp; DevOps<br>
                        <span>02</span> &nbsp; Python &amp; AI/ML<br>
                        <span>03</span> &nbsp; Automation &amp; Scripting<br>
                        <span>04</span> &nbsp; Software Engineering
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>


<!-- About Section -->
<section class="section-padding" id="about">

    <div class="container">

        <div class="section-heading">
            <p class="section-label">GET TO KNOW ME</p>
            <h2>About <span class="text-accent">Me</span></h2>
        </div>

        <div class="row">
            <div class="col-lg-9">

                <p class="section-description">
                    I'm an aspiring Software Engineer currently pursuing
                    a Bachelor of Information Technology at the University
                    of Colombo School of Computing (UCSC).
                </p>

                <p class="section-description">
                    My primary interests are DevOps Engineering,
                    Artificial Intelligence and Machine Learning.
                    I enjoy understanding how software systems work,
                    exploring Linux infrastructure, automating tasks
                    and learning how intelligent applications are built.
                </p>

                <p class="section-description">
                    I also explore AI-assisted software development,
                    combining modern AI tools with fundamental engineering
                    knowledge to build, test and improve practical applications.
                </p>

                <a href="/about" class="btn btn-outline-custom mt-2">
                    Discover More About Me
                </a>

            </div>
        </div>

    </div>

</section>


<!-- Skills Section -->
<section class="section-padding skills-section" id="skills">

    <div class="container">

        <div class="section-heading">
            <p class="section-label">MY TECHNICAL INTERESTS</p>
            <h2>Areas of <span class="text-accent">Focus</span></h2>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
                <div class="skill-card">
                    <h4>DevOps &amp; Linux</h4>
                    <p>
                        Linux administration, networking,
                        Bash scripting and infrastructure fundamentals.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="skill-card">
                    <h4>AI &amp; Machine Learning</h4>
                    <p>
                        Python, NumPy, numerical computing
                        and foundations of intelligent systems.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="skill-card">
                    <h4>AI-Assisted Engineering</h4>
                    <p>
                        Using AI tools for development,
                        problem-solving, debugging and productivity.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="skill-card">
                    <h4>Software Engineering</h4>
                    <p>
                        Java, PHP, databases, REST APIs,
                        application architecture and web development.
                    </p>
                </div>
            </div>

        </div>

    </div>

</section>


<!-- Featured Projects Section -->
<section class="section-padding" id="projects">

    <div class="container">

        <div class="section-heading">
            <p class="section-label">MY RECENT WORK</p>
            <h2>Featured <span class="text-accent">Projects</span></h2>
        </div>

        <div class="row g-4">

            <?php if (empty($projects) || !is_array($projects)): ?>

                <div class="col-12">
                    <p class="section-description">
                        Featured projects will appear here soon.
                    </p>
                </div>

            <?php else: ?>

                <?php foreach ($projects as $project): ?>

                    <?php
                    $title = is_string($project['title'] ?? null)
                        ? $project['title'] : '';

                    $description = is_string($project['description'] ?? null)
                        ? $project['description'] : '';

                    $technologies = is_string($project['technologies'] ?? null)
                        ? $project['technologies'] : '';

                    $image = is_string($project['image'] ?? null)
                        ? $project['image'] : '';

                    $safeImage = preg_match(
                        '#^/uploads/projects/[a-f0-9]{32}\.(jpg|png|webp)$#i',
                        $image
                    ) === 1;
                    ?>

                    <div class="col-md-6 col-lg-4">
                        <div class="project-card">

                            <?php if ($safeImage): ?>

                                <img
                                    src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"
                                    class="project-image"
                                    loading="lazy"
                                >

                            <?php else: ?>

                                <div class="project-placeholder">
                                    &lt;/&gt;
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

                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <div class="text-center mt-5">
            <a href="/projects" class="btn btn-outline-custom">
                View All Projects
            </a>
        </div>

    </div>

</section>


<!-- Contact Section -->
<section class="section-padding contact-section" id="contact">

    <div class="container text-center">

        <p class="section-label">LET'S CONNECT</p>

        <h2>
            Have a project or opportunity
            <span class="text-accent">in mind?</span>
        </h2>

        <p class="section-description mx-auto">
            I'm interested in connecting with fellow developers,
            exploring engineering opportunities, sharing ideas
            and discussing technology.
        </p>

        <a href="/contact" class="btn btn-primary-custom">
            Get In Touch
        </a>

    </div>

</section>

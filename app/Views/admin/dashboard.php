<?php

$adminName = is_string($adminName ?? null) ? $adminName : 'Admin';

$unreadCount = is_numeric($unreadCount ?? null)
    ? (int) $unreadCount
    : 0;

$csrfToken = is_string($csrfToken ?? null) ? $csrfToken : '';

?>

<section class="section-padding">
    <div class="container">

        <p class="section-label">ADMINISTRATION</p>

        <h1>
            Welcome,
            <span class="text-accent">
                <?= htmlspecialchars($adminName, ENT_QUOTES, 'UTF-8') ?>
            </span>
        </h1>

        <p class="section-description">
            Manage your portfolio from this dashboard.
        </p>

        <div class="row g-4 mt-3">

            <div class="col-md-6">
                <div class="skill-card">
                    <h4>Projects</h4>

                    <p>
                        Add, edit and delete your portfolio projects.
                    </p>

                    <a href="/admin/projects" class="btn btn-primary-custom">
                        Manage Projects
                    </a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="skill-card">
                    <h4>Public Website</h4>

                    <p>
                        View your public-facing portfolio.
                    </p>

                    <a href="/" class="btn btn-outline-custom">
                        View Website
                    </a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="skill-card">
                    <h4>Contact Messages</h4>

                    <p>
                        You have
                        <strong><?= $unreadCount ?></strong>
                        unread message(s).
                    </p>

                    <a href="/admin/messages" class="btn btn-outline-custom">
                        View Contact Messages
                    </a>
                </div>
            </div>

        </div>

        <form method="POST" action="/admin/logout" class="mt-5">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
            >

            <button type="submit" class="btn btn-danger">
                Logout
            </button>

        </form>

    </div>
</section>

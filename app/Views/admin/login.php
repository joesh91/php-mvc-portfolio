<?php

$error = is_string($error ?? null) ? $error : '';
$csrfToken = is_string($csrfToken ?? null) ? $csrfToken : '';

?>

<section class="section-padding">
    <div class="container" style="max-width: 500px;">

        <div class="info-card">

            <h2 class="mb-4">
                Admin <span class="text-accent">Login</span>
            </h2>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/admin/login">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >

                <div class="mb-3">
                    <label for="email" class="form-label">
                        Email address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        required
                        maxlength="190"
                        autocomplete="username"
                    >
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Login
                </button>

            </form>

        </div>

    </div>
</section>

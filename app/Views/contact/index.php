<?php

$success = (bool) ($success ?? false);

$errors = is_array($errors ?? null) ? $errors : [];
$old = is_array($old ?? null) ? $old : [];

$csrfToken = is_string($csrfToken ?? null) ? $csrfToken : '';

$escape = static function ($value): string {
    return htmlspecialchars(
        is_string($value) || is_numeric($value) ? (string) $value : '',
        ENT_QUOTES,
        'UTF-8'
    );
};

?>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <h1 class="mb-3">Contact Me</h1>

            <p class="text-secondary mb-4">
                Have a question, project idea or opportunity?
                Feel free to send me a message.
            </p>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    Your message has been sent successfully!
                    Thank you for contacting me.
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= $escape($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="/contact" method="POST">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= $escape($csrfToken) ?>">

                <div class="mb-3">
                    <label for="name" class="form-label">Your Name</label>
                    <input type="text"
                           id="name"
                           name="name"
                           class="form-control"
                           maxlength="100"
                           required
                           value="<?= $escape($old['name'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email"
                           id="email"
                           name="email"
                           class="form-control"
                           maxlength="150"
                           required
                           value="<?= $escape($old['email'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label for="subject" class="form-label">Subject</label>
                    <input type="text"
                           id="subject"
                           name="subject"
                           class="form-control"
                           maxlength="150"
                           required
                           value="<?= $escape($old['subject'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea id="message"
                              name="message"
                              class="form-control"
                              rows="6"
                              maxlength="5000"
                              required><?= $escape($old['message'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Send Message
                </button>

            </form>

        </div>
    </div>

</div>

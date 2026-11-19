<?php
$senderName = (string) $message['name'];
$senderEmail = (string) $message['email'];
$subject = (string) $message['subject'];
$messageBody = (string) $message['message'];
$receivedAt = (string) $message['created_at'];

$validEmail = filter_var($senderEmail, FILTER_VALIDATE_EMAIL);
?>

<div class="container py-5">

    <div class="mb-4">
        <h1>Contact Message</h1>
        <p class="text-secondary">
            Message details from your portfolio visitor.
        </p>
    </div>

    <div class="skill-card">

        <div class="mb-3">
            <strong>Sender:</strong>
            <p><?= htmlspecialchars($senderName, ENT_QUOTES, 'UTF-8') ?></p>
        </div>

        <div class="mb-3">
            <strong>Email:</strong>
            <p><?= htmlspecialchars($senderEmail, ENT_QUOTES, 'UTF-8') ?></p>
        </div>

        <div class="mb-3">
            <strong>Subject:</strong>
            <p><?= htmlspecialchars($subject, ENT_QUOTES, 'UTF-8') ?></p>
        </div>

        <div class="mb-3">
            <strong>Received:</strong>
            <p><?= htmlspecialchars($receivedAt, ENT_QUOTES, 'UTF-8') ?></p>
        </div>

        <div class="mb-4">
            <strong>Message:</strong>

            <div style="
                white-space: pre-wrap;
                overflow-wrap: anywhere;
                word-break: break-word;
                max-width: 100%;
                min-width: 0;
                box-sizing: border-box;
            "><?= htmlspecialchars($messageBody, ENT_QUOTES, 'UTF-8') ?></div>
        </div>

        <a href="/admin/messages" class="btn btn-outline-custom">
            Back to Messages
        </a>

        <?php if ($validEmail): ?>
            <a href="mailto:<?= htmlspecialchars($senderEmail, ENT_QUOTES, 'UTF-8') ?>"
               class="btn btn-primary">
                Reply by Email
            </a>
        <?php endif; ?>

    </div>

</div>

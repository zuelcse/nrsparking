<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>New Contact Message</title>
</head>

<body style="font-family: Arial, sans-serif; line-height:1.5;">
    <h2>New Contact Message - NRS Parking</h2>

    <p><strong>Message ID:</strong> #<?= html_escape($id) ?></p>
    <p><strong>Date:</strong> <?= html_escape($date) ?></p>

    <hr>

    <p><strong>Name:</strong> <?= html_escape($name) ?></p>
    <p><strong>Phone:</strong> <?= html_escape($phone) ?></p>
    <p><strong>Email:</strong> <?= html_escape($email) ?></p>

    <p><strong>Message:</strong></p>
    <div style="padding:12px;border:1px solid #eee;background:#fafafa;">
        <?= nl2br(html_escape($message)) ?>
    </div>

    <hr>
    <p style="color:#777;font-size:12px;">Submitted from website contact form.</p>
</body>

</html>
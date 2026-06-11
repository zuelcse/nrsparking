<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>We received your message</title>
</head>

<body style="font-family: Arial, sans-serif; line-height:1.5;">
    <p>Hi <?= html_escape($name) ?>,</p>

    <p>Thanks for contacting <strong>NRS Parking</strong>. We have received your message and our team will respond soon.</p>

    <p><strong>Your message:</strong></p>
    <div style="padding:12px;border:1px solid #eee;background:#fafafa;">
        <?= nl2br(html_escape($message)) ?>
    </div>

    <p style="margin-top:16px;">Regards,<br>NRS Parking Team</p>
</body>

</html>
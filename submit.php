<?php
function clean($value) { return trim((string)$value); }
$name = clean($_POST['name'] ?? '');
$email = clean($_POST['email'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$message = clean($_POST['message'] ?? '');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed.'); }
if ($name === '' || mb_strlen($name) > 100) $errors[] = 'Enter a valid name.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) $errors[] = 'Enter a valid email address.';
if (mb_strlen($phone) > 20 || mb_strlen($message) > 1000) $errors[] = 'One or more fields are too long.';
$page_title = "Submission";
require __DIR__ . '/partials/header.php';
?>
<main class="page narrow"><section class="panel">
<?php if ($errors): ?>
<h1>Please check your details</h1><ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul>
<a class="button" href="registration.php">Go back</a>
<?php else: ?>
<h1>Thank you, <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>!</h1>
<p>Your registration form was submitted successfully.</p>
<p><strong>Email:</strong> <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></p>
<?php if ($phone !== ''): ?><p><strong>Phone:</strong> <?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<?php if ($message !== ''): ?><p><strong>Message:</strong> <?= nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')) ?></p><?php endif; ?>
<?php endif; ?>
</section></main>
<?php require __DIR__ . '/partials/footer.php'; ?>
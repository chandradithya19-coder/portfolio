<?php
$page_title = "Registration";
require __DIR__ . '/partials/header.php';
?>
<main class="page narrow"><p class="eyebrow">GET IN TOUCH</p><h1>Registration</h1>
<section class="panel">
<form action="submit.php" method="post">
  <label for="name">Full name</label><input id="name" name="name" required maxlength="100">
  <label for="email">Email address</label><input id="email" name="email" type="email" required maxlength="150">
  <label for="phone">Phone number</label><input id="phone" name="phone" type="tel" maxlength="20">
  <label for="message">Message</label><textarea id="message" name="message" rows="4" maxlength="1000"></textarea>
  <button class="button" type="submit">Submit</button>
</form></section></main>
<?php require __DIR__ . '/partials/footer.php'; ?>
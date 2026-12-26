<?php
$page_title = $page_title ?? 'Portfolio';
$current = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?> | Chandraditya AP</title>
<link rel="stylesheet" href="assets/css/style.css">
</head><body>
<header class="site-header"><a class="brand" href="index.php">CA<span>.</span></a>
<nav aria-label="Main navigation">
<a class="<?= $current==='index.php'?'active':'' ?>" href="index.php">Home</a>
<a class="<?= $current==='resume.php'?'active':'' ?>" href="resume.php">Resume</a>
<a class="<?= $current==='biodata.php'?'active':'' ?>" href="biodata.php">Bio-data</a>
<a class="<?= $current==='registration.php'?'active':'' ?>" href="registration.php">Registration</a>
</nav></header>
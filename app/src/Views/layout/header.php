<?php
$pageTitle = $pageTitle ?? 'Password Hunt';
$currentPage = $currentPage ?? '';
$isLoggedIn = isset($_SESSION['user_id']);

$navLinks = [
	'home' => ['href' => '/', 'label' => 'Home'],
	'targets' => ['href' => '/targets', 'label' => 'Targets'],
];

if (!$isLoggedIn) {
	$navLinks['login'] = ['href' => '/login', 'label' => 'Login'];
	$navLinks['register'] = ['href' => '/register', 'label' => 'Register'];
}
?>
<!doctype html>
<html lang="en" data-bs-theme="dark">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> · Password Hunt</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
	<link rel="stylesheet" href="/css/app.css">
</head>
<body>
	<a class="visually-hidden-focusable btn btn-primary position-absolute top-0 start-0 m-2" href="#main">Skip to main content</a>

	<header class="border-bottom">
		<nav class="navbar navbar-expand site-nav py-3" aria-label="Main navigation">
			<div class="container flex-wrap">
				<a class="navbar-brand fw-bold" href="/">Password Hunt</a>
				<ul class="navbar-nav ms-sm-auto align-items-center gap-1">
					<?php foreach ($navLinks as $key => $link): ?>
						<li class="nav-item">
							<a class="nav-link px-2<?= $key === $currentPage ? ' active' : '' ?>" href="<?= htmlspecialchars($link['href'], ENT_QUOTES, 'UTF-8') ?>"<?= $key === $currentPage ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8') ?></a>
						</li>
					<?php endforeach; ?>
					<?php if ($isLoggedIn): ?>
						<li class="nav-item">
							<form method="post" action="/logout" class="d-inline">
								<button type="submit" class="btn btn-outline-light btn-sm ms-2">Logout</button>
							</form>
						</li>
					<?php endif; ?>
				</ul>
			</div>
		</nav>
	</header>

	<main id="main" class="py-4 py-md-5">

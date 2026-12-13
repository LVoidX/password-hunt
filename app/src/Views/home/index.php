<?php
$pageTitle = 'Home';
$currentPage = 'home';
require __DIR__ . '/../layout/header.php';
?>
		<section class="container text-center home-hero">
			<h1 class="display-5 fw-bold mb-3">Can you guess their password?</h1>
			<p class="lead text-body-secondary mx-auto mb-4 home-lead">
				Every target leaves clues on social media. Read their posts, spot the pets, birthdays and hobbies,
				and use them to crack the password. A game about why personal details make weak passwords.
			</p>

			<?php if ($username !== null): ?>
				<p class="mb-4">Welcome back, <strong><?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></strong>.</p>
				<a class="btn btn-primary btn-lg px-4" href="/targets">Start hunting</a>
			<?php else: ?>
				<div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
					<a class="btn btn-primary btn-lg px-4" href="/register">Create an account</a>
					<a class="btn btn-outline-light btn-lg px-4" href="/login">Log in</a>
				</div>
			<?php endif; ?>
		</section>

		<section class="container mt-5 pt-md-4" aria-labelledby="how-it-works">
			<h2 id="how-it-works" class="h4 text-center mb-4">How it works</h2>
			<ol class="row row-cols-1 row-cols-md-3 g-4 list-unstyled">
				<li class="col">
					<div class="card h-100">
						<div class="card-body">
							<h3 class="h5 card-title">1. Pick a target</h3>
							<p class="card-text text-body-secondary">Choose someone from the targets list to investigate.</p>
						</div>
					</div>
				</li>
				<li class="col">
					<div class="card h-100">
						<div class="card-body">
							<h3 class="h5 card-title">2. Read the clues</h3>
							<p class="card-text text-body-secondary">Scroll through their posts and look for details they shared.</p>
						</div>
					</div>
				</li>
				<li class="col">
					<div class="card h-100">
						<div class="card-body">
							<h3 class="h5 card-title">3. Crack the password</h3>
							<p class="card-text text-body-secondary">Make your guess and use a hint when you get stuck.</p>
						</div>
					</div>
				</li>
			</ol>
		</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>

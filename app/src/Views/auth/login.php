<?php
$pageTitle = 'Log in';
$currentPage = 'login';
require __DIR__ . '/../layout/header.php';
?>
		<div class="container">
			<div class="form-signin w-100 mx-auto">
				<div class="card shadow-sm">
					<div class="card-body p-4">
						<h1 class="h3 mb-3 fw-normal">Log in</h1>

						<?php if ($errors !== []): ?>
							<div class="alert alert-danger" role="alert">
								<?php foreach ($errors as $error): ?>
									<p class="mb-0"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<form method="post" action="/login">
							<div class="mb-3">
								<label for="email" class="form-label">Email</label>
								<input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" autocomplete="email" required>
							</div>
							<div class="mb-4">
								<label for="password" class="form-label">Password</label>
								<input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
							</div>
							<button type="submit" class="btn btn-primary w-100 py-2">Log in</button>
						</form>

						<p class="mt-3 mb-0 text-body-secondary">No account yet? <a href="/register">Register</a></p>
					</div>
				</div>
			</div>
		</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>

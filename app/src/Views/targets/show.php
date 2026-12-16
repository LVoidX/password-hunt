<?php
$pageTitle = $target->name;
$currentPage = 'targets';
require __DIR__ . '/../layout/header.php';
?>
		<section class="container mb-4 mb-md-5">
			<h1 class="fw-light"><?= htmlspecialchars($target->name, ENT_QUOTES, 'UTF-8') ?></h1>
			<p class="lead text-body-secondary mb-0"><?= htmlspecialchars($target->intro, ENT_QUOTES, 'UTF-8') ?></p>
		</section>

		<section class="container mb-4 mb-md-5" aria-labelledby="posts-heading">
			<h2 id="posts-heading" class="h3">Posts</h2>
			<?php if ($posts === []): ?>
				<p class="text-body-secondary">No posts available.</p>
			<?php else: ?>
				<div class="vstack gap-3">
					<?php foreach ($posts as $post): ?>
						<article class="card shadow-sm">
							<div class="card-body">
								<p class="small text-body-secondary mb-2">
									<span><?= htmlspecialchars($post->platform, ENT_QUOTES, 'UTF-8') ?></span>
									<span aria-hidden="true"> · </span>
									<time datetime="<?= htmlspecialchars($post->posted_at, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($post->posted_at, ENT_QUOTES, 'UTF-8') ?></time>
								</p>
								<p class="card-text mb-0"><?= htmlspecialchars($post->content, ENT_QUOTES, 'UTF-8') ?></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</section>

		<section class="container" aria-labelledby="guess-heading">
			<h2 id="guess-heading" class="h3">Guess the password</h2>
			<form id="guess-form" method="post" data-target-id="<?= (int) $target->id ?>">
				<div class="mb-3">
					<label for="guess" class="form-label">Password guess</label>
					<input type="text" class="form-control" id="guess" name="guess">
				</div>
				<button type="submit" class="btn btn-primary">Submit guess</button>
			</form>
			<p id="guess-result" aria-live="polite"></p>
			<button id="hint-button" type="button" class="btn btn-outline-light">Get hint</button>
			<ul id="hint-list"></ul>
		</section>
		<script src="/js/play.js" defer></script>
<?php require __DIR__ . '/../layout/footer.php'; ?>

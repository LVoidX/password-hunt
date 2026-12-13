<?php
$pageTitle = 'Targets';
$currentPage = 'targets';
require __DIR__ . '/../layout/header.php';
?>
		<section class="container mb-4 mb-md-5">
			<h1 class="fw-light">Targets</h1>
			<p class="lead text-body-secondary mb-0">Pick a target and start hunting for their password.</p>
		</section>

		<div class="container">
			<?php if ($targets === []): ?>
				<p class="text-body-secondary">No targets available yet.</p>
			<?php else: ?>
				<ul class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4 list-unstyled">
					<?php foreach ($targets as $target): ?>
						<li class="col">
							<article class="card h-100 shadow-sm target-card">
								<div class="card-body d-flex flex-column">
									<h2 class="h5 card-title"><?= htmlspecialchars($target->name, ENT_QUOTES, 'UTF-8') ?></h2>
									<p class="card-text text-body-secondary flex-grow-1"><?= htmlspecialchars($target->intro, ENT_QUOTES, 'UTF-8') ?></p>
									<div>
										<a class="btn btn-primary btn-sm" href="/targets/<?= htmlspecialchars((string) $target->id, ENT_QUOTES, 'UTF-8') ?>">Play<span class="visually-hidden"> <?= htmlspecialchars($target->name, ENT_QUOTES, 'UTF-8') ?></span></a>
									</div>
								</div>
							</article>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>

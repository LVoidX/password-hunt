<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Targets</title>
</head>
<body>
	<h1>Targets</h1>
	<?php foreach ($targets as $target): ?>
		<h2><?= htmlspecialchars($target->name, ENT_QUOTES, 'UTF-8') ?></h2>
		<p><?= htmlspecialchars($target->intro, ENT_QUOTES, 'UTF-8') ?></p>
		<a href="/targets/<?= $target->id ?>">Play</a>
	<?php endforeach; ?>
</body>
</html>

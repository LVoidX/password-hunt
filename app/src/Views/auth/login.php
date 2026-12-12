<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Log in</title>
</head>
<body>
	<h1>Log in</h1>
	<?php foreach ($errors as $error): ?>
		<p><?= htmlspecialchars($error) ?></p>
	<?php endforeach; ?>

	<form method="post" action="/login">
		<div>
			<label for="email">Email</label>
			<input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
		</div>
		<div>
			<label for="password">Password</label>
			<input type="password" id="password" name="password" required>
		</div>
		<button type="submit">Log in</button>
	</form>
</body>
</html>

<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Register</title>
</head>
<body>
	<h1>Register</h1>
	<?php foreach ($errors as $error): ?>
		<p><?= htmlspecialchars($error) ?></p>
	<?php endforeach; ?>

	<form method="post" action="/register">
		<div>
			<label for="username">Username</label>
			<input type="text" id="username" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
		</div>
		<div>
			<label for="email">Email</label>
			<input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
		</div>
		<div>
			<label for="password">Password</label>
			<input type="password" id="password" name="password" required>
		</div>
		<button type="submit">Register</button>
	</form>
</body>
</html>

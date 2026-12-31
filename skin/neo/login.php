<!DOCTYPE html>
<html lang="en" data-theme="neon">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="shortcut icon" href="images/vngicon.png" type="image/x-icon" />
	<title><?php printf($obj->lang['title'], $obj->lang['version']); ?></title>
	<link href="<?php echo $skin; ?>/vendor/daisyui.min.css" rel="stylesheet" />
	<script src="<?php echo $skin; ?>/vendor/tailwind.js"></script>
	<link href="<?php echo $skin; ?>/css/neo.css?v=<?php echo mt_rand(); ?>" rel="stylesheet" />
	<?php if ($obj->recaptcha_login): ?>
	<script src="https://www.google.com/recaptcha/api.js" async defer></script>
	<?php endif; ?>
</head>
<body class="min-h-screen neo-body neo-grid flex items-center justify-center p-4">

	<div class="w-full max-w-sm">
		<div class="text-center mb-8">
			<div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-primary/10 mb-4 neo-login-glow">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
				</svg>
			</div>
			<h1 class="neo-brand text-2xl font-bold text-primary"><?php printf($obj->lang['version']); ?></h1>
			<p class="text-base-content/50 text-sm mt-1">Premium Link Generator</p>
		</div>

		<div class="card bg-base-100 shadow-2xl neo-login-glow">
			<div class="card-body gap-4">
				<h2 class="card-title text-base justify-center text-base-content/80">
					<?php printf($obj->lang['login']); ?>
				</h2>

				<form method="POST" action="login.php" class="space-y-4">
					<div class="form-control">
						<label class="label">
							<span class="label-text font-medium"><?php printf($obj->lang['password']); ?></span>
						</label>
						<input
							type="password"
							name="secure"
							class="input input-bordered focus:input-primary w-full"
							placeholder="••••••••"
							autofocus
						/>
					</div>

					<?php if ($obj->recaptcha_login): ?>
					<div class="flex justify-center">
						<div class="g-recaptcha" data-sitekey="<?php echo $obj->recaptcha_config['recaptcha_site_key']; ?>"></div>
					</div>
					<?php endif; ?>

					<button type="submit" name="submit" class="btn btn-primary w-full">
						<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
						</svg>
						Login
					</button>
				</form>
			</div>
		</div>

		<div class="text-center mt-6 text-xs text-base-content/30 space-y-1">
			<div>Based on <a href="https://github.com/giaythuytinh176/vinaget-script" class="link link-hover">Vinaget 2.7.0</a> by [FZ] — Developed by LTT</div>
			<div>Copyright 2009–<?php echo date('Y'); ?> <a href="http://vinaget.us/" class="link link-hover">vinaget.us</a></div>
		</div>
	</div>

</body>
</html>

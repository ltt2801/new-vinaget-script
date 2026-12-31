<!DOCTYPE html>
<html lang="en" data-theme="neon">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="shortcut icon" href="images/vngicon.png" type="image/x-icon" />
	<title><?php printf($obj->lang['title'], $obj->lang['version']); ?></title>
	<meta name="keywords" content="<?php printf($obj->lang['version']); ?>, download, get, vinaget, premium, link, generator" />
	<link href="<?php echo $skin; ?>/vendor/daisyui.min.css" rel="stylesheet" />
	<script src="<?php echo $skin; ?>/vendor/tailwind.js"></script>
	<link href="<?php echo $skin; ?>/vendor/selectize.css" rel="stylesheet" />
	<link href="<?php echo $skin; ?>/css/neo.css?v=<?php echo mt_rand(); ?>" rel="stylesheet" />
	<script src="<?php echo $skin; ?>/vendor/jquery.min.js?v=3.8.0"></script>
	<script src="<?php echo $skin; ?>/vendor/selectize.min.js?v=0.12.6"></script>
</head>
<body class="min-h-screen neo-body neo-grid">

<!-- Fullscreen list overlay -->
<div id="showlistlink" class="showlistlink fixed inset-0 z-50 flex flex-col items-center justify-center p-6" style="display:none">
	<div class="card bg-base-100 w-full max-w-4xl shadow-2xl">
		<div class="card-body">
			<h3 class="card-title text-primary">Generated Links</h3>
			<div id="listlinks">
				<textarea class="textarea textarea-bordered w-full h-64 font-mono text-sm" id="textarea"></textarea>
			</div>
			<div class="card-actions justify-between mt-2">
				<div class="flex gap-2">
					<button class="btn btn-sm btn-outline" onclick="return bbcode('list')">BB Code</button>
					<button class="btn btn-sm btn-outline" id="SelectAll">Select All</button>
					<button class="btn btn-sm btn-primary" id="copytext">Copy</button>
				</div>
				<div id="report" class="text-sm text-success self-center"></div>
				<button class="btn btn-sm btn-ghost" onclick="return makelist(document.getElementById('showresults').innerHTML)">
					✕ Close
				</button>
			</div>
		</div>
	</div>
</div>

<!-- Navbar -->
<div class="navbar neo-nav px-4 sticky top-0 z-40">
	<div class="navbar-start">
		<a href="./" class="flex items-center gap-2 hover:opacity-80 transition-opacity">
			<span class="neo-brand text-primary font-bold text-lg tracking-widest uppercase">VINAGET</span>
		</a>
	</div>
	<div class="navbar-end gap-1">
		<button type="button" class="btn btn-ghost btn-sm neo-menu-btn" id="neoMenuBtn" aria-label="Menu">☰</button>
		<div class="neo-nav-links" id="neoNavLinks">
			<a class="btn btn-ghost btn-sm" href="./"><?php printf($obj->lang['main']); ?></a>
			<a class="btn btn-ghost btn-sm" href="./?id=donate"><?php printf($obj->lang['donate']); ?></a>
			<a class="btn btn-ghost btn-sm" href="./?id=listfile"><?php printf($obj->lang['listfile']); ?></a>
			<a class="btn btn-ghost btn-sm" href="./?id=check"><?php printf($obj->lang['check']); ?></a>
			<?php if ($obj->Secure || $obj->isAdmin()): ?>
			<a class="btn btn-ghost btn-sm" href="./?id=admin"><?php printf($obj->lang['admin']); ?></a>
			<?php endif; ?>
			<?php if ($obj->Secure): ?>
			<a class="btn btn-error btn-sm btn-outline" href="./login.php?go=logout"><?php printf($obj->lang['log']); ?></a>
			<?php endif; ?>
		</div>
	</div>
</div>

<!-- Main layout -->
<div class="container mx-auto px-4 py-6 max-w-6xl">
	<div class="flex flex-col lg:flex-row gap-6">

		<!-- Sidebar -->
		<?php if ($obj->hide_plugins_col == false || $obj->hide_preacc_col == false): ?>
		<aside class="w-full lg:w-48 shrink-0">

			<?php if ($obj->hide_plugins_col == false): ?>
			<div class="card bg-base-100 shadow mb-4">
				<div class="card-body p-3">
					<h2 class="text-xs font-bold text-primary uppercase tracking-widest mb-2">
						<?php printf($obj->lang['plugins']); ?>
						<span class="badge badge-primary badge-sm ml-1"><?php echo count($host); ?></span>
					</h2>
					<div class="plugin-scroll overflow-y-auto max-h-40 lg:max-h-52 space-y-0.5 pr-1">
						<?php foreach ($host as $key => $val): ?>
						<div class="text-xs text-base-content/70 hover:text-base-content truncate"><?php echo $key; ?></div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
			<?php endif; ?>

			<?php if ($obj->hide_preacc_col == false): ?>
			<div class="card bg-base-100 shadow">
				<div class="card-body p-3">
					<h2 class="text-xs font-bold text-success uppercase tracking-widest mb-2">
						<?php printf($obj->lang['premium']); ?>
					</h2>
					<div class="flex flex-wrap gap-1">
						<?php showPlugin(); ?>
					</div>
				</div>
			</div>
			<?php endif; ?>

		</aside>
		<?php endif; ?>

		<!-- Content area -->
		<main class="flex-1 min-w-0">

			<?php if (!$obj->Secure || $obj->isAdmin()) $obj->verifyDataSecured(); ?>

			<?php
			// ---- LIST FILE ----
			if ((isset($_GET['id']) && $_GET['id'] == 'listfile') || isset($_POST['listfile']) || isset($_POST['option']) || isset($_POST['renn']) || isset($_POST['remove']) || isset($_POST['Cancel'])):
				if ($obj->listfile || $obj->isAdmin()) neo_fulllist();
				else echo '<div class="alert alert-error"><span>' . $obj->lang['notaccess'] . '</span></div>';

			// ---- DONATE ----
			elseif (isset($_GET['id']) && $_GET['id'] == 'donate'):
			?>
			<div class="card bg-base-100 shadow-xl">
				<div class="card-body">
					<h2 class="card-title text-warning"><?php printf($obj->lang['donations1']); ?></h2>
					<p class="text-base-content/60 text-sm"><?php printf($obj->lang['donations2']); ?></p>
					<form action="javascript:donate(document.getElementById('donateform'));" name="donateform" id="donateform" autocomplete="off">
						<div class="flex flex-wrap gap-3 items-end mt-4">
							<div class="form-control min-w-[12rem]">
								<label class="label"><span class="label-text text-xs"><?php printf($obj->lang['acctype']); ?></span></label>
								<select class="select select-bordered select-sm selectize-now" name="type" id="type">
									<?php
									foreach ($host as $key => $val) {
										if (!$val['alias']) {
											require_once('hosts/' . $val['file']);
											if (method_exists($val['class'], "CheckAcc")) echo "<option value='{$key}'>{$key}</option>";
										}
									}
									?>
								</select>
							</div>
							<div class="form-control flex-1 min-w-[14rem]">
								<label class="label"><span class="label-text text-xs">Account (user:pass or cookie)</span></label>
								<input type="text" name="accounts" id="accounts" class="input input-bordered input-sm w-full" placeholder="user:pass" />
							</div>
							<button type="submit" class="btn btn-primary btn-sm"><?php printf($obj->lang['sbdonate']); ?></button>
						</div>
					</form>
					<div id="wait" class="mt-3 text-sm"></div>
				</div>
			</div>

			<?php
			// ---- CHECK ACCOUNT ----
			elseif (isset($_GET['id']) && $_GET['id'] == 'check'):
				if ($obj->checkacc || $obj->isAdmin()) include("checkaccount.php");
				else echo '<div class="alert alert-error"><span>' . $obj->lang['notaccess'] . '</span></div>';

			// ---- ADMIN ----
			elseif (isset($_GET['id']) && $_GET['id'] == 'admin'):
				if ($obj->isAdmin()) include("admin.php");
				else echo '<div class="alert alert-error"><span>' . $obj->lang['notaccess'] . '</span></div>';

			// ---- MAIN FORM ----
			else:
			?>
			<div class="card bg-base-100 shadow-xl">
				<div class="card-body">
					<div class="mb-3">
						<h1 class="text-xl font-bold">
							<span class="text-warning"><?php printf($obj->lang['version']); ?></span>
							<span class="text-base-content/50 font-normal text-base"> — <?php printf($obj->lang['welcome']); ?></span>
						</h1>
						<?php if ($obj->isAdmin()):
							$obj->last_version = $obj->getversion();
							if ($obj->last_version > $obj->ltt_version):
						?>
					<div class="alert alert-info alert-sm mt-2 py-2 text-sm flex justify-between items-center">
						<span>New update available: <b>v<?php echo $obj->last_version; ?></b></span>
						<a href="./?id=admin&page=update" class="link text-xs font-semibold whitespace-nowrap">View in Update tab →</a>
					</div>
						<?php endif; endif; ?>
					</div>

					<form action="javascript:get(document.getElementById('linkform'));" name="linkform" id="linkform" autocomplete="off">
						<div class="form-control mb-3">
							<label class="label pb-1 flex-col items-start gap-1 sm:flex-row sm:items-center">
								<span class="label-text font-semibold">Links</span>
								<span class="label-text-alt text-base-content/40 text-xs">Example: http://rapidgator.net/file/xxx|password</span>
							</label>
							<textarea id="links" name="links" class="textarea textarea-bordered font-mono text-sm h-28 resize-none" placeholder="Paste your links here, one per line..."></textarea>
						</div>

						<div class="form-control mb-4">
							<label class="label pb-1 flex-col items-start gap-1 sm:flex-row sm:items-center">
								<span class="label-text font-semibold">Proxy</span>
								<span class="label-text-alt text-base-content/40 text-xs">host:port or host:port|user:pass</span>
							</label>
							<input id="proxy" name="proxy" class="input input-bordered input-sm w-full max-w-xs" placeholder="Optional proxy..." />
						</div>

						<?php if ($obj->show_func_cbox == true): ?>
						<div class="collapse collapse-arrow bg-base-200 mb-4">
							<input type="checkbox" />
							<div class="collapse-title text-sm font-medium">CBox Options</div>
							<div class="collapse-content space-y-3">
								<div class="flex gap-4">
									<label class="label cursor-pointer gap-2">
										<input type="checkbox" id="autopcbox" class="checkbox checkbox-sm checkbox-primary" />
										<span class="label-text text-sm"><?php printf($obj->lang['postcbox']); ?></span>
									</label>
									<label class="label cursor-pointer gap-2">
										<input type="checkbox" id="autosearchuser" class="checkbox checkbox-sm checkbox-primary" />
										<span class="label-text text-sm"><?php printf($obj->lang['searchuser']); ?></span>
									</label>
								</div>
								<div class="grid grid-cols-1 md:grid-cols-2 gap-3">
									<div class="form-control">
										<label class="label py-1"><span class="label-text text-xs">CBox Username</span></label>
										<input type="text" id="nick" class="input input-bordered input-sm" value="<?php echo $obj->default_cbox_username; ?>" />
									</div>
									<div class="form-control">
										<label class="label py-1"><span class="label-text text-xs">CBox Userkey</span></label>
										<input type="password" id="pass" class="input input-bordered input-sm" value="<?php echo $obj->default_cbox_userkey; ?>" />
									</div>
								</div>
							</div>
						</div>
						<?php endif; ?>

						<div class="flex items-center gap-3 flex-wrap">
							<button type="submit" id="submit" class="btn btn-primary">
								<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
								<?php printf($obj->lang['sbdown']); ?>
							</button>
							<button type="button" class="btn btn-ghost btn-sm" onclick="reseturl();return false;">
								<?php printf($obj->lang['reset']); ?>
							</button>
							<label class="label cursor-pointer gap-2">
								<input type="checkbox" name="autoreset" id="autoreset" checked class="checkbox checkbox-sm" />
								<span class="label-text text-sm"><?php printf($obj->lang['autoreset']); ?></span>
							</label>
						</div>
					</form>
				</div>
			</div>

			<!-- Results area -->
			<div id="dlhere" class="mt-4" style="display:none;">
				<div class="flex items-center justify-between mb-2">
					<span class="text-sm text-info font-semibold"><?php printf($obj->lang['dlhere']); ?></span>
					<div class="flex gap-2">
						<button class="btn btn-xs btn-ghost" onclick="return bbcode('bbcode')">BB Code</button>
						<button class="btn btn-xs btn-ghost" onclick="return makelist(document.getElementById('showresults').innerHTML)">Make List</button>
					</div>
				</div>
				<div id="bbcode" class="mb-2" style="display:none;"></div>
				<div id="showresults" class="space-y-2"></div>
			</div>

			<?php endif; ?>

		</main>
	</div>

	<!-- Footer -->
	<footer class="mt-10 pb-6">
		<div class="divider"></div>
		<?php showStat(); ?>
		<div class="text-left text-xs text-base-content/40 mt-3 space-y-1">
			<div>Based on <a href="https://github.com/giaythuytinh176/vinaget-script" class="link link-hover">Vinaget 2.7.0 Final Revision <?php printf($obj->current_version); ?></a> by [FZ].</div>
			<div>Vinaget 3.3 LTS maintained by LTT2801. <a href="https://github.com/ltt2801/new-vinaget-script" class="link link-hover" target="_blank">GitHub ↗</a></div>
			<div>©2009 - <?php echo date('Y'); ?>.<?php if ($obj->isAdmin()) echo ' System version: v' . $obj->ltt_version . '.'; ?></div>
		</div>
	</footer>
</div>

<!-- Scripts -->
<script src="<?php echo $skin; ?>/vendor/ZeroClipboard.js"></script>
<script src="<?php echo $skin; ?>/vendor/sprintf.js"></script>
<script>
	var loadimg   = "loading_black.gif";
	var loadcolor = "#67e8f9";
	var title     = '<?php echo $obj->title; ?>';
	var colorname = '<?php echo $obj->colorfn; ?>';
	var colorfile = '<?php echo $obj->colorfs; ?>';
	var lang = [];
	<?php
	foreach ($obj->lang as $key => $val) {
		$val = str_replace("'", "\'", $val);
		echo "lang['{$key}'] = '{$val}'; ";
	}
	?>
	$(function () {
		$('.selectize-now').selectize({ hideSelected: true });
		$('#neoMenuBtn').on('click', function () {
			$('#neoNavLinks').toggleClass('is-open');
		});
	});
</script>
<script src="<?php echo $skin; ?>/ajax.js?v=<?php echo mt_rand(); ?>"></script>
</body>
</html>

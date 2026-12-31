<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'config';
?>
<div class="space-y-4">
	<!-- Admin tabs -->
	<div class="neo-admin-tabs flex items-stretch bg-base-200 rounded-xl p-1 gap-0">
		<?php
		$tabs = ['config' => 'Config', 'host' => 'Host', 'account' => 'Account', 'cookie' => 'Cookie', 'debug' => 'Debug', 'update' => 'Update'];
		$tabKeys = array_keys($tabs);
		$last = end($tabKeys);
		foreach ($tabs as $slug => $label):
			$active = $page === $slug;
		?>
		<a href="?id=admin&page=<?php echo $slug; ?>"
			class="flex-1 min-w-[4.5rem] text-center text-sm font-medium px-3 py-1.5 rounded-lg transition-all duration-150 <?php echo $active ? 'bg-base-100 text-primary shadow-sm' : 'text-base-content/50 hover:text-base-content'; ?>">
			<?php echo $label; ?>
		</a>
		<?php if ($slug !== $last): ?>
		<div class="w-px my-1 <?php echo $active ? 'bg-transparent' : 'bg-base-content/10'; ?>"></div>
		<?php endif; ?>
		<?php endforeach; ?>
	</div>

	<?php if ($obj->msg): ?>
	<div class="alert alert-success py-2 text-sm">
		<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
		<span><?php echo $obj->msg; ?></span>
	</div>
	<?php endif; ?>

<?php
if ($page == 'debug') {
	echo "<form method='POST' action='debug.php' target='debug' autocomplete='off'>";
} elseif ($page !== 'update') {
	echo "<form method='POST' action='proccess.php?page={$page}' autocomplete='off'>";
}

// ---- CONFIG ----
if ($page == 'config') {
	include "config.php";

	// Language select
	$lang_select = "<select name='config[language]' class='select select-bordered select-sm'>";
	if ($handle = opendir('lang/')) {
		$blacklist = ['.', '..', '', ' '];
		while (false !== ($file = readdir($handle))) {
			if (!in_array($file, $blacklist)) {
				$lang_select .= "<option value='" . substr($file, 0, -4) . "' " . (substr($file, 0, -4) == $obj->config['language'] ? "selected" : "") . ">" . substr($file, 0, -4) . "</option>";
			}
		}
		closedir($handle);
	}
	$lang_select .= "</select>";

	// Skin select
	$skin_select = "<select name='config[skin]' class='select select-bordered select-sm'>";
	if ($handle = opendir('skin/')) {
		$blacklist = ['.', '..', '', ' ', 'index.php'];
		while (false !== ($file = readdir($handle))) {
			if (!in_array($file, $blacklist)) {
				$skin_select .= "<option value='" . $file . "' " . ($file == $obj->config['skin'] ? "selected" : "") . ">" . $file . "</option>";
			}
		}
		closedir($handle);
	}
	$skin_select .= "</select>";

	unset($obj->config['skin']);
	unset($obj->config['language']);

	echo '<div class="card bg-base-100 shadow overflow-x-auto"><div class="card-body p-0">';
	echo '<table class="table table-zebra table-sm" id="tableCONFIG">';
	echo '<thead><tr><th colspan="2" class="text-center bg-base-200 font-bold tracking-wide">CONFIG</th></tr></thead><tbody>';

	foreach ($obj->config as $ckey => $cval) {
		$label = isset($obj->lang['cfg_' . $ckey]) ? $obj->lang['cfg_' . $ckey] : $ckey;
		$title = isset($obj->lang['cfgdes_' . $ckey]) ? ' title="' . $obj->lang['cfgdes_' . $ckey] . '"' : '';
		echo '<tr><td class="font-medium text-sm w-48"' . $title . '>' . $label . '</td><td>';
		if (gettype($cval) == 'string' || gettype($cval) == 'integer') {
			if ($ckey == "api_ads") {
				echo '<input type="text" name="config[' . $ckey . ']" value="' . $cval . '" placeholder="use quick link to shorten" class="input input-bordered input-sm w-full max-w-xs" spellcheck="false" autocomplete="off">';
			} else {
				echo '<input type="text" name="config[' . $ckey . ']" value="' . $cval . '" class="input input-bordered input-sm w-full max-w-xs" spellcheck="false" autocomplete="off">';
			}
		} elseif (gettype($cval) == 'boolean') {
			echo '<div class="flex gap-4">';
			echo '<label class="label cursor-pointer gap-2"><input type="radio" value="on" name="config[' . $ckey . ']"' . ($cval ? ' checked' : '') . ' class="radio radio-sm radio-primary" /> <span class="label-text">' . $obj->lang['on'] . '</span></label>';
			echo '<label class="label cursor-pointer gap-2"><input type="radio" value="off" name="config[' . $ckey . ']"' . (!$cval ? ' checked' : '') . ' class="radio radio-sm" /> <span class="label-text">' . $obj->lang['off'] . '</span></label>';
			echo '</div>';
		}
		echo '</td></tr>';
	}
	echo '<tr><td class="font-medium text-sm">Languages</td><td>' . $lang_select . '</td></tr>';
	echo '<tr><td class="font-medium text-sm">Skin</td><td>' . $skin_select . '</td></tr>';
	echo '</tbody></table></div></div>';

	// CBOX CONFIG
	echo '<div id="tableCBOXCONFIG" class="card bg-base-100 shadow" style="' . ($obj->config['show_func_cbox'] ? "" : "display:none") . '">';
	echo '<div class="card-body p-0"><table class="table table-zebra table-sm">';
	echo '<thead><tr><th colspan="2" class="text-center bg-base-200 font-bold tracking-wide">CBOX CONFIG</th></tr></thead><tbody>';
	foreach ($obj->cbox_config as $ckey => $cval) {
		$label = isset($obj->lang['cfg_' . $ckey]) ? $obj->lang['cfg_' . $ckey] : $ckey;
		$title = isset($obj->lang['cfgdes_' . $ckey]) ? ' title="' . $obj->lang['cfgdes_' . $ckey] . '"' : '';
		echo '<tr><td class="font-medium text-sm w-48"' . $title . '>' . $label . '</td><td>';
		if (gettype($cval) == 'string' || gettype($cval) == 'integer') {
			echo '<input type="text" name="cbox_config[' . $ckey . ']" value="' . $cval . '" class="input input-bordered input-sm w-full max-w-xs" spellcheck="false" autocomplete="off">';
		} elseif (gettype($cval) == 'boolean') {
			echo '<div class="flex gap-4">';
			echo '<label class="label cursor-pointer gap-2"><input type="radio" value="on" name="cbox_config[' . $ckey . ']"' . ($cval ? ' checked' : '') . ' class="radio radio-sm radio-primary" /> <span class="label-text">' . $obj->lang['on'] . '</span></label>';
			echo '<label class="label cursor-pointer gap-2"><input type="radio" value="off" name="cbox_config[' . $ckey . ']"' . (!$cval ? ' checked' : '') . ' class="radio radio-sm" /> <span class="label-text">' . $obj->lang['off'] . '</span></label>';
			echo '</div>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table></div></div>';

	// RECAPTCHA CONFIG
	echo '<div id="tableRECAPTCHACONFIG" class="card bg-base-100 shadow" style="' . ($obj->config['recaptcha_login'] ? "" : "display:none") . '">';
	echo '<div class="card-body p-0"><table class="table table-zebra table-sm">';
	echo '<thead><tr><th colspan="2" class="text-center bg-base-200 font-bold tracking-wide">RECAPTCHA CONFIG</th></tr></thead><tbody>';
	foreach ($obj->recaptcha_config as $ckey => $cval) {
		$label = isset($obj->lang['cfg_' . $ckey]) ? $obj->lang['cfg_' . $ckey] : $ckey;
		$title = isset($obj->lang['cfgdes_' . $ckey]) ? ' title="' . $obj->lang['cfgdes_' . $ckey] . '"' : '';
		echo '<tr><td class="font-medium text-sm w-48"' . $title . '>' . $label . '</td><td>';
		if (gettype($cval) == 'string' || gettype($cval) == 'integer') {
			echo '<input type="text" name="recaptcha_config[' . $ckey . ']" value="' . $cval . '" class="input input-bordered input-sm w-full max-w-xs" spellcheck="false" autocomplete="off">';
		} elseif (gettype($cval) == 'boolean') {
			echo '<div class="flex gap-4">';
			echo '<label class="label cursor-pointer gap-2"><input type="radio" value="on" name="recaptcha_config[' . $ckey . ']"' . ($cval ? ' checked' : '') . ' class="radio radio-sm radio-primary" /> <span class="label-text">' . $obj->lang['on'] . '</span></label>';
			echo '<label class="label cursor-pointer gap-2"><input type="radio" value="off" name="recaptcha_config[' . $ckey . ']"' . (!$cval ? ' checked' : '') . ' class="radio radio-sm" /> <span class="label-text">' . $obj->lang['off'] . '</span></label>';
			echo '</div>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table></div></div>';
	?>
	<div class="flex justify-center mt-2">
		<button id="submit" type="submit" name="submit" class="btn btn-primary btn-sm mt-2">
			<?php echo $obj->lang['saveconfig']; ?>
		</button>
	</div>
	<script>
		$('input[name="config[show_func_cbox]"]').click(function () {
			$(this).val() === 'on' ? $("#tableCBOXCONFIG").show() : $("#tableCBOXCONFIG").hide();
		});
		$('input[name="config[recaptcha_login]"]').click(function () {
			if ($(this).val() === 'on') {
				$("#tableRECAPTCHACONFIG").show();
				$("#tableRECAPTCHACONFIG input").attr("required", "true");
			} else {
				$("#tableRECAPTCHACONFIG input").removeAttr("required");
				$("#tableRECAPTCHACONFIG").hide();
			}
		});
	</script>
<?php
}

// ---- COOKIE ----
elseif ($page == 'cookie') { ?>
	<div class="card bg-base-100 shadow">
		<div class="card-body">
			<h3 class="card-title text-sm">Add Cookie</h3>
			<div class="flex flex-wrap gap-3 items-end">
				<div class="form-control">
					<label class="label py-1"><span class="label-text text-xs"><?php printf($obj->lang['acctype']); ?></span></label>
					<select class="select select-bordered select-sm selectize-now" name="type" id="type">
						<?php foreach ($host as $key => $val) {
							if (!$val['alias']) {
								require_once 'hosts/' . $val['file'];
								if (method_exists($val['class'], "CheckAcc")) echo "<option value='{$key}'>{$key}</option>";
							}
						} ?>
					</select>
				</div>
				<div class="form-control flex-1">
					<label class="label py-1"><span class="label-text text-xs">Cookie (abc=xyz;)</span></label>
					<textarea name="cookie" id="cookie" rows="3" class="textarea textarea-bordered text-sm font-mono" placeholder="put cookie here (abc=xyz;)"></textarea>
				</div>
				<button type="submit" class="btn btn-primary btn-sm self-end">Submit</button>
			</div>
		</div>
	</div>

	<div class="card bg-base-100 shadow overflow-x-auto">
		<table class="table table-zebra table-sm" id="tableCOOKIE">
			<thead><tr><th colspan="3" class="text-center bg-base-200 font-bold">COOKIES</th></tr>
			<tr><th>Host</th><th>Cookie</th><th></th></tr></thead>
			<tbody>
			<?php
			ksort($obj->cookies);
			foreach ($obj->cookies as $ckey => $cookies) {
				if ($cookies['cookie'] != "") {
					echo '<tr><td class="font-bold whitespace-nowrap">' . $ckey . '</td><td class="break-all text-xs font-mono text-base-content/60">' . $cookies['cookie'] . '</td><td><a href="proccess.php?page=cookie&del=' . $ckey . '" class="btn btn-xs btn-error btn-outline">Delete</a></td></tr>';
				}
			}
			?>
			</tbody>
		</table>
	</div>
<?php
}

// ---- ACCOUNT ----
elseif ($page == 'account') { ?>
	<div class="card bg-base-100 shadow">
		<div class="card-body">
			<h3 class="card-title text-sm">Add Account</h3>
			<div class="flex flex-wrap gap-3 items-end">
				<div class="form-control">
					<label class="label py-1"><span class="label-text text-xs"><?php printf($obj->lang['acctype']); ?></span></label>
					<select class="select select-bordered select-sm selectize-now" name="type" id="type">
						<?php foreach ($host as $key => $val) {
							if (!$val['alias']) echo "<option value='{$key}'>{$key}</option>";
						} ?>
					</select>
				</div>
				<div class="form-control flex-1">
					<label class="label py-1"><span class="label-text text-xs">Accounts (one per line: user:pass)</span></label>
					<textarea name="account" id="accounts" rows="3" class="textarea textarea-bordered text-sm font-mono" placeholder="user:pass"></textarea>
				</div>
				<button type="submit" class="btn btn-primary btn-sm self-end">Submit</button>
			</div>
		</div>
	</div>

	<div class="card bg-base-100 shadow overflow-x-auto">
		<table class="table table-zebra table-sm" id="tableAccount">
			<thead><tr><th colspan="3" class="text-center bg-base-200 font-bold">ACCOUNTS</th></tr>
			<tr><th>Host</th><th>Account</th><th></th></tr></thead>
			<tbody>
			<?php
			ksort($obj->acc);
			foreach ($obj->acc as $ckey => $val) {
				$max = count($val['accounts']);
				if ($max != 0) {
					for ($i = 0; $i < $max; $i++) {
						echo '<tr><td class="font-bold whitespace-nowrap">' . $ckey . '</td><td class="break-all text-xs font-mono text-base-content/60">' . $val['accounts'][$i] . '</td><td><a href="proccess.php?page=account&del=' . $i . '&host=' . $ckey . '" class="btn btn-xs btn-error btn-outline">Delete</a></td></tr>';
					}
				}
			}
			?>
			</tbody>
		</table>
	</div>
<?php
}

// ---- HOST ----
elseif ($page == 'host') { ?>
	<div class="card bg-base-100 shadow overflow-x-auto">
		<table class="table table-zebra table-sm" id="tableHOST">
			<thead>
				<tr><th colspan="4" class="text-center bg-base-200 font-bold">HOST SETTINGS</th></tr>
				<tr><th>Host</th><th>Max Size</th><th>Proxy</th><th class="text-center">Direct</th></tr>
			</thead>
			<tbody>
			<?php
			ksort($obj->acc);
			foreach ($obj->acc as $ckey => $val) {
				echo '<tr>
					<td class="font-bold">' . $ckey . '</td>
					<td><input type="text" name="host[' . $ckey . '][max_size]" value="' . $val['max_size'] . '" class="input input-bordered input-xs w-24"/></td>
					<td><input type="text" name="host[' . $ckey . '][proxy]" value="' . $val['proxy'] . '" class="input input-bordered input-xs w-40"/></td>
					<td class="text-center"><input type="checkbox" name="host[' . $ckey . '][direct]" value="ON" ' . ($val['direct'] ? 'checked' : '') . ' class="checkbox checkbox-sm checkbox-primary"/></td>
				</tr>';
			}
			?>
			</tbody>
		</table>
	</div>
	<div class="flex justify-center mt-3">
		<button id="submit" type="submit" name="submit" class="btn btn-primary">Save Changes</button>
	</div>
<?php
}

// ---- UPDATE ----
elseif ($page == 'update') {
	$current_ver   = intval(@file_get_contents('version.txt'));
	$latest_ver    = $obj->getversion();
	$has_update    = $latest_ver > $current_ver && $latest_ver > 0;
	$zip_url       = "https://github.com/ltt2801/new-vinaget-script/archive/v{$latest_ver}.zip";
	$releases      = "https://github.com/ltt2801/new-vinaget-script/releases";
	$changelog_txt = $obj->curl('https://raw.githubusercontent.com/ltt2801/new-vinaget-script/master/changelog.txt', '', '', 0);
?>
	<div class="grid gap-4" style="grid-template-columns:1fr 2fr;height:500px">

		<!-- Left: Version Info & Actions -->
		<div class="card bg-base-100 shadow overflow-y-auto">
			<div class="card-body space-y-4">
				<h3 class="card-title text-sm">Version Info</h3>

				<div class="flex flex-col gap-2">
					<div class="bg-base-200 rounded-box px-3 py-2 flex justify-between items-center">
						<span class="text-xs text-base-content/50">Current</span>
						<span class="text-sm font-bold text-primary"><?php echo $current_ver > 0 ? 'v' . $current_ver : '?'; ?></span>
					</div>
					<div class="bg-base-200 rounded-box px-3 py-2 flex justify-between items-center">
						<span class="text-xs text-base-content/50">Latest</span>
						<span id="updateLatest" class="text-sm font-bold <?php echo $has_update ? 'text-warning' : 'text-success'; ?>"><?php echo $latest_ver > 0 ? 'v' . $latest_ver : 'N/A'; ?></span>
					</div>
					<div class="bg-base-200 rounded-box px-3 py-2 flex justify-between items-center">
						<span class="text-xs text-base-content/50">Status</span>
						<span id="updateStatus">
						<?php if ($latest_ver <= 0): ?>
						<span class="text-xs font-bold text-error">No connection</span>
						<?php elseif ($has_update): ?>
						<span class="text-xs font-bold text-warning">Update available</span>
						<?php else: ?>
						<span class="text-xs font-bold text-success">Up to date</span>
						<?php endif; ?>
						</span>
					</div>
				</div>

				<div class="flex flex-col gap-1 items-start space-y-2">
					<a href="?id=admin&page=update" class="btn btn-xs btn-ghost" id="btnCheckUpdate">
						<svg id="iconCheckUpdate" xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
						Check for Update
					</a>
					<a href="<?php echo $releases; ?>" target="_blank" class="btn btn-xs btn-ghost">
						<svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
						View all releases
					</a>
				</div>

				<?php if ($has_update): ?>
				<div id="updateBanner" class="alert alert-secondary text-xs py-2">
					<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
					<span>Folder <code>data</code> will be preserved.</span>
				</div>
				<form id="updateNowForm" method="POST" action="proccess.php?page=update" onsubmit="return confirm('Update to v<?php echo $latest_ver; ?>?\nAll files except data/ will be overwritten.');">
					<input type="hidden" name="version" value="<?php echo $latest_ver; ?>">
					<button type="submit" class="btn btn-warning btn-sm w-full">
						<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/></svg>
						Update system to v<?php echo $latest_ver; ?>
					</button>
					<div class="text-center mt-3">
						<span class="text-xs text-base-content/40">or </span><a href="<?php echo $zip_url; ?>" class="text-xs text-base-content/40 hover:text-base-content/70 transition-colors underline">download v<?php echo $latest_ver; ?> for manual update</a>
					</div>
				</form>
				<?php endif; ?>
			</div>
		</div>

		<!-- Right: Changelog -->
		<div class="card bg-base-100 shadow flex flex-col" style="height:500px">
			<div class="px-4 pt-4 pb-2 border-b border-base-200 shrink-0">
				<h3 class="card-title text-sm">Changelog</h3>
			</div>
			<?php if ($changelog_txt): ?>
			<pre class="text-xs font-mono text-base-content/80 overflow-y-auto px-4 py-3 leading-relaxed whitespace-pre-wrap flex-1" style="min-height:0"><?php echo htmlspecialchars($changelog_txt); ?></pre>
			<?php else: ?>
			<div class="px-4 py-6 text-sm text-base-content/40 text-center flex-1">changelog.txt not found</div>
			<?php endif; ?>
		</div>

	</div>
	<style>
		@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
	</style>
	<script>
	(function() {
		var btn    = document.getElementById('btnCheckUpdate');
		var icon   = document.getElementById('iconCheckUpdate');
		var elStatus  = document.getElementById('updateStatus');
		var elLatest  = document.getElementById('updateLatest');
		var elBanner  = document.getElementById('updateBanner');
		var elUpdateForm = document.getElementById('updateNowForm');

		function spinStart() {
			icon.style.transition = 'none';
			icon.style.transform  = 'rotate(0deg)';
			icon.style.animation  = 'spin 0.7s linear infinite';
		}
		function spinStop() {
			icon.style.animation = 'none';
			icon.style.transform = 'rotate(0deg)';
		}

		btn.addEventListener('click', function(e) {
			e.preventDefault();
			spinStart();
			elStatus.innerHTML = '<span class="text-xs font-bold text-base-content/50">Checking...</span>';

			fetch('index.php?checkversion=1')
				.then(function(r) { return r.json(); })
				.then(function(data) {
					spinStop();
					if (data.error) {
						elStatus.innerHTML = '<span class="text-xs font-bold text-error">Error</span>';
						return;
					}
					var current = data.current;
					var latest  = data.latest;
					var hasUpdate = latest > current && latest > 0;

					// Update Latest cell
					elLatest.className = 'text-sm font-bold ' + (hasUpdate ? 'text-warning' : 'text-success');
					elLatest.textContent = latest > 0 ? 'v' + latest : 'N/A';

					// Update Status cell
					if (latest <= 0) {
						elStatus.innerHTML = '<span class="text-xs font-bold text-error">No connection</span>';
					} else if (hasUpdate) {
						elStatus.innerHTML = '<span class="text-xs font-bold text-warning">Update available</span>';
					} else {
						elStatus.innerHTML = '<span class="text-xs font-bold text-success">Up to date</span>';
					}

					// Show/hide update banner & button
					if (elBanner) elBanner.style.display = hasUpdate ? '' : 'none';
					if (elUpdateForm) elUpdateForm.style.display = hasUpdate ? '' : 'none';
				})
				.catch(function() {
					spinStop();
					elStatus.innerHTML = '<span class="text-xs font-bold text-error">No connection</span>';
				});
		});
	})();
	</script>
<?php
}

// ---- DEBUG ----
elseif ($page == 'debug') { ?>
	<div class="card bg-base-100 shadow">
		<div class="card-body">
			<h3 class="card-title text-sm">HTTP Debugger</h3>
			<div class="grid grid-cols-1 gap-3 max-w-2xl">
				<?php foreach (['URL' => 'link', 'POST' => 'post', 'COOKIE' => 'cookie', 'PROXY' => 'proxy'] as $lbl => $id): ?>
				<div class="form-control">
					<label class="label py-1"><span class="label-text text-xs font-mono font-bold"><?php echo $lbl; ?></span></label>
					<input type="text" id="<?php echo $id; ?>" name="<?php echo $id; ?>" class="input input-bordered input-sm font-mono" />
				</div>
				<?php endforeach; ?>
			</div>
			<div class="flex gap-2 mt-2">
				<button type="submit" class="btn btn-primary btn-sm">Debug</button>
				<button type="button" onclick="form.reset()" class="btn btn-ghost btn-sm">Reset</button>
			</div>
		</div>
	</div>
	</form>
	<div class="card bg-base-100 shadow mt-4">
		<div class="card-body p-0">
			<iframe name="debug" class="w-full rounded-box" style="height:400px;background:white;" src="debug.php"></iframe>
		</div>
	</div>
<?php
} else {
	echo '<div class="alert alert-warning"><span>Page not available</span></div>';
}

if ($page !== 'debug' && $page !== 'update') echo "</form>";
?>
</div>

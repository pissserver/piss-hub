<?php
// Tab switcher aplikasi PISS Hub — include di dalam sidebar tiap aplikasi.
// Taruh setelah role_session + connection (butuh $_SESSION dan mysql).

$hubCurrent = '';
if (preg_match('#/(timbangan|lapak|listrik)/#', $_SERVER['SCRIPT_NAME'], $hm)) {
	$hubCurrent = $hm[1];
}
$hubBase = preg_replace('#/'.preg_quote($hubCurrent, '#').'/.*$#i', '', $_SERVER['SCRIPT_NAME']);

$hubRole = isset($_SESSION['role']) ? $_SESSION['role'] : '';

if (in_array($hubRole, ['spv', 'pp', 'keuangan'], true)) {
	$hubUser = mysql_real_escape_string($_SESSION['username']);
	$hubQ = mysql_query("SELECT lapak, timbangan, listrik FROM admin WHERE username = '".$hubUser."' LIMIT 1");
	$hubF = mysql_fetch_assoc($hubQ);
	$hubLapak = ($hubF && $hubF['lapak'] === 'Yes');
	$hubTimbangan = ($hubF && $hubF['timbangan'] === 'Yes');
	$hubListrik = ($hubF && $hubF['listrik'] === 'Yes');

	$hubFolder = '';
	if ($hubRole === 'spv') $hubFolder = 'spv/';
	elseif ($hubRole === 'pp') $hubFolder = 'pp/';
	elseif ($hubRole === 'keuangan') $hubFolder = 'kk/';
	$hubTimbanganPath = 'timbangan/'.$hubFolder.'dashboard.php';
} else {
	// Cashier / Checker
	$hubLapak = false;
	$hubTimbangan = true;
	$hubListrik = true;
	$hubTimbanganPath = 'timbangan/dashboard.php';
}

$hubTabs = [];
if ($hubTimbangan) $hubTabs[] = ['dir' => 'timbangan', 'path' => $hubTimbanganPath, 'icon' => 'fa-balance-scale', 'label' => 'Timbangan'];
if ($hubLapak)     $hubTabs[] = ['dir' => 'lapak',     'path' => 'lapak/dashboard.php',     'icon' => 'fa-building',       'label' => 'Lapak'];
if ($hubListrik)   $hubTabs[] = ['dir' => 'listrik',   'path' => 'listrik/dashboard.php',   'icon' => 'fa-bolt',           'label' => 'Listrik'];

$hubApps = [
	'timbangan' => ['label' => 'Timbangan', 'icon' => 'fa-balance-scale'],
	'lapak' => ['label' => 'Lapak', 'icon' => 'fa-building'],
	'listrik' => ['label' => 'Listrik', 'icon' => 'fa-bolt'],
];
$hubApp = isset($hubApps[$hubCurrent]) ? $hubApps[$hubCurrent] : ['label' => 'PISS Hub', 'icon' => 'fa-th-large'];
$hubVersionTables = [
	'timbangan' => 'update_timbangan',
	'lapak' => 'update_lapak',
	'listrik' => 'update_listrik',
];
$hubVersion = '';
if (isset($hubVersionTables[$hubCurrent])) {
	$hubVersionQuery = mysql_query("SELECT version FROM ".$hubVersionTables[$hubCurrent]." ORDER BY id DESC LIMIT 1") or die(mysql_error());
	$hubVersionData = mysql_fetch_assoc($hubVersionQuery);
	if ($hubVersionData && $hubVersionData['version'] !== '') {
		$hubVersion = $hubVersionData['version'];
	}
}
$hubAppPath = $hubBase.'/'.$hubCurrent.'/dashboard.php';
$hubActiveTabIndex = 0;
foreach ($hubTabs as $index => $tab) {
	if ($hubCurrent === $tab['dir']) {
		$hubAppPath = $hubBase.'/'.$tab['path'];
		$hubActiveTabIndex = $index;
		break;
	}
}
$hubTabCount = max(count($hubTabs), 1);
$hubTabWidth = 100 / $hubTabCount;
?>
<a class="hub-brand" href="<?= htmlspecialchars($hubAppPath, ENT_QUOTES, 'UTF-8') ?>" aria-label="<?= htmlspecialchars($hubApp['label'], ENT_QUOTES, 'UTF-8') ?>">
	<span class="hub-brand-mark"><i class="fa <?= $hubApp['icon'] ?>" aria-hidden="true"></i></span>
	<span class="hub-brand-copy">
		<span class="hub-brand-title">
			<strong class="hub-brand-name"><?= htmlspecialchars($hubApp['label'], ENT_QUOTES, 'UTF-8') ?></strong>
			<?php if ($hubVersion !== '') : ?>
				<span class="hub-brand-version">v<?= htmlspecialchars($hubVersion, ENT_QUOTES, 'UTF-8') ?></span>
			<?php endif; ?>
		</span>
		<span class="hub-brand-caption">PISS HUB WORKSPACE</span>
	</span>
</a>
<div id="hub-tabs">
	<div class="hub-tabs-track">
		<span class="hub-tabs-indicator" aria-hidden="true" style="left: <?= $hubActiveTabIndex * $hubTabWidth ?>%; width: <?= $hubTabWidth ?>%;"></span>
		<?php foreach ($hubTabs as $tab) : ?>
		<?php if ($hubCurrent === $tab['dir']) : ?>
			<span class="hub-tab hub-tab-active" aria-current="page" title="<?= $tab['label'] ?>">
				<i class="fa fa-fw <?= $tab['icon'] ?>" aria-hidden="true"></i>
				<span class="hub-tab-label"><?= $tab['label'] ?></span>
			</span>
		<?php else : ?>
			<a href="<?= $hubBase.'/'.$tab['path'] ?>" class="hub-tab" title="<?= $tab['label'] ?>">
				<i class="fa fa-fw <?= $tab['icon'] ?>" aria-hidden="true"></i>
				<span class="hub-tab-label"><?= $tab['label'] ?></span>
			</a>
		<?php endif; ?>
		<?php endforeach; ?>
	</div>
</div>
<div class="hub-page-search" id="hub-page-search" role="search" aria-label="Cari halaman" data-current-app="<?= htmlspecialchars($hubApp['label'], ENT_QUOTES, 'UTF-8') ?>">
	<button class="hub-page-search-toggle" id="hub-page-search-toggle" type="button" aria-label="Buka pencarian halaman" aria-expanded="false" aria-controls="hub-page-search-input">
		<i class="fa fa-search" aria-hidden="true"></i>
	</button>
	<div class="hub-page-search-field">
		<i class="fa fa-search hub-page-search-icon" aria-hidden="true"></i>
		<label class="sr-only" for="hub-page-search-input">Cari halaman yang tersedia untuk akun Anda</label>
		<input id="hub-page-search-input" name="hub-page-search-query" type="search" placeholder="Cari halaman..." autocomplete="off" readonly aria-controls="hub-page-search-results" aria-expanded="false">
		<kbd class="hub-page-search-shortcut" aria-hidden="true">Ctrl K</kbd>
	</div>
	<div class="hub-page-search-results" id="hub-page-search-results" role="listbox" aria-label="Hasil pencarian halaman" hidden></div>
	<span class="sr-only" id="hub-page-search-status" aria-live="polite" aria-atomic="true"></span>
</div>
<style>
	.hub-brand{display:flex;align-items:center;gap:12px;margin:14px 12px 10px;padding:11px 12px;min-height:64px;border:1px solid rgba(148,163,184,.16);border-radius:14px;background:linear-gradient(145deg,#243449,#182235 72%);color:#f8fafc;text-decoration:none;transition:border-color .2s ease,transform .2s ease,box-shadow .2s ease;}
	.hub-brand:hover,.hub-brand:focus{color:#fff;text-decoration:none;border-color:rgba(96,165,250,.45);box-shadow:0 8px 22px rgba(2,8,23,.24);transform:translateY(-1px);}
	.hub-brand:focus{outline:2px solid #93c5fd;outline-offset:2px;}
	.hub-brand-mark{display:flex;flex:0 0 40px;align-items:center;justify-content:center;width:40px;height:40px;border-radius:12px;background:linear-gradient(145deg,#38bdf8,#2563eb);color:#fff;font-size:17px;box-shadow:inset 0 1px 0 rgba(255,255,255,.25),0 5px 12px rgba(37,99,235,.25);}
	.hub-brand-copy{display:flex;min-width:0;flex-direction:column;gap:3px;}
	.hub-brand-title{display:flex;min-width:0;align-items:center;gap:6px;}
	.hub-brand-name{overflow:hidden;color:#f8fafc;font-size:14px;font-weight:700;letter-spacing:.045em;text-overflow:ellipsis;white-space:nowrap;}
	.hub-brand-version{flex:none;padding:2px 5px;border:1px solid rgba(147,197,253,.28);border-radius:6px;background:rgba(37,99,235,.16);color:#bfdbfe;font-size:9px;font-weight:700;letter-spacing:.02em;line-height:1.2;}
	.hub-brand-caption{color:#94a3b8;font-size:9px;font-weight:700;letter-spacing:.16em;white-space:nowrap;}
	#hub-tabs{margin:0 12px;padding:0 0 12px;border-bottom:1px solid rgba(148,163,184,.14);}
	.hub-tabs-track{position:relative;display:flex;min-width:0;padding:0;border:1px solid rgba(148,163,184,.12);border-radius:12px;background:rgba(4,12,24,.3);}
	.hub-tabs-indicator{position:absolute;top:3px;bottom:3px;border-radius:9px;background:linear-gradient(135deg,#facc15,#f59e0b);box-shadow:0 3px 9px rgba(245,158,11,.2);transition:left .25s ease,width .25s ease;}
	.hub-tab{position:relative;z-index:1;display:flex;flex:1;min-width:0;min-height:48px;flex-direction:column;align-items:center;justify-content:center;gap:4px;padding:5px 2px;border:0;border-radius:9px;background:transparent;color:#cbd5e1;text-align:center;text-decoration:none;transition:color .2s ease;}
	.hub-tab i{font-size:11px;line-height:1;}
	.hub-tab-label{display:block;max-width:100%;overflow:hidden;font-size:10px;font-weight:600;line-height:1.1;text-overflow:ellipsis;white-space:nowrap;}
	.hub-tab:hover,.hub-tab:focus{background:rgba(255,255,255,.07);color:#fff;text-decoration:none;}
	.hub-tab:focus{outline:2px solid #93c5fd;outline-offset:-2px;}
	.hub-tab-active,.hub-tab-active:hover{background:transparent;color:#1f2937;text-decoration:none;}
	.hub-tab-active i,.hub-tab-active .hub-tab-label{color:#1f2937;}
	body.sidebar-collapse #hub-tabs{display:none;}
	body.sidebar-collapse .hub-brand{justify-content:center;margin:14px 8px 10px;padding:10px 0;}
	body.sidebar-collapse .hub-brand-copy{display:none;}
	body.sidebar-collapse .hub-brand-mark{flex-basis:40px;}
	@media (min-width:1025px){
		body,#page-wrapper{background-color:#f1f3f5!important;}
		#wrapper{background-color:#f1f3f5;}
		.navbar.navbar-fixed-top{top:14px;left:268px;right:14px;height:56px;display:flex;align-items:center;justify-content:space-between;border:0;border-radius:16px;background:#428bca!important;box-shadow:0 10px 28px rgba(15,23,42,.18);transition:left .25s ease;}
		.navbar-header.bg-primary{position:absolute;top:0;left:12px;width:42px;height:56px;min-height:56px;background:transparent!important;}
		.navbar-header{display:flex;align-items:center;min-height:56px;}
		.sidebar-toggle-btn{width:42px;height:42px;margin:0;border:1px solid rgba(255,255,255,.12);border-radius:12px;background:rgba(255,255,255,.07);color:#e2e8f0;transition:background .2s ease,border-color .2s ease,color .2s ease;}
		.sidebar-toggle-btn:hover,.sidebar-toggle-btn:focus{border-color:rgba(147,197,253,.45);border-radius:12px;background:rgba(255,255,255,.14);color:#fff;}
		.sidebar-toggle-btn:focus{outline:2px solid #93c5fd;outline-offset:2px;}
		.navbar .navbar-top-links{position:absolute;top:0;right:0;height:56px;display:flex;align-items:center;gap:8px;margin:0!important;padding:0 12px;float:none!important;}
		.navbar .navbar-top-links>li,.navbar .navbar-top-links>.btn{display:flex;float:none!important;align-items:center;margin:0!important;}
		.navbar .navbar-top-links>li>a.dropdown-toggle{display:flex;min-height:42px;align-items:center;gap:5px;padding:0 13px!important;border:1px solid rgba(255,255,255,.2);border-radius:13px;color:#fff!important;transition:border-color .2s ease,background .2s ease;}
		.navbar .navbar-top-links>li>a.dropdown-toggle:hover,.navbar .navbar-top-links>li>a.dropdown-toggle:focus{background-color:transparent!important;border-color:rgba(255,255,255,.2);color:#fff!important;}
		.navbar .navbar-top-links>li>a.dropdown-toggle:focus{outline:2px solid rgba(255,255,255,.75);outline-offset:2px;}
		.navbar .navbar-top-links>li>a.dropdown-toggle i{color:#fff!important;}
		.navbar .btn.btn-clock,.navbar .btn.btn-calc,.navbar .btn.btn-canvas,.navbar .btn.btn-cut{display:inline-flex;min-width:42px;height:42px;align-items:center;justify-content:center;margin:0!important;padding:0 12px;border:1px solid rgba(255,255,255,.2);border-radius:13px;background:rgba(255,255,255,.14);box-shadow:inset 0 1px 0 rgba(255,255,255,.12);color:#fff;transition:background .2s ease,border-color .2s ease,transform .2s ease;}
		.navbar .btn.btn-clock{gap:8px;}
		.navbar .btn.btn-clock:hover,.navbar .btn.btn-calc:hover,.navbar .btn.btn-canvas:hover,.navbar .btn.btn-cut:not(.blink):hover{transform:translateY(-1px);border-color:rgba(255,255,255,.36);background:rgba(255,255,255,.22)!important;}
		.navbar .btn.btn-clock:focus,.navbar .btn.btn-calc:focus,.navbar .btn.btn-canvas:focus,.navbar .btn.btn-cut:focus{outline:2px solid rgba(255,255,255,.75);outline-offset:2px;}
		.navbar .btn.btn-clock .time-text,.navbar .btn.btn-clock .icon-clock,.navbar .btn.btn-calc i,.navbar .btn.btn-canvas i,.navbar .btn.btn-cut i{color:#fff!important;}
		.navbar .notification{top:-5px;right:-5px;min-width:17px;padding:3px 5px;border:2px solid #428bca;font-size:9px;font-weight:700;line-height:1;}
		.navbar .navbar-top-links .dropdown-menu{margin-top:10px;border:0;border-radius:12px;box-shadow:0 14px 36px rgba(15,23,42,.2);}
		.navbar-default.sidebar{position:fixed!important;top:14px!important;left:14px!important;width:240px!important;height:calc(100vh - 28px)!important;margin:0!important;overflow-x:hidden;overflow-y:auto;border:0;border-radius:18px;background:#172235;box-shadow:none;scrollbar-width:thin;scrollbar-color:rgba(148,163,184,.25) transparent;transition:width .25s ease,transform .25s ease;}
		.sidebar-nav.navbar-collapse{height:auto!important;min-height:100%!important;padding:0!important;overflow:visible!important;border:0!important;border-radius:18px;background:linear-gradient(180deg,#1d2a3e,#172235 34%,#141f30)!important;}
		#page-wrapper{margin-left:270px!important;padding-top:16px!important;border-left:0!important;transition:margin-left .25s ease;}
		body.sidebar-collapse .navbar.navbar-fixed-top{left:104px;}
		body.sidebar-collapse .navbar-default.sidebar{width:76px!important;}
		body.sidebar-collapse #page-wrapper{margin-left:104px!important;}
	}

	.sidebar-nav .nav li > a {
		font-size: 13px !important;
	}

	.sidebar-nav .nav li > a > span:not(.arrow) {
		flex: 1 1 auto !important;
		min-width: 0;
		text-align: left;
	}

	.sidebar-nav .nav li > a > .arrow {
		display: inline-flex !important;
		flex: 0 0 16px !important;
		align-items: center;
		justify-content: flex-end;
		width: 16px;
		min-width: 16px;
		margin-left: auto !important;
		text-align: right;
		float: none;
	}

	body.sidebar-collapse .sidebar-nav #side-menu > li > a {
		display: flex !important;
		width: 100% !important;
		box-sizing: border-box !important;
		justify-content: center !important;
		gap: 0 !important;
		margin: 4px 0 !important;
		padding: 7px 0 !important;
		text-align: center !important;
	}

	body.sidebar-collapse .sidebar-nav #side-menu > li > a > i:not(.arrow) {
		flex: 0 0 34px !important;
		width: 34px !important;
		min-width: 34px !important;
		height: 34px !important;
		margin: 0 !important;
	}

	body.sidebar-collapse .sidebar-nav #side-menu > li > a > .arrow {
		display: none !important;
	}

	@media (min-width: 1025px) {
		#side-menu {
			margin-bottom: 0 !important;
			padding-bottom: 86px !important;
		}

		.navbar-default.sidebar .profile-card-sidebar {
			position: fixed !important;
			z-index: 20 !important;
			bottom: 14px !important;
			left: 14px !important;
			display: flex !important;
			width: 240px !important;
			min-height: 70px !important;
			box-sizing: border-box !important;
			align-items: center !important;
			padding: 10px 16px !important;
			border: 0 !important;
			border-radius: 0 0 18px 18px !important;
			background: #172235 !important;
			box-shadow: none !important;
			margin: 0 !important;
		}

		.navbar-default.sidebar .profile-card-sidebar::after {
			display: block !important;
			position: absolute !important;
			z-index: 1 !important;
			inset: auto !important;
			top: 50% !important;
			right: 18px !important;
			width: 28px !important;
			height: 28px !important;
			border-radius: 50% !important;
			background: transparent !important;
			box-shadow: 0 0 9px rgba(59, 130, 246, .18) !important;
			color: #38bdf8 !important;
			content: "\f0a3" !important;
			font-family: FontAwesome !important;
			font-size: 26px !important;
			line-height: 28px !important;
			text-align: center !important;
			text-shadow: 0 2px 8px rgba(37, 99, 235, .35) !important;
			pointer-events: none !important;
			filter: none !important;
			opacity: 1 !important;
			transform: translateY(-50%) !important;
			animation: none !important;
		}

		.navbar-default.sidebar .profile-card-sidebar::before {
			display: block !important;
			position: absolute !important;
			top: 0 !important;
			right: 16px !important;
			left: 16px !important;
			height: 1px !important;
			background: rgba(148, 163, 184, .2) !important;
			box-shadow: none !important;
			content: "" !important;
			filter: none !important;
			opacity: 1 !important;
			pointer-events: none !important;
			animation: none !important;
		}

		.navbar-default.sidebar .profile-card-sidebar:hover {
			transform: none !important;
			box-shadow: none !important;
		}

		.navbar-default.sidebar .profile-avatar img {
			width: 40px !important;
			height: 40px !important;
		}

		.navbar-default.sidebar .profile-card-sidebar .text-profile b,
		.navbar-default.sidebar .profile-card-sidebar .profile-info b {
			display: flex !important;
			width: 100% !important;
			align-items: center !important;
			margin-bottom: 2px !important;
			color: #f8fafc !important;
			font-size: 13px !important;
			font-weight: 600 !important;
		}

		.navbar-default.sidebar .profile-card-sidebar .text-profile,
		.navbar-default.sidebar .profile-card-sidebar .profile-info {
			flex: 1 1 auto !important;
			min-width: 0 !important;
			padding-right: 40px !important;
		}

		.navbar-default.sidebar .profile-card-sidebar .text-profile b::after,
		.navbar-default.sidebar .profile-card-sidebar .profile-info b::after {
			display: flex;
			position: absolute;
			z-index: 2;
			top: 50%;
			right: 18px;
			width: 28px;
			height: 28px;
			align-items: center;
			justify-content: center;
			color: #ffffff;
			content: "\f00c";
			font-family: FontAwesome;
			font-size: 11px;
			line-height: 1;
			text-align: center;
			transform: translateY(-50%);
		}

		.navbar-default.sidebar .profile-card-sidebar .text-profile span,
		.navbar-default.sidebar .profile-card-sidebar .profile-info span {
			color: #94a3b8 !important;
			font-size: 11px !important;
		}

		.navbar-default.sidebar .profile-card-sidebar .level-badge-nav {
			display: inline-flex !important;
			align-items: center !important;
			justify-content: flex-start !important;
			gap: 5px !important;
			margin-top: 3px !important;
			padding: 3px 7px !important;
			box-sizing: border-box !important;
			border: 1px solid rgba(167, 139, 250, .34) !important;
			border-radius: 6px !important;
			background: linear-gradient(120deg, rgba(124, 58, 237, .2), rgba(49, 46, 75, .72)) !important;
			box-shadow: inset 0 1px rgba(255, 255, 255, .06), 0 2px 8px rgba(79, 70, 229, .12) !important;
			color: #ddd6fe !important;
			font-size: 8px !important;
			font-weight: 600 !important;
			line-height: 1.2 !important;
			letter-spacing: .04em !important;
			animation: none !important;
		}

		.navbar-default.sidebar .profile-card-sidebar .level-badge-nav.color-manager-nav {
			border-color: rgba(251, 191, 36, .34) !important;
			background: linear-gradient(120deg, rgba(161, 98, 7, .24), rgba(68, 47, 22, .78)) !important;
			box-shadow: inset 0 1px rgba(255, 255, 255, .06), 0 2px 8px rgba(245, 158, 11, .1) !important;
			color: #fcd34d !important;
		}

		.navbar-default.sidebar .profile-card-sidebar .level-badge-nav.color-developer-nav {
			border-color: rgba(129, 140, 248, .38) !important;
			background: linear-gradient(120deg, rgba(79, 70, 229, .24), rgba(49, 46, 75, .82)) !important;
			color: #c7d2fe !important;
		}

		.navbar-default.sidebar .profile-card-sidebar .level-badge-nav i {
			font-size: 9px !important;
			line-height: 1 !important;
		}

		body.sidebar-collapse .navbar-default.sidebar .profile-card-sidebar {
			left: 14px !important;
			width: 76px !important;
			height: 64px !important;
			min-height: 64px !important;
			justify-content: center !important;
			padding: 8px 0 !important;
			border-radius: 0 0 18px 18px !important;
			margin: 0 !important;
		}

		body.sidebar-collapse .navbar-default.sidebar .profile-card-sidebar::after {
			display: none !important;
		}

		body.sidebar-collapse .navbar-default.sidebar .profile-avatar img {
			width: 40px !important;
			height: 40px !important;
		}
	}

	#side-menu {
		padding-bottom: 86px !important;
	}

	@media (max-width: 1024px) {
		.navbar-default.sidebar .profile-card-sidebar {
			position: fixed !important;
			z-index: 20 !important;
			bottom: 0 !important;
			left: 0 !important;
			display: flex !important;
			width: 230px !important;
			min-height: 70px !important;
			box-sizing: border-box !important;
			align-items: center !important;
			padding: 10px 16px !important;
			border: 0 !important;
			border-radius: 0 !important;
			background: #1f2937 !important;
			box-shadow: none !important;
			margin: 0 !important;
		}

		.navbar-default.sidebar .profile-card-sidebar::before {
			display: block !important;
			position: absolute !important;
			top: 0 !important;
			right: 16px !important;
			left: 16px !important;
			height: 1px !important;
			background: rgba(148, 163, 184, .2) !important;
			content: "" !important;
			pointer-events: none !important;
		}

		.navbar-default.sidebar .profile-card-sidebar::after {
			display: flex !important;
			position: absolute !important;
			z-index: 1 !important;
			inset: auto !important;
			top: 50% !important;
			right: 18px !important;
			width: 28px !important;
			height: 28px !important;
			align-items: center !important;
			justify-content: center !important;
			background: transparent !important;
			box-shadow: 0 0 9px rgba(59, 130, 246, .18) !important;
			color: #38bdf8 !important;
			content: "\f0a3" !important;
			font-family: FontAwesome !important;
			font-size: 26px !important;
			line-height: 1 !important;
			text-shadow: 0 2px 8px rgba(37, 99, 235, .35) !important;
			pointer-events: none !important;
			transform: translateY(-50%) !important;
		}

		.navbar-default.sidebar .profile-card-sidebar .text-profile,
		.navbar-default.sidebar .profile-card-sidebar .profile-info {
			flex: 1 1 auto !important;
			min-width: 0 !important;
			padding-right: 40px !important;
		}

		.navbar-default.sidebar .profile-card-sidebar .text-profile b::after,
		.navbar-default.sidebar .profile-card-sidebar .profile-info b::after {
			display: flex !important;
			position: absolute !important;
			z-index: 2 !important;
			top: 50% !important;
			right: 18px !important;
			width: 28px !important;
			height: 28px !important;
			align-items: center !important;
			justify-content: center !important;
			color: #ffffff !important;
			content: "\f00c" !important;
			font-family: FontAwesome !important;
			font-size: 11px !important;
			line-height: 1 !important;
			text-align: center !important;
			transform: translateY(-50%) !important;
		}

		body.sidebar-collapse .navbar-default.sidebar .profile-card-sidebar {
			left: 0 !important;
			width: 60px !important;
			height: 60px !important;
			min-height: 60px !important;
			justify-content: center !important;
			padding: 8px 0 !important;
		}

		body.sidebar-collapse .navbar-default.sidebar .profile-card-sidebar::after {
			display: none !important;
		}
	}

	.navbar-default.sidebar .profile-card-sidebar .role-badge {
		display: inline-flex !important;
		align-items: center !important;
		gap: 4px !important;
		margin: 0 !important;
		padding: 2px 6px !important;
		box-sizing: border-box !important;
		min-height: 20px !important;
		border: 1px solid rgba(129, 140, 248, .3) !important;
		border-radius: 999px !important;
		background: linear-gradient(120deg, rgba(79, 70, 229, .2), rgba(30, 41, 59, .82)) !important;
		box-shadow: inset 0 1px rgba(255, 255, 255, .05), 0 2px 6px rgba(79, 70, 229, .1) !important;
		color: #c7d2fe !important;
		font-size: 8px !important;
		font-weight: 600 !important;
		letter-spacing: .03em !important;
		line-height: 1 !important;
		white-space: nowrap !important;
	}

	.navbar-default.sidebar .profile-card-sidebar .role-badge::before {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		flex: 0 0 10px;
		width: 10px;
		height: 10px;
		color: #a5b4fc !important;
		content: "\f007";
		font-family: FontAwesome;
		font-size: 8px;
		line-height: 10px;
	}

	.navbar-default.sidebar .profile-card-sidebar .profile-meta {
		display: flex;
		align-items: center;
		flex-wrap: nowrap;
		gap: 4px;
		max-width: 100%;
		min-width: 0;
	}

	.navbar-default.sidebar .profile-card-sidebar .meta-separator {
		flex: 0 0 auto;
		color: rgba(148, 163, 184, .65);
		font-size: 9px;
		line-height: 1;
	}

	.navbar-default.sidebar .profile-card-sidebar .shift-badge {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		flex: 0 0 auto;
		box-sizing: border-box;
		min-height: 20px;
		padding: 2px 6px;
		border: 1px solid transparent;
		border-radius: 999px;
		font-size: 8px !important;
		font-weight: 600;
		line-height: 1 !important;
		white-space: nowrap;
	}

	.navbar-default.sidebar .profile-card-sidebar .shift-pagi {
		border-color: rgba(74, 222, 128, .24);
		background: rgba(22, 101, 52, .28);
		color: #86efac !important;
	}

	.navbar-default.sidebar .profile-card-sidebar .shift-sore {
		border-color: rgba(251, 191, 36, .24);
		background: rgba(146, 64, 14, .28);
		color: #fcd34d !important;
	}

	.navbar-default.sidebar .profile-card-sidebar .shift-malam {
		border-color: rgba(165, 180, 252, .26);
		background: rgba(67, 56, 202, .24);
		color: #c4b5fd !important;
	}

	.navbar.navbar-fixed-top {
		border: 1px solid rgba(148, 163, 184, .16) !important;
		background:
			radial-gradient(circle at 16% 12%, rgba(56, 189, 248, .2), transparent 34%),
			radial-gradient(circle at 86% 92%, rgba(168, 85, 247, .18), transparent 32%),
			linear-gradient(120deg, #1d2b42, #172235 55%, #1b1b32) !important;
		box-shadow: 0 14px 36px rgba(2, 8, 23, .26), inset 0 1px rgba(255, 255, 255, .05) !important;
	}

	.navbar.navbar-fixed-top .navbar-header.bg-primary {
		background: transparent !important;
	}

	.navbar.navbar-fixed-top .navbar-toggle {
		border-color: rgba(203, 213, 225, .24) !important;
		border-radius: 10px;
		background: rgba(255, 255, 255, .06);
	}

	.navbar.navbar-fixed-top .navbar-toggle .icon-bar {
		background: #dbeafe !important;
	}

	.navbar .navbar-top-links .dropdown-menu {
		border: 1px solid rgba(148, 163, 184, .2) !important;
		background: linear-gradient(145deg, #1d2b42, #141d2e) !important;
		color: #e2e8f0;
	}

	.navbar .navbar-top-links .dropdown-menu > li > a {
		border-radius: 7px;
		color: #e2e8f0 !important;
		transition: background-color .18s ease, color .18s ease;
	}

	.navbar .navbar-top-links .dropdown-menu > li > a:hover,
	.navbar .navbar-top-links .dropdown-menu > li > a:focus {
		background: rgba(96, 165, 250, .16) !important;
		color: #fff !important;
	}

	.navbar-default.sidebar,
	.sidebar-nav.navbar-collapse {
		background:
			radial-gradient(circle at 12% 9%, rgba(56, 189, 248, .2), transparent 26%),
			radial-gradient(circle at 92% 23%, rgba(168, 85, 247, .17), transparent 28%),
			radial-gradient(circle at 18% 82%, rgba(244, 114, 182, .1), transparent 30%),
			radial-gradient(rgba(191, 219, 254, .1) .8px, transparent 1px) 0 0 / 20px 20px,
			linear-gradient(155deg, #1d2b42 0%, #172235 48%, #15182b 100%) !important;
	}

	.navbar-default.sidebar .profile-card-sidebar {
		isolation: isolate;
		overflow: hidden !important;
		background: linear-gradient(135deg, rgba(27, 43, 64, .98), rgba(22, 25, 45, .98)) !important;
	}

	.navbar-default.sidebar .profile-card-sidebar .hub-profile-orb {
		position: absolute;
		z-index: 0;
		border-radius: 50%;
		filter: blur(7px);
		opacity: .72;
		pointer-events: none;
		will-change: transform;
	}

	.navbar-default.sidebar .profile-card-sidebar .hub-profile-orb-cyan {
		top: 2px;
		left: 10%;
		width: 34px;
		height: 34px;
		background: radial-gradient(circle, rgba(34, 211, 238, .9) 0%, rgba(34, 211, 238, .48) 45%, transparent 76%);
		animation: hub-profile-orb-bounce 4.8s ease-in-out infinite alternate;
	}

	.navbar-default.sidebar .profile-card-sidebar .hub-profile-orb-violet {
		top: 24px;
		left: 58%;
		width: 30px;
		height: 30px;
		background: radial-gradient(circle, rgba(192, 132, 252, .9) 0%, rgba(168, 85, 247, .48) 46%, transparent 76%);
		animation: hub-profile-orb-bounce-reverse 5.4s ease-in-out infinite alternate;
	}

	.navbar-default.sidebar .profile-card-sidebar > :not(.hub-profile-orb):not(.hub-profile-verified) {
		position: relative;
		z-index: 1;
	}

	.navbar-default.sidebar .profile-card-sidebar::after,
	.navbar-default.sidebar .profile-card-sidebar .text-profile b::after,
	.navbar-default.sidebar .profile-card-sidebar .profile-info b::after {
		display: none !important;
		content: none !important;
	}

	.navbar-default.sidebar .profile-card-sidebar .hub-profile-verified {
		position: absolute !important;
		z-index: 3 !important;
		top: 50% !important;
		right: 18px !important;
		display: flex !important;
		width: 28px !important;
		height: 28px !important;
		align-items: center !important;
		justify-content: center !important;
		transform: translateY(-50%) !important;
		pointer-events: none;
	}

	.navbar-default.sidebar .profile-card-sidebar .hub-profile-verified .fa-certificate {
		position: absolute;
		color: #22d3ee;
		font-size: 28px;
		line-height: 1;
		text-shadow: 0 2px 8px rgba(37, 99, 235, .42);
	}

	.navbar-default.sidebar .profile-card-sidebar .hub-profile-verified .fa-check {
		position: relative;
		z-index: 1;
		color: #fff;
		font-size: 11px;
		line-height: 1;
		transform: translateY(-.5px);
	}

	@keyframes hub-profile-orb-bounce {
		from {
			transform: translate3d(-4px, -2px, 0) scale(.82);
		}
		to {
			transform: translate3d(42px, 8px, 0) scale(1.08);
		}
	}

	@keyframes hub-profile-orb-bounce-reverse {
		from {
			transform: translate3d(16px, 4px, 0) scale(1.02);
		}
		to {
			transform: translate3d(-40px, -10px, 0) scale(.78);
		}
	}

	@media (prefers-reduced-motion: reduce) {
		.navbar-default.sidebar .profile-card-sidebar .hub-profile-orb {
			animation: none;
		}
	}

	.hub-page-search {
		display: none;
		box-sizing: border-box;
		z-index: 1;
		font-family: inherit;
	}

	.hub-page-search.is-ready {
		display: flex;
	}

	.hub-page-search-field {
		position: relative;
		display: flex;
		width: 100%;
		align-items: center;
	}

	#hub-page-search-input {
		width: 100%;
		height: 40px;
		box-sizing: border-box;
		padding: 0 62px 0 42px;
		border: 1px solid rgba(148, 163, 184, .22);
		border-radius: 13px;
		outline: 0;
		background: rgba(5, 12, 24, .45);
		box-shadow: inset 0 1px rgba(255, 255, 255, .04);
		color: #f8fafc;
		font-size: 13px;
		transition: border-color .2s ease, background-color .2s ease, box-shadow .2s ease;
	}

	#hub-page-search-input::placeholder {
		color: #a7b3c5;
		opacity: 1;
	}

	#hub-page-search-input:focus {
		border-color: rgba(96, 165, 250, .72);
		background: rgba(5, 12, 24, .72);
		box-shadow: 0 0 0 3px rgba(59, 130, 246, .16);
	}

	.hub-page-search-icon {
		position: absolute;
		left: 15px;
		z-index: 1;
		color: #7dd3fc;
		font-size: 13px;
		pointer-events: none;
	}

	.hub-page-search-shortcut {
		position: absolute;
		right: 9px;
		padding: 3px 6px;
		border: 1px solid rgba(148, 163, 184, .2);
		border-radius: 6px;
		background: rgba(148, 163, 184, .09);
		color: #aebbd0;
		font-family: inherit;
		font-size: 9px;
		line-height: 1.2;
		pointer-events: none;
	}

	.hub-page-search-results {
		position: absolute;
		top: calc(100% + 9px);
		right: 0;
		left: 0;
		max-height: min(62vh, 420px);
		overflow-y: auto;
		padding: 6px;
		border: 1px solid rgba(148, 163, 184, .2);
		border-radius: 14px;
		background: linear-gradient(145deg, #1d2b42, #141d2e);
		box-shadow: 0 18px 42px rgba(2, 8, 23, .42);
	}

	.hub-page-search-results[hidden] {
		display: none !important;
	}

	.hub-page-search-result {
		display: flex;
		min-height: 46px;
		align-items: center;
		gap: 10px;
		padding: 7px 9px;
		border: 1px solid transparent;
		border-radius: 10px;
		color: #e2e8f0 !important;
		text-decoration: none !important;
		transition: background-color .16s ease, border-color .16s ease, transform .16s ease;
	}

	.hub-page-search-result:hover,
	.hub-page-search-result:focus {
		border-color: rgba(125, 211, 252, .18);
		outline: none;
		background: rgba(59, 130, 246, .14);
		color: #fff !important;
		transform: translateX(2px);
	}

	.hub-page-search-result:focus-visible {
		outline: 2px solid #7dd3fc;
		outline-offset: 1px;
	}

	.hub-page-search-result-icon {
		display: flex;
		flex: 0 0 30px;
		width: 30px;
		height: 30px;
		align-items: center;
		justify-content: center;
		border: 1px solid rgba(125, 211, 252, .17);
		border-radius: 9px;
		background: linear-gradient(145deg, rgba(56, 189, 248, .19), rgba(99, 102, 241, .14));
		color: #7dd3fc;
		font-size: 12px;
	}

	.hub-page-search-result-copy {
		display: flex;
		min-width: 0;
		flex: 1 1 auto;
		flex-direction: column;
		gap: 2px;
	}

	.hub-page-search-result-label {
		overflow: hidden;
		color: #f1f5f9;
		font-size: 12px;
		font-weight: 600;
		text-overflow: ellipsis;
		white-space: nowrap;
	}

	.hub-page-search-result-context {
		color: #94a3b8;
		font-size: 10px;
		line-height: 1.2;
	}

	.hub-page-search-result-arrow {
		color: #7c8da6;
		font-size: 11px;
	}

	.hub-page-search-empty {
		padding: 14px 12px;
		color: #cbd5e1;
		font-size: 12px;
		text-align: center;
	}

	.hub-page-search-toggle {
		display: none;
		width: 42px;
		height: 42px;
		align-items: center;
		justify-content: center;
		border: 1px solid rgba(148, 163, 184, .22);
		border-radius: 12px;
		background: rgba(255, 255, 255, .07);
		color: #bae6fd;
		font-size: 14px;
		transition: background-color .18s ease, border-color .18s ease;
	}

	.hub-page-search-toggle:hover,
	.hub-page-search-toggle:focus {
		border-color: rgba(125, 211, 252, .55);
		outline: 2px solid rgba(125, 211, 252, .35);
		outline-offset: 2px;
		background: rgba(255, 255, 255, .13);
		color: #fff;
	}

	@media (min-width: 1025px) {
		.navbar .hub-page-search {
			position: absolute;
			top: 7px;
			left: 68px;
			width: min(380px, calc(100% - 500px));
		}
	}

	@media (max-width: 1024px) {
		.navbar.navbar-fixed-top {
			display: flex;
			min-height: 50px;
			align-items: center;
			flex-wrap: nowrap;
			border-right: 0 !important;
			border-left: 0 !important;
			border-radius: 0 0 15px 15px;
		}

		.navbar.navbar-fixed-top .navbar-header {
			display: flex;
			width: auto !important;
			flex: 0 0 auto !important;
			align-items: center;
		}

		.navbar .navbar-top-links {
			position: relative;
			display: flex;
			width: auto;
			flex: 0 0 auto;
			align-items: center;
			float: none !important;
			margin: 0;
			padding: 0 6px;
		}

		.navbar .navbar-top-links > li {
			display: flex;
			float: none !important;
			align-items: center;
		}

		.navbar .navbar-top-links .dropdown-toggle b {
			display: none;
		}

		.navbar .hub-page-search {
			position: relative;
			min-width: 0;
			max-width: 280px;
			flex: 1 1 200px;
			margin: 0 6px;
		}
	}

	@media (max-width: 640px) {
		.navbar .hub-page-search {
			width: 42px;
			max-width: 42px;
			flex: 0 0 42px;
			margin: 0 4px;
		}

		.hub-page-search-toggle {
			display: flex;
		}

		.hub-page-search-field {
			display: none;
		}

		.hub-page-search.is-expanded {
			position: fixed;
			top: 58px;
			right: 12px;
			left: 12px;
			width: auto;
			max-width: none;
			margin: 0;
		}

		.hub-page-search.is-expanded .hub-page-search-toggle {
			display: none;
		}

		.hub-page-search.is-expanded .hub-page-search-field {
			display: flex;
		}
	}
</style>
<script>
	(function () {
		function initializeHubPageSearch() {
			var profileCards = document.querySelectorAll('.profile-card-sidebar');
			Array.prototype.forEach.call(profileCards, function (card) {
				if (!card.querySelector('.hub-profile-orb')) {
					['cyan', 'violet'].forEach(function (color) {
						var orb = document.createElement('span');
						orb.className = 'hub-profile-orb hub-profile-orb-' + color;
						orb.setAttribute('aria-hidden', 'true');
						card.insertBefore(orb, card.firstChild);
					});
				}
				if (!card.querySelector('.hub-profile-verified')) {
					var verified = document.createElement('span');
					verified.className = 'hub-profile-verified';
					verified.setAttribute('aria-hidden', 'true');
					var certificate = document.createElement('i');
					certificate.className = 'fa fa-certificate';
					var check = document.createElement('i');
					check.className = 'fa fa-check';
					verified.appendChild(certificate);
					verified.appendChild(check);
					card.appendChild(verified);
				}
			});

			var search = document.getElementById('hub-page-search');
			var nav = document.querySelector('.navbar.navbar-fixed-top');
			var input = document.getElementById('hub-page-search-input');
			var toggle = document.getElementById('hub-page-search-toggle');
			var results = document.getElementById('hub-page-search-results');
			var status = document.getElementById('hub-page-search-status');
			var appLabel = search && search.getAttribute('data-current-app');

			if (!search || !nav || !input || !toggle || !results || !status) {
				return;
			}

			input.value = '';
			var searchInputEnabled = false;

			var topLinks = nav.querySelector('.navbar-top-links');
			nav.insertBefore(search, topLinks || null);
			search.classList.add('is-ready');

			var pages = [];
			var seen = Object.create(null);
			var sourceLinks = document.querySelectorAll('#side-menu a[href], #hub-tabs a[href]');

			Array.prototype.forEach.call(sourceLinks, function (link) {
				var rawHref = link.getAttribute('href');
				if (!rawHref || rawHref.trim() === '#' || /^\s*(javascript|mailto|tel):/i.test(rawHref)) {
					return;
				}

				var url;
				try {
					url = new URL(rawHref, window.location.href);
				} catch (error) {
					return;
				}

				if ((url.protocol !== 'http:' && url.protocol !== 'https:') || url.origin !== window.location.origin) {
					return;
				}

				var labelNode = link.cloneNode(true);
				Array.prototype.forEach.call(labelNode.querySelectorAll('i, .arrow, .notification, .notification-revision, .notification-revision-hidden'), function (node) {
					node.remove();
				});
				var label = (link.getAttribute('aria-label') || labelNode.textContent).replace(/\s+/g, ' ').trim();
				var key = url.pathname + url.search;

				if (!label || seen[key]) {
					return;
				}
				seen[key] = true;

				var iconNode = link.querySelector('i');
				var iconClass = 'fa-file-text-o';
				if (iconNode) {
					Array.prototype.forEach.call(iconNode.classList, function (className) {
						if (/^fa-[a-z0-9-]+$/.test(className) && className !== 'fa-fw') {
							iconClass = className;
						}
					});
				}

				pages.push({
					label: label,
					href: url.href,
					icon: iconClass,
					context: link.closest('#hub-tabs') ? 'Aplikasi yang tersedia' : appLabel
				});
			});

			function normalize(value) {
				return value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
			}

			function closeResults(collapseSearch) {
				results.hidden = true;
				input.setAttribute('aria-expanded', 'false');
				if (collapseSearch && window.matchMedia('(max-width: 640px)').matches) {
					search.classList.remove('is-expanded');
					toggle.setAttribute('aria-expanded', 'false');
				}
			}

			function showEmptyState(message) {
				var empty = document.createElement('div');
				empty.className = 'hub-page-search-empty';
				empty.textContent = message;
				results.appendChild(empty);
			}

			function renderResults() {
				var query = normalize(input.value.trim());
				results.textContent = '';

				if (!query) {
					closeResults(false);
					status.textContent = '';
					return;
				}

				var terms = query.split(/\s+/);
				var matches = pages.filter(function (page) {
					var searchable = normalize(page.label + ' ' + page.context);
					return terms.every(function (term) {
						return searchable.indexOf(term) !== -1;
					});
				});

				if (!matches.length) {
					showEmptyState('Tidak ada halaman yang cocok dengan pencarian Anda.');
					status.textContent = 'Tidak ada halaman yang cocok.';
				} else {
					matches.slice(0, 8).forEach(function (page) {
						var result = document.createElement('a');
						result.className = 'hub-page-search-result';
						result.href = page.href;
						result.setAttribute('role', 'option');
						result.setAttribute('tabindex', '0');
						result.setAttribute('aria-label', page.label + ', ' + page.context);

						var iconBox = document.createElement('span');
						iconBox.className = 'hub-page-search-result-icon';
						var icon = document.createElement('i');
						icon.className = 'fa ' + page.icon;
						icon.setAttribute('aria-hidden', 'true');
						iconBox.appendChild(icon);

						var copy = document.createElement('span');
						copy.className = 'hub-page-search-result-copy';
						var label = document.createElement('span');
						label.className = 'hub-page-search-result-label';
						label.textContent = page.label;
						var context = document.createElement('span');
						context.className = 'hub-page-search-result-context';
						context.textContent = page.context;
						copy.appendChild(label);
						copy.appendChild(context);

						var arrow = document.createElement('i');
						arrow.className = 'fa fa-angle-right hub-page-search-result-arrow';
						arrow.setAttribute('aria-hidden', 'true');

						result.appendChild(iconBox);
						result.appendChild(copy);
						result.appendChild(arrow);
						results.appendChild(result);
					});
					status.textContent = matches.length + ' halaman ditemukan.';
				}

				results.hidden = false;
				input.setAttribute('aria-expanded', 'true');
			}

			input.addEventListener('input', renderResults);
			input.addEventListener('focus', function () {
				if (!searchInputEnabled) {
					input.value = '';
					input.removeAttribute('readonly');
					searchInputEnabled = true;
				}
				if (input.value.trim()) {
					renderResults();
				}
			});
			input.addEventListener('keydown', function (event) {
				if (event.key === 'ArrowDown') {
					var firstResult = results.querySelector('.hub-page-search-result');
					if (firstResult) {
						event.preventDefault();
						firstResult.focus();
					}
				} else if (event.key === 'Escape') {
					closeResults(true);
					input.blur();
				}
			});

			results.addEventListener('keydown', function (event) {
				if (event.key !== 'ArrowDown' && event.key !== 'ArrowUp' && event.key !== 'Escape') {
					return;
				}

				var resultLinks = results.querySelectorAll('.hub-page-search-result');
				var currentIndex = Array.prototype.indexOf.call(resultLinks, document.activeElement);
				event.preventDefault();

				if (event.key === 'Escape') {
					input.focus();
					closeResults(false);
				} else if (event.key === 'ArrowDown' && currentIndex < resultLinks.length - 1) {
					resultLinks[currentIndex + 1].focus();
				} else if (event.key === 'ArrowUp' && currentIndex > 0) {
					resultLinks[currentIndex - 1].focus();
				} else if (event.key === 'ArrowUp') {
					input.focus();
				}
			});

			results.addEventListener('click', function () {
				if (document.body.classList.contains('sidebar-open')) {
					document.body.classList.remove('sidebar-open');
				}
			});

			toggle.addEventListener('click', function () {
				var expanded = search.classList.toggle('is-expanded');
				toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
				if (expanded) {
					input.focus();
				} else {
					closeResults(false);
				}
			});

			document.addEventListener('click', function (event) {
				if (!search.contains(event.target)) {
					closeResults(true);
				}
			});

			document.addEventListener('keydown', function (event) {
				if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
					event.preventDefault();
					if (window.matchMedia('(max-width: 640px)').matches) {
						search.classList.add('is-expanded');
						toggle.setAttribute('aria-expanded', 'true');
					}
					input.focus();
				}
			});

		}

		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', initializeHubPageSearch);
		} else {
			initializeHubPageSearch();
		}
	})();
</script>
<?php include __DIR__ . '/hub_welcome_modal.php'; ?>

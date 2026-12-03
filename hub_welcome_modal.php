<?php
if (!isset($_SESSION['show_welcome_modal']) || $_SESSION['show_welcome_modal'] !== true) {
	return;
}

unset($_SESSION['show_welcome_modal']);

$hubWelcomeRole = isset($_SESSION['role']) ? trim((string) $_SESSION['role']) : '';
$hubWelcomeName = '';
$hubWelcomeRoleKey = strtolower($hubWelcomeRole);

if (isset($_SESSION['checker']) && $_SESSION['checker'] !== '') {
	$hubWelcomeCode = mysql_real_escape_string($_SESSION['checker']);
	$hubWelcomeResult = mysql_query("SELECT checker_name FROM checker WHERE checker_code = '".$hubWelcomeCode."' LIMIT 1") or die(mysql_error());
	$hubWelcomeUser = mysql_fetch_assoc($hubWelcomeResult);
	if ($hubWelcomeUser && !empty($hubWelcomeUser['checker_name'])) {
		$hubWelcomeName = $hubWelcomeUser['checker_name'];
	}
} elseif (in_array($hubWelcomeRoleKey, ['cashier', 'checker'], true) && !empty($_SESSION['username'])) {
	$hubWelcomeCode = mysql_real_escape_string($_SESSION['username']);
	$hubWelcomeResult = mysql_query("SELECT checker_name FROM checker WHERE checker_code = '".$hubWelcomeCode."' LIMIT 1") or die(mysql_error());
	$hubWelcomeUser = mysql_fetch_assoc($hubWelcomeResult);
	if ($hubWelcomeUser && !empty($hubWelcomeUser['checker_name'])) {
		$hubWelcomeName = $hubWelcomeUser['checker_name'];
	}
} elseif (!empty($_SESSION['username'])) {
	$hubWelcomeUsername = mysql_real_escape_string($_SESSION['username']);
	$hubWelcomeResult = mysql_query("SELECT name, username FROM admin WHERE username = '".$hubWelcomeUsername."' LIMIT 1") or die(mysql_error());
	$hubWelcomeUser = mysql_fetch_assoc($hubWelcomeResult);
	if ($hubWelcomeUser) {
		$hubWelcomeName = !empty($hubWelcomeUser['name']) ? $hubWelcomeUser['name'] : $hubWelcomeUser['username'];
	}
}

if ($hubWelcomeName === '') {
	$hubWelcomeName = isset($_SESSION['username']) && $_SESSION['username'] !== ''
		? $_SESSION['username']
		: 'Pengguna';
}

$hubWelcomeRoleLabels = [
	'cashier' => 'Kasir',
	'checker' => 'Checker',
	'spv' => 'Supervisor',
	'pp' => 'PP',
	'keuangan' => 'Keuangan',
	'manager' => 'Manager',
	'developer' => 'Developer',
	'admin' => 'Administrator',
];
$hubWelcomeRoleLabel = isset($hubWelcomeRoleLabels[$hubWelcomeRoleKey])
	? $hubWelcomeRoleLabels[$hubWelcomeRoleKey]
	: ($hubWelcomeRole !== '' ? $hubWelcomeRole : 'Pengguna');
$hubWelcomeHour = (int) date('G');
$hubWelcomeGreeting = $hubWelcomeHour < 11
	? 'Selamat pagi'
	: ($hubWelcomeHour < 15 ? 'Selamat siang' : ($hubWelcomeHour < 18 ? 'Selamat sore' : 'Selamat malam'));
?>
<div class="hub-welcome-overlay" id="hub-welcome-overlay" hidden>
	<section class="hub-welcome-card" role="dialog" aria-modal="true" aria-labelledby="hub-welcome-title" aria-describedby="hub-welcome-description" tabindex="-1">
		<div class="hub-welcome-orb hub-welcome-orb-one" aria-hidden="true"></div>
		<div class="hub-welcome-orb hub-welcome-orb-two" aria-hidden="true"></div>
		<button class="hub-welcome-close" type="button" aria-label="Tutup sambutan">
			<i class="fa fa-times" aria-hidden="true"></i>
		</button>

		<div class="hub-welcome-symbol" aria-hidden="true">
			<span class="hub-welcome-symbol-ring"></span>
			<i class="fa fa-star" id="hub-welcome-event-icon"></i>
		</div>
		<p class="hub-welcome-eyebrow"><span></span> PISS HUB <b>•</b> WORKSPACE</p>
		<h2 id="hub-welcome-title">
			<span><?= htmlspecialchars($hubWelcomeGreeting, ENT_QUOTES, 'UTF-8') ?>,</span>
			<strong><?= htmlspecialchars($hubWelcomeName, ENT_QUOTES, 'UTF-8') ?></strong>
		</h2>
		<p class="hub-welcome-description" id="hub-welcome-description">
			Selamat datang kembali. Semoga aktivitas hari ini berjalan lancar dan penuh pencapaian.
		</p>
		<div class="hub-welcome-observance" id="hub-welcome-observance" role="status" hidden>
			<span class="hub-welcome-observance-icon"><i class="fa" id="hub-welcome-observance-icon" aria-hidden="true"></i></span>
			<span class="hub-welcome-observance-copy">
				<strong id="hub-welcome-observance-title"></strong>
				<span id="hub-welcome-observance-message"></span>
			</span>
		</div>
		<div class="hub-welcome-tags">
			<span><i class="fa fa-user" aria-hidden="true"></i><?= htmlspecialchars($hubWelcomeRoleLabel, ENT_QUOTES, 'UTF-8') ?></span>
		</div>
		<button class="hub-welcome-continue" type="button">
			Mulai bekerja <i class="fa fa-arrow-right" aria-hidden="true"></i>
		</button>
		<p class="hub-welcome-footnote"><i class="fa fa-shield" aria-hidden="true"></i> Workspace operasional PISS yang aman</p>
	</section>
</div>
<style>
	.hub-welcome-overlay {
		position: fixed;
		z-index: 20000;
		inset: 0;
		display: grid;
		box-sizing: border-box;
		place-items: center;
		padding: 24px;
		background: rgba(8, 14, 29, .64);
		backdrop-filter: blur(8px);
		opacity: 0;
		transition: opacity .32s ease;
	}

	.hub-welcome-overlay[hidden] {
		display: none !important;
	}

	.hub-welcome-overlay.is-visible {
		opacity: 1;
	}

	.hub-welcome-card {
		position: relative;
		width: min(440px, 100%);
		box-sizing: border-box;
		overflow: hidden;
		padding: 36px 34px 27px;
		border: 1px solid rgba(255, 255, 255, .76);
		border-radius: 25px;
		background: linear-gradient(150deg, #fff 0%, #f8fbff 62%, #f7f5ff 100%);
		box-shadow: 0 30px 90px rgba(2, 8, 23, .32), 0 2px 8px rgba(15, 23, 42, .08);
		text-align: center;
		transform: translateY(16px) scale(.97);
		transition: transform .42s cubic-bezier(.2, .8, .2, 1), opacity .3s ease;
		opacity: 0;
	}

	.hub-welcome-overlay.is-visible .hub-welcome-card {
		transform: translateY(0) scale(1);
		opacity: 1;
	}

	.hub-welcome-card::before {
		position: absolute;
		top: 0;
		right: 0;
		left: 0;
		height: 4px;
		background: linear-gradient(90deg, #38bdf8, #6366f1 48%, #c084fc 78%, #fb7185);
		content: "";
	}

	.hub-welcome-orb {
		position: absolute;
		z-index: 0;
		width: 180px;
		height: 180px;
		border-radius: 50%;
		filter: blur(2px);
		pointer-events: none;
	}

	.hub-welcome-orb-one {
		top: -115px;
		left: -90px;
		background: radial-gradient(circle, rgba(56, 189, 248, .2), rgba(56, 189, 248, 0) 70%);
		animation: hub-welcome-drift 8s ease-in-out infinite;
	}

	.hub-welcome-orb-two {
		right: -115px;
		bottom: -125px;
		background: radial-gradient(circle, rgba(168, 85, 247, .16), rgba(168, 85, 247, 0) 70%);
		animation: hub-welcome-drift 9s ease-in-out -2s infinite reverse;
	}

	.hub-welcome-close {
		position: absolute;
		z-index: 2;
		top: 15px;
		right: 15px;
		display: flex;
		width: 36px;
		height: 36px;
		align-items: center;
		justify-content: center;
		border: 1px solid rgba(148, 163, 184, .22);
		border-radius: 11px;
		background: rgba(255, 255, 255, .75);
		color: #64748b;
		cursor: pointer;
		transition: background-color .18s ease, color .18s ease, transform .18s ease;
	}

	.hub-welcome-close:hover,
	.hub-welcome-close:focus-visible {
		outline: 2px solid rgba(99, 102, 241, .4);
		outline-offset: 2px;
		background: #eef2ff;
		color: #4338ca;
		transform: rotate(4deg);
	}

	.hub-welcome-symbol {
		position: relative;
		z-index: 1;
		display: grid;
		width: 76px;
		height: 76px;
		margin: 2px auto 20px;
		place-items: center;
		border: 1px solid rgba(255, 255, 255, .7);
		border-radius: 23px;
		background: linear-gradient(140deg, #38bdf8 0%, #6366f1 58%, #a855f7 100%);
		box-shadow: 0 12px 26px rgba(79, 70, 229, .26), inset 0 1px rgba(255, 255, 255, .36);
		color: #fff;
		font-size: 28px;
		animation: hub-welcome-float 4s ease-in-out infinite;
	}

	.hub-welcome-symbol-ring {
		position: absolute;
		inset: -7px;
		border: 1px solid rgba(99, 102, 241, .18);
		border-radius: 27px;
	}

	.hub-welcome-symbol[data-event] .hub-welcome-symbol-ring {
		border-style: dashed;
		animation: hub-welcome-spin 12s linear infinite;
	}

	.hub-welcome-symbol[data-tone="green"] {
		background: linear-gradient(140deg, #10b981, #059669 58%, #0f766e);
	}

	.hub-welcome-symbol[data-tone="gold"] {
		background: linear-gradient(140deg, #f59e0b, #f97316 58%, #dc2626);
	}

	.hub-welcome-symbol[data-tone="red"] {
		background: linear-gradient(140deg, #ef4444, #e11d48 58%, #be123c);
	}

	.hub-welcome-symbol[data-tone="blue"] {
		background: linear-gradient(140deg, #38bdf8, #2563eb 58%, #4f46e5);
	}

	.hub-welcome-observance {
		position: relative;
		z-index: 1;
		display: flex;
		align-items: center;
		gap: 11px;
		margin: -3px 0 18px;
		padding: 11px 13px;
		border: 1px solid rgba(99, 102, 241, .14);
		border-radius: 14px;
		background: linear-gradient(120deg, rgba(239, 246, 255, .92), rgba(250, 245, 255, .94));
		text-align: left;
	}

	.hub-welcome-observance[hidden] {
		display: none !important;
	}

	.hub-welcome-observance-icon {
		display: flex;
		flex: 0 0 36px;
		width: 36px;
		height: 36px;
		align-items: center;
		justify-content: center;
		border: 1px solid rgba(99, 102, 241, .14);
		border-radius: 11px;
		background: #fff;
		box-shadow: 0 4px 10px rgba(30, 41, 59, .06);
		color: #4f46e5;
		font-size: 15px;
	}

	.hub-welcome-observance[data-tone="green"] .hub-welcome-observance-icon {
		background: #ecfdf5;
		color: #059669;
	}

	.hub-welcome-observance[data-tone="gold"] .hub-welcome-observance-icon {
		background: #fffbeb;
		color: #d97706;
	}

	.hub-welcome-observance[data-tone="red"] .hub-welcome-observance-icon {
		background: #fff1f2;
		color: #e11d48;
	}

	.hub-welcome-observance[data-tone="blue"] .hub-welcome-observance-icon {
		background: #eff6ff;
		color: #2563eb;
	}

	.hub-welcome-observance-copy {
		display: flex;
		min-width: 0;
		flex-direction: column;
		gap: 3px;
	}

	.hub-welcome-observance-copy strong {
		color: #273449;
		font-size: 12px;
		font-weight: 700;
		line-height: 1.35;
	}

	.hub-welcome-observance-copy span {
		color: #64748b;
		font-size: 11px;
		line-height: 1.45;
	}

	.hub-welcome-eyebrow {
		position: relative;
		z-index: 1;
		display: flex;
		align-items: center;
		justify-content: center;
		gap: 7px;
		margin: 0 0 11px;
		color: #64748b;
		font-size: 10px;
		font-weight: 700;
		letter-spacing: .16em;
	}

	.hub-welcome-eyebrow span {
		width: 6px;
		height: 6px;
		border-radius: 50%;
		background: #22c55e;
		box-shadow: 0 0 0 4px rgba(34, 197, 94, .12);
	}

	.hub-welcome-eyebrow b {
		color: #a5b4fc;
	}

	.hub-welcome-card h2 {
		position: relative;
		z-index: 1;
		display: flex;
		flex-direction: column;
		gap: 4px;
		margin: 0;
		color: #172033;
		font-size: 25px;
		font-weight: 600;
		line-height: 1.2;
		letter-spacing: -.035em;
	}

	.hub-welcome-card h2 span {
		color: #475569;
		font-size: 18px;
		font-weight: 500;
		letter-spacing: -.02em;
	}

	.hub-welcome-card h2 strong {
		overflow-wrap: anywhere;
		color: #172033;
		font-weight: 750;
	}

	.hub-welcome-description {
		position: relative;
		z-index: 1;
		max-width: 330px;
		margin: 12px auto 19px;
		color: #64748b;
		font-size: 13px;
		line-height: 1.65;
	}

	.hub-welcome-tags {
		position: relative;
		z-index: 1;
		display: flex;
		flex-wrap: wrap;
		justify-content: center;
		gap: 8px;
		margin-bottom: 20px;
	}

	.hub-welcome-tags span {
		display: inline-flex;
		min-height: 28px;
		align-items: center;
		gap: 6px;
		padding: 0 10px;
		border: 1px solid rgba(99, 102, 241, .12);
		border-radius: 999px;
		background: rgba(238, 242, 255, .72);
		color: #475569;
		font-size: 11px;
		font-weight: 600;
	}

	.hub-welcome-tags i {
		color: #6366f1;
	}

	.hub-welcome-continue {
		position: relative;
		z-index: 1;
		display: flex;
		width: 100%;
		min-height: 46px;
		align-items: center;
		justify-content: center;
		gap: 10px;
		border: 0;
		border-radius: 13px;
		background: linear-gradient(100deg, #2563eb, #6366f1 58%, #8b5cf6);
		box-shadow: 0 8px 18px rgba(79, 70, 229, .2), inset 0 1px rgba(255, 255, 255, .2);
		color: #fff;
		font-size: 13px;
		font-weight: 700;
		cursor: pointer;
		transition: box-shadow .2s ease, filter .2s ease, transform .2s ease;
	}

	.hub-welcome-continue:hover,
	.hub-welcome-continue:focus-visible {
		outline: 3px solid rgba(99, 102, 241, .24);
		outline-offset: 2px;
		box-shadow: 0 11px 22px rgba(79, 70, 229, .26), inset 0 1px rgba(255, 255, 255, .2);
		filter: saturate(1.12);
		transform: translateY(-1px);
	}

	.hub-welcome-footnote {
		position: relative;
		z-index: 1;
		display: flex;
		align-items: center;
		justify-content: center;
		gap: 6px;
		margin: 14px 0 0;
		color: #94a3b8;
		font-size: 10px;
	}

	.hub-welcome-footnote i {
		color: #22c55e;
	}

	.hub-welcome-open {
		overflow: hidden;
	}

	@keyframes hub-welcome-drift {
		0%, 100% { transform: translate3d(0, 0, 0); }
		50% { transform: translate3d(12px, 10px, 0); }
	}

	@keyframes hub-welcome-float {
		0%, 100% { transform: translateY(0); }
		50% { transform: translateY(-5px); }
	}

	@keyframes hub-welcome-spin {
		to { transform: rotate(360deg); }
	}

	@media (max-width: 520px) {
		.hub-welcome-overlay {
			padding: 16px;
		}

		.hub-welcome-card {
			padding: 32px 22px 23px;
			border-radius: 22px;
		}

		.hub-welcome-card h2 {
			font-size: 22px;
		}
	}

	@media (max-height: 560px) {
		.hub-welcome-card {
			padding: 24px 28px 20px;
		}

		.hub-welcome-symbol {
			width: 60px;
			height: 60px;
			margin-bottom: 14px;
			border-radius: 19px;
			font-size: 24px;
		}

		.hub-welcome-symbol-ring {
			border-radius: 23px;
		}

		.hub-welcome-eyebrow {
			margin-bottom: 7px;
			font-size: 9px;
		}

		.hub-welcome-card h2 {
			font-size: 22px;
		}

		.hub-welcome-card h2 span {
			font-size: 16px;
		}

		.hub-welcome-description {
			margin: 8px auto 12px;
			font-size: 12px;
			line-height: 1.45;
		}

		.hub-welcome-observance {
			gap: 8px;
			margin: 0 0 12px;
			padding: 8px 10px;
		}

		.hub-welcome-observance-icon {
			flex-basis: 30px;
			width: 30px;
			height: 30px;
		}

		.hub-welcome-tags {
			gap: 6px;
			margin-bottom: 12px;
		}

		.hub-welcome-tags span {
			min-height: 24px;
			padding: 0 8px;
		}

		.hub-welcome-continue {
			min-height: 42px;
		}

		.hub-welcome-footnote {
			margin-top: 9px;
			font-size: 9px;
		}
	}

	@media (max-height: 420px) {
		.hub-welcome-card {
			padding: 18px 24px 15px;
		}

		.hub-welcome-symbol {
			width: 48px;
			height: 48px;
			margin-bottom: 10px;
			border-radius: 16px;
			font-size: 20px;
		}

		.hub-welcome-symbol-ring {
			border-radius: 20px;
		}

		.hub-welcome-description {
			margin: 6px auto 9px;
			font-size: 11px;
		}

		.hub-welcome-observance {
			margin-bottom: 9px;
			padding: 6px 9px;
		}

		.hub-welcome-observance-icon {
			flex-basis: 26px;
			width: 26px;
			height: 26px;
		}

		.hub-welcome-observance-copy strong {
			font-size: 11px;
		}

		.hub-welcome-observance-copy span {
			font-size: 10px;
		}

		.hub-welcome-tags {
			margin-bottom: 9px;
		}

		.hub-welcome-footnote {
			display: none;
		}
	}

	@media (prefers-reduced-motion: reduce) {
		.hub-welcome-overlay,
		.hub-welcome-card,
		.hub-welcome-close,
		.hub-welcome-continue {
			transition-duration: .01ms !important;
		}

		.hub-welcome-orb,
		.hub-welcome-symbol,
		.hub-welcome-symbol-ring {
			animation: none !important;
		}
	}
</style>
<script>
	(function () {
		function showHubWelcomeModal() {
			var overlay = document.getElementById('hub-welcome-overlay');
			if (!overlay || !document.body) {
				return;
			}

			var dialog = overlay.querySelector('[role="dialog"]');
			var closeButton = overlay.querySelector('.hub-welcome-close');
			var continueButton = overlay.querySelector('.hub-welcome-continue');
			var symbol = overlay.querySelector('.hub-welcome-symbol');
			var eventIcon = document.getElementById('hub-welcome-event-icon');
			var observance = document.getElementById('hub-welcome-observance');
			var observanceIcon = document.getElementById('hub-welcome-observance-icon');
			var observanceTitle = document.getElementById('hub-welcome-observance-title');
			var observanceMessage = document.getElementById('hub-welcome-observance-message');
			var previousFocus = document.activeElement;
			var isClosing = false;

			function calendarDate(calendar, date) {
				if (!window.Intl || !Intl.DateTimeFormat.prototype.formatToParts) {
					return null;
				}

				try {
					var parts = new Intl.DateTimeFormat(calendar, {
						day: 'numeric',
						month: 'numeric',
						timeZone: 'Asia/Jakarta'
					}).formatToParts(date);
					var values = {};
					parts.forEach(function (part) {
						if (part.type === 'day' || part.type === 'month') {
							values[part.type] = parseInt(part.value, 10);
						}
					});
					return values.month && values.day ? values : null;
				} catch (error) {
					return null;
				}
			}

			function getCalendarObservance() {
				var today = new Date();
				var gregorian = calendarDate('en-u-ca-gregory-nu-latn', today);
				if (!gregorian) {
					gregorian = { month: today.getMonth() + 1, day: today.getDate() };
				}

				var gregorianEvents = {
					'1-1': { id: 'new-year', tone: 'gold', title: 'Selamat Tahun Baru!', message: 'Semoga tahun ini membawa semangat, kesehatan, dan pencapaian baru.', icon: 'fa-calendar-check-o' },
					'3-8': { id: 'womens-day', tone: 'red', title: 'Selamat Hari Perempuan Internasional!', message: 'Apresiasi untuk perempuan yang terus menginspirasi dan membawa perubahan.', icon: 'fa-female' },
					'4-21': { id: 'kartini', tone: 'red', title: 'Selamat Hari Kartini!', message: 'Terus nyalakan semangat untuk berkarya dan maju bersama.', icon: 'fa-female' },
					'4-22': { id: 'earth-day', tone: 'green', title: 'Selamat Hari Bumi!', message: 'Mari menjaga bumi melalui langkah kecil yang berarti.', icon: 'fa-globe' },
					'5-1': { id: 'labor-day', tone: 'blue', title: 'Selamat Hari Buruh!', message: 'Terima kasih atas kerja keras dan kontribusi setiap insan pekerja.', icon: 'fa-briefcase' },
					'5-2': { id: 'education-day', tone: 'blue', title: 'Selamat Hari Pendidikan Nasional!', message: 'Terus belajar, bertumbuh, dan membuka peluang untuk masa depan.', icon: 'fa-book' },
					'5-20': { id: 'national-awakening', tone: 'red', title: 'Selamat Hari Kebangkitan Nasional!', message: 'Mari melanjutkan semangat persatuan dan kemajuan Indonesia.', icon: 'fa-flag' },
					'6-1': { id: 'pancasila', tone: 'red', title: 'Selamat Hari Lahir Pancasila!', message: 'Kuatkan persatuan dan semangat gotong royong.', icon: 'fa-university' },
					'7-23': { id: 'childrens-day', tone: 'gold', title: 'Selamat Hari Anak Nasional!', message: 'Anak yang bahagia adalah harapan masa depan bangsa.', icon: 'fa-child' },
					'8-17': { id: 'independence', tone: 'red', title: 'Dirgahayu Republik Indonesia!', message: 'Rayakan kemerdekaan dengan semangat persatuan dan berkarya.', icon: 'fa-flag' },
					'10-28': { id: 'youth-pledge', tone: 'red', title: 'Selamat Hari Sumpah Pemuda!', message: 'Satu nusa, satu bangsa, satu bahasa—terus bergerak bersama.', icon: 'fa-users' },
					'10-31': { id: 'halloween', tone: 'gold', title: 'Selamat Halloween!', message: 'Semoga harimu penuh keceriaan dan kejutan menyenangkan.', icon: 'fa-magic' },
					'11-10': { id: 'heroes-day', tone: 'red', title: 'Selamat Hari Pahlawan!', message: 'Kenang jasa para pahlawan dengan terus memberi manfaat.', icon: 'fa-shield' },
					'12-22': { id: 'mothers-day', tone: 'red', title: 'Selamat Hari Ibu!', message: 'Terima kasih atas kasih sayang dan ketulusan yang tak terhingga.', icon: 'fa-heart' },
					'12-25': { id: 'christmas', tone: 'green', title: 'Selamat Hari Natal!', message: 'Semoga damai, sukacita, dan kehangatan menyertai Anda.', icon: 'fa-tree' }
				};
				var gregorianKey = gregorian.month + '-' + gregorian.day;
				var gregorianEvent = gregorianEvents[gregorianKey] || null;

				var hijri = calendarDate('en-u-ca-islamic-umalqura-nu-latn', today);
				if (hijri) {
					var hijriEvents = {
						'1-1': { id: 'islamic-new-year', tone: 'green', title: 'Selamat Tahun Baru Islam!', message: 'Semoga tahun baru Hijriah membawa kebaikan dan keberkahan.', icon: 'fa-moon-o' },
						'1-10': { id: 'ashura', tone: 'green', title: 'Selamat Hari Asyura!', message: 'Semoga hari ini menjadi pengingat untuk memperbanyak kebaikan.', icon: 'fa-moon-o' },
						'3-12': { id: 'mawlid', tone: 'green', title: 'Selamat Memperingati Maulid Nabi Muhammad SAW!', message: 'Semoga kita dapat meneladani akhlak mulia Rasulullah.', icon: 'fa-heart' },
						'7-27': { id: 'isra-miraj', tone: 'green', title: 'Selamat Memperingati Isra Mikraj!', message: 'Semoga peringatan ini membawa kedamaian dan kebaikan.', icon: 'fa-moon-o' },
						'10-1': { id: 'eid-al-fitr', tone: 'green', title: 'Selamat Hari Raya Idulfitri!', message: 'Mohon maaf lahir dan batin. Semoga hari kemenangan membawa kebahagiaan.', icon: 'fa-moon-o' },
						'12-10': { id: 'eid-al-adha', tone: 'green', title: 'Selamat Hari Raya Iduladha!', message: 'Semoga semangat berbagi dan berkurban membawa keberkahan.', icon: 'fa-gift' }
					};
					var hijriKey = hijri.month + '-' + hijri.day;
					if (hijriEvents[hijriKey]) {
						return hijriEvents[hijriKey];
					}
					if (hijri.month === 9) {
						return {
							id: 'ramadan',
							tone: 'green',
							title: hijri.day === 1 ? 'Marhaban ya Ramadan!' : 'Selamat Menunaikan Ibadah Puasa',
							message: 'Semoga bulan suci ini membawa kedamaian dan keberkahan.',
							icon: 'fa-moon-o'
						};
					}
				}
				return gregorianEvent;
			}

			var observanceToday = getCalendarObservance();
			if (observanceToday) {
				eventIcon.className = 'fa ' + observanceToday.icon;
				symbol.setAttribute('data-event', observanceToday.id);
				symbol.setAttribute('data-tone', observanceToday.tone);
				observanceIcon.className = 'fa ' + observanceToday.icon;
				observanceTitle.textContent = observanceToday.title;
				observanceMessage.textContent = observanceToday.message;
				observance.setAttribute('data-tone', observanceToday.tone);
				observance.hidden = false;
			}

			document.body.appendChild(overlay);
			overlay.hidden = false;
			document.body.classList.add('hub-welcome-open');
			window.requestAnimationFrame(function () {
				overlay.classList.add('is-visible');
			});

			function closeModal() {
				if (isClosing) {
					return;
				}
				isClosing = true;
				overlay.classList.remove('is-visible');
				document.body.classList.remove('hub-welcome-open');
				document.removeEventListener('keydown', handleKeydown);
				window.setTimeout(function () {
					if (overlay.parentNode) {
						overlay.parentNode.removeChild(overlay);
					}
					if (previousFocus && document.contains(previousFocus)) {
						previousFocus.focus();
					}
				}, 340);
			}

			function handleKeydown(event) {
				if (event.key === 'Escape') {
					event.preventDefault();
					closeModal();
					return;
				}
				if (event.key !== 'Tab') {
					return;
				}

				var focusable = dialog.querySelectorAll('button:not([disabled]), a[href], input:not([disabled]), [tabindex]:not([tabindex="-1"])');
				if (!focusable.length) {
					event.preventDefault();
					dialog.focus();
					return;
				}

				var first = focusable[0];
				var last = focusable[focusable.length - 1];
				if (event.shiftKey && document.activeElement === first) {
					event.preventDefault();
					last.focus();
				} else if (!event.shiftKey && document.activeElement === last) {
					event.preventDefault();
					first.focus();
				}
			}

			closeButton.addEventListener('click', closeModal);
			continueButton.addEventListener('click', closeModal);
			overlay.addEventListener('click', function (event) {
				if (event.target === overlay) {
					closeModal();
				}
			});
			document.addEventListener('keydown', handleKeydown);
			window.setTimeout(function () {
				continueButton.focus();
			}, 50);
		}

		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', showHubWelcomeModal);
		} else {
			showHubWelcomeModal();
		}
	})();
</script>

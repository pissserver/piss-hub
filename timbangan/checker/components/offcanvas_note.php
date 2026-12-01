<?php
    $version_query = mysql_query("SELECT version, date FROM update_timbangan ORDER BY id DESC LIMIT 1");
    $version_data = mysql_fetch_array($version_query);
    $version_data = $version_data ? $version_data : array();

    $latestDate = isset($version_data['date']) ? $version_data['date'] : '';
    $latestTimestamp = $latestDate !== '' ? strtotime($latestDate) : false;
    $diff = $latestTimestamp !== false
        ? (strtotime(date("Y-m-d")) - $latestTimestamp) / (60 * 60 * 24)
        : null;
    $hasRecentUpdate = !empty($version_data['version']) && $diff !== null && $diff <= 2;
?>

<style>
    .update-bell-button {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        padding: 0;
        border: 0;
        border-radius: 14px;
        background: #EC9841;
        color: #fff;
        font-size: 16px;
        transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
    }

    .update-bell-button:hover,
    .update-bell-button:focus {
        background: #f0ad4e;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 5px 14px rgba(67, 45, 18, .2);
    }

    .update-bell-button:focus,
    .update-modal-close:focus {
        outline: 3px solid rgba(233, 166, 74, .55);
        outline-offset: 3px;
    }

    .update-notification {
        position: absolute;
        top: -4px;
        right: -5px;
        padding: 3px 6px;
        border: 2px solid #fff;
        border-radius: 999px;
        background: #c94d43;
        color: #fff;
        font-size: 9px;
        font-weight: 700;
        line-height: 1;
    }

    .update-notification.hidden {
        display: none;
    }

    .update-modal-backdrop {
        position: fixed;
        z-index: 2000;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        background: rgba(15, 23, 35, .58);
        -webkit-backdrop-filter: blur(5px);
        backdrop-filter: blur(5px);
        opacity: 0;
        visibility: hidden;
        transition: opacity .22s ease, visibility .22s ease;
    }

    .update-modal-backdrop.is-open {
        opacity: 1;
        visibility: visible;
    }

    .update-modal-card {
        display: flex;
        flex-direction: column;
        width: min(100%, 560px);
        max-height: min(680px, calc(100vh - 48px));
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, .8);
        border-radius: 22px;
        background: #fff;
        box-shadow: 0 24px 70px rgba(11, 20, 33, .28);
        transform: translateY(12px) scale(.985);
        transition: transform .22s ease;
    }

    .update-modal-backdrop.is-open .update-modal-card {
        transform: translateY(0) scale(1);
    }

    .update-modal-header {
        position: relative;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        padding: 26px 28px 22px;
        overflow: hidden;
        border-bottom: 0;
        background:
            radial-gradient(circle at 88% 0%, rgba(233, 166, 74, .24), transparent 34%),
            linear-gradient(130deg, #17263a 0%, #243d59 100%);
    }

    .update-modal-header:before {
        position: absolute;
        top: -142px;
        right: -72px;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(255, 255, 255, .13);
        border-radius: 50%;
        box-shadow: 0 0 0 22px rgba(255, 255, 255, .035), 0 0 0 46px rgba(255, 255, 255, .025);
        content: "";
        pointer-events: none;
    }

    .update-modal-heading {
        display: flex;
        position: relative;
        z-index: 1;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .update-modal-mark {
        display: flex;
        flex: 0 0 46px;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        border: 1px solid rgba(255, 255, 255, .15);
        border-radius: 15px;
        background: rgba(255, 255, 255, .09);
        color: #f2b85f;
        font-size: 19px;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .08);
    }

    .update-modal-eyebrow {
        margin: 0 0 4px;
        color: #f2b85f;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .update-modal-title {
        margin: 0;
        color: #fff;
        font-size: 21px;
        font-weight: 700;
        line-height: 1.25;
    }

    .update-modal-close {
        display: inline-flex;
        position: relative;
        z-index: 1;
        flex: 0 0 38px;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        padding: 0;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 12px;
        background: rgba(255, 255, 255, .08);
        color: rgba(255, 255, 255, .8);
        font-size: 15px;
        transition: background .2s ease, color .2s ease;
    }

    .update-modal-close:hover {
        background: rgba(255, 255, 255, .18);
        color: #fff;
    }

    .update-modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        padding: 24px 28px;
        color: #344054;
    }

    .update-modal-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 18px;
        padding: 7px 11px;
        border-radius: 999px;
        background: #f3f6f8;
        color: #526174;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .04em;
    }

    .update-modal-status.is-new {
        background: #fff4e3;
        color: #9a5d13;
    }

    .update-modal-status i {
        color: #4c9871;
    }

    .update-modal-status.is-new i {
        color: #d78c2f;
    }

    .update-release-list {
        display: grid;
        gap: 11px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .update-release-list li {
        position: relative;
        padding: 15px 17px 15px 42px;
        border: 1px solid #edf0f3;
        border-left: 3px solid #e9a64a;
        border-radius: 13px;
        background: #fbfcfd;
        color: #344054;
        font-size: 14px;
        line-height: 1.6;
        overflow-wrap: anywhere;
        transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
    }

    .update-release-list li:hover {
        border-color: #e3c18f;
        box-shadow: 0 8px 18px rgba(31, 44, 61, .07);
        transform: translateY(-1px);
    }

    .update-release-list li:before {
        position: absolute;
        top: 17px;
        left: 17px;
        color: #c88836;
        font-family: FontAwesome;
        content: "\f00c";
        font-size: 13px;
    }

    .update-empty-state {
        padding: 20px 14px 24px;
        text-align: center;
    }

    .update-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 62px;
        height: 62px;
        margin: 0 auto 16px;
        border: 1px solid #dceee4;
        border-radius: 20px;
        background: #eff8f2;
        color: #43835d;
        font-size: 24px;
    }

    .update-empty-title {
        margin: 0 0 8px;
        color: #202b3c;
        font-size: 18px;
        font-weight: 700;
    }

    .update-empty-copy {
        max-width: 350px;
        margin: 0 auto;
        color: #667085;
        font-size: 13px;
        line-height: 1.65;
    }

    .update-modal-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 15px 28px;
        border-top: 1px solid #edf0f3;
        background: #fbfcfd;
        color: #667085;
        font-size: 12px;
    }

    .update-version {
        color: #344054;
        font-weight: 700;
    }

    @media (max-width: 600px) {
        .update-modal-backdrop {
            align-items: flex-end;
            padding: 12px;
        }

        .update-modal-card {
            width: 100%;
            max-height: calc(100vh - 24px);
            border-radius: 20px;
        }

        .update-modal-header {
            padding: 21px 20px 18px;
        }

        .update-modal-body {
            padding: 20px;
        }

        .update-modal-footer {
            padding: 14px 20px;
        }

        .update-modal-title {
            font-size: 19px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .update-bell-button,
        .update-modal-backdrop,
        .update-modal-card,
        .update-release-list li {
            transition: none;
        }
    }
</style>

<button type="button" class="btn update-bell-button" id="updateBellButton"
        onclick="toggleUpdateModal()" aria-label="Buka pembaruan sistem"
        aria-controls="updateModal" aria-expanded="false">
    <i class="fa fa-bell" aria-hidden="true"></i>
    <?php if ($hasRecentUpdate) { ?>
        <span class="update-notification" id="updateNotification" aria-label="Pembaruan baru">New</span>
    <?php } ?>
</button>

<div class="update-modal-backdrop" id="updateModal" role="dialog" aria-modal="true"
     aria-labelledby="updateModalTitle" aria-hidden="true" onclick="handleUpdateBackdrop(event)">
    <section class="update-modal-card" role="document">
        <header class="update-modal-header">
            <div class="update-modal-heading">
                <span class="update-modal-mark" aria-hidden="true"><i class="fa fa-bell-o"></i></span>
                <div>
                    <p class="update-modal-eyebrow">Piss Hub &bull; Release notes</p>
                    <h2 class="update-modal-title" id="updateModalTitle">Pembaruan sistem</h2>
                </div>
            </div>
            <button type="button" class="update-modal-close" id="updateModalClose"
                    onclick="toggleUpdateModal(false)" aria-label="Tutup pembaruan">
                <i class="fa fa-times" aria-hidden="true"></i>
            </button>
        </header>

        <div class="update-modal-body">
            <?php if ($hasRecentUpdate) { ?>
                <div class="update-modal-status is-new">
                    <i class="fa fa-bolt" aria-hidden="true"></i>
                    PEMBARUAN TERBARU
                </div>
                <?php
                    $updates_query = mysql_query("SELECT description FROM update_desc_timbangan WHERE update_timbangan_id = (SELECT id FROM update_timbangan ORDER BY id DESC LIMIT 1)");
                    $hasDescriptions = false;
                ?>
                <ul class="update-release-list">
                    <?php while ($update = mysql_fetch_array($updates_query)) {
                        if (!isset($update['description']) || trim($update['description']) === '') {
                            continue;
                        }
                        $hasDescriptions = true;
                    ?>
                        <li><?php echo htmlspecialchars($update['description'], ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php } ?>
                </ul>
                <?php if (!$hasDescriptions) { ?>
                    <div class="update-empty-state">
                        <span class="update-empty-icon" aria-hidden="true"><i class="fa fa-info"></i></span>
                        <h3 class="update-empty-title">Catatan segera hadir</h3>
                        <p class="update-empty-copy">Versi terbaru sudah tersedia. Detail pembaruannya akan ditampilkan di sini.</p>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="update-modal-status">
                    <i class="fa <?php echo !empty($version_data['version']) ? 'fa-check-circle' : 'fa-info-circle'; ?>" aria-hidden="true"></i>
                    <?php echo !empty($version_data['version']) ? 'SISTEM TERKINI' : 'INFO BELUM TERSEDIA'; ?>
                </div>
                <div class="update-empty-state">
                    <span class="update-empty-icon" aria-hidden="true">
                        <i class="fa <?php echo !empty($version_data['version']) ? 'fa-check' : 'fa-info'; ?>"></i>
                    </span>
                    <h3 class="update-empty-title">
                        <?php echo !empty($version_data['version']) ? 'Kamu sudah up to date' : 'Belum ada pembaruan'; ?>
                    </h3>
                    <p class="update-empty-copy">
                        <?php echo !empty($version_data['version'])
                            ? 'Belum ada pembaruan baru untuk saat ini. Informasi versi berikutnya akan muncul di sini.'
                            : 'Informasi pembaruan sistem akan muncul di sini saat tersedia.'; ?>
                    </p>
                </div>
            <?php } ?>
        </div>

        <footer class="update-modal-footer">
            <span>Versi sistem</span>
            <span class="update-version">
                <?php echo !empty($version_data['version']) ? 'v' . htmlspecialchars($version_data['version'], ENT_QUOTES, 'UTF-8') : 'Belum tersedia'; ?>
                <?php if ($latestTimestamp !== false) { ?>
                    &nbsp;&middot;&nbsp;<?php echo date('d/m/Y', $latestTimestamp); ?>
                <?php } ?>
            </span>
        </footer>
    </section>
</div>

<script>
    (function () {
        var modal = document.getElementById('updateModal');
        var bellButton = document.getElementById('updateBellButton');
        var closeButton = document.getElementById('updateModalClose');
        var notification = document.getElementById('updateNotification');
        var previousBodyOverflow = '';

        window.toggleUpdateModal = function (forceOpen) {
            var shouldOpen = typeof forceOpen === 'boolean'
                ? forceOpen
                : !modal.classList.contains('is-open');

            modal.classList.toggle('is-open', shouldOpen);
            modal.setAttribute('aria-hidden', shouldOpen ? 'false' : 'true');
            bellButton.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');

            if (shouldOpen) {
                previousBodyOverflow = document.body.style.overflow;
                document.body.style.overflow = 'hidden';
                closeButton.focus();
                if (notification) {
                    notification.classList.add('hidden');
                    localStorage.setItem('notificationHidden', 'true');
                }
            } else {
                document.body.style.overflow = previousBodyOverflow;
                bellButton.focus();
            }
        };

        window.handleUpdateBackdrop = function (event) {
            if (event.target === modal) {
                window.toggleUpdateModal(false);
            }
        };

        document.addEventListener('keydown', function (event) {
            if (!modal.classList.contains('is-open')) {
                return;
            }

            if (event.key === 'Escape') {
                window.toggleUpdateModal(false);
            } else if (event.key === 'Tab') {
                event.preventDefault();
                closeButton.focus();
            }
        });

        if (notification && localStorage.getItem('notificationHidden') === 'true') {
            notification.classList.add('hidden');
        }
    }());
</script>

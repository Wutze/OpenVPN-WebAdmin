<?php
/**
 * this File is part of OpenVPN-WebAdmin - (c) 2020/2026 OpenVPN-WebAdmin
 *
 * NOTICE OF LICENSE
 *
 * GNU AFFERO GENERAL PUBLIC LICENSE V3
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://www.gnu.org/licenses/agpl-3.0.en.html
 *
 * @author      Wutze
 * @copyright   2025 OpenVPN-WebAdmin
 * @link        https://github.com/Wutze/OpenVPN-WebAdmin
 * @see         Internal Documentation ~/doc/
 * @version     2.0.0
 */


$root = dirname(__DIR__, 2);
$statusFile = $argv[3] ?? ($root . '/storage/updates/setup-status.json');

$json = file_get_contents($statusFile);
$data = json_decode($json, true);

if (is_array($data)) {
    $letzteVersion = array_key_last($data);
}

?>
<!-- Footer.php -->
<footer class="main-footer text-center py-1" style="font-size:0.8rem;">
    <div class="container p-0">
        <p class="footer-row mb-0">&copy; <?= date('Y') ?> <?= Lang::get('_BRAND_NAME') ?> <span class="version"><?= htmlspecialchars($letzteVersion, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span></p>
    </div>
</footer>

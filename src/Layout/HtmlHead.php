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
 * @version     2.1.0
 */
$layoutConfig = $GLOBALS['config'] ?? [];
$orbitTheme = is_array($layoutConfig) && ($layoutConfig['layout_theme'] ?? '') === 'orbit';
?>
<!-- HtmlHead.php -->
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(Lang::get('_LANG_CODE'), ENT_QUOTES, 'UTF-8') ?>"<?= $orbitTheme ? ' data-bs-theme="dark"' : '' ?>>
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars(Lang::get('_SITE_TITLE'), ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo _SITETOOLS ?>/AdminLTE4/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="<?php echo _SITETOOLS ?>/bootstrap5/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo _SITETOOLS ?>/bootstrap-table/dist/bootstrap-table.min.css">
    <link rel="stylesheet" href="<?php echo _SITETOOLS ?>/int/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo _SITETOOLS ?>/int/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?= htmlspecialchars((defined('_APP_BASE_PATH') ? _APP_BASE_PATH : '') . '/css/index.css', ENT_QUOTES, 'UTF-8') ?>">
    <?php if ($orbitTheme): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars((defined('_APP_BASE_PATH') ? _APP_BASE_PATH : '') . '/css/orbit.css', ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= htmlspecialchars((defined('_APP_BASE_PATH') ? _APP_BASE_PATH : '') . '/css/self.css', ENT_QUOTES, 'UTF-8') ?>">
    <script src="<?php echo _SITETOOLS ?>/jquery/jquery-min.js"></script>
    <script src="<?php echo _SITETOOLS ?>/bootstrap-table/dist/bootstrap-table.min.js"></script>
    <script src="<?php echo _SITETOOLS ?>/int/flatpickr/dist/flatpickr.min.js"></script>
    <script src="<?php echo _SITETOOLS ?>/int/flatpickr/dist/l10n/de.js"></script>

</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary app-loaded<?= $orbitTheme ? ' theme-orbit' : '' ?>">
    <?php \Micro\OpenvpnWebadmin\Core\Debug::render(); ?>

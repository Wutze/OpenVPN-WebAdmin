<?php
use Micro\OpenvpnWebadmin\Util\Lang;

Lang::init(isset($_SESSION['lang']) && is_string($_SESSION['lang']) ? $_SESSION['lang'] : null);

?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(substr(Lang::getCurrent(), 0, 2), ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Lang::get('_SITE_TITLE') ?> - <?= Lang::get('_ERROR') ?></title>
    <link rel="stylesheet" href="<?php echo _SITETOOLS ?>/bootstrap5/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= htmlspecialchars(Url::op('loginasset', ['file' => 'style.css']), ENT_QUOTES, 'UTF-8') ?>">

</head>
<body class="login1-page">
    <div class="login-box">
        <div class="login1-card card shadow-sm border-0">
            <div class="login-logo">
                <img src="<?= htmlspecialchars(Url::op('loginasset', ['file' => 'logo.png']), ENT_QUOTES, 'UTF-8') ?>">&nbsp;OVPN-WebAdmin
            </div>
            <div class="card-body p-4 p-md-5">
                <h3 class="text-center mb-3"><?= Lang::get('_ERROR') ?></h3>
                <p class="text-center mb-3"><?= Lang::get('_ERROR_PAGE_NOT_FOUND') ?></p>
                <div class="text-center">
                    <a class="btn btn-primary" href="<?= htmlspecialchars(Url::op(''), ENT_QUOTES, 'UTF-8') ?>"><?= Lang::get('_BACK_TO_LOGIN') ?></a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

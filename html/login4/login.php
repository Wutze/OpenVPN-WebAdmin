<?php
use Micro\OpenvpnWebadmin\Util\Lang;

Lang::init(isset($_SESSION['lang']) && is_string($_SESSION['lang']) ? $_SESSION['lang'] : null);
$isErrorPage = isset($login4ErrorPage) && $login4ErrorPage === true;
$error = $_GET['error'] ?? '';
$cssVersion = (string) filemtime(__DIR__ . '/login.css');
$escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$fallback = [
    '_LOGIN4_EYEBROW' => 'Your network. Your control.',
    '_LOGIN4_HEADLINE' => 'Everything connected',
    '_LOGIN4_DESCRIPTION' => 'Your central access point for managing your OpenVPN environment.',
    '_LOGIN4_KICKER' => 'Your access',
    '_LOGIN4_FORM_DESCRIPTION' => 'Sign in with your credentials to continue.',
    '_LOGIN4_FOOTER' => 'Network management',
    '_LOGIN4_PANEL_FOOTER' => 'OpenVPN management in one place',
];
$text = static fn(string $key): string => $escape(Lang::get($key, $fallback[$key] ?? ''));
?>
<!DOCTYPE html>
<html lang="<?= $escape(substr(Lang::getCurrent(), 0, 2)) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#090e1f">
    <title><?= $text('_SITE_TITLE') ?> - <?= $text($isErrorPage ? '_ERROR' : '_LOGIN') ?></title>
    <link rel="stylesheet" href="<?= $escape(_SITETOOLS) ?>/bootstrap5/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= $escape(Url::op('loginasset', ['file' => 'login.css', 'v' => $cssVersion])) ?>">
</head>
<body>
<main class="login-shell container-fluid">
    <div class="login-frame row g-0">
        <section class="showcase col-lg-7" aria-label="<?= $text('_BRAND_NAME') ?>">
            <div class="showcase-grid" aria-hidden="true"></div>
            <div class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none">
                        <path d="M16 3 26 7v7c0 7-4.1 11.6-10 15C10.1 25.6 6 21 6 14V7l10-4Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="m11.5 16 3 3 6-7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="brand-name">OPENVPN <span>WEBADMIN</span></span>
            </div>

            <div class="showcase-content">
                <div class="eyebrow"><span class="eyebrow-line"></span><?= $text('_LOGIN4_EYEBROW') ?></div>
                <h1><?= $text('_LOGIN4_HEADLINE') ?><span class="headline-dot">.</span></h1>
                <p class="showcase-description"><?= $text('_LOGIN4_DESCRIPTION') ?></p>
            </div>

            <div class="orbital-art" aria-hidden="true">
                <div class="orbit orbit-outer"></div>
                <div class="orbit orbit-middle"></div>
                <div class="orbit orbit-inner"></div>
                <div class="orbit-axis orbit-axis-one"></div>
                <div class="orbit-axis orbit-axis-two"></div>
                <div class="orbit-node node-one"></div>
                <div class="orbit-node node-two"></div>
                <div class="orbit-node node-three"></div>
                <div class="orbital-core">
                    <svg viewBox="0 0 64 64" fill="none">
                        <path d="M32 6 51 13v13c0 13-7.5 22-19 29C20.5 48 13 39 13 26V13l19-7Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                        <rect x="25" y="28" width="14" height="12" rx="3" stroke="currentColor" stroke-width="2"/>
                        <path d="M28 28v-4a4 4 0 1 1 8 0v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>

            <div class="showcase-footer"><span></span> OPENVPN WEBADMIN <span class="footer-divider">/</span> <?= $text('_LOGIN4_FOOTER') ?></div>
        </section>

        <section class="form-panel col-lg-5">
            <div class="panel-top"><span class="panel-top-dot"></span> OPENVPN WEBADMIN</div>
            <div class="form-wrap">
                <div class="form-icon" aria-hidden="true">
                    <?php if ($isErrorPage): ?>
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 8v5m0 3h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <?php else: ?>
                        <svg viewBox="0 0 24 24" fill="none"><path d="M5 11V8a7 7 0 1 1 14 0v3M7 11h10a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2Zm5 4v2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    <?php endif; ?>
                </div>
                <div class="form-kicker"><?= $text('_LOGIN4_KICKER') ?></div>
                <h2><?= $text($isErrorPage ? '_ERROR' : '_WELCOME') ?></h2>
                <p class="form-description"><?= $text($isErrorPage ? '_LOGIN_ERROR' : '_LOGIN4_FORM_DESCRIPTION') ?></p>

                <?php if ($isErrorPage): ?>
                    <a class="btn login-button w-100" href="<?= $escape(Url::op('login')) ?>">
                        <?= $text('_BACK_TO_LOGIN') ?><span aria-hidden="true">&rarr;</span>
                    </a>
                <?php else: ?>
                    <?php if ($error): ?>
                        <div class="alert login-alert" role="alert">
                            <?= $text(match ($error) {
                                'empty' => '_LOGIN_EMPTY',
                                'invalid' => '_LOGIN_INVALID',
                                default => '_LOGIN_ERROR'
                            }) ?>
                        </div>
                    <?php endif; ?>
                    <form method="post" action="<?= $escape(Url::op('checklogin')) ?>">
                        <input type="hidden" name="_csrf" value="<?= $escape(\Micro\OpenvpnWebadmin\Core\Session::getCsrfToken()) ?>">
                        <div class="mb-4">
                            <label class="form-label" for="username"><?= $text('_LOGIN_NAME') ?></label>
                            <input class="form-control login-input" type="text" name="username" id="username" autocomplete="username" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="password"><?= $text('_LOGIN_PASS') ?></label>
                            <input class="form-control login-input" type="password" name="password" id="password" autocomplete="current-password" required>
                        </div>
                        <button class="btn login-button w-100" type="submit">
                            <?= $text('_LOGIN') ?><span aria-hidden="true">&rarr;</span>
                        </button>
                    </form>
                <?php endif; ?>
                <div class="form-bottom"><span class="bottom-line"></span><?= $text('_BRAND_NAME') ?><span class="bottom-line"></span></div>
            </div>
            <div class="panel-footer"><?= $text('_LOGIN4_PANEL_FOOTER') ?></div>
        </section>
    </div>
</main>
</body>
</html>

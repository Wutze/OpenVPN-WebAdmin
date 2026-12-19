<?php
declare(strict_types=1);

$root = dirname(__DIR__);
require $root . '/src/Util/Lang.php';
require $root . '/src/Core/Session.php';
require $root . '/src/Core/Url.php';
class_alias(\Micro\OpenvpnWebadmin\Core\Url::class, 'Url');
define('_SITETOOLS', '/tools');
define('_APP_BASE_PATH', '/admin');

function renderTheme(string $language, string $error = '', bool $errorPage = false): string
{
    global $root;
    $_SESSION = ['lang' => $language, '_csrf_token' => 'test-token'];
    $_GET = $error === '' ? [] : ['error' => $error];
    ob_start();
    require $root . '/html/login4/' . ($errorPage ? 'error.php' : 'login.php');
    return (string) ob_get_clean();
}

function expectContains(string $html, string $expected): void
{
    if (!str_contains($html, $expected)) {
        throw new RuntimeException("Missing expected content: {$expected}");
    }
}

foreach (['de_DE' => 'Willkommen', 'en_GB' => 'Welcome', 'fr_FR' => 'Bienvenue'] as $language => $welcome) {
    $html = renderTheme($language);
    expectContains($html, $welcome);
    expectContains($html, 'action="/admin/?op=checklogin"');
    expectContains($html, 'name="_csrf" value="test-token"');
    expectContains($html, 'name="username"');
    expectContains($html, 'name="password"');
    expectContains($html, 'op=loginasset&amp;file=login.css');
    if (str_contains($html, '_LOGIN4_')) {
        throw new RuntimeException("Untranslated login4 text in {$language}");
    }
}

expectContains(renderTheme('en_GB', 'empty'), 'Please enter username and password.');
expectContains(renderTheme('en_GB', 'invalid'), 'Login failed. Username or password is invalid.');
expectContains(renderTheme('en_GB', 'other'), 'An error occurred.');
$errorPage = renderTheme('en_GB', '', true);
expectContains($errorPage, 'href="/admin/?op=login"');
if (str_contains($errorPage, '<form')) {
    throw new RuntimeException('The error page must not display the login form.');
}

echo "Login4 rendering: OK\n";

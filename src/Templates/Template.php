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

namespace Micro\OpenvpnWebadmin\Templates;

use Debug;
use Micro\OpenvpnWebadmin\Core\Session;
use Micro\OpenvpnWebadmin\Core\VersionCheckService;

class Template
{
private string $title;
private string $content;
private array $data;

/**
 * Speichert Seitentitel, Hauptinhalt und Variablen für Layout-Teile.
 *
 * @param string $title Dokumenttitel.
 * @param string $content Bereits erzeugter HTML-Hauptinhalt.
 * @param array $data Werte, die an Layout-Teile übergeben werden.
 */
public function __construct(string $title = 'WebAdmin', string $content = '', array $data = [])
    {
        $this->title   = $title;
        $this->content = $content;
        $this->data    = $data;
    }

    /**
     * Bindet ein Layout-Snippet mit extrahierten Variablen ein und fängt dessen Ausgabe ab.
     * Geheimhaltungsfelder aus Debug-Daten werden nur aus der lokalen Debugkopie entfernt.
     *
     * @param string $name Dateiname des Layout-Teils ohne `.php`.
     * @param array $vars Variablen für das inkludierte Template.
     * @return string HTML-Ausgabe oder Kommentar, wenn die Layoutdatei fehlt.
     */
    private function loadPart(string $name, array $vars = []): string
    {
        $file = __DIR__ . '/../Layout/' . $name . '.php';
        if (!file_exists($file)) {
            return "<!-- Layout-Part {$name} nicht gefunden -->";
        }
        $debugVars = $vars;
        if (isset($debugVars['debugModal']) && is_array($debugVars['debugModal'])) {
            unset(
                $debugVars['debugModal']['debug_log_content'],
                $debugVars['debugModal']['exceptions_log_content']
            );
        }
        //Debug::debug("war was?", $name, $debugVars);
        // Variablen extrahieren
        extract($vars, EXTR_SKIP);

        ob_start();
        include $file;
        return ob_get_clean();
    }

    /**
     * Rendert Layout-Kopf, Navigation, Inhalt, Fußbereich und Skripte und wendet optional URL-Rewriting an.
     * Fehlende Teiltemplates werden von `loadPart()` als HTML-Kommentar ausgegeben.
     *
     * @return string Zusammengesetztes HTML-Dokument.
     */
    public function render(): string
    {
        //Debug::debug($this);
        $htmlHead = $this->loadPart('HtmlHead', ['title' => $this->title]);
        $header   = $this->loadPart('Header', $this->data);
        $sidebar  = $this->loadPart('Sidebar', $this->data);
        $footer   = $this->loadPart('Footer');
        $scripts  = $this->loadPart('Scripts', $this->data);
        $helpdoc  = $this->loadPart('Helpdoc');
        $htmlfoot  = $this->loadPart('HtmlFoot');
        $updateNotice = $this->renderVersionNotice();

        $html = <<<HTML
{$htmlHead}
    <div class="app-wrapper">
        {$header}
        {$sidebar}

    <!-- Inhalt -->
    <div class="content-wrapper app-main">
        <section class="content p-3">
            {$this->content}
        </section>
    </div>

        {$footer}
    </div>
{$scripts}
{$helpdoc}
{$updateNotice}
{$htmlfoot}
HTML;

        if (defined('_URL_REWRITE') && _URL_REWRITE === true) {
            $html = $this->rewriteOpUrls($html);
        }

        return $html;
    }

    /**
     * Sucht nach neuer Version des OpenVPN-WebAdmin auf dem angegebenen DNS Eintrag
     * Zeigt dann die "Spinner-Box" nur dem Admin an
     *
     * @return string Spinner-Box
     */
    private function renderVersionNotice(): string
    {
        $config = $GLOBALS['config'] ?? [];
        if (
            !is_array($config)
            || !filter_var($config['update_check'] ?? false, FILTER_VALIDATE_BOOL)
        ) {
            return '';
        }
        if (!Session::isAdmin()) {
            return '';
        }

        $applicationRoot = dirname(__DIR__, 2);
        $service = new VersionCheckService(
            (string)($config['update_check_dns_host'] ?? 'ovpn.361-grad.eu'),
            $applicationRoot . '/storage/cache',
            $applicationRoot . '/storage/updates/setup-status.json'
        );
        $newerVersion = $service->getNewerVersion();
        if ($newerVersion === null) {
            return '';
        }

        $safeVersion = htmlspecialchars($newerVersion, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        return '<div class="spinner-box" style="position:fixed;right:10px;bottom:40px;z-index:99999;padding:6px 10px;border-radius:6px;color:#000;font:12px/1.2 monospace;opacity:.9">'
            . 'Update available: ' . $safeVersion . '</div>';
    }

    /**
     * Schreibt ?op=... Links in "sprechende" Pfade um.
     *
     * @param string $html
     * @return string
     */
    private function rewriteOpUrls(string $html): string
    {
        return (string)preg_replace_callback(
            '/\?op=([a-zA-Z0-9_-]+)((?:&(?:amp;)?[^"\'<\s]*)*)/',
            static function (array $m): string {
                $op = (string)$m[1];
                $tail = (string)($m[2] ?? '');

                $queryRaw = str_replace('&amp;', '&', ltrim($tail, '&'));
                $params = [];
                if ($queryRaw !== '') {
                    parse_str($queryRaw, $params);
                }

                if ($op === 'setlang' && isset($params['lang']) && is_string($params['lang']) && $params['lang'] !== '') {
                    $lang = rawurlencode($params['lang']);
                    unset($params['lang']);
                    $query = $params === [] ? '' : '?' . htmlspecialchars(http_build_query($params), ENT_QUOTES, 'UTF-8');
                    return '/setlang/' . $lang . $query;
                }

                if ($op === 'dashboard' || $op === 'main') {
                    return $params === [] ? '/' : '/?' . htmlspecialchars(http_build_query($params), ENT_QUOTES, 'UTF-8');
                }

                $query = $params === [] ? '' : '?' . htmlspecialchars(http_build_query($params), ENT_QUOTES, 'UTF-8');
                return '/' . rawurlencode($op) . $query;
            },
            $html
        );
    }
}

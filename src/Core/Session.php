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

namespace Micro\OpenvpnWebadmin\Core;

use PDO;

/**
 * Hilfsmethoden für native PHP-Sessions.
 */
class Session
{
    /**
     * Startet bei Bedarf die native PHP-Session mit striktem Modus und sicheren Cookie-Optionen.
     *
     * @param int $lifetime Cookie-Laufzeit in Sekunden.
     */
    public static function start(int $lifetime = 1440): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.use_strict_mode', '1');
            session_set_save_handler(new \SessionHandler(), true);
            session_set_cookie_params([
                'lifetime' => $lifetime,
                'path'     => '/',
                'domain'   => '',
                'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
                'httponly' => true,
                'samesite' => 'Strict',
            ]);
            session_start();
        }
    }

/**
 * Fuehrt regenerate id entsprechend der internen Logik aus.
 *
 * @return void Kein Rueckgabewert.
 */
public static function regenerateId(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    /**
     * Setzt eine Session-Variable.
     */
    public static function setVar(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Holt eine Session-Variable.
     */
    public static function getVar(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Entfernt eine Session-Variable.
     */
    public static function removeVar(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Prüft, ob ein Benutzer angemeldet ist.
     */
    public static function isUser(): bool
    {
        return isset($_SESSION['user']);
    }

    /**
     * Prüft, ob aktueller Benutzer Admin ist.
     */
    public static function isAdmin(): bool
    {
        $user = self::getUser();
        if (!$user) {
            return false;
        }

        $uid = (int)($user['uid'] ?? 0);
        if ($uid > 0) {
            try {
                $db = Database::getInstance()->getConnection();
                $stmt = $db->prepare(
                    'SELECT u.gid, COALESCE(g.name, \'\') AS role_name
                     FROM user u
                     LEFT JOIN groupnames g ON u.gid = g.gid
                     WHERE u.uid = :uid
                     LIMIT 1'
                );
                $stmt->execute([':uid' => $uid]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if (is_array($row)) {
                    $gid = (int)($row['gid'] ?? 0);
                    $roleName = (string)($row['role_name'] ?? '');
                    $isAdmin = ($gid === 1) || self::isStrictAdminRoleName($roleName);

                    // Keep session in sync with authoritative DB role.
                    $_SESSION['user']['gid'] = $gid;
                    $_SESSION['user']['role'] = $roleName;
                    $_SESSION['user']['is_admin'] = $isAdmin;

                    return $isAdmin;
                }
            } catch (\Throwable $e) {
                if (class_exists(Debug::class)) {
                    Debug::logException($e, 'Session::isAdmin DB check failed');
                }
            }
        }

        if (array_key_exists('is_admin', $user)) {
            return self::toBool($user['is_admin']);
        }

        return false;
    }

    /**
     * Gibt den aktuellen Benutzer zurück.
     */
    public static function getUser(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    /**
     * Setzt den angemeldeten Benutzer.
     */
    public static function setUser(array $user): void
    {
        $_SESSION['user'] = $user;
    }

    /**
     * Zerstört die komplette Session inkl. Cookie.
     */
    public static function destroyAll(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];

            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params['path'], $params['domain'],
                    $params['secure'], $params['httponly']
                );
            }

            session_destroy();
        }
    }

    /**
     * CSRF token for state-changing requests.
     */
    public static function getCsrfToken(): string
    {
        if (!isset($_SESSION['_csrf_token']) || !is_string($_SESSION['_csrf_token']) || $_SESSION['_csrf_token'] === '') {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf_token'];
    }

    /**
     * Vergleicht ein übermitteltes CSRF-Token konstantzeitlich mit dem Session-Token.
     *
     * @param string|null $token Zu prüfendes Token.
     * @return bool True bei Erfolg, sonst false.
     */
    public static function verifyCsrfToken(?string $token): bool
    {
        $sessionToken = $_SESSION['_csrf_token'] ?? '';
        if (!is_string($sessionToken) || $sessionToken === '') {
            return false;
        }

        if (!is_string($token) || $token === '') {
            return false;
        }

        return hash_equals($sessionToken, $token);
    }

/**
 * Erkennt boolesche Werte sowie `1`, `true`, `yes` und `on` (ohne Beachtung der Großschreibung).
 *
 * @param mixed $value Zu interpretierender Sessionwert.
 * @return bool True bei Erfolg, sonst false.
 */
private static function toBool(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }
        if (is_int($value) || is_float($value)) {
            return ((int)$value) === 1;
        }
        if (is_string($value)) {
            $v = strtolower(trim($value));
            return in_array($v, ['1', 'true', 'yes', 'on'], true);
        }

        return false;
    }

/**
 * Erkennt ausschließlich die explizit aufgelisteten Admin-Rollennamen nach Trim und Kleinschreibung.
 *
 * @param string $roleName Rollenbezeichnung aus der Datenbank.
 * @return bool True bei Erfolg, sonst false.
 */
private static function isStrictAdminRoleName(string $roleName): bool
    {
        $role = strtolower(trim($roleName));
        if ($role === '') {
            return false;
        }

        return in_array($role, [
            'admin',
            'admins',
            'administrator',
            'administrators',
            'administratoren',
        ], true);
    }
}

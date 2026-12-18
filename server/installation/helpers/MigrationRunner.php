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

declare(strict_types=1);

namespace Micro\OpenvpnWebadmin\Installation\Helpers;

use RuntimeException;

final class MigrationRunner
{
    private const VERSION_PATTERN = '/\A[0-9]+\.[0-9]+\.[0-9]+\z/';
    private string $statusFile;
    private string $migrationsDirectory;

    /**
     * Initialisiert eine neue Instanz des MigrationRunner
     *
     * Der Konstruktor speichert die Pfade zur Status-Datei und zum Migrationsverzeichnis.
     * Diese werden für alle nachfolgenden Migrationsoperationen verwendet.
     *
     * @param string $statusFile Der absolute Pfad zur JSON-Statusdatei, in der der Migrationsstatus gespeichert wird
     * @param string $migrationsDirectory Der absolute Pfad zum Verzeichnis mit den Migrationsskripten
     *
     * @return void
     */
    public function __construct(string $statusFile, string $migrationsDirectory)
    {
        $this->statusFile = $statusFile;
        $this->migrationsDirectory = $migrationsDirectory;
    }

    /**
     * Validiert ein Versionsnummer-Format
     *
     * Prüft, ob eine Versionsnummer dem gültigen Format entspricht (z.B. "2.1.0").
     * Das erwartete Format ist: `MAJOR.MINOR.PATCH` mit numerischen Komponenten.
     *
     * @param string $version Die zu validierende Versionsnummer
     *
     * @return bool `true`, wenn die Version dem Format `X.Y.Z` entspricht, andernfalls `false`
     */
    public static function validVersion(string $version): bool
    {
        return preg_match(self::VERSION_PATTERN, $version) === 1;
    }

    /**
     * Initialisiert den Migrationsvorgang mit einer Startversion
     *
     * Diese Funktion erstellt die Statusdatei und legt darin fest, von welcher Version
     * aus die Migrationen durchgeführt werden. Dies ist die erste Operation vor allen
     * anderen Migrationsvorgängen. Throws eine Exception, falls die Statusdatei bereits existiert.
     *
     * @param string $version Die Startversion im Format X.Y.Z (z.B. "2.0.0")
     *
     * @return void
     *
     * @throws RuntimeException Wenn die Version ungültig ist oder die Statusdatei bereits existiert
     */
    public function initialize(string $version): void
    {
        if (!self::validVersion($version)) {
            throw new RuntimeException('Invalid start version.');
        }
        $this->withLock(function () use ($version): void {
            if (file_exists($this->statusFile) || is_link($this->statusFile)) {
                throw new RuntimeException('Migration status already exists; it will not be overwritten.');
            }
            $this->saveStatus([$version => ['StartVersion']]);
        });
    }

    /**
     * Validiert die Zielversion vor der Migration
     *
     * Prüft, ob die Zielversion gültig ist und ob ein Downgrade ausgeschlossen werden kann.
     * Die Zielversion darf nicht kleiner als die aktuelle Version sein, da Downgrades nicht unterstützt werden.
     *
     * @param string $targetVersion Die gewünschte Zielversion im Format X.Y.Z (z.B. "2.1.0")
     *
     * @return void
     *
     * @throws RuntimeException Wenn die Zielversion ungültig ist oder ein Downgrade versucht wird
     */
    public function validateTarget(string $targetVersion): void
    {
        if (!self::validVersion($targetVersion)) {
            throw new RuntimeException('Invalid target version.');
        }
        $this->withLock(function () use ($targetVersion): void {
            [, , $latestVersion] = $this->readStatus();
            if (version_compare($targetVersion, $latestVersion, '<')) {
                throw new RuntimeException("Downgrades are not supported: {$latestVersion} -> {$targetVersion}.");
            }
        });
    }

    /**
     * Führt ausstehende Migrationen bis zur Zielversion durch
     *
     * Diese Funktion ist das Herzstück der Migrationsfunktionalität. Sie:
     * - Sucht nach SQL-Skripten im Migrationsverzeichnis, die zwischen der aktuellen und Zielversion liegen
     * - Liest die Skripte in numerisch aufsteigender Reihenfolge aus
     * - Führt sie über den bereitgestellten Callback aus
     * - Aktualisiert die Statusdatei nach jedem erfolgreichen Skript
     * - Gibt den Fortschritt auf der Konsole aus
     *
     * Die SQL-Skripte müssen nach dem Muster `{Zahl}.update.sql` benannt sein (z.B. `001.update.sql`, `002.update.sql`).
     * Die Verzeichnisstruktur ist: `{migrationsDirectory}/{version}/{Zahl}.update.sql`
     *
     * @param string $targetVersion Die gewünschte Zielversion im Format X.Y.Z
     * @param callable $execute Ein Callback mit Signatur `function(string $sql, string $filePath): void`,
     *                           der die SQL-Migration ausführt. Der Parameter $sql enthält den SQL-Code,
     *                           $filePath ist der relative Pfad (z.B. "2.1.0/001.update.sql")
     *
     * @return void
     *
     * @throws RuntimeException Wenn:
     *                          - Die Zielversion ungültig ist
     *                          - Ein Downgrade versucht wird
     *                          - Das Migrationsverzeichnis nicht lesbar ist
     *                          - SQL-Skripte leer oder unlesbar sind
     */
    public function run(string $targetVersion, callable $execute): void
    {
        if (!self::validVersion($targetVersion)) {
            throw new RuntimeException('Invalid target version.');
        }

        $this->withLock(function () use ($targetVersion, $execute): void {
            [$status, $startVersion, $latestVersion] = $this->readStatus();
            if (version_compare($targetVersion, $latestVersion, '<')) {
                throw new RuntimeException("Downgrades are not supported: {$latestVersion} -> {$targetVersion}.");
            }

            if (!is_dir($this->migrationsDirectory) || !is_readable($this->migrationsDirectory)) {
                throw new RuntimeException('Migration directory is missing or unreadable: ' . $this->migrationsDirectory);
            }
            $directories = scandir($this->migrationsDirectory);
            if ($directories === false) {
                throw new RuntimeException('Could not read the migration directory.');
            }
            $versions = [];
            foreach ($directories as $version) {
                if (
                    self::validVersion($version)
                    && is_dir($this->migrationsDirectory . '/' . $version)
                    && version_compare($version, $startVersion, '>')
                    && version_compare($version, $latestVersion, '>=')
                    && version_compare($version, $targetVersion, '<=')
                ) {
                    $versions[] = $version;
                }
            }
            usort($versions, static fn(string $a, string $b): int => version_compare($a, $b));

            foreach ($versions as $version) {
                $directory = $this->migrationsDirectory . '/' . $version;
                $entries = scandir($directory);
                if ($entries === false) {
                    throw new RuntimeException('Could not read migration directory: ' . $directory);
                }
                $files = array_values(array_filter($entries, static fn(string $entry): bool =>
                    preg_match('/\A[0-9]+\.update\.sql\z/', $entry) === 1 && is_file($directory . '/' . $entry)
                ));
                usort($files, static fn(string $a, string $b): int => strnatcmp($a, $b) ?: strcmp($a, $b));
                foreach ($files as $file) {
                    if (in_array($file, $status[$version] ?? [], true)) {
                        continue;
                    }
                    $sql = file_get_contents($directory . '/' . $file);
                    if ($sql === false || trim($sql) === '') {
                        throw new RuntimeException("Migration is unreadable or empty: {$version}/{$file}.");
                    }
                    $execute($sql, $version . '/' . $file);
                    $status[$version][] = $file;
                    $this->saveStatus($status);
                    echo "Applied {$version}/{$file}\n";
                }
            }
            if (!array_key_exists($targetVersion, $status)) {
                $status[$targetVersion] = [];
                $this->saveStatus($status);
            }
        });
    }

    /**
     * Liest und validiert den aktuellen Migrationsstatus aus der Statusdatei
     *
     * Diese private Hilfsfunktion lädt die JSON-Statusdatei und validiert deren Struktur.
     * Sie prüft:
     * - Dass die Datei existiert und keine Symlink ist
     * - Dass der JSON-Inhalt gültig ist
     * - Dass Versionsnummern dem gültigen Format entsprechen
     * - Dass eine und nur eine Startversion existiert
     * - Dass keine Version älter als die Startversion ist
     *
     * Die Statusdatei speichert, welche Migrationen bereits durchgeführt wurden.
     * Format der Statusdatei (JSON):
     * ```json
     * {
     *   "2.0.0": ["StartVersion"],
     *   "2.0.1": ["001.update.sql", "002.update.sql"],
     *   "2.1.0": ["001.update.sql"]
     * }
     * ```
     *
     * @return array Ein Array mit drei Elementen:
     *               - [0] Das Statusarray mit allen Versionen und angewendeten Migrationen
     *               - [1] Die Startversion (als String)
     *               - [2] Die höchste/aktuellste Version (als String)
     *
     * @throws RuntimeException Wenn:
     *                          - Die Statusdatei nicht existiert oder eine Symlink ist
     *                          - Das JSON-Format ungültig ist
     *                          - Versionsnummern ungültig sind
     *                          - Keine oder mehrere Startversionen existieren
     *                          - Versionen älter als die Startversion vorhanden sind
     */
    private function readStatus(): array
    {
        if (is_link($this->statusFile) || !is_file($this->statusFile)) {
            throw new RuntimeException('Migration status is missing or is a symlink: ' . $this->statusFile);
        }
        $contents = file_get_contents($this->statusFile);
        $status = $contents === false ? null : json_decode($contents, true);
        if (!is_array($status) || $status === []) {
            throw new RuntimeException('Migration status is invalid.');
        }
        $start = null;
        $latest = null;
        foreach ($status as $version => $files) {
            if (!is_string($version) || !self::validVersion($version) || !is_array($files) || !array_is_list($files)) {
                throw new RuntimeException('Invalid version or migration list in status.');
            }
            foreach ($files as $file) {
                if (!is_string($file) || ($file !== 'StartVersion' && !preg_match('/\A[0-9]+\.update\.sql\z/', $file))) {
                    throw new RuntimeException('Invalid migration name in status.');
                }
                if ($file === 'StartVersion') {
                    if ($start !== null) {
                        throw new RuntimeException('Migration status contains multiple start versions.');
                    }
                    $start = $version;
                }
            }
            if ($latest === null || version_compare($version, $latest, '>')) {
                $latest = $version;
            }
        }
        if ($start === null || $latest === null) {
            throw new RuntimeException('Migration status has no start version.');
        }
        foreach (array_keys($status) as $version) {
            if (version_compare($version, $start, '<')) {
                throw new RuntimeException('Migration status contains a version older than the start version.');
            }
        }
        return [$status, $start, $latest];
    }

    /**
     * Führt eine Aktion unter Verwendung eines Dateisperrmechanismus aus
     *
     * Diese private Hilfsfunktion stellt sicher, dass nur eine Migration gleichzeitig ausgeführt wird.
     * Sie:
     * - Erstellt das Statusdatei-Verzeichnis, falls es nicht existiert
     * - Erstellt eine Lock-Datei (`.lock`)
     * - Versucht, die Lock-Datei exklusiv zu sperren
     * - Führt die übergebene Funktion aus
     * - Gibt die Lock-Datei frei
     *
     * Dies verhindert Race Conditions bei gleichzeitigen Migrationen von mehreren Prozessen.
     *
     * @param callable $action Ein Callback mit Signatur `function(): void`, der die
     *                          zu schützende Aktion ausführt
     *
     * @return void
     *
     * @throws RuntimeException Wenn:
     *                          - Das Verzeichnis nicht erstellt werden kann
     *                          - Die Lock-Datei eine Symlink ist
     *                          - Die Lock-Datei nicht geöffnet werden kann
     *                          - Die exklusive Sperrung fehlschlägt (z.B. weil eine andere Migration läuft)
     */
    private function withLock(callable $action): void
    {
        $directory = dirname($this->statusFile);
        if (is_link($directory) || (!is_dir($directory) && !mkdir($directory, 0770, true) && !is_dir($directory))) {
            throw new RuntimeException('Cannot create migration status directory.');
        }
        $lockPath = $this->statusFile . '.lock';
        if (is_link($lockPath)) {
            throw new RuntimeException('Migration lock must not be a symlink.');
        }
        $lock = fopen($lockPath, 'c');
        if ($lock === false) {
            throw new RuntimeException('Cannot open migration lock.');
        }
        try {
            if (!flock($lock, LOCK_EX | LOCK_NB)) {
                throw new RuntimeException('Another migration is running.');
            }
            $action();
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    /**
     * Speichert den Migrationsstatus in die Statusdatei
     *
     * Diese private Hilfsfunktion persistiert den aktuellen Migrationsstatus sicher:
     * - Konvertiert das Statusarray zu formatiertem JSON
     * - Schreibt den JSON in eine temporäre Datei
     * - Setzt Dateiberechtigungen auf 0644
     * - Ersetzt die ursprüngliche Statusdatei atomar durch die temporäre Datei
     * - Räumt temporäre Dateien auf
     *
     * Die atomare Ersetzung verhindert, dass die Statusdatei in einem inkonsistenten Zustand ist.
     *
     * @param array $status Das Statusarray mit dem Format:
     *                       ```
     *                       [
     *                           'version1' => ['StartVersion'],
     *                           'version2' => ['001.update.sql', '002.update.sql'],
     *                           ...
     *                       ]
     *                       ```
     *
     * @return void
     *
     * @throws RuntimeException Wenn:
     *                          - Die temporäre Datei nicht erstellt werden kann
     *                          - Das JSON nicht geschrieben werden kann
     *                          - Die Dateiberechtigungen nicht gesetzt werden können
     *                          - Die Datei nicht ersetzt werden kann
     */
    private function saveStatus(array $status): void
    {
        $json = json_encode($status, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n";
        $temporary = tempnam(dirname($this->statusFile), '.setup-status-');
        if ($temporary === false) {
            throw new RuntimeException('Cannot create temporary migration status.');
        }
        try {
            if (file_put_contents($temporary, $json, LOCK_EX) !== strlen($json)) {
                throw new RuntimeException('Cannot write migration status.');
            }
            if (!chmod($temporary, 0644)) {
                throw new RuntimeException('Cannot set migration status permissions.');
            }
            if (!rename($temporary, $this->statusFile)) {
                throw new RuntimeException('Cannot replace migration status.');
            }
        } finally {
            if (is_file($temporary)) {
                unlink($temporary);
            }
        }
    }
}

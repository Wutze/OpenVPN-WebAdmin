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

$message = [
    '_LANG_CODE' => 'de_DE',
    '_SITE_TITLE' => 'OVPN-Webadmin',
    '_BRAND_NAME' => 'OpenVPN WebAdmin',
    '_HOME' => 'Home [HELP_DOC/other/:TEXT]',
    '_WELCOME' => 'Willkommen [HELP_DOC/other/:TEXT]',
    '_UNKNOWN_USER' => 'Unbekannt',
    '_ROLE_USER' => 'User',
    '_ERROR' => 'Fehler',
    '_BACK_TO_LOGIN' => 'Zurueck zum Login',
    '_ERROR_PAGE_NOT_FOUND' => 'Seite nicht gefunden.',
    '_ACCESS_DENIED' => 'Zugriff verweigert',
    '_ACCESS_DENIED_TEXT' => 'Dieser Bereich ist nur fuer Admin-Benutzer freigeschaltet.',

    '_LOGIN' => 'Login',
    '_LOGIN_NAME' => 'Benutzername',
    '_LOGIN_PASS' => 'Passwort',
    '_LOGIN_EMPTY' => 'Bitte Benutzername und Passwort eingeben.',
    '_LOGIN_INVALID' => 'Login fehlgeschlagen. Benutzername oder Passwort falsch.',
    '_LOGIN_ERROR' => 'Ein Fehler ist aufgetreten.',
    '_LOGIN4_EYEBROW' => 'Dein Netzwerk. Deine Kontrolle.',
    '_LOGIN4_HEADLINE' => 'Alles verbunden',
    '_LOGIN4_DESCRIPTION' => 'Dein zentraler Zugang zur Verwaltung deiner OpenVPN-Umgebung.',
    '_LOGIN4_KICKER' => 'Dein Zugang',
    '_LOGIN4_FORM_DESCRIPTION' => 'Melde dich mit deinen Zugangsdaten an, um fortzufahren.',
    '_LOGIN4_FOOTER' => 'Netzwerkverwaltung',
    '_LOGIN4_PANEL_FOOTER' => 'OpenVPN-Verwaltung an einem Ort',
    '_LOGOUT_LABEL' => 'Logout',
    '_LOGOUT_PROGRESS' => 'Logout...',

    '_MENU_DASHBOARD' => 'Dashboard',
    '_MENU_ACCOUNT' => 'Mein Account',
    '_MENU_PROFILES' => 'Konfig-Downloads',
    '_MENU_ADMIN' => 'Admin',
    '_MENU_USERS' => 'Benutzer',
    '_MENU_LOGS' => 'Logs',
    '_MENU_CONFIG' => 'Konfiguration',
    '_MENU_SETTINGS' => 'VPN Settings',
    '_MENU_DOCUMENTATION' => 'Dokumentation',

    '_DASH_ACCOUNT_TITLE' => 'Mein Account',
    '_DASH_ACCOUNT_TEXT' => 'Passwort aendern und Profil verwalten.',
    '_DASH_OPEN' => 'Oeffnen',
    '_DASH_PROFILES_TITLE' => 'Konfig-Downloads',
    '_DASH_PROFILES_TEXT' => 'OpenVPN-Konfiguration fuer das eigene Betriebssystem herunterladen.',
    '_DASH_USERS_TITLE' => 'Benutzer',
    '_DASH_USERS_TEXT' => 'Nur Admin: Benutzer anlegen, Rollen setzen.',
    '_DASH_LOGS_TITLE' => 'Logs',
    '_DASH_LOGS_TEXT' => 'Nur Admin: Verbindungen und Datenverkehr einsehen.',
    '_DASH_STAT_LOAD' => 'System-Load',
    '_DASH_STAT_DISK' => 'Disk-Auslastung',
    '_DASH_STAT_USERS' => 'Benutzer gesamt / online',
    '_DASH_STAT_CONNECTIONS' => 'Verbindungen im aktuellen Monat',
    '_DASH_STAT_RECEIVED' => 'Empfangen',
    '_DASH_STAT_SENT' => 'Gesendet',
    '_DASH_STAT_TOTAL' => 'Gesamt',

    '_USERS_TITLE' => 'Benutzerverwaltung',
    '_USERS_SUBTITLE' => 'Benutzer anlegen, Passwort zuruecksetzen und Rollen als Admin verwalten.',
    '_USERS_CREATE_TITLE' => 'Neuen Benutzer anlegen [HELP_DOC/system/:NEWUSER]',
    '_USERS_USERNAME' => 'Benutzername',
    '_USERS_START_PASSWORD' => 'Start-Passwort',
    '_USERS_IS_ADMIN' => 'Admin',
    '_USERS_CREATE_BUTTON' => 'Benutzer anlegen',
    '_USERS_COL_NAME' => 'Name',
    '_USERS_COL_GROUP' => 'Gruppe',
    '_USERS_COL_ACTIVE' => 'Aktiv',
    '_USERS_COL_ONLINE' => 'Online',
    '_USERS_COL_FROM' => 'von',
    '_USERS_COL_TO' => 'bis',
    '_USERS_DETAIL_TITLE' => 'Benutzerdetails',
    '_USERS_TAB_OVERVIEW' => 'Uebersicht',
    '_USERS_TAB_LIMITS' => 'Zeit Limits',
    '_USERS_TAB_NETWORK' => 'Netzwerkadresse',
    '_USERS_ONLINE_STATUS' => 'Online-Status',
    '_USERS_ACTIVE_CHECK' => 'Benutzer aktiv',
    '_USERS_PASSWORD_OPTIONAL' => 'Passwort (optional neu setzen)',
    '_USERS_PASSWORD_PLACEHOLDER' => 'leer lassen = unveraendert',
    '_USERS_VALID_FROM' => 'Gueltig ab',
    '_USERS_VALID_TO' => 'Gueltig bis',
    '_USERS_FIXED_IP_ENABLE' => 'Netzwerkadresse fest vergeben',
    '_USERS_FIXED_IP' => 'Feste VPN-Adresse',
    '_USERS_FIXED_IP_PLACEHOLDER' => 'z.B. 10.8.0.50',
    '_USERS_NETWORK_HINT' => 'Hinweis: Diese Einstellung wird in der Datenbank gespeichert.',
    '_USERS_DELETE' => 'Benutzer loeschen',
    '_CLOSE' => 'Schliessen',
    '_SAVE' => 'Speichern',

    '_LOGS_TITLE' => 'Logs',
    '_LOGS_SUBTITLE' => 'Verbindungsprotokolle deiner VPN-Nutzer.',
    '_LOG_COL_ID' => 'ID',
    '_LOG_COL_USER' => 'User',
    '_LOG_COL_FROM_IP' => 'Von IP',
    '_LOG_COL_FROM_PORT' => 'Von Port',
    '_LOG_COL_INT_IP' => 'Intern IP',
    '_LOG_COL_INT_PORT' => 'Intern Port',
    '_LOG_COL_REC' => 'Empf.',
    '_LOG_COL_SENT' => 'Gesendet',
    '_LOG_COL_START' => 'Startzeit',
    '_LOG_COL_END' => 'Endzeit',

    '_ACCOUNT_TITLE' => 'Mein Account',
    '_ACCOUNT_SUBTITLE' => 'Hier kannst du dein Passwort aendern.',
    '_ACCOUNT_CURRENT_PASSWORD' => 'Aktuelles Passwort',
    '_ACCOUNT_NEW_PASSWORD' => 'Neues Passwort',
    '_ACCOUNT_NEW_PASSWORD_REPEAT' => 'Neues Passwort wiederholen',
    '_ACCOUNT_SAVE_PASSWORD' => 'Passwort speichern',

    '_PROFILES_TITLE' => 'Konfigurations-Downloads',
    '_PROFILES_SUBTITLE' => 'Waehle dein Betriebssystem, um deine OpenVPN-Konfiguration herunterzuladen. [HELP_DOC/system/:DOWNLOAD]',
    '_PROFILE_USERS_TITLE' => 'Benutzer fuer Support-Download',
    '_PROFILE_USERS_UID' => 'UID',
    '_PROFILE_USERS_NAME' => 'Benutzername',
    '_PROFILE_USERS_ACTION' => 'Aktion',
    '_PROFILE_USERS_SELECT' => 'Auswaehlen',
    '_PROFILE_USERS_SELF' => 'Eigenen Benutzer verwenden',
    '_PROFILE_USERS_DOWNLOADING_SELF' => 'Download fuer den eigenen Benutzer.',
    '_PROFILE_USERS_SELECTED' => 'Ausgewaehlter Benutzer',

    '_CONFIG_TITLE' => 'Konfigurationsbereich',
    '_CONFIG_SUBTITLE' => 'client.ovpn online bearbeiten und gegen alle vorherigen Versionen vergleichen.',
    '_CONFIG_SYSTEM' => 'System',
    '_CONFIG_SYSTEM_ARIA' => 'Systemauswahl',
    '_CONFIG_RELOAD' => 'Neu laden',
    '_CONFIG_SAVE' => 'client.ovpn speichern',
    '_CONFIG_EDITOR' => 'Editor',
    '_CONFIG_REQUIRED_HINT' => 'Pflichtteile beim Speichern: client, <ca>...</ca>, <tls-auth>...</tls-auth>',
    '_CONFIG_COMPARE' => 'Vergleich mit vorherigen Versionen',
    '_CONFIG_DIFF' => 'Diff',
    '_CONFIG_NO_DIFF' => 'Noch kein Vergleich gewaehlt.',

    '_SETTINGS_TITLE' => 'VPN Settings',
    '_SETTINGS_SUBTITLE' => 'Server-Konfiguration laden und mit der Historie vergleichen.',
    '_SETTINGS_READ_ONLY' => 'Die verlinkte Server-Konfiguration ist schreibgeschuetzt und kann hier nur angezeigt werden.',
    '_SETTINGS_SOURCE' => 'Quelle',
    '_SETTINGS_SAVE_PATH' => 'Speicherpfad',
    '_SETTINGS_RELOAD' => 'Neu laden',
    '_SETTINGS_SAVE' => 'Server-Konfiguration speichern',
    '_SETTINGS_EDITOR' => 'server.conf Editor',
    '_SETTINGS_HISTORY' => 'Historie',

    '_DOC_TITLE' => 'Dokumentation',
    '_DOC_SUBTITLE' => 'Funktionsreferenz aus doc/functions.md mit Suchfunktion und einklappbaren Dateibereichen.',
    '_DOC_SEARCH_PLACEHOLDER' => 'Nach Datei, Funktion oder Rueckgabewert suchen...',
    '_DOC_NO_RESULTS' => 'Keine passenden Eintraege gefunden.',
    '_DOC_LINE' => 'Zeile',
    '_DOC_RETURN' => 'Rueckgabe',

    '_DOWNLOAD' => 'Download',
    '_STATUS_ONLINE' => 'Online',
    '_STATUS_OFFLINE' => 'Offline',
    '_LABEL_STATUS' => 'Status',
    '_LABEL_ACTIVE' => 'Aktiv',
    '_USER_KEY_MISSING' => 'Aktiv: RSA-Schluessel fehlt; Shellscript ausfuehren.',
    '_USER_KEY_UNKNOWN' => 'Aktiv: RSA-Schluessel konnte nicht geprueft werden. Verzeichnis und Berechtigungen pruefen.',
    '_YES' => 'Ja',
    '_NO' => 'Nein',

    '_MSG_GENERIC_ERROR' => 'Unbekannter Fehler',
    '_MSG_INVALID_SERVER_RESPONSE' => 'Ungueltige Serverantwort',
    '_MSG_LOGOUT_FAILED' => 'Logout fehlgeschlagen.',
    '_MSG_NEW_PASSWORD_MISMATCH' => 'Neues Passwort und Wiederholung stimmen nicht ueberein.',
    '_MSG_CONFIG_LOADED' => 'Konfiguration fuer %s geladen.',
    '_MSG_CONFIG_SAVED' => 'client.ovpn gespeichert und Historie aktualisiert.',
    '_MSG_SETTINGS_LOADED' => 'Server-Konfiguration geladen.',
    '_MSG_SETTINGS_SAVED' => 'Server-Konfiguration gespeichert und Historie aktualisiert.',
    '_MSG_USER_CHANGE_NOTE' => 'Aenderungen vornehmen und speichern.',
    '_MSG_USER_SAVED' => 'Benutzerdaten gespeichert.',
    '_MSG_USER_DELETED' => 'Benutzer geloescht.',
    '_MSG_DELETE_CONFIRM' => 'Benutzer %s wirklich loeschen?',
    '_MSG_NOT_AVAILABLE' => 'nicht vorhanden',
    '_MSG_PASSWORD_CHANGED' => 'Passwort geaendert.',
    '_MSG_NO_DIFF' => '(keine Unterschiede)',
    '_MSG_NO_SYSTEMS' => 'Keine Systeme mit client.ovpn gefunden.',
    '_MSG_USER_DETAILS_FOR' => 'Benutzerdetails: %s',

    '_API_NOT_LOGGED_IN' => 'Nicht eingeloggt.',
    '_API_METHOD_NOT_ALLOWED' => 'Methode nicht erlaubt.',
    '_API_UNKNOWN_DATA_SOURCE' => 'Unbekannte Datenquelle.',
    '_API_USER_USERNAME_PASSWORD_REQUIRED' => 'Benutzername und Passwort sind erforderlich.',
    '_API_USER_EXISTS' => 'Benutzer existiert bereits.',
    '_API_USER_CREATED' => 'Benutzer wurde angelegt.',
    '_API_USERNAME_MISSING' => 'Benutzername fehlt.',
    '_API_USER_DELETE_SELF_FORBIDDEN' => 'Eigenen Benutzer kannst du nicht loeschen.',
    '_API_ROLE_UPDATED' => 'Rolle aktualisiert.',
    '_API_STATUS_UPDATED' => 'Status aktualisiert.',
    '_API_PASSWORD_UPDATED' => 'Passwort aktualisiert.',
    '_API_LIMITS_UPDATED' => 'Zeitlimits aktualisiert.',
    '_API_NETWORK_UPDATED' => 'Netzwerkadresse aktualisiert.',
    '_API_USER_ACTION_UNKNOWN' => 'Unbekannte Benutzeraktion.',
    '_API_ACCOUNT_ACTION_UNKNOWN' => 'Unbekannte Account-Aktion.',
    '_API_ACCOUNT_PASSWORD_FIELDS_REQUIRED' => 'Bitte beide Passwort-Felder ausfuellen.',
    '_API_ACCOUNT_PASSWORD_TOO_SHORT' => 'Das neue Passwort muss mindestens 8 Zeichen haben.',
    '_API_SESSION_INVALID' => 'Session ist ungueltig.',
    '_API_ACCOUNT_CURRENT_PASSWORD_INVALID' => 'Aktuelles Passwort ist falsch.',
    '_API_ACCOUNT_PASSWORD_CHANGED' => 'Passwort erfolgreich geaendert.',
    '_API_CONFIG_GET_ACTION_UNKNOWN' => 'Unbekannte Config-GET-Aktion.',
    '_API_CONFIG_POST_ACTION_UNKNOWN' => 'Unbekannte Config-POST-Aktion.',
    '_API_REQUIRED_PARTS_MISSING' => 'Pflichtteile fehlen: %s',
    '_API_CONFIG_SAVED' => 'client.ovpn gespeichert.',
    '_API_SETTINGS_GET_ACTION_UNKNOWN' => 'Unbekannte Settings-GET-Aktion.',
    '_API_SETTINGS_POST_ACTION_UNKNOWN' => 'Unbekannte Settings-POST-Aktion.',
    '_API_SETTINGS_SAVED' => 'Server-Konfiguration gespeichert.',
    '_API_ADMIN_ONLY' => 'Nur fuer Admin.',
    '_API_INVALID_ORIGIN' => 'Ungueltige Anfrage-Herkunft.',
    '_API_INVALID_CSRF' => 'Sicherheits-Token ungueltig.',
    '_API_USERNAME_INVALID' => 'Benutzername ungueltig.',
    '_API_FIXED_IP_INVALID' => 'Ungueltige IPv4-Adresse.',
    '_API_FIXED_IP_IN_USE' => 'Diese feste IP-Adresse ist bereits einem anderen Benutzer zugewiesen.',

    'HELP_DOC_OPEN' => 'Ausführliche Dokumentation öffnen',
    'HELP_DOC_MODAL_TITLE' => 'Dokumentation',
    'HELP_DOC_LOADING' => 'Dokumentation wird geladen …',
    'HELP_DOC_NOT_AVAILABLE' => 'Dokumentation noch nicht vorhanden.',
    'HELP_DOC_CLOSE' => 'Schließen',
    '_DEBUG' => 'Debug',
];





/**
 * A custom language file replaces the ‘keys’ with your own values
 * @var mixed
 */
$self = __DIR__ . '/lang.self.php';

if (is_file($self)) {
    $custom = include $self;

    if (is_array($custom)) {
        $message = array_replace($message, $custom);
    }
}

return $message;

/**
 * Example for your lang.self.php
 * copy key and define with your own value
<?php

return [

    '_HOME' => 'Hello all, here find you -> [HELP_DOC/other/:TEXT]',
    '_ERROR_PAGE_NOT_FOUND' => 'Page lost',

];
 */

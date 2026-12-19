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
    '_LANG_CODE' => 'fr_FR',
    '_SITE_TITLE' => 'OVPN-Webadmin',
    '_BRAND_NAME' => 'OpenVPN WebAdmin',
    '_HOME' => 'Accueil [HELP_DOC/other/:TEXT]',
    '_WELCOME' => 'Bienvenue [HELP_DOC/other/:TEXT]',
    '_WELCOME_MESSAGE' => 'Bienvenue dans OpenVPN Webadmin',
    '_UNKNOWN_USER' => 'Inconnu',
    '_ROLE_USER' => 'Utilisateur',
    '_ERROR' => 'Erreur',
    '_BACK_TO_LOGIN' => 'Retour au login',
    '_ERROR_PAGE_NOT_FOUND' => 'Page introuvable.',
    '_ACCESS_DENIED' => 'Acces refuse',
    '_ACCESS_DENIED_TEXT' => 'Cette zone est reservee aux administrateurs.',

    '_LOGIN' => 'Connexion',
    '_LOGIN_NAME' => 'Nom d\'utilisateur',
    '_LOGIN_PASS' => 'Mot de passe',
    '_LOGIN_EMPTY' => 'Veuillez saisir le nom d\'utilisateur et le mot de passe.',
    '_LOGIN_INVALID' => 'Echec de connexion. Nom d\'utilisateur ou mot de passe invalide.',
    '_LOGIN_ERROR' => 'Une erreur est survenue.',
    '_LOGIN4_EYEBROW' => 'Votre réseau. Votre contrôle.',
    '_LOGIN4_HEADLINE' => 'Tout est connecté',
    '_LOGIN4_DESCRIPTION' => 'Votre accès central pour gérer votre environnement OpenVPN.',
    '_LOGIN4_KICKER' => 'Votre accès',
    '_LOGIN4_FORM_DESCRIPTION' => 'Connectez-vous avec vos identifiants pour continuer.',
    '_LOGIN4_FOOTER' => 'Gestion du réseau',
    '_LOGIN4_PANEL_FOOTER' => 'La gestion OpenVPN au même endroit',
    '_LOGOUT_LABEL' => 'Deconnexion',
    '_LOGOUT_PROGRESS' => 'Deconnexion...',

    '_MENU_DASHBOARD' => 'Tableau de bord',
    '_MENU_ACCOUNT' => 'Mon compte',
    '_MENU_PROFILES' => 'Telecharge config',
    '_MENU_ADMIN' => 'Admin',
    '_MENU_USERS' => 'Utilisateurs',
    '_MENU_LOGS' => 'Journaux',
    '_MENU_CONFIG' => 'Configuration',
    '_MENU_SETTINGS' => 'Parametres VPN',
    '_MENU_DOCUMENTATION' => 'Documentation',

    '_DASH_ACCOUNT_TITLE' => 'Mon compte',
    '_DASH_ACCOUNT_TEXT' => 'Changer le mot de passe et gerer le profil.',
    '_DASH_OPEN' => 'Ouvrir',
    '_DASH_PROFILES_TITLE' => 'Telechargements de config',
    '_DASH_PROFILES_TEXT' => 'Telecharger une configuration OpenVPN pour votre systeme.',
    '_DASH_USERS_TITLE' => 'Utilisateurs',
    '_DASH_USERS_TEXT' => 'Admin uniquement: creer des utilisateurs et definir les roles.',
    '_DASH_LOGS_TITLE' => 'Journaux',
    '_DASH_LOGS_TEXT' => 'Admin uniquement: inspecter les connexions et le trafic.',
    '_DASH_STAT_LOAD' => 'Charge systeme',
    '_DASH_STAT_DISK' => 'Utilisation disque',
    '_DASH_STAT_USERS' => 'Utilisateurs total / en ligne',
    '_DASH_STAT_CONNECTIONS' => 'Connexions ce mois-ci',
    '_DASH_STAT_RECEIVED' => 'Recu',
    '_DASH_STAT_SENT' => 'Envoye',
    '_DASH_STAT_TOTAL' => 'Total',

    '_USERS_TITLE' => 'Gestion des utilisateurs',
    '_USERS_SUBTITLE' => 'Creer des utilisateurs, reinitialiser les mots de passe et gerer les roles.',
    '_USERS_CREATE_TITLE' => 'Creer un nouvel utilisateur [HELP_DOC/system/:NOUVEL_UTILISATEUR]',
    '_USERS_USERNAME' => 'Nom d\'utilisateur',
    '_USERS_START_PASSWORD' => 'Mot de passe initial',
    '_USERS_IS_ADMIN' => 'Admin',
    '_USERS_CREATE_BUTTON' => 'Creer utilisateur',
    '_USERS_COL_NAME' => 'Nom',
    '_USERS_COL_GROUP' => 'Groupe',
    '_USERS_COL_ACTIVE' => 'Actif',
    '_USERS_COL_ONLINE' => 'En ligne',
    '_USERS_COL_FROM' => 'de',
    '_USERS_COL_TO' => 'a',
    '_USERS_DETAIL_TITLE' => 'Details utilisateur',
    '_USERS_TAB_OVERVIEW' => 'Vue generale',
    '_USERS_TAB_LIMITS' => 'Limites de temps',
    '_USERS_TAB_NETWORK' => 'Adresse reseau',
    '_USERS_ONLINE_STATUS' => 'Statut en ligne',
    '_USERS_ACTIVE_CHECK' => 'Utilisateur actif',
    '_USERS_PASSWORD_OPTIONAL' => 'Mot de passe (reinitialisation optionnelle)',
    '_USERS_PASSWORD_PLACEHOLDER' => 'laisser vide = inchangé',
    '_USERS_VALID_FROM' => 'Valide a partir du',
    '_USERS_VALID_TO' => 'Valide jusqu\'au',
    '_USERS_FIXED_IP_ENABLE' => 'Attribuer une adresse reseau fixe',
    '_USERS_FIXED_IP' => 'Adresse VPN fixe',
    '_USERS_FIXED_IP_PLACEHOLDER' => 'par ex. 10.8.0.50',
    '_USERS_NETWORK_HINT' => 'Remarque: ce reglage est enregistre dans la base de donnees.',
    '_USERS_DELETE' => 'Supprimer utilisateur',
    '_CLOSE' => 'Fermer',
    '_SAVE' => 'Enregistrer',

    '_LOGS_TITLE' => 'Journaux',
    '_LOGS_SUBTITLE' => 'Journaux de connexion de vos utilisateurs VPN.',
    '_LOG_COL_ID' => 'ID',
    '_LOG_COL_USER' => 'Utilisateur',
    '_LOG_COL_FROM_IP' => 'IP source',
    '_LOG_COL_FROM_PORT' => 'Port source',
    '_LOG_COL_INT_IP' => 'IP interne',
    '_LOG_COL_INT_PORT' => 'Port interne',
    '_LOG_COL_REC' => 'Recu',
    '_LOG_COL_SENT' => 'Envoye',
    '_LOG_COL_START' => 'Heure debut',
    '_LOG_COL_END' => 'Heure fin',

    '_ACCOUNT_TITLE' => 'Mon compte',
    '_ACCOUNT_SUBTITLE' => 'Changez votre mot de passe ici.',
    '_ACCOUNT_CURRENT_PASSWORD' => 'Mot de passe actuel',
    '_ACCOUNT_NEW_PASSWORD' => 'Nouveau mot de passe',
    '_ACCOUNT_NEW_PASSWORD_REPEAT' => 'Repeter le nouveau mot de passe',
    '_ACCOUNT_SAVE_PASSWORD' => 'Enregistrer le mot de passe',

    '_PROFILES_TITLE' => 'Telechargements de configuration',
    '_PROFILES_SUBTITLE' => 'Choisissez votre systeme pour telecharger votre configuration OpenVPN. [HELP_DOC/system/:TELECHARGEMENT]',
    '_PROFILE_USERS_TITLE' => 'Utilisateur pour telechargement de support',
    '_PROFILE_USERS_UID' => 'UID',
    '_PROFILE_USERS_NAME' => 'Nom utilisateur',
    '_PROFILE_USERS_ACTION' => 'Action',
    '_PROFILE_USERS_SELECT' => 'Selectionner',
    '_PROFILE_USERS_SELF' => 'Utiliser mon compte',
    '_PROFILE_USERS_DOWNLOADING_SELF' => 'Telechargement pour votre propre compte.',
    '_PROFILE_USERS_SELECTED' => 'Utilisateur selectionne',

    '_CONFIG_TITLE' => 'Zone de configuration',
    '_CONFIG_SUBTITLE' => 'Modifier client.ovpn en ligne et comparer avec toutes les versions precedentes.',
    '_CONFIG_SYSTEM' => 'Systeme',
    '_CONFIG_SYSTEM_ARIA' => 'Selection du systeme',
    '_CONFIG_RELOAD' => 'Recharger',
    '_CONFIG_SAVE' => 'Enregistrer client.ovpn',
    '_CONFIG_EDITOR' => 'Editeur',
    '_CONFIG_REQUIRED_HINT' => 'Elements requis lors de l\'enregistrement: client, <ca>...</ca>, <tls-auth>...</tls-auth>',
    '_CONFIG_COMPARE' => 'Comparer avec les versions precedentes',
    '_CONFIG_DIFF' => 'Diff',
    '_CONFIG_NO_DIFF' => 'Aucune comparaison selectionnee.',

    '_SETTINGS_TITLE' => 'Parametres VPN',
    '_SETTINGS_SUBTITLE' => 'Charger la configuration serveur et la comparer avec l\'historique.',
    '_SETTINGS_READ_ONLY' => 'La configuration serveur liee est en lecture seule et peut uniquement etre consultee ici.',
    '_SETTINGS_SOURCE' => 'Source',
    '_SETTINGS_SAVE_PATH' => 'Chemin de sauvegarde',
    '_SETTINGS_RELOAD' => 'Recharger',
    '_SETTINGS_SAVE' => 'Enregistrer la configuration serveur',
    '_SETTINGS_EDITOR' => 'Editeur server.conf',
    '_SETTINGS_HISTORY' => 'Historique',

    '_DOC_TITLE' => 'Documentation',
    '_DOC_SUBTITLE' => 'Reference des fonctions issue de doc/functions.md avec recherche et sections de fichiers repliables.',
    '_DOC_SEARCH_PLACEHOLDER' => 'Rechercher par fichier, fonction ou valeur de retour...',
    '_DOC_NO_RESULTS' => 'Aucune entree correspondante trouvee.',
    '_DOC_LINE' => 'Ligne',
    '_DOC_RETURN' => 'Retour',

    '_DOWNLOAD' => 'Telecharger',
    '_STATUS_ONLINE' => 'En ligne',
    '_STATUS_OFFLINE' => 'Hors ligne',
    '_LABEL_STATUS' => 'Statut',
    '_LABEL_ACTIVE' => 'Actif',
    '_USER_KEY_MISSING' => 'Actif : cle RSA manquante ; executer le script shell.',
    '_USER_KEY_UNKNOWN' => 'Actif : impossible de verifier la cle RSA. Verifier le repertoire et les permissions.',
    '_YES' => 'Oui',
    '_NO' => 'Non',

    '_MSG_GENERIC_ERROR' => 'Erreur inconnue',
    '_MSG_INVALID_SERVER_RESPONSE' => 'Reponse serveur invalide',
    '_MSG_LOGOUT_FAILED' => 'Echec de deconnexion.',
    '_MSG_NEW_PASSWORD_MISMATCH' => 'Le nouveau mot de passe et la confirmation ne correspondent pas.',
    '_MSG_CONFIG_LOADED' => 'Configuration pour %s chargee.',
    '_MSG_CONFIG_SAVED' => 'client.ovpn enregistre et historique mis a jour.',
    '_MSG_SETTINGS_LOADED' => 'Configuration serveur chargee.',
    '_MSG_SETTINGS_SAVED' => 'Configuration serveur enregistree et historique mis a jour.',
    '_MSG_USER_CHANGE_NOTE' => 'Appliquez les changements et enregistrez.',
    '_MSG_USER_SAVED' => 'Donnees utilisateur enregistrees.',
    '_MSG_USER_DELETED' => 'Utilisateur supprime.',
    '_MSG_DELETE_CONFIRM' => 'Supprimer l\'utilisateur %s ?',
    '_MSG_NOT_AVAILABLE' => 'non disponible',
    '_MSG_PASSWORD_CHANGED' => 'Mot de passe modifie.',
    '_MSG_NO_DIFF' => '(aucune difference)',
    '_MSG_NO_SYSTEMS' => 'Aucun systeme avec client.ovpn trouve.',
    '_MSG_USER_DETAILS_FOR' => 'Details utilisateur: %s',

    '_API_NOT_LOGGED_IN' => 'Non connecte.',
    '_API_METHOD_NOT_ALLOWED' => 'Methode non autorisee.',
    '_API_UNKNOWN_DATA_SOURCE' => 'Source de donnees inconnue.',
    '_API_USER_USERNAME_PASSWORD_REQUIRED' => 'Nom d\'utilisateur et mot de passe obligatoires.',
    '_API_USER_EXISTS' => 'L\'utilisateur existe deja.',
    '_API_USER_CREATED' => 'Utilisateur cree.',
    '_API_USERNAME_MISSING' => 'Nom d\'utilisateur manquant.',
    '_API_USER_DELETE_SELF_FORBIDDEN' => 'Vous ne pouvez pas supprimer votre propre compte.',
    '_API_ROLE_UPDATED' => 'Role mis a jour.',
    '_API_STATUS_UPDATED' => 'Statut mis a jour.',
    '_API_PASSWORD_UPDATED' => 'Mot de passe mis a jour.',
    '_API_LIMITS_UPDATED' => 'Limites de temps mises a jour.',
    '_API_NETWORK_UPDATED' => 'Adresse reseau mise a jour.',
    '_API_USER_ACTION_UNKNOWN' => 'Action utilisateur inconnue.',
    '_API_ACCOUNT_ACTION_UNKNOWN' => 'Action compte inconnue.',
    '_API_ACCOUNT_PASSWORD_FIELDS_REQUIRED' => 'Veuillez remplir les deux champs mot de passe.',
    '_API_ACCOUNT_PASSWORD_TOO_SHORT' => 'Le nouveau mot de passe doit contenir au moins 8 caracteres.',
    '_API_SESSION_INVALID' => 'Session invalide.',
    '_API_ACCOUNT_CURRENT_PASSWORD_INVALID' => 'Mot de passe actuel incorrect.',
    '_API_ACCOUNT_PASSWORD_CHANGED' => 'Mot de passe modifie avec succes.',
    '_API_CONFIG_GET_ACTION_UNKNOWN' => 'Action GET config inconnue.',
    '_API_CONFIG_POST_ACTION_UNKNOWN' => 'Action POST config inconnue.',
    '_API_REQUIRED_PARTS_MISSING' => 'Elements requis manquants: %s',
    '_API_CONFIG_SAVED' => 'client.ovpn enregistre.',
    '_API_SETTINGS_GET_ACTION_UNKNOWN' => 'Action GET settings inconnue.',
    '_API_SETTINGS_POST_ACTION_UNKNOWN' => 'Action POST settings inconnue.',
    '_API_SETTINGS_SAVED' => 'Configuration serveur enregistree.',
    '_API_ADMIN_ONLY' => 'Admin uniquement.',
    '_API_INVALID_ORIGIN' => 'Origine de requete invalide.',
    '_API_INVALID_CSRF' => 'Jeton de securite invalide.',
    '_API_USERNAME_INVALID' => 'Nom d\'utilisateur invalide.',
    '_API_FIXED_IP_INVALID' => 'Adresse IPv4 invalide.',
    '_API_FIXED_IP_IN_USE' => 'Cette adresse IP fixe est deja attribuee a un autre utilisateur.',

    'HELP_DOC_OPEN' => 'Ouvrir la documentation détaillée',
    'HELP_DOC_MODAL_TITLE' => 'Documentation',
    'HELP_DOC_LOADING' => 'Chargement de la documentation…',
    'HELP_DOC_NOT_AVAILABLE' => 'Documentation non disponible pour le moment.',
    'HELP_DOC_CLOSE' => 'Fermer',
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

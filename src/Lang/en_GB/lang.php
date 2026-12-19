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

$message =  [
    '_LANG_CODE' => 'en_GB',
    '_SITE_TITLE' => 'OVPN-Webadmin',
    '_BRAND_NAME' => 'OpenVPN WebAdmin',
    '_HOME' => 'Home [HELP_DOC/other/:TEXT]',
    '_WELCOME' => 'Welcome',
    '_WELCOME_MESSAGE' => 'Welcome to OpenVPN Webadmin',
    '_UNKNOWN_USER' => 'Unknown',
    '_ROLE_USER' => 'User',
    '_ERROR' => 'Error',
    '_BACK_TO_LOGIN' => 'Back to Login',
    '_ERROR_PAGE_NOT_FOUND' => 'Page not found.',
    '_ACCESS_DENIED' => 'Access denied',
    '_ACCESS_DENIED_TEXT' => 'This area is only available for admin users.',

    '_LOGIN' => 'Login',
    '_LOGIN_NAME' => 'Username',
    '_LOGIN_PASS' => 'Password',
    '_LOGIN_EMPTY' => 'Please enter username and password.',
    '_LOGIN_INVALID' => 'Login failed. Username or password is invalid.',
    '_LOGIN_ERROR' => 'An error occurred.',
    '_LOGIN4_EYEBROW' => 'Your network. Your control.',
    '_LOGIN4_HEADLINE' => 'Everything connected',
    '_LOGIN4_DESCRIPTION' => 'Your central access point for managing your OpenVPN environment.',
    '_LOGIN4_KICKER' => 'Your access',
    '_LOGIN4_FORM_DESCRIPTION' => 'Sign in with your credentials to continue.',
    '_LOGIN4_FOOTER' => 'Network management',
    '_LOGIN4_PANEL_FOOTER' => 'OpenVPN management in one place',
    '_LOGOUT_LABEL' => 'Logout',
    '_LOGOUT_PROGRESS' => 'Logging out...',

    '_MENU_DASHBOARD' => 'Dashboard',
    '_MENU_ACCOUNT' => 'My Account',
    '_MENU_PROFILES' => 'Config Downloads',
    '_MENU_ADMIN' => 'Admin',
    '_MENU_USERS' => 'Users',
    '_MENU_LOGS' => 'Logs',
    '_MENU_CONFIG' => 'Configuration',
    '_MENU_SETTINGS' => 'VPN Settings',
    '_MENU_DOCUMENTATION' => 'Documentation',

    '_DASH_ACCOUNT_TITLE' => 'My Account',
    '_DASH_ACCOUNT_TEXT' => 'Change password and manage your profile.',
    '_DASH_OPEN' => 'Open',
    '_DASH_PROFILES_TITLE' => 'Config Downloads',
    '_DASH_PROFILES_TEXT' => 'Download an OpenVPN configuration for your operating system.',
    '_DASH_USERS_TITLE' => 'Users',
    '_DASH_USERS_TEXT' => 'Admin only: create users and set roles.',
    '_DASH_LOGS_TITLE' => 'Logs',
    '_DASH_LOGS_TEXT' => 'Admin only: inspect connections and traffic.',
    '_DASH_STAT_LOAD' => 'System Load',
    '_DASH_STAT_DISK' => 'Disk Usage',
    '_DASH_STAT_USERS' => 'Users total / online',
    '_DASH_STAT_CONNECTIONS' => 'Connections this month',
    '_DASH_STAT_RECEIVED' => 'Received',
    '_DASH_STAT_SENT' => 'Sent',
    '_DASH_STAT_TOTAL' => 'Total',

    '_USERS_TITLE' => 'User Management',
    '_USERS_SUBTITLE' => 'Create users, reset passwords, and manage roles as admin.',
    '_USERS_CREATE_TITLE' => 'Create New User [HELP_DOC/system/:NEWUSER]',
    '_USERS_USERNAME' => 'Username',
    '_USERS_START_PASSWORD' => 'Initial Password',
    '_USERS_IS_ADMIN' => 'Admin',
    '_USERS_CREATE_BUTTON' => 'Create User',
    '_USERS_COL_NAME' => 'Name',
    '_USERS_COL_GROUP' => 'Group',
    '_USERS_COL_ACTIVE' => 'Active',
    '_USERS_COL_ONLINE' => 'Online',
    '_USERS_COL_FROM' => 'from',
    '_USERS_COL_TO' => 'to',
    '_USERS_DETAIL_TITLE' => 'User Details',
    '_USERS_TAB_OVERVIEW' => 'Overview',
    '_USERS_TAB_LIMITS' => 'Time Limits',
    '_USERS_TAB_NETWORK' => 'Network Address',
    '_USERS_ONLINE_STATUS' => 'Online Status',
    '_USERS_ACTIVE_CHECK' => 'User enabled',
    '_USERS_PASSWORD_OPTIONAL' => 'Password (optional reset)',
    '_USERS_PASSWORD_PLACEHOLDER' => 'leave empty = unchanged',
    '_USERS_VALID_FROM' => 'Valid from',
    '_USERS_VALID_TO' => 'Valid to',
    '_USERS_FIXED_IP_ENABLE' => 'Assign fixed network address',
    '_USERS_FIXED_IP' => 'Fixed VPN address',
    '_USERS_FIXED_IP_PLACEHOLDER' => 'e.g. 10.8.0.50',
    '_USERS_NETWORK_HINT' => 'Note: this setting is stored in the database.',
    '_USERS_DELETE' => 'Delete User',
    '_CLOSE' => 'Close',
    '_SAVE' => 'Save',

    '_LOGS_TITLE' => 'Logs',
    '_LOGS_SUBTITLE' => 'Connection logs of your VPN users.',
    '_LOG_COL_ID' => 'ID',
    '_LOG_COL_USER' => 'User',
    '_LOG_COL_FROM_IP' => 'From IP',
    '_LOG_COL_FROM_PORT' => 'From Port',
    '_LOG_COL_INT_IP' => 'Internal IP',
    '_LOG_COL_INT_PORT' => 'Internal Port',
    '_LOG_COL_REC' => 'Received',
    '_LOG_COL_SENT' => 'Sent',
    '_LOG_COL_START' => 'Start Time',
    '_LOG_COL_END' => 'End Time',

    '_ACCOUNT_TITLE' => 'My Account',
    '_ACCOUNT_SUBTITLE' => 'Change your password here.',
    '_ACCOUNT_CURRENT_PASSWORD' => 'Current Password',
    '_ACCOUNT_NEW_PASSWORD' => 'New Password',
    '_ACCOUNT_NEW_PASSWORD_REPEAT' => 'Repeat New Password',
    '_ACCOUNT_SAVE_PASSWORD' => 'Save Password',

    '_PROFILES_TITLE' => 'Configuration Downloads',
    '_PROFILES_SUBTITLE' => 'Choose your operating system to download your OpenVPN configuration. [HELP_DOC/system/:DOWNLOAD]',
    '_PROFILE_USERS_TITLE' => 'User for support download',
    '_PROFILE_USERS_UID' => 'UID',
    '_PROFILE_USERS_NAME' => 'Username',
    '_PROFILE_USERS_ACTION' => 'Action',
    '_PROFILE_USERS_SELECT' => 'Select',
    '_PROFILE_USERS_SELF' => 'Use my own account',
    '_PROFILE_USERS_DOWNLOADING_SELF' => 'Downloading for your own account.',
    '_PROFILE_USERS_SELECTED' => 'Selected user',

    '_CONFIG_TITLE' => 'Configuration Area',
    '_CONFIG_SUBTITLE' => 'Edit client.ovpn online and compare against all previous versions.',
    '_CONFIG_SYSTEM' => 'System',
    '_CONFIG_SYSTEM_ARIA' => 'System selection',
    '_CONFIG_RELOAD' => 'Reload',
    '_CONFIG_SAVE' => 'Save client.ovpn',
    '_CONFIG_EDITOR' => 'Editor',
    '_CONFIG_REQUIRED_HINT' => 'Required parts when saving: client, <ca>...</ca>, <tls-auth>...</tls-auth>',
    '_CONFIG_COMPARE' => 'Compare with previous versions',
    '_CONFIG_DIFF' => 'Diff',
    '_CONFIG_NO_DIFF' => 'No comparison selected yet.',

    '_SETTINGS_TITLE' => 'VPN Settings',
    '_SETTINGS_SUBTITLE' => 'Load the server configuration and compare it with history.',
    '_SETTINGS_READ_ONLY' => 'The linked server configuration is read-only and can only be viewed here.',
    '_SETTINGS_SOURCE' => 'Source',
    '_SETTINGS_SAVE_PATH' => 'Save path',
    '_SETTINGS_RELOAD' => 'Reload',
    '_SETTINGS_SAVE' => 'Save server configuration',
    '_SETTINGS_EDITOR' => 'server.conf Editor',
    '_SETTINGS_HISTORY' => 'History',

    '_DOC_TITLE' => 'Documentation',
    '_DOC_SUBTITLE' => 'Function reference from doc/functions.md with search and collapsible file sections.',
    '_DOC_SEARCH_PLACEHOLDER' => 'Search by file, function, or return value...',
    '_DOC_NO_RESULTS' => 'No matching entries found.',
    '_DOC_LINE' => 'Line',
    '_DOC_RETURN' => 'Return',

    '_DOWNLOAD' => 'Download',
    '_STATUS_ONLINE' => 'Online',
    '_STATUS_OFFLINE' => 'Offline',
    '_LABEL_STATUS' => 'Status',
    '_LABEL_ACTIVE' => 'Active',
    '_USER_KEY_MISSING' => 'Active: RSA key missing; run the shell script.',
    '_USER_KEY_UNKNOWN' => 'Active: RSA key could not be checked. Check the directory and permissions.',
    '_YES' => 'Yes',
    '_NO' => 'No',

    '_MSG_GENERIC_ERROR' => 'Unknown error',
    '_MSG_INVALID_SERVER_RESPONSE' => 'Invalid server response',
    '_MSG_LOGOUT_FAILED' => 'Logout failed.',
    '_MSG_NEW_PASSWORD_MISMATCH' => 'New password and confirmation do not match.',
    '_MSG_CONFIG_LOADED' => 'Configuration for %s loaded.',
    '_MSG_CONFIG_SAVED' => 'client.ovpn saved and history updated.',
    '_MSG_SETTINGS_LOADED' => 'Server configuration loaded.',
    '_MSG_SETTINGS_SAVED' => 'Server configuration saved and history updated.',
    '_MSG_USER_CHANGE_NOTE' => 'Apply changes and save.',
    '_MSG_USER_SAVED' => 'User data saved.',
    '_MSG_USER_DELETED' => 'User deleted.',
    '_MSG_DELETE_CONFIRM' => 'Delete user %s?',
    '_MSG_NOT_AVAILABLE' => 'not available',
    '_MSG_PASSWORD_CHANGED' => 'Password changed.',
    '_MSG_NO_DIFF' => '(no differences)',
    '_MSG_NO_SYSTEMS' => 'No systems with client.ovpn found.',
    '_MSG_USER_DETAILS_FOR' => 'User details: %s',

    '_API_NOT_LOGGED_IN' => 'Not logged in.',
    '_API_METHOD_NOT_ALLOWED' => 'Method not allowed.',
    '_API_UNKNOWN_DATA_SOURCE' => 'Unknown data source.',
    '_API_USER_USERNAME_PASSWORD_REQUIRED' => 'Username and password are required.',
    '_API_USER_EXISTS' => 'User already exists.',
    '_API_USER_CREATED' => 'User created.',
    '_API_USERNAME_MISSING' => 'Username is missing.',
    '_API_USER_DELETE_SELF_FORBIDDEN' => 'You cannot delete your own user.',
    '_API_ROLE_UPDATED' => 'Role updated.',
    '_API_STATUS_UPDATED' => 'Status updated.',
    '_API_PASSWORD_UPDATED' => 'Password updated.',
    '_API_LIMITS_UPDATED' => 'Time limits updated.',
    '_API_NETWORK_UPDATED' => 'Network address updated.',
    '_API_USER_ACTION_UNKNOWN' => 'Unknown user action.',
    '_API_ACCOUNT_ACTION_UNKNOWN' => 'Unknown account action.',
    '_API_ACCOUNT_PASSWORD_FIELDS_REQUIRED' => 'Please fill in both password fields.',
    '_API_ACCOUNT_PASSWORD_TOO_SHORT' => 'The new password must have at least 8 characters.',
    '_API_SESSION_INVALID' => 'Session is invalid.',
    '_API_ACCOUNT_CURRENT_PASSWORD_INVALID' => 'Current password is incorrect.',
    '_API_ACCOUNT_PASSWORD_CHANGED' => 'Password changed successfully.',
    '_API_CONFIG_GET_ACTION_UNKNOWN' => 'Unknown config GET action.',
    '_API_CONFIG_POST_ACTION_UNKNOWN' => 'Unknown config POST action.',
    '_API_REQUIRED_PARTS_MISSING' => 'Required parts missing: %s',
    '_API_CONFIG_SAVED' => 'client.ovpn saved.',
    '_API_SETTINGS_GET_ACTION_UNKNOWN' => 'Unknown settings GET action.',
    '_API_SETTINGS_POST_ACTION_UNKNOWN' => 'Unknown settings POST action.',
    '_API_SETTINGS_SAVED' => 'Server configuration saved.',
    '_API_ADMIN_ONLY' => 'Admin only.',
    '_API_INVALID_ORIGIN' => 'Invalid request origin.',
    '_API_INVALID_CSRF' => 'Security token invalid.',
    '_API_USERNAME_INVALID' => 'Invalid username.',
    '_API_FIXED_IP_INVALID' => 'Invalid IPv4 address.',
    '_API_FIXED_IP_IN_USE' => 'This fixed IP address is already assigned to another user.',

    'HELP_DOC_OPEN' => 'Open detailed documentation',
    'HELP_DOC_MODAL_TITLE' => 'Documentation',
    'HELP_DOC_LOADING' => 'Loading documentation …',
    'HELP_DOC_NOT_AVAILABLE' => 'Documentation not yet available.',
    'HELP_DOC_CLOSE' => 'Close',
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

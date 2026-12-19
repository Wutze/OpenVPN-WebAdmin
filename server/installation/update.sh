#!/usr/bin/env bash
# this File is part of OpenVPN-WebAdmin - (c) 2026 OpenVPN-WebAdmin
#
# NOTICE OF LICENSE
#
# GNU AFFERO GENERAL PUBLIC LICENSE V3
# that is bundled with this package in the file LICENSE.md.
# It is also available through the world-wide-web at this URL:
# https://www.gnu.org/licenses/agpl-3.0.en.html
#

#
# @author    Wutze
# @copyright 2026 OpenVPN-WebAdmin
# @link			https://github.com/Wutze/OpenVPN-WebAdmin
# @see				Internal Documentation ~/doc/
# @version		2.0.0
# @todo			new issues report here please https://github.com/Wutze/OpenVPN-WebAdmin/issues



set -euo pipefail
## Start this Script with: DEBUG=1 ./server/installation/update.sh
if [[ "${DEBUG:-0}" == "1" ]]; then
  PS4='+ ${BASH_SOURCE[0]}:${LINENO}: '
  set -x
fi

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
SOURCE_DIR="$(cd "${SCRIPT_DIR}/../.." && pwd)"

source "${SCRIPT_DIR}/functions.sh"

DEPLOY_DIR="/srv/www/openvpn-webadmin"
UPDATE_SOURCE="yes"
SOURCE_BRANCH="main"
OPENVPN_SCRIPTS_DIR="/etc/openvpn/scripts"
UPDATE_MODE="latest"
RELEASE_VERSION=""
TARGET_VERSION=""
START_VERSION=""

load_installation_config() {
  local config_file="${1:-/etc/ovpn/ovpn.conf}"

  RENEW_SYSCONFIG="no"
  if [ ! -e "${config_file}" ] && [ ! -L "${config_file}" ]; then
    warn "Installation configuration not found: ${config_file}"
    info "Using default setup settings"
    RENEW_SYSCONFIG="yes"
    return 0
  fi

  [ -f "${config_file}" ] && [ -r "${config_file}" ] ||
    fatal "Installation configuration is not a readable file: ${config_file}"
  # shellcheck disable=SC1090
  source "${config_file}" || fatal "Cannot load installation configuration: ${config_file}"
}

show_installation_summary() {
  show_section "${MSG_SECTION_SUMMARY:-Current installation}"

  if [ -f "${DEPLOY_DIR}/config/config.php" ]; then
    local current_version
    current_version="$(php -r '$c = require $argv[1]; echo isset($c["version"]) ? $c["version"] : "unknown";' "${DEPLOY_DIR}/config/config.php" 2>/dev/null || echo "unknown")"
    echo " ${MSG_CURRENT_VERSION:-Current version}: ${current_version}"
  fi

  echo " ${MSG_DEPLOY_DIR:-WebAdmin target directory}: ${DEPLOY_DIR}"
  echo " ${MSG_OPENVPN_SCRIPTS_DIR:-OpenVPN scripts directory}: ${OPENVPN_SCRIPTS_DIR}"
  echo
}

input_preview() {
  local key="$1"
  case "${key}" in
    *) printf '%s' "${!key}" ;;
  esac
}

edit_single_input() {
  local key="$1"

  case "${key}" in
    SOURCE_DIR) ask_input SOURCE_DIR "${MSG_SOURCE_DIR:-Local source directory}" "${SOURCE_DIR}" ;;
    DEPLOY_DIR) ask_input DEPLOY_DIR "${MSG_DEPLOY_DIR:-WebAdmin target directory}" "${DEPLOY_DIR}" ;;
    OPENVPN_SCRIPTS_DIR) ask_input OPENVPN_SCRIPTS_DIR "${MSG_OPENVPN_SCRIPTS_DIR:-OpenVPN scripts directory}" "${OPENVPN_SCRIPTS_DIR}" ;;
    UPDATE_SOURCE) ask_yes_no UPDATE_SOURCE "${MSG_UPDATE_SOURCE:-Update source repository before deploy}" "${UPDATE_SOURCE}" ;;
    SOURCE_BRANCH) ask_input SOURCE_BRANCH "${MSG_REPO_BRANCH:-Repository branch}" "${SOURCE_BRANCH}" ;;
    START_VERSION) ask_input START_VERSION "${MSG_START_VERSION:-Installed version before the update}" "${START_VERSION}" ;;
  esac
}

review_inputs_menu() {
  local choice=""

  while true; do
    choice="$("${WHIPTAIL_BIN}" \
      --title "OpenVPN-WebAdmin Setup" \
      --menu "${MSG_EDIT_MENU_PROMPT:-Select a field to edit or continue}" \
      24 96 16 \
      "continue" "${MSG_EDIT_CONTINUE:-Continue with these values}" \
      "SOURCE_DIR" "$(input_preview SOURCE_DIR)" \
      "DEPLOY_DIR" "$(input_preview DEPLOY_DIR)" \
      "OPENVPN_SCRIPTS_DIR" "$(input_preview OPENVPN_SCRIPTS_DIR)" \
      "UPDATE_SOURCE" "$(input_preview UPDATE_SOURCE)" \
      "SOURCE_BRANCH" "$(input_preview SOURCE_BRANCH)" \
      "START_VERSION" "$(input_preview START_VERSION)" \
      3>&1 1>&2 2>&3)" || fatal "${MSG_ABORTED_BY_USER:-Aborted by user.}"

    if [ "${choice}" = "continue" ]; then
      break
    else
      edit_single_input "${choice}"
      validate_update_inputs
    fi
  done
}

collect_update_inputs() {
  show_section "${MSG_SECTION_INPUT:-Update parameters}"

  ask_input SOURCE_DIR "${MSG_SOURCE_DIR:-Local source directory}" "${SOURCE_DIR}"
  ask_input DEPLOY_DIR "${MSG_DEPLOY_DIR:-WebAdmin target directory}" "${DEPLOY_DIR}"
  ask_input OPENVPN_SCRIPTS_DIR "${MSG_OPENVPN_SCRIPTS_DIR:-OpenVPN scripts directory}" "${OPENVPN_SCRIPTS_DIR}"
  ask_yes_no UPDATE_SOURCE "${MSG_UPDATE_SOURCE:-Update source repository before deploy}" "yes"

  if [ "${UPDATE_SOURCE}" = "yes" ]; then
    ask_input SOURCE_BRANCH "${MSG_REPO_BRANCH:-Repository branch}" "${SOURCE_BRANCH}"
  fi
}

validate_update_inputs() {
  show_section "${MSG_SECTION_VALIDATE:-Validation}"

  [ -d "${SOURCE_DIR}" ] || fatal "${MSG_MISSING_DIR:-Missing required directory}: ${SOURCE_DIR}"
  [ -d "${DEPLOY_DIR}" ] || fatal "${MSG_MISSING_DIR:-Missing required directory}: ${DEPLOY_DIR}"
  ensure_absolute_path "${OPENVPN_SCRIPTS_DIR}" || fatal "${MSG_PATH_ABSOLUTE_REQUIRED:-Path must be absolute}: ${OPENVPN_SCRIPTS_DIR}"
  [ -d "${OPENVPN_SCRIPTS_DIR}" ] || fatal "${MSG_MISSING_DIR:-Missing required directory}: ${OPENVPN_SCRIPTS_DIR}"

  if ! git -C "${SOURCE_DIR}" rev-parse --git-dir >/dev/null 2>&1; then
    fatal "${MSG_SOURCE_NOT_GIT:-Source directory is not a git repository}: ${SOURCE_DIR}"
  fi
  [ ! -L "${DEPLOY_DIR}/storage" ] && [ ! -L "${DEPLOY_DIR}/storage/update" ] && [ ! -L "${DEPLOY_DIR}/storage/updates" ] ||
    fatal "Storage and update directories must not be symlinks."
  local old_status="${DEPLOY_DIR}/storage/update/setup-status.json"
  local status="${DEPLOY_DIR}/storage/updates/setup-status.json"
  if [ -e "${old_status}" ] || [ -L "${old_status}" ]; then
    [ ! -e "${status}" ] && [ ! -L "${status}" ] ||
      fatal "Both migration status files exist; resolve the conflict before updating."
    [ -f "${old_status}" ] && [ ! -L "${old_status}" ] ||
      fatal "The old migration status is not a regular file."
  elif [ -e "${status}" ] || [ -L "${status}" ]; then
    [ -f "${status}" ] && [ ! -L "${status}" ] ||
      fatal "Migration status is not a regular file."
  else
    ask_input START_VERSION "${MSG_START_VERSION:-Installed version before the update (X.Y.Z)}" ""
    [[ "${START_VERSION}" =~ ^[0-9]+\.[0-9]+\.[0-9]+$ ]] ||
      fatal "${MSG_INVALID_START_VERSION:-Invalid installed start version.}"
    local confirm_start_version
    ask_yes_no confirm_start_version "${MSG_CONFIRM_START_VERSION:-Confirm installed start version:} ${START_VERSION}" "no"
    [ "${confirm_start_version}" = "yes" ] || fatal "${MSG_ABORTED_BY_USER:-Aborted by user.}"
  fi

  ok "${MSG_INPUT_VALID:-All input values are valid.}"
}

confirm_update() {
  show_section "${MSG_SECTION_SUMMARY:-Summary}"
  echo " ${MSG_SOURCE_DIR:-Local source directory}: ${SOURCE_DIR}"
  echo " ${MSG_DEPLOY_DIR:-WebAdmin target directory}: ${DEPLOY_DIR}"
  echo " ${MSG_OPENVPN_SCRIPTS_DIR:-OpenVPN scripts directory}: ${OPENVPN_SCRIPTS_DIR}"
  echo " ${MSG_UPDATE_SOURCE:-Update source repository before deploy}: ${UPDATE_SOURCE}"
  if [ "${UPDATE_SOURCE}" = "yes" ]; then
    echo " ${MSG_REPO_BRANCH:-Repository branch}: ${SOURCE_BRANCH}"
  fi
  [ -z "${START_VERSION}" ] || echo " ${MSG_START_VERSION:-Installed version before the update}: ${START_VERSION}"
  
  echo
  echo " ${MSG_UPDATE_FILES:-Application files and migration status will be updated. Config and other runtime data stay unchanged.}"
  echo " ${MSG_UPDATE_OPENVPN_SCRIPTS:-OpenVPN scripts will be updated; config.sh stays unchanged.}"

  review_inputs_menu
}

update_source_repo() {
  [ "${UPDATE_SOURCE}" = "yes" ] || return 0

  show_section "${MSG_SECTION_REPO:-Source repository}"
  info "${MSG_REPO_UPDATE:-Updating existing source repository}"

  local worktree_status
  worktree_status="$(git -C "${SOURCE_DIR}" status --porcelain --untracked-files=normal)" ||
    fatal "Cannot inspect the source worktree."
  [ -z "${worktree_status}" ] || fatal "Source worktree has local changes; refusing to deploy an uncertain release."

  # Store checksums BEFORE git pull
  local update_sh_before functions_sh_before
  update_sh_before="$(md5sum "${SCRIPT_DIR}/update.sh" 2>/dev/null | awk '{print $1}' || echo 'none')"
  functions_sh_before="$(md5sum "${SCRIPT_DIR}/functions.sh" 2>/dev/null | awk '{print $1}' || echo 'none')"

  git -C "${SOURCE_DIR}" fetch --all --prune >>"${LOG_FILE}" 2>&1
  git -C "${SOURCE_DIR}" checkout "${SOURCE_BRANCH}" >>"${LOG_FILE}" 2>&1
  git -C "${SOURCE_DIR}" pull --ff-only origin "${SOURCE_BRANCH}" >>"${LOG_FILE}" 2>&1

  # Check if critical scripts changed AFTER git pull
  local update_sh_after functions_sh_after
  update_sh_after="$(md5sum "${SOURCE_DIR}/server/installation/update.sh" 2>/dev/null | awk '{print $1}' || echo 'none')"
  functions_sh_after="$(md5sum "${SOURCE_DIR}/server/installation/functions.sh" 2>/dev/null | awk '{print $1}' || echo 'none')"

  if [ "${update_sh_before}" != "${update_sh_after}" ] || [ "${functions_sh_before}" != "${functions_sh_after}" ]; then
    info "Critical scripts have been updated (update.sh or functions.sh)"
    info "Restarting update process with new scripts..."
    exec bash "${SOURCE_DIR}/server/installation/update.sh"
  fi

  ok "${MSG_REPO_READY:-Source repository is ready.}"
}

prepare_update_storage() {
  local directory web_owner
  for directory in "${DEPLOY_DIR}/storage" "${DEPLOY_DIR}/storage/updates"; do
    [ ! -L "${directory}" ] || fatal "Storage directories must not be symlinks."
    if [ -e "${directory}" ]; then
      [ -d "${directory}" ] || fatal "Storage path is not a directory: ${directory}"
      continue
    fi
    mkdir -m 2770 -- "${directory}" || fatal "Cannot create storage directory: ${directory}"
    chown www-data:www-data "${directory}" || fatal "Cannot set storage directory owner: ${directory}"
    chmod 2770 "${directory}" || fatal "Cannot set storage directory permissions: ${directory}"
    web_owner="$(stat -c '%U' "${DEPLOY_DIR}")"
    setfacl -m "u:${web_owner}:rwx" \
      -m "d:u::rwx,d:u:${web_owner}:rwx,d:g::rwx,d:m::rwx,d:o::---" "${directory}" ||
      fatal "Cannot set storage directory ACL: ${directory}"
  done
}

migrate_status_location() {
  local old="${SOURCE_DIR}/storage/update/setup-status.json"
  local directory="${DEPLOY_DIR}/storage/updates"
  local status="${directory}/setup-status.json"
  local old_lock new_lock

  [ -e "${old}" ] || return 0
  [ -f "${old}" ] && [ ! -L "${old}" ] && [ ! -L "${directory}" ] ||
    fatal "Invalid old migration status or new status directory."
  prepare_update_storage
  [ ! -L "${old}.lock" ] && [ ! -L "${status}.lock" ] ||
    fatal "Migration locks must not be symlinks."
  exec {old_lock}>>"${old}.lock"
  flock -n "${old_lock}" || fatal "Another migration is running."
  exec {new_lock}>>"${status}.lock"
  flock -n "${new_lock}" || fatal "Another migration is running."
  [ ! -e "${status}" ] && [ ! -L "${status}" ] ||
    fatal "Both migration status files exist; resolve the conflict before updating."
  mv -n -- "${old}" "${status}" || fatal "Cannot move the migration status."
  [ ! -e "${old}" ] && [ ! -L "${old}" ] && [ -f "${status}" ] && [ ! -L "${status}" ] ||
    fatal "Migration status could not be moved without overwriting."
  chmod 0644 "${status}" || fatal "Cannot set migration status permissions."
  flock -u "${new_lock}"
  exec {new_lock}>&-
  flock -u "${old_lock}"
  exec {old_lock}>&-
}

update_tools_assets() {
  local sitetools tools_dir

  sitetools="$(php -r '$c = require $argv[1]; echo is_array($c) ? (string) ($c["sitetools"] ?? "") : "";' "${DEPLOY_DIR}/config/config.php" 2>>"${LOG_FILE}")" ||
    fatal "${MSG_ASSETS_CONFIG_READ_FAILED:-Cannot read sitetools from config.php.}"
  tools_dir="${sitetools#/}"
  tools_dir="${tools_dir%/}"
  if [[ ! "${tools_dir}" =~ ^[A-Za-z0-9._-]+(/[A-Za-z0-9._-]+)*$ ]] || [[ "/${tools_dir}/" == *"/../"* ]]; then
    warn "${MSG_ASSETS_UPDATE_INVALID:-sitetools is not a valid local path; assets not updated}: ${sitetools}"
    return 0
  fi

  deploy_tools_assets "${SOURCE_DIR}" "${DEPLOY_DIR}" "${tools_dir}" "update"
}

deploy_site_update() {
  show_section "${MSG_SECTION_DEPLOY:-Deploy files}"

  local deploy_uid deploy_gid
  local script
  local -a openvpn_scripts=(connect.sh disconnect.sh functions.sh login.sh login.v2.sh)
  for script in "${openvpn_scripts[@]}"; do
    [ -f "${SOURCE_DIR}/server/scripte/${script}" ] || fatal "${MSG_MISSING_FILE:-Missing required file}: ${SOURCE_DIR}/server/scripte/${script}"
  done
  [ -d "${OPENVPN_SCRIPTS_DIR}" ] || fatal "${MSG_MISSING_DIR:-Missing required directory}: ${OPENVPN_SCRIPTS_DIR}"
  deploy_uid="$(stat -c '%u' "${DEPLOY_DIR}")"
  deploy_gid="$(stat -c '%g' "${DEPLOY_DIR}")"

  TARGET_VERSION="$(git_release_version "${SOURCE_DIR}")" || fatal "Cannot determine target version from an accessible Git release tag."
  [ -f "${SOURCE_DIR}/server/installation/helpers/MigrationRunner.php" ] ||
    fatal "Selected source does not contain the migration runner."
  [ -d "${SOURCE_DIR}/server/installation/migrations" ] ||
    fatal "Selected source does not contain the migrations directory."
  if [ -n "${START_VERSION}" ]; then
    [ ! -e "${DEPLOY_DIR}/storage/update/setup-status.json" ] && [ ! -L "${DEPLOY_DIR}/storage/update/setup-status.json" ] ||
      fatal "An old migration status appeared; restart the update."
    prepare_update_storage
    initialize_migration_status \
      "${SOURCE_DIR}/server/installation/migrate.php" \
      "${START_VERSION}" \
      "${DEPLOY_DIR}/storage/updates/setup-status.json"
  else
    migrate_status_location
  fi
  php "${SOURCE_DIR}/server/installation/migrate.php" --check "${TARGET_VERSION}" "${DEPLOY_DIR}/storage/updates/setup-status.json" ||
    fatal "Migration status is incompatible with the selected target."

  rsync -rt \
    --delete \
    --exclude='**/Lang/*/self/***' \
    --exclude='lang.self.php' \
    --exclude='public/css/self.css' \
    --exclude='public/tools*' \
    --exclude='vendor' \
    --include='src/' \
    --include='doc/' \
    --include='**/Lang/' \
    --include='**/Lang/de_DE/***' \
    --include='**/Lang/fr_FR/***' \
    --include='**/Lang/en_GB/***' \
    --exclude='**/Lang/***' \
    --include='src/***' \
    --include='public/***' \
    --filter='P /config/***' \
    --filter='P /storage/***' \
    --filter='P /.env' \
    --filter='H *' \
    "${SOURCE_DIR}/" "${DEPLOY_DIR}/" >>"${LOG_FILE}" 2>&1

  if [ -d "${SOURCE_DIR}/html/login4" ]; then
    mkdir -p "${DEPLOY_DIR}/html/login4" || fatal "Cannot create login4 theme directory."
    rsync -rt --ignore-existing \
      "${SOURCE_DIR}/html/login4/" "${DEPLOY_DIR}/html/login4/" >>"${LOG_FILE}" 2>&1 ||
      fatal "Cannot install login4 theme; see ${LOG_FILE}."
  fi

  php "${SOURCE_DIR}/server/installation/migrate.php" --run "${TARGET_VERSION}" \
    "${DEPLOY_DIR}/storage/updates/setup-status.json" "${SOURCE_DIR}/server/installation/migrations" >>"${LOG_FILE}" 2>&1 ||
    fatal "Database migration failed; see ${LOG_FILE}. Do not repeat non-idempotent SQL without checking the database."

  find "${DEPLOY_DIR}" -type f -name '*.php' ! -path "${DEPLOY_DIR}/config/config.php" -exec chown "${deploy_uid}:${deploy_gid}" {} + >>"${LOG_FILE}" 2>&1

  rsync -rtpogc --chown=root:root --chmod=F750 \
    --exclude='/config.sh' \
    --include='/*.sh' \
    --exclude='*' \
    "${SOURCE_DIR}/server/scripte/" "${OPENVPN_SCRIPTS_DIR}/" >>"${LOG_FILE}" 2>&1

  update_tools_assets

  ok "${MSG_UPDATE_DONE:-Application and help documentation update completed.}"
  ok "${MSG_UPDATE_OPENVPN_DONE:-OpenVPN scripts updated; config.sh preserved.}"
}

write_sysconfig() {
  if [[ "${RENEW_SYSCONFIG}" == "yes" ]]; then
    local config_file="${1:-/etc/ovpn/ovpn.conf}"
    write_installation_config "${config_file}" "create"
  fi
}

main() {
  require_root
  init_log
  load_installation_config
  show_header

  ensure_cmd whiptail
  ensure_cmd git
  ensure_cmd rsync
  ensure_cmd find
  ensure_cmd php
  choose_language

  show_installation_summary
  collect_update_inputs
  validate_update_inputs
  confirm_update
  update_source_repo
  deploy_site_update

  write_sysconfig

  show_section "${MSG_SECTION_DONE:-Finished}"
  ok "${MSG_UPDATE_FINISHED:-Update finished successfully.}"
  info "${MSG_LOG_HINT:-Log file}: ${LOG_FILE}"
}

if [[ "${BASH_SOURCE[0]}" == "$0" ]]; then
  LOG_FILE="${LOG_FILE:-/var/log/openvpn-webadmin-update.log}"
  main "$@"
fi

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
# @version		2.0.4
# @todo			new issues report here please https://github.com/Wutze/OpenVPN-WebAdmin/issues

# Sets owner, group and mode of the OpenVPN / WebAdmin paths to the target
# values that openvpn-check-setup.sh verifies. Only deviating paths are
# changed; missing paths are skipped. Certificates and keys are never
# modified, only their permissions.
#
# Usage: openvpn-fix-permissions.sh [--dry-run] [--yes] [--deploy-dir DIR] [--lang CODE]
#   --dry-run  show what would change, change nothing (no root needed)
#   --yes      apply without asking (required without a terminal)
# Exit code: 0 = done / nothing to do, 1 = at least one change failed, 2 = invalid usage.

# shellcheck disable=SC2059
# shellcheck disable=SC1091

set -uo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
source "${SCRIPT_DIR}/functions.sh"
LOG_FILE=/dev/null

OPENVPN_DIR="${OPENVPN_DIR:-/etc/openvpn}"
SCRIPTS_DIR="${OPENVPN_SCRIPTS_DIR:-/etc/openvpn/scripts}"
CLIENT_DIR="${OPENVPN_CLIENT_CERT_DIR:-/etc/openvpn/client-certificates}"
DEPLOY_DIR="${WEBADMIN_DEPLOY_DIR:-/srv/www/openvpn-webadmin}"

DRY_RUN=0
ASSUME_YES=0
SHOW_HELP=0
OPTION_ERROR=""
while [ $# -gt 0 ]; do
  case "$1" in
    --deploy-dir|--lang)
      if [ $# -lt 2 ]; then OPTION_ERROR="value:$1"; break; fi
      case "$1" in
        --deploy-dir) DEPLOY_DIR="$2" ;;
        --lang) LANG_FORCE="$2"; LANGUAGE_PROMPT=0 ;;
      esac
      shift 2 ;;
    --dry-run) DRY_RUN=1; shift ;;
    --yes|-y) ASSUME_YES=1; shift ;;
    -h|--help) SHOW_HELP=1; shift ;;
    *) OPTION_ERROR="unknown:$1"; break ;;
  esac
done
{ [ -t 0 ] && [ -t 1 ]; } || LANGUAGE_PROMPT=0
choose_language

if [ -n "$OPTION_ERROR" ]; then
  case "$OPTION_ERROR" in
    value:*) printf "$MSG_CHK_OPTION_VALUE_MISSING\n" "${OPTION_ERROR#value:}" >&2 ;;
    *) printf "$MSG_CHK_UNKNOWN_OPTION\n" "${OPTION_ERROR#unknown:}" >&2 ;;
  esac
  exit 2
fi
if [ "$SHOW_HELP" -eq 1 ]; then printf "${MSG_FIX_USAGE}\n" "${0##*/}"; exit 0; fi
if [ "$DRY_RUN" -eq 0 ] && [ "$(id -u)" -ne 0 ]; then printf '%s\n' "$MSG_FIX_NEED_ROOT" >&2; exit 2; fi

EASYRSA_DIR="${OPENVPN_DIR}/easy-rsa"
PKI_DIR="${EASYRSA_DIR}/pki"

if [ -t 1 ]; then
  C_OK=$'\033[1;32m'; C_WARN=$'\033[1;33m'; C_ERR=$'\033[1;31m'; C_HEAD=$'\033[1;34m'; C_OFF=$'\033[0m'
else
  C_OK=""; C_WARN=""; C_ERR=""; C_HEAD=""; C_OFF=""
fi

COUNT_OK=0
COUNT_SKIP=0
COUNT_CHANGE=0
COUNT_FAIL=0
# planned changes, applied after confirmation
PLAN_PATH=()
PLAN_OWNER=()
PLAN_MODE=()

section() { printf '\n%s== %s ==%s\n' "$C_HEAD" "$*" "$C_OFF"; }
fmt() { local format="$1"; shift; printf "$format" "$@"; }

# fix_perm PATH KIND OWNER GROUP MODE ; OWNER/GROUP "-" = leave unchanged
fix_perm() {
  local path="$1" kind="$2" owner="$3" group="$4" mode="$5"
  local a_owner a_group a_mode want_owner="" want_group="" want_mode="" from to
  if [ ! -e "$path" ]; then
    COUNT_SKIP=$((COUNT_SKIP + 1)); printf ' [%s??%s]   %s\n' "$C_WARN" "$C_OFF" "$(fmt "$MSG_FIX_SKIP_MISSING" "$path")"; return
  fi
  if { [ "$kind" = d ] && [ ! -d "$path" ]; } || { [ "$kind" = f ] && [ ! -f "$path" ]; }; then
    COUNT_SKIP=$((COUNT_SKIP + 1)); printf ' [%s??%s]   %s\n' "$C_WARN" "$C_OFF" "$(fmt "$MSG_FIX_SKIP_TYPE" "$path")"; return
  fi
  read -r a_owner a_group a_mode < <(stat -L -c '%U %G %a' -- "$path")
  if [ "$owner" != "-" ] && [ "$a_owner" != "$owner" ]; then want_owner="$owner"; fi
  if [ "$group" != "-" ] && [ "$a_group" != "$group" ]; then
    if getent group "$group" >/dev/null 2>&1; then want_group="$group"
    else printf ' [%s??%s]   %s\n' "$C_WARN" "$C_OFF" "$(fmt "$MSG_FIX_GROUP_MISSING" "$group" "$path")"; fi
  fi
  if [ "$(( 8#$a_mode ))" -ne "$(( 8#$mode ))" ]; then want_mode="$mode"; fi
  if [ -z "$want_owner$want_group$want_mode" ]; then COUNT_OK=$((COUNT_OK + 1)); return; fi

  from="$(printf '%04o %s:%s' "$((8#$a_mode))" "$a_owner" "$a_group")"
  to="$(printf '%04o %s:%s' "$((8#${want_mode:-$a_mode}))" "${want_owner:-$a_owner}" "${want_group:-$a_group}")"
  printf ' [%sFIX%s]  %s\n         %s -> %s\n' "$C_ERR" "$C_OFF" "$path" "$from" "$to"
  PLAN_PATH+=("$path")
  # "owner:" would reset the group to the owner's login group, so add the colon only with a group
  PLAN_OWNER+=("${want_owner}${want_group:+:${want_group}}")
  PLAN_MODE+=("$want_mode")
  COUNT_CHANGE=$((COUNT_CHANGE + 1))
}

# fix_files DIR GLOB OWNER GROUP MODE [EXCLUDE_NAME]
fix_files() {
  local dir="$1" glob="$2" owner="$3" group="$4" mode="$5" exclude="${6:-}" file
  [ -d "$dir" ] || return 0
  while IFS= read -r -d '' file; do
    [ -z "$exclude" ] || [ "${file##*/}" != "$exclude" ] || continue
    fix_perm "$file" f "$owner" "$group" "$mode"
  done < <(find "$dir" -maxdepth 1 -type f -name "$glob" -print0 | sort -z)
}

plan_all() {
  local storage

  section "$(fmt "$MSG_CHK_SEC_OPENVPN" "$OPENVPN_DIR")"
  fix_perm "$OPENVPN_DIR" d root - 755
  fix_perm "${OPENVPN_DIR}/ca.crt" f root - 644
  fix_perm "${OPENVPN_DIR}/server.crt" f root - 644
  fix_perm "${OPENVPN_DIR}/server.key" f root - 600
  fix_perm "${OPENVPN_DIR}/dh.pem" f root - 644
  fix_perm "${OPENVPN_DIR}/ta.key" f root - 600
  fix_perm "${OPENVPN_DIR}/server.conf" f root www-data 640
  fix_perm "${OPENVPN_DIR}/ccd" d root - 755

  section "$(fmt "$MSG_CHK_SEC_PKI" "$EASYRSA_DIR")"
  fix_perm "$EASYRSA_DIR" d root - 700
  fix_perm "${EASYRSA_DIR}/vars" f root - 600
  fix_perm "$PKI_DIR" d root - 700
  fix_perm "${PKI_DIR}/private" d root - 700
  fix_files "${PKI_DIR}/private" '*.key' root - 600

  section "$(fmt "$MSG_CHK_SEC_CLIENT" "$CLIENT_DIR")"
  fix_perm "$CLIENT_DIR" d root www-data 750
  fix_files "$CLIENT_DIR" '*' root www-data 640

  section "$(fmt "$MSG_CHK_SEC_SCRIPTS" "$SCRIPTS_DIR")"
  fix_perm "$SCRIPTS_DIR" d root root 750
  fix_files "$SCRIPTS_DIR" '*.sh' root root 750 config.sh
  [ ! -e "${SCRIPTS_DIR}/config.sh" ] || fix_perm "${SCRIPTS_DIR}/config.sh" f root root 640

  section "$(fmt "$MSG_CHK_SEC_WEBADMIN" "$DEPLOY_DIR")"
  if [ ! -d "$DEPLOY_DIR" ]; then
    printf ' [%s??%s]   %s\n' "$C_WARN" "$C_OFF" "$MSG_CHK_WEB_NOT_FOUND"
    return
  fi
  for storage in storage storage/conf storage/conf/history storage/conf/history/server storage/logs storage/cache \
    storage/updates storage/conf/linux storage/conf/osx storage/conf/windows; do
    fix_perm "${DEPLOY_DIR}/${storage}" d www-data www-data 2770
  done
  fix_perm "${DEPLOY_DIR}/storage/conf/server" d root www-data 750
}

apply_plan() {
  local i path owner mode failed
  for i in "${!PLAN_PATH[@]}"; do
    path="${PLAN_PATH[$i]}"; owner="${PLAN_OWNER[$i]}"; mode="${PLAN_MODE[$i]}"; failed=0
    # chown first: it can clear setgid/setuid bits, so the mode is set afterwards
    if [ -n "$owner" ]; then chown "${owner}" -- "$path" 2>/dev/null || failed=1; fi
    if [ -n "$mode" ]; then chmod "$mode" -- "$path" 2>/dev/null || failed=1; fi
    if [ "$failed" -eq 1 ]; then
      COUNT_FAIL=$((COUNT_FAIL + 1)); printf ' [%s!!%s]   %s\n' "$C_ERR" "$C_OFF" "$(fmt "$MSG_FIX_FAILED" "$path")"
    fi
  done
}

main() {
  local answer
  [ "$DRY_RUN" -eq 0 ] || printf '%s\n' "$MSG_FIX_DRYRUN_NOTE"
  plan_all

  section "$MSG_CHK_SEC_RESULT"
  if [ "$COUNT_CHANGE" -eq 0 ]; then
    printf ' %s%s%s\n' "$C_OK" "$MSG_FIX_NOTHING" "$C_OFF"
    printf ' %s\n' "$(fmt "$MSG_FIX_SUMMARY_SKIP" "$COUNT_OK" "$COUNT_SKIP")"
    return 0
  fi
  if [ "$DRY_RUN" -eq 1 ]; then
    printf ' %s\n' "$(fmt "$MSG_FIX_SUMMARY_DRY" "$COUNT_CHANGE" "$COUNT_OK" "$COUNT_SKIP")"
    return 0
  fi
  if [ "$ASSUME_YES" -eq 0 ]; then
    if [ ! -t 0 ]; then printf '%s\n' "$MSG_FIX_NEED_YES" >&2; return 2; fi
    printf '\n%s ' "$(fmt "$MSG_FIX_CONFIRM" "$COUNT_CHANGE")"
    read -r answer
    case "$answer" in [jJyYoO]*) ;; *) printf '%s\n' "$MSG_FIX_ABORTED"; return 0 ;; esac
  fi
  apply_plan
  printf '\n %s\n' "$(fmt "$MSG_FIX_SUMMARY" "$((COUNT_CHANGE - COUNT_FAIL))" "$COUNT_OK" "$COUNT_SKIP" "$COUNT_FAIL")"
  [ "$COUNT_FAIL" -eq 0 ]
}

main
exit $?

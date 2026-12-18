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

# Read-only check: shows owner, group and mode of all relevant OpenVPN /
# WebAdmin paths compared to what the setup scripts create, and lists how long
# each certificate (CA, server, clients) is still valid. Nothing is changed.
#
# Usage: openvpn-check-setup.sh [--deploy-dir DIR] [--warn-days N] [--lang CODE]
# The language is detected from the locale; on a terminal a menu offers the
# installed languages (see lang/), --lang CODE or a missing terminal skips it.
# Run as root to read private keys and to run the web-user access tests.
# Exit code: 0 = no errors (warnings possible), 1 = at least one error.

# shellcheck disable=SC2059
# shellcheck disable=SC1091

set -uo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
source "${SCRIPT_DIR}/functions.sh"
# choose_language logs through log_line; this read-only script writes no log.
LOG_FILE=/dev/null

OPENVPN_DIR="${OPENVPN_DIR:-/etc/openvpn}"
SCRIPTS_DIR="${OPENVPN_SCRIPTS_DIR:-/etc/openvpn/scripts}"
CLIENT_DIR="${OPENVPN_CLIENT_CERT_DIR:-/etc/openvpn/client-certificates}"
DEPLOY_DIR="${WEBADMIN_DEPLOY_DIR:-/srv/www/openvpn-webadmin}"
WARN_DAYS="${CERT_WARN_DAYS:-30}"

# Options are parsed first so the language can be chosen before any message is
# printed; errors are reported afterwards in the selected language.
SHOW_HELP=0
OPTION_ERROR=""
while [ $# -gt 0 ]; do
  case "$1" in
    --deploy-dir|--warn-days|--lang)
      if [ $# -lt 2 ]; then OPTION_ERROR="value:$1"; break; fi
      case "$1" in
        --deploy-dir) DEPLOY_DIR="$2" ;;
        --warn-days) WARN_DAYS="$2" ;;
        --lang) LANG_FORCE="$2"; LANGUAGE_PROMPT=0 ;;
      esac
      shift 2 ;;
    -h|--help) SHOW_HELP=1; shift ;;
    *) OPTION_ERROR="unknown:$1"; break ;;
  esac
done
# Without a terminal (cron, pipes) the detected language is used without a menu.
{ [ -t 0 ] && [ -t 1 ]; } || LANGUAGE_PROMPT=0
choose_language

if [ -n "$OPTION_ERROR" ]; then
  case "$OPTION_ERROR" in
    value:*) printf "$MSG_CHK_OPTION_VALUE_MISSING\n" "${OPTION_ERROR#value:}" >&2 ;;
    *) printf "$MSG_CHK_UNKNOWN_OPTION\n" "${OPTION_ERROR#unknown:}" >&2 ;;
  esac
  exit 2
fi
if [ "$SHOW_HELP" -eq 1 ]; then printf "${MSG_CHK_USAGE}\n" "${0##*/}"; exit 0; fi
[[ "$WARN_DAYS" =~ ^[0-9]+$ ]] || { printf '%s\n' "$MSG_CHK_WARN_DAYS_NUMBER" >&2; exit 2; }

EASYRSA_DIR="${OPENVPN_DIR}/easy-rsa"
PKI_DIR="${EASYRSA_DIR}/pki"

if [ -t 1 ]; then
  C_OK=$'\033[1;32m'; C_WARN=$'\033[1;33m'; C_ERR=$'\033[1;31m'; C_HEAD=$'\033[1;34m'; C_OFF=$'\033[0m'
else
  C_OK=""; C_WARN=""; C_ERR=""; C_HEAD=""; C_OFF=""
fi

COUNT_OK=0
COUNT_WARN=0
COUNT_ERR=0

section() { printf '\n%s== %s ==%s\n' "$C_HEAD" "$*" "$C_OFF"; }

# fmt FORMAT [ARGS...]: printf with a translated format string
fmt() { local format="$1"; shift; printf "$format" "$@"; }

# pad TEXT WIDTH: pads by characters (printf pads by bytes and misaligns umlauts)
pad() {
  local text="$1" width="$2"
  printf '%s%*s' "$text" "$(( width > ${#text} ? width - ${#text} : 0 ))" ""
}

# report LEVEL TEXT  (LEVEL: ok|warn|err|info)
report() {
  local level="$1"; shift
  case "$level" in
    ok) COUNT_OK=$((COUNT_OK + 1)); printf ' [%sOK%s]   %s\n' "$C_OK" "$C_OFF" "$*" ;;
    warn) COUNT_WARN=$((COUNT_WARN + 1)); printf ' [%s??%s]   %s\n' "$C_WARN" "$C_OFF" "$*" ;;
    err) COUNT_ERR=$((COUNT_ERR + 1)); printf ' [%s!!%s]   %s\n' "$C_ERR" "$C_OFF" "$*" ;;
    *) printf ' [..]   %s\n' "$*" ;;
  esac
}

# perm_problem PATH KIND OWNER GROUP MODE
# Prints "level|actual|problem text"; OWNER/GROUP "-" means any.
# Too many mode bits or a wrong owner is an error, missing bits only a warning.
perm_problem() {
  local path="$1" kind="$2" owner="$3" group="$4" mode="$5"
  local a_owner a_group a_mode extra missing level="ok" text=""
  if [ ! -e "$path" ]; then printf 'err|-|%s\n' "$MSG_CHK_PERM_MISSING"; return; fi
  read -r a_owner a_group a_mode < <(stat -L -c '%U %G %a' -- "$path")
  if [ "$kind" = d ] && [ ! -d "$path" ]; then level=err; text+="${MSG_CHK_PERM_NOT_DIR}; "; fi
  if [ "$kind" = f ] && [ ! -f "$path" ]; then level=err; text+="${MSG_CHK_PERM_NOT_FILE}; "; fi
  if [ "$owner" != "-" ] && [ "$a_owner" != "$owner" ]; then level=err; text+="$(fmt "$MSG_CHK_PERM_OWNER" "$owner"); "; fi
  if [ "$group" != "-" ] && [ "$a_group" != "$group" ]; then level=err; text+="$(fmt "$MSG_CHK_PERM_GROUP" "$group"); "; fi
  extra=$(( 8#$a_mode & ~8#$mode & 8#7777 ))
  missing=$(( 8#$mode & ~8#$a_mode & 8#7777 ))
  if [ "$extra" -ne 0 ]; then level=err; text+="$(fmt "$MSG_CHK_PERM_TOO_OPEN" "$(printf '%04o' "$((8#$mode))")"); "; fi
  if [ "$missing" -ne 0 ]; then [ "$level" = err ] || level=warn; text+="$(fmt "$MSG_CHK_PERM_BITS_MISSING" "$(printf '%04o' "$((8#$mode))")"); "; fi
  printf '%s|%s %s:%s|%s\n' "$level" "$(printf '%04o' "$((8#$a_mode))")" "$a_owner" "$a_group" "${text%; }"
}

# check_perm PATH KIND OWNER GROUP MODE [LABEL]
check_perm() {
  local path="$1" label="${6:-$1}" result level actual text
  result="$(perm_problem "$1" "$2" "$3" "$4" "$5")"
  level="${result%%|*}"; result="${result#*|}"
  actual="${result%%|*}"; text="${result#*|}"
  if [ "$level" = ok ]; then
    report ok "$(printf '%s %s' "$(pad "$label" 52)" "$actual")"
  else
    report "$level" "$(printf '%s %s  <- %s' "$(pad "$label" 52)" "$actual" "$text")"
  fi
}

# check_files DIR GLOB KIND OWNER GROUP MODE LABEL  -> one summary line plus deviations
check_files() {
  local dir="$1" glob="$2" owner="$3" group="$4" mode="$5" label="$6"
  local file result level total=0 bad=0 worst=ok shown=0
  local want="${owner/#-/${MSG_CHK_ANY}}:${group/#-/${MSG_CHK_ANY}}"
  local -a lines=()
  [ -d "$dir" ] || { report warn "$(fmt "$MSG_CHK_FILES_DIR_MISSING" "$label" "$dir")"; return; }
  while IFS= read -r -d '' file; do
    total=$((total + 1))
    result="$(perm_problem "$file" f "$owner" "$group" "$mode")"
    level="${result%%|*}"
    [ "$level" != ok ] || continue
    bad=$((bad + 1))
    [ "$level" = err ] && worst=err || { [ "$worst" = err ] || worst=warn; }
    result="${result#*|}"
    lines+=("   ${file}: ${result%%|*}  <- ${result#*|}")
  done < <(find "$dir" -maxdepth 1 -type f -name "$glob" -print0 | sort -z)
  if [ "$total" -eq 0 ]; then report info "$(fmt "$MSG_CHK_FILES_NONE" "$label" "$glob")"; return; fi
  if [ "$bad" -eq 0 ]; then
    report ok "$(printf '%s %s' "$(pad "$label" 52)" "$(fmt "$MSG_CHK_FILES_ALL_OK" "$total" "$(printf '%04o' "$((8#$mode))")" "$want")")"
  else
    report "$worst" "$(printf '%s %s' "$(pad "$label" 52)" "$(fmt "$MSG_CHK_FILES_DEVIATE" "$bad" "$total" "$(printf '%04o' "$((8#$mode))")" "$want")")"
    for file in "${lines[@]}"; do
      [ "$shown" -lt 8 ] || { printf '   %s\n' "$MSG_CHK_MORE_DEVIATIONS"; break; }
      printf '%s\n' "$file"; shown=$((shown + 1))
    done
  fi
}

# as_user USER TEST PATH  -> runs a shell test as USER (root only)
as_user() {
  su -s /bin/sh -c "$2" "$1" -- sh "$3" >/dev/null 2>&1
}

check_permissions() {
  local web_user storage

  section "$(fmt "$MSG_CHK_SEC_OPENVPN" "$OPENVPN_DIR")"
  check_perm "$OPENVPN_DIR" d root - 755 "$MSG_CHK_LBL_OPENVPN_DIR"
  check_perm "${OPENVPN_DIR}/ca.crt" f root - 644 "ca.crt"
  check_perm "${OPENVPN_DIR}/server.crt" f root - 644 "server.crt"
  check_perm "${OPENVPN_DIR}/server.key" f root - 600 "server.key"
  check_perm "${OPENVPN_DIR}/dh.pem" f root - 644 "dh.pem"
  check_perm "${OPENVPN_DIR}/ta.key" f root - 600 "ta.key"
  check_perm "${OPENVPN_DIR}/server.conf" f root www-data 640 "server.conf"
  check_perm "${OPENVPN_DIR}/ccd" d root - 755 "ccd"

  section "$(fmt "$MSG_CHK_SEC_PKI" "$EASYRSA_DIR")"
  check_perm "$EASYRSA_DIR" d root - 700 "easy-rsa"
  check_perm "${EASYRSA_DIR}/vars" f root - 600 "easy-rsa/vars"
  check_perm "$PKI_DIR" d root - 700 "pki"
  check_perm "${PKI_DIR}/private" d root - 700 "pki/private"
  check_files "${PKI_DIR}/private" '*.key' root - 600 "pki/private/*.key"

  section "$(fmt "$MSG_CHK_SEC_CLIENT" "$CLIENT_DIR")"
  check_perm "$CLIENT_DIR" d root www-data 750 "client-certificates"
  check_files "$CLIENT_DIR" '*' root www-data 640 "client-certificates/*"
  if [ -s "${PKI_DIR}/ca.crt" ] && [ -d "$CLIENT_DIR" ]; then
    local total=0 stale=0 file
    while IFS= read -r -d '' file; do
      total=$((total + 1))
      cmp -s "$file" "${PKI_DIR}/ca.crt" || stale=$((stale + 1))
    done < <(find "$CLIENT_DIR" -maxdepth 1 -type f -name '*.ca.crt' -print0)
    if [ "$total" -eq 0 ]; then report info "$MSG_CHK_CA_COPY_NONE"
    elif [ "$stale" -eq 0 ]; then report ok "$(fmt "$MSG_CHK_CA_COPY_OK" "$total")"
    else report err "$(fmt "$MSG_CHK_CA_COPY_STALE" "$stale" "$total")"; fi
  fi

  section "$(fmt "$MSG_CHK_SEC_SCRIPTS" "$SCRIPTS_DIR")"
  check_perm "$SCRIPTS_DIR" d root root 750 "scripts"
  check_files "$SCRIPTS_DIR" '*.sh' root root 750 "scripts/*.sh"
  if [ -e "${SCRIPTS_DIR}/config.sh" ]; then check_perm "${SCRIPTS_DIR}/config.sh" f root - 640 "$MSG_CHK_LBL_CONFIG_SH"; fi

  section "$(fmt "$MSG_CHK_SEC_WEBADMIN" "$DEPLOY_DIR")"
  if [ ! -d "$DEPLOY_DIR" ]; then
    report warn "$MSG_CHK_WEB_NOT_FOUND"
    return
  fi
  web_user="$(stat -c '%U' "$DEPLOY_DIR")"
  report info "$(fmt "$MSG_CHK_WEB_USER" "$web_user")"
  for storage in storage storage/conf storage/conf/history storage/conf/history/server storage/logs storage/cache \
    storage/updates storage/conf/linux storage/conf/osx storage/conf/windows; do
    check_perm "${DEPLOY_DIR}/${storage}" d www-data www-data 2770 "${storage}"
  done
  check_perm "${DEPLOY_DIR}/storage/conf/server" d root www-data 750 "storage/conf/server"
  local link="${DEPLOY_DIR}/storage/conf/server/server.conf"
  if [ -L "$link" ] && [ "$(readlink -- "$link")" = "${OPENVPN_DIR}/server.conf" ]; then
    report ok "$(printf '%s -> %s' "$(pad "storage/conf/server/server.conf" 52)" "${OPENVPN_DIR}/server.conf")"
  else
    report err "$(fmt "$MSG_CHK_LINK_BAD" "storage/conf/server/server.conf" "${OPENVPN_DIR}/server.conf")"
  fi

  section "$MSG_CHK_SEC_ACCESS"
  if [ "$(id -u)" -ne 0 ]; then
    report info "$MSG_CHK_ACCESS_ROOT_ONLY"
  else
    local user
    for user in www-data "$web_user"; do
      id -u "$user" >/dev/null 2>&1 || continue
      if as_user "$user" 'test -r "$1" && ! test -w "$1"' "$link"; then report ok "$(fmt "$MSG_CHK_CONF_RO_OK" "$user")"
      else report err "$(fmt "$MSG_CHK_CONF_RO_BAD" "$user")"; fi
    done
    if as_user www-data 'test -r "$1" && test -x "$1"' "$CLIENT_DIR"; then report ok "$MSG_CHK_CLIENT_READ_OK"
    else report err "$(fmt "$MSG_CHK_CLIENT_READ_BAD" "$CLIENT_DIR")"; fi
    if as_user www-data 'test -w "$1"' "${DEPLOY_DIR}/storage/logs"; then report ok "$MSG_CHK_LOG_WRITE_OK"
    else report err "$MSG_CHK_LOG_WRITE_BAD"; fi
    if as_user www-data 'test -r "$1"' "${OPENVPN_DIR}/server.key"; then report err "$MSG_CHK_KEY_READ_BAD"
    else report ok "$MSG_CHK_KEY_READ_OK"; fi
  fi
}

# cert_days FILE -> prints "DAYS|YYYY-MM-DD" (DAYS negative once expired)
cert_days() {
  local end epoch now
  end="$(openssl x509 -in "$1" -noout -enddate 2>/dev/null | cut -d= -f2)"
  [ -n "$end" ] || return 1
  epoch="$(date -u -d "$end" +%s)" || return 1
  now="$(date -u +%s)"
  printf '%s|%s\n' "$(( (epoch - now) / 86400 ))" "$(date -u -d "@${epoch}" +%F)"
}

cert_line() {
  local label="$1" file="$2" info days until level text
  if [ ! -r "$file" ]; then report warn "$(fmt "$MSG_CHK_CERT_UNREADABLE" "$label" "$file")"; return 1; fi
  info="$(cert_days "$file")" || { report err "$(fmt "$MSG_CHK_CERT_INVALID" "$label" "$file")"; return 1; }
  days="${info%%|*}"; until="${info#*|}"
  if ! openssl x509 -in "$file" -noout -checkend 0 >/dev/null 2>&1; then
    level=err; text="$(fmt "$MSG_CHK_CERT_EXPIRED" "$(( -days ))" "$until")"
  elif [ "$days" -lt "$WARN_DAYS" ]; then
    level=warn; text="$(fmt "$MSG_CHK_CERT_DAYS_LEFT" "$days" "$until")"
  else
    level=ok; text="$(fmt "$MSG_CHK_CERT_DAYS_LEFT" "$days" "$until")"
  fi
  report "$level" "$(printf '%s %s' "$(pad "$label" 34)" "$text")"
  [ "$level" != err ]
}

check_certificates() {
  local ca="${PKI_DIR}/ca.crt" server="${OPENVPN_DIR}/server.crt" file name fp active_fp="" key_pub cert_pub
  command -v openssl >/dev/null 2>&1 || { report err "$MSG_CHK_OPENSSL_MISSING"; return; }

  section "$(fmt "$MSG_CHK_SEC_VALIDITY" "$WARN_DAYS")"
  cert_line "CA (pki/ca.crt)" "$ca"
  if [ -s "${OPENVPN_DIR}/ca.crt" ]; then
    cert_line "CA (${OPENVPN_DIR}/ca.crt)" "${OPENVPN_DIR}/ca.crt"
    if [ -s "$ca" ]; then
      if cmp -s "$ca" "${OPENVPN_DIR}/ca.crt"; then report ok "$MSG_CHK_CA_SAME"
      else report err "$(fmt "$MSG_CHK_CA_DIFFERS" "${OPENVPN_DIR}/ca.crt" "$ca")"; fi
    fi
  fi
  cert_line "$MSG_CHK_LBL_SERVER_CERT" "$server"
  if [ -s "$server" ]; then
    active_fp="$(openssl x509 -in "$server" -noout -fingerprint -sha256 2>/dev/null)"
    report info "$(fmt "$MSG_CHK_SERVER_SUBJECT" "$(openssl x509 -in "$server" -noout -subject 2>/dev/null | sed 's/^subject= *//')")"
  fi

  section "$MSG_CHK_SEC_CHAIN"
  if [ -s "$ca" ] && [ -s "$server" ]; then
    if openssl verify -no_check_time -CAfile "$ca" "$server" >/dev/null 2>&1; then report ok "$MSG_CHK_SIGNED_OK"
    else report err "$MSG_CHK_SIGNED_BAD"; fi
    local ca_info server_info
    ca_info="$(cert_days "$ca" 2>/dev/null || true)"; server_info="$(cert_days "$server" 2>/dev/null || true)"
    if [ -n "$ca_info" ] && [ -n "$server_info" ] && [ "${ca_info%%|*}" -lt "${server_info%%|*}" ]; then
      report warn "$(fmt "$MSG_CHK_CA_ENDS_EARLY" "${ca_info#*|}" "${server_info#*|}")"
    fi
  fi
  if [ -r "${OPENVPN_DIR}/server.key" ] && [ -s "$server" ]; then
    key_pub="$(openssl pkey -in "${OPENVPN_DIR}/server.key" -pubout 2>/dev/null)"
    cert_pub="$(openssl x509 -in "$server" -noout -pubkey 2>/dev/null)"
    if [ -n "$key_pub" ] && [ "$key_pub" = "$cert_pub" ]; then report ok "$MSG_CHK_KEY_MATCH_OK"
    else report err "$MSG_CHK_KEY_MATCH_BAD"; fi
  else
    report info "$MSG_CHK_KEY_UNREADABLE"
  fi

  section "$(fmt "$MSG_CHK_SEC_ISSUED" "${PKI_DIR}/issued")"
  if [ ! -d "${PKI_DIR}/issued" ]; then report warn "$MSG_CHK_NO_ISSUED_DIR"; return; fi
  local -a rows=()
  local info days until state inactive
  while IFS= read -r -d '' file; do
    name="${file##*/}"; name="${name%.crt}"
    info="$(cert_days "$file")" || { rows+=("-99999|${name}|${MSG_CHK_INVALID_FILE}|err"); continue; }
    days="${info%%|*}"; until="${info#*|}"
    fp="$(openssl x509 -in "$file" -noout -fingerprint -sha256 2>/dev/null)"
    state=""; inactive=0
    if ! openssl verify -no_check_time -CAfile "$ca" "$file" >/dev/null 2>&1; then state=" [${MSG_CHK_NOT_CURRENT_CA}]"; fi
    if [ -n "$active_fp" ] && [ "$fp" = "$active_fp" ]; then name="${name} (${MSG_CHK_ACTIVE_SERVER})"
    elif [[ "$name" == server* ]]; then name="${name} (${MSG_CHK_OLD_SERVER})"; state="${state} [${MSG_CHK_INACTIVE}]"; inactive=1; fi
    if [ "$inactive" -eq 1 ]; then rows+=("${days}|${name}|$(fmt "$MSG_CHK_CERT_UNTIL" "$until")${state}|info")
    elif ! openssl x509 -in "$file" -noout -checkend 0 >/dev/null 2>&1; then rows+=("${days}|${name}|$(fmt "$MSG_CHK_CERT_EXPIRED" "$(( -days ))" "$until")${state}|err")
    elif [ -n "$state" ]; then rows+=("${days}|${name}|$(fmt "$MSG_CHK_CERT_DAYS_LEFT" "$days" "$until")${state}|err")
    elif [ "$days" -lt "$WARN_DAYS" ]; then rows+=("${days}|${name}|$(fmt "$MSG_CHK_CERT_DAYS_LEFT" "$days" "$until")|warn")
    else rows+=("${days}|${name}|$(fmt "$MSG_CHK_CERT_DAYS_LEFT" "$days" "$until")|ok"); fi
  done < <(find "${PKI_DIR}/issued" -maxdepth 1 -type f -name '*.crt' -print0)
  if [ "${#rows[@]}" -eq 0 ]; then report info "$MSG_CHK_NO_ISSUED"; return; fi
  local row level label text
  while IFS='|' read -r days label text level; do
    report "$level" "$(printf '%s %s' "$(pad "$label" 34)" "$text")"
  done < <(printf '%s\n' "${rows[@]}" | sort -t'|' -k1,1n)
}

main() {
  printf '%s\n' "$(fmt "$MSG_CHK_HEADER" "$(date '+%F %T')")"
  [ "$(id -u)" -eq 0 ] || printf ' [??]   %s\n' "$MSG_CHK_NOT_ROOT"
  check_permissions
  check_certificates
  section "$MSG_CHK_SEC_RESULT"
  printf ' %s%s: %s%s   %s%s: %s%s   %s%s: %s%s\n' "$C_OK" "$MSG_CHK_RES_OK" "$COUNT_OK" "$C_OFF" \
    "$C_WARN" "$MSG_CHK_RES_WARN" "$COUNT_WARN" "$C_OFF" "$C_ERR" "$MSG_CHK_RES_ERR" "$COUNT_ERR" "$C_OFF"
  [ "$COUNT_ERR" -eq 0 ]
}

main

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

# Helper script: completely rebuilds the PKI (new root CA, server certificate,
# DH parameters, ta.key and client certificates), e.g. after the root CA has
# expired. It reuses the functions of openvpn-setup-easyrsa.sh and keeps a
# backup of everything it replaces.

# shellcheck disable=SC2059
# shellcheck disable=SC1091

set -Eeuo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
source "${SCRIPT_DIR}/openvpn-setup-easyrsa.sh"

BACKUP_DIR=""

rebuild_failed() {
  local rc=$?
  trap - ERR
  error "$(printf "$MSG_REB_FAILED" "${BASH_LINENO[0]:-?}" "$rc")"
  [ -z "$BACKUP_DIR" ] || error "$(printf "$MSG_REB_BACKUP_KEPT" "$BACKUP_DIR")"
  exit "$rc"
}

show_pki_status() {
  local file
  for file in "${PKI_DIR}/ca.crt" "${OPENVPN_DIR}/server.crt"; do
    if [ -s "$file" ]; then
      if openssl x509 -in "$file" -checkend 0 -noout >/dev/null 2>&1; then
        info "$(printf "$MSG_REB_VALID_UNTIL" "$file" "$(openssl x509 -in "$file" -noout -enddate | cut -d= -f2)")"
      else
        warn "$(printf "$MSG_REB_EXPIRED_ON" "$file" "$(openssl x509 -in "$file" -noout -enddate | cut -d= -f2)")"
      fi
    else
      warn "$(printf "$MSG_REB_NOT_FOUND" "$file")"
    fi
  done
}

confirm_rebuild() {
  local answer
  warn "$MSG_REB_WARN_INVALIDATES"
  warn "$MSG_REB_WARN_RESTART"
  read -r -p "${MSG_REB_CONFIRM_PROMPT}: " answer
  [ "$answer" = REBUILD ] || abort_by_user
}

backup_pki() {
  local item
  BACKUP_DIR="${OPENVPN_DIR}/pki-backup-$(date '+%Y%m%d%H%M%S')"
  [ ! -e "$BACKUP_DIR" ] || die "$(printf "$MSG_REB_BACKUP_EXISTS" "$BACKUP_DIR")"
  install -d -m 0700 "$BACKUP_DIR"
  for item in ca.crt server.crt server.key dh.pem ta.key; do
    if [ -e "${OPENVPN_DIR}/${item}" ]; then cp -a -- "${OPENVPN_DIR}/${item}" "${BACKUP_DIR}/${item}"; fi
  done
  mv -- "$EASYRSA_DIR" "${BACKUP_DIR}/easy-rsa"
  if [ -d "$CLIENT_DIR" ]; then mv -- "$CLIENT_DIR" "${BACKUP_DIR}/client-certificates"; fi
  ok "$(printf "$MSG_REB_BACKUP_DONE" "$BACKUP_DIR")"
}

verify_new_pki() {
  openssl verify -CAfile "${PKI_DIR}/ca.crt" -purpose sslserver "${OPENVPN_DIR}/server.crt" >/dev/null 2>&1 \
    || die "$MSG_REB_VERIFY_FAILED"
  ok "$(printf "$MSG_REB_VERIFY_OK" "$(openssl x509 -in "${PKI_DIR}/ca.crt" -noout -enddate | cut -d= -f2)")"
}

main_rebuild() {
  need_root
  load_install_config
  init_log
  show_header
  choose_language
  show_section "$MSG_REB_SECTION"
  install_if_missing openvpn openvpn
  install_if_missing easy-rsa easyrsa
  find_easyrsa
  [ -d "$EASYRSA_DIR" ] || die "$(printf "$MSG_REB_NO_PKI" "$EASYRSA_DIR")"
  show_pki_status
  confirm_rebuild
  prepare_webadmin_link
  trap rebuild_failed ERR
  backup_pki
  first_setup
  verify_new_pki
  local issue
  read -r -p "${MSG_REB_ISSUE_PROMPT}: " issue
  case "${issue:-y}" in
    [Nn]*) info "$MSG_REB_ISSUE_LATER" ;;
    *) sync_clients ;;
  esac
  trap on_error ERR
  ok "$MSG_REB_DONE"
}

if [[ "${BASH_SOURCE[0]}" == "$0" ]]; then
  main_rebuild "$@"
fi

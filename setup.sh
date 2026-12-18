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

REPO_URL="${OVPN_SETUP_REPO_URL:-https://github.com/Wutze/OpenVPN-WebAdmin.git}"
REPO_BRANCH="${OVPN_SETUP_REPO_BRANCH:-main}"
REPO_TAG="${OVPN_SETUP_REPO_TAG:-}"
WORK_DIR="${OVPN_SETUP_WORKDIR:-/tmp/openvpn-webadmin-setup-src}"

# Parse command-line arguments for --tag option
while [[ $# -gt 0 ]]; do
  case "$1" in
    --tag=*)
      REPO_TAG="${1#--tag=}"
      shift
      ;;
    --tag)
      REPO_TAG="$2"
      shift 2
      ;;
    *)
      break
      ;;
  esac
done

command -v git >/dev/null 2>&1 || {
  echo "git is required but not installed."
  exit 1
}

if [ -d "${WORK_DIR}/.git" ]; then
  git -C "${WORK_DIR}" fetch --all --prune
  if [ -n "${REPO_TAG}" ]; then
    git -C "${WORK_DIR}" checkout "tags/${REPO_TAG}"
  else
    git -C "${WORK_DIR}" checkout "${REPO_BRANCH}"
    git -C "${WORK_DIR}" pull --ff-only origin "${REPO_BRANCH}"
  fi
elif [ -d "${WORK_DIR}" ] && [ -n "$(ls -A "${WORK_DIR}" 2>/dev/null)" ]; then
  echo "Work directory exists and is not empty: ${WORK_DIR}"
  exit 1
else
  mkdir -p "$(dirname "${WORK_DIR}")"
  if [ -n "${REPO_TAG}" ]; then
    git clone --branch "tags/${REPO_TAG}" "${REPO_URL}" "${WORK_DIR}"
  else
    git clone --branch "${REPO_BRANCH}" "${REPO_URL}" "${WORK_DIR}"
  fi
fi

# If a tag was specified, pass it to the inner setup script via environment variable
if [ -n "${REPO_TAG}" ]; then
  export OVPN_SETUP_TAG="${REPO_TAG}"
fi

exec "${WORK_DIR}/server/installation/setup.sh" "$@"

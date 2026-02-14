#!/bin/bash
# Install Let's Encrypt cert(s) into cPanel SSL paths for usetillmate.com and *.usetillmate.com
# Usage:
#   sudo ./install_ssl_to_cpanel.sh <cert-dir> [main|wildcard|both]
#   main    = only /var/cpanel/ssl/apache_tls/usetillmate.com
#   wildcard = only /var/cpanel/ssl/apache_tls/*.usetillmate.com
#   both    = both (default)
#
# Combined file format (key first, then fullchain) matches cPanel/nginx expectation.

set -e
CERT_DIR="${1:-}"
TARGET="${2:-both}"
CPANEL_BASE="/var/cpanel/ssl/apache_tls"

if [[ -z "$CERT_DIR" || ! -d "$CERT_DIR" ]]; then
  echo "Usage: $0 <cert-dir> [main|wildcard|both]"
  echo "Example: $0 /etc/letsencrypt/live/usetillmate.com-0002 both"
  exit 1
fi

PRIVKEY="$CERT_DIR/privkey.pem"
FULLCHAIN="$CERT_DIR/fullchain.pem"
if [[ ! -f "$PRIVKEY" || ! -f "$FULLCHAIN" ]]; then
  echo "Missing privkey.pem or fullchain.pem in $CERT_DIR"
  exit 1
fi

# Build combined (key first, then fullchain - matches cPanel format)
COMBINED=$(mktemp)
cat "$PRIVKEY" "$FULLCHAIN" > "$COMBINED"

install_to() {
  local dest_dir="$1"
  if [[ ! -d "$dest_dir" ]]; then
    echo "Directory does not exist: $dest_dir"
    return 1
  fi
  cp -a "$COMBINED" "$dest_dir/combined"
  rm -f "$dest_dir/combined.cache" "$dest_dir/certificates.cache" 2>/dev/null || true
  echo "Installed to $dest_dir/combined"
}

case "$TARGET" in
  main)     install_to "$CPANEL_BASE/usetillmate.com" ;;
  wildcard) install_to "$CPANEL_BASE/*.usetillmate.com" ;;
  both)
    install_to "$CPANEL_BASE/usetillmate.com"
    install_to "$CPANEL_BASE/*.usetillmate.com"
    ;;
  *) echo "Invalid target. Use main, wildcard, or both."; rm -f "$COMBINED"; exit 1 ;;
esac

rm -f "$COMBINED"

echo "Reloading nginx..."
nginx -t && systemctl reload nginx
echo "Done."

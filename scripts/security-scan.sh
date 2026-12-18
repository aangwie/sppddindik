#!/usr/bin/env bash
set -euo pipefail

# Pemindaian ringan untuk secret yang tidak boleh masuk ke repositori.
# Fokus pada pola kredensial umum; bukan pengganti gitleaks/truffleHog di CI lanjutan.
patterns='(ghp_[A-Za-z0-9]{20,}|github_pat_[A-Za-z0-9_]{20,}|AKIA[0-9A-Z]{16}|-----BEGIN (RSA |OPENSSH |EC |DSA )?PRIVATE KEY-----|DB_PASSWORD=[^[:space:]]+|APP_KEY=base64:[A-Za-z0-9+/=]{20,})'

if git ls-files -z --cached --others --exclude-standard | xargs -0 grep -InE "$patterns" \
    --exclude='.env.example' \
    --exclude='security-scan.sh' \
    --exclude-dir=tests; then
    echo "Kandidat secret ditemukan pada file yang dilacak Git." >&2
    exit 1
fi

echo "Secret scan OK: tidak ditemukan pola secret pada file yang dilacak Git."

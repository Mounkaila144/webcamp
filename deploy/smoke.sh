#!/usr/bin/env bash
# WebCamp 2026 — post-deploy smoke tests
# Verifies critical public endpoints. Exit non-zero on first failure.

set -euo pipefail

BASE_URL="${BASE_URL:-https://webcamp.ptrniger.com}"

log()    { echo -e "\033[1;33m==> $*\033[0m"; }
ok()     { echo -e "\033[1;32m✓ $*\033[0m"; }
fail()   { echo -e "\033[1;31m✗ $*\033[0m" >&2; exit 1; }

check_status() {
    local path="$1"
    local expected="$2"
    local actual
    actual=$(curl -ksSI -o /dev/null -w "%{http_code}" --max-time 10 "$BASE_URL$path")

    if [[ "$actual" != "$expected" ]]; then
        fail "$path → expected $expected got $actual"
    fi
    ok "$path → $actual"
}

check_contains() {
    local path="$1"
    local needle="$2"
    local body
    body=$(curl -ksS --max-time 10 "$BASE_URL$path")

    if ! echo "$body" | grep -qi "$needle"; then
        fail "$path does not contain '$needle'"
    fi
    ok "$path contains '$needle'"
}

log "Smoke tests against $BASE_URL"

check_status "/up"               "200"
check_status "/"                 "200"
check_status "/inscription"      "200"
check_status "/classement"       "200"
check_status "/admin/login"      "200"
check_status "/sitemap.xml"      "200"
check_status "/robots.txt"       "200"
check_status "/admin"            "302"

check_contains "/" "CODEZ"
check_contains "/" "WebCamp"

log "All smoke tests PASS ✓"

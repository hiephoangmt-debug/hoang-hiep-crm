#!/bin/bash
# Lay ban web moi nhat tu GitHub ve hosting. Cron chay moi 5 phut, chi chep khi co thay doi.
KHO="hiephoangmt-debug/hoang-hiep-crm"; NHANH="claude/tati-collection-web"
WEB="/home/smarzpnn/tati-collection.com"; NHA="/home/smarzpnn/tati-cap-nhat"
cd "$NHA" || exit 1
exec 9>khoa; flock -n 9 || exit 0
MOI=$(curl -fsSL -m 60 "https://github.com/$KHO/info/refs?service=git-upload-pack" | tr -d '\0' | grep -a "refs/heads/$NHANH\$" | grep -aoE '[0-9a-f]{40}' | tail -1)
[ -n "$MOI" ] || { echo "$(date '+%F %T') khong doc duoc GitHub" >> nhat-ky.txt; exit 1; }
[ "$MOI" = "$(cat ban-dang-chay 2>/dev/null)" ] && exit 0
rm -rf tam && mkdir tam || exit 1
curl -fsSL -m 300 "https://codeload.github.com/$KHO/tar.gz/$MOI" | tar xz -C tam --strip-components=1 || { echo "$(date '+%F %T') tai loi $MOI" >> nhat-ky.txt; exit 1; }
if ! grep -q '</html>' tam/site/index.html || ! grep -q 'TATI Collection' tam/site/index.html; then echo "$(date '+%F %T') ban loi, bo qua $MOI" >> nhat-ky.txt; exit 1; fi
cp -p "$WEB/index.html" index-truoc.html
cp -r tam/site/. "$WEB/" && echo "$MOI" > ban-dang-chay && echo "$(date '+%F %T') da len web $MOI" >> nhat-ky.txt
rm -rf tam; tail -200 nhat-ky.txt > n && mv n nhat-ky.txt

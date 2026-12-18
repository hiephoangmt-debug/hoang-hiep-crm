#!/bin/bash
# Tạo giọng cho 7 tập: thử bản 2.5 trước, thiếu thì bù bằng lite
cd "$(dirname "$0")"
for t in t2 t3 t4 t5 t6 t7 t8; do
  echo "== $t"
  (cd $t && SSL_CERT_FILE=/root/.ccr/ca-bundle.crt true)
  (cd $t && SSL_CERT_FILE=/root/.ccr/ca-bundle.crt timeout 600 python3 ../tts.py thoai.json gemini-3.8-flash-lite-tts)
done
echo ALLDONE

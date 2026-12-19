#!/bin/bash
# Chạy mỗi ngày: tạo giọng còn thiếu (xoay 3 model miễn phí), dựng tập nào đủ giọng.
cd "$(dirname "$0")"; export SSL_CERT_FILE=/root/.ccr/ca-bundle.crt
for m in gemini-2.5-flash-preview-tts gemini-3.8-flash-lite-tts gemini-2.5-pro-preview-tts; do
  for t in t2 t3 t4 t5 t6 t7 t8; do
    (cd $t && timeout 900 python3 ../tts.py thoai.json $m) ; [ $? -eq 3 ] && break
  done
done
i=0
for t in t2 t3 t4 t5 t6 t7 t8; do
  i=$((i+1))
  need=$(python3 -c "import json,os;L=json.load(open('$t/thoai.json'));print(sum(1 for k,(w,_,_) in enumerate(L) if w!='STK' and not os.path.exists(f'$t/voice/{k:02d}.wav')))")
  if [ "$need" = "0" ]; then
    [ -f $t/phong-sale-so-e-$t.mp4 ] || (cd $t && MOFF=$((20+i*25)) OUT=phong-sale-so-e-$t.mp4 python3 ../build.py >/dev/null && echo "DỰNG XONG $t")
  else echo "$t còn thiếu $need câu"; fi
done

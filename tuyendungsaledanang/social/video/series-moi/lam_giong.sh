#!/bin/bash
# Lồng giọng các tập theo thứ tự, xoay 3 model miễn phí. Tập đủ giọng thì dựng video.
cd "$(dirname "$0")"
MODELS=(gemini-2.5-flash-preview-tts gemini-3.8-flash-lite-tts gemini-2.5-pro-preview-tts)
m=0
thieu(){ python3 -c "
import json,os;t=json.load(open('$1/thoai.json'))
print(sum(1 for i,x in enumerate(t) if x[0]!='STK' and not os.path.exists(f'$1/voice/{i:02d}.wav')))"; }
for d in tap*/; do d=${d%/}
  while [ "$(thieu $d)" != "0" ] && [ $m -lt 3 ]; do
    (cd $d && SSL_CERT_FILE=/root/.ccr/ca-bundle.crt timeout 1200 python3 ../tts.py thoai.json ${MODELS[$m]}); rc=$?
    [ $rc -eq 3 ] && m=$((m+1)); [ $rc -ne 0 ] && [ $rc -ne 3 ] && sleep 30
  done
  rm -f $d/voice/tmp.pcm
  n=$(thieu $d); echo "== $d thiếu $n"
  if [ "$n" = "0" ] && { [ ! -f $d/$d.mp4 ] || [ $d/voice -nt $d/$d.mp4 ]; }; then (cd $d && python3 ../build.py); fi
  [ $m -ge 3 ] && break
done

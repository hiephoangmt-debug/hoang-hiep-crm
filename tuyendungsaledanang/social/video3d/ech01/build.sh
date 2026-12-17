#!/bin/bash
# Ghép video ếch tập 1: video Gemini + chữ + giọng thoại + nhạc cảnh kết
# Dùng: bash build.sh <video-goc-40s.mp4>
set -e; cd "$(dirname "$0")"
G=$1; M=${2:-/tmp/claude-0/s/434608189735/scratchpad/music.wav}; END=41.6; LEN=46.3
T=("c1 0 2" "c1b 2 6" "c1c 6 9.95" "c2 9.95 12.2" "c2b 12.2 14" "c3 14 20" "c4 20 24.5" "c4b 24.5 30" "c5 30 32.8" "c5b 32.8 $END" "end $END 99")
V=("l1 2.0" "l2 6.1" "l3 10.4" "l4 14.6" "l5 20.6" "l6 25.2" "l7 32.9" "l8 38.2" "l9 41.75")
IN="";FC="[0:v]tpad=stop_mode=clone:stop_duration=$(python3 -c "print($LEN-40)")[v0]";i=1;prev=v0
for x in "${T[@]}";do set -- $x;IN="$IN -i ov-$1.png";FC="$FC;[$prev][$i:v]overlay=0:0:enable='between(t,$2,$3)'[v$i]";prev=v$i;i=$((i+1));done
FC="$FC;[$prev]format=yuv420p[vo];[0:a]volume=0.4,apad[a0]";MIX="[a0]";n=1
for x in "${V[@]}";do set -- $x;IN="$IN -i voice/$1.mp3";ms=$(python3 -c "print(int($2*1000))");FC="$FC;[$i:a]adelay=$ms|$ms,volume=1.8[s$n]";MIX="$MIX[s$n]";i=$((i+1));n=$((n+1));done
IN="$IN -ss 30 -i $M";ms=$(python3 -c "print(int($END*1000))")
FC="$FC;[$i:a]atrim=0:5,adelay=$ms|$ms,volume=0.3,afade=t=in:st=$END:d=0.4,afade=t=out:st=$(python3 -c "print($LEN-1.5)"):d=1.5[m];${MIX}[m]amix=inputs=$((n+1)):duration=longest:normalize=0,alimiter=limit=0.89[ao]"
ffmpeg -v error -y -i "$G" $IN -filter_complex "$FC" -map "[vo]" -map "[ao]" -c:v libx264 -preset medium -crf 20 -c:a aac -b:a 160k -t $LEN -movflags +faststart ech-di-sale-tap1.mp4

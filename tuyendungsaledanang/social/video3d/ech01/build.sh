#!/bin/bash
# Ghép video ếch tập 1: video Gemini + chữ + giọng thoại + nhạc cảnh kết
# Dùng: bash build.sh <video-goc-40s.mp4>
set -e; cd "$(dirname "$0")"
G=$1; M=${2:-/tmp/claude-0/s/434608189735/scratchpad/music.wav}; END=40; LEN=45
T=("c1 0 9.95" "c2 9.95 14" "c3 14 15.4" "c3b 15.4 20" "c4 20 25.3" "c4b 25.3 30" "c5 30 33" "c5b 33 $END" "end $END 99")
V=("l1 0.8" "l2 10.3" "l3 15.5" "l4 20.7" "l5 25.5" "l6 30.5" "l7 33.1" "l8 40.5")
IN="";FC="[0:v]tpad=stop_mode=clone:stop_duration=$(python3 -c "print($LEN-40)")[v0]";i=1;prev=v0
for x in "${T[@]}";do set -- $x;IN="$IN -i ov-$1.png";FC="$FC;[$prev][$i:v]overlay=0:0:enable='between(t,$2,$3)'[v$i]";prev=v$i;i=$((i+1));done
FC="$FC;[$prev]format=yuv420p[vo];[0:a]volume=0.4,apad[a0]";MIX="[a0]";n=1
for x in "${V[@]}";do set -- $x;IN="$IN -i voice/$1.mp3";ms=$(python3 -c "print(int($2*1000))");FC="$FC;[$i:a]adelay=$ms|$ms,volume=1.8[s$n]";MIX="$MIX[s$n]";i=$((i+1));n=$((n+1));done
IN="$IN -ss 30 -i $M";ms=$(python3 -c "print(int($END*1000))")
FC="$FC;[$i:a]atrim=0:5,adelay=$ms|$ms,volume=0.3,afade=t=in:st=$END:d=0.4,afade=t=out:st=$(python3 -c "print($LEN-1.5)"):d=1.5[m];${MIX}[m]amix=inputs=$((n+1)):duration=longest:normalize=0,alimiter=limit=0.89[ao]"
ffmpeg -v error -y -i "$G" $IN -filter_complex "$FC" -map "[vo]" -map "[ao]" -c:v libx264 -preset medium -crf 20 -c:a aac -b:a 160k -t $LEN -movflags +faststart ech-di-sale-tap1.mp4

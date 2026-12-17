#!/bin/bash
# Biến truyện 4 khung (comic/slides/ID-1..4.jpg) thành video 9:16 có zoom, chuyển cảnh và nhạc.
# Dùng: bash video/comic_video.sh j24 [music.wav]
set -e
cd "$(dirname "$0")/.."
ID=$1; M=${2:-/tmp/claude-0/s/434608189735/scratchpad/music.wav}
mkdir -p video/comic-video
Z="format=rgb24,drawbox=x=0:y=1395:w=1080:h=145:color=0xFDF6EC:t=fill,scale=1188:2112,zoompan=z='min(1+on*0.001,1.1)':x='iw/2-(iw/zoom/2)':y='ih/2-(ih/zoom/2)':d=105:s=1080x1920:fps=30,setsar=1"
ffmpeg -v error -y -i comic/slides/$ID-1.jpg -i comic/slides/$ID-2.jpg -i comic/slides/$ID-3.jpg -i comic/slides/$ID-4.jpg -ss 30 -i "$M" \
 -filter_complex "[0]$Z[a];[1]$Z[b];[2]$Z[c];[3]scale=1188:2112,zoompan=z='max(1.15-on*0.004,1)':x='iw/2-(iw/zoom/2)':y='ih/2-(ih/zoom/2)':d=150:s=1080x1920:fps=30,setsar=1[d];\
[a][b]xfade=transition=slideleft:duration=0.4:offset=3.1[ab];[ab][c]xfade=transition=slideleft:duration=0.4:offset=6.2[abc];\
[abc][d]xfade=transition=circleopen:duration=0.5:offset=9.3,format=yuv420p[v];\
[4]atrim=0:14.3,volume=0.3,afade=t=in:d=0.5,afade=t=out:st=12.8:d=1.5[m]" \
 -map "[v]" -map "[m]" -c:v libx264 -preset veryfast -crf 22 -c:a aac -shortest video/comic-video/$ID.mp4

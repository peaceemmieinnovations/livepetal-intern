#!/usr/bin/env bash
# Free beginner intro video: animated caption cards, no paid tools.
# Usage: bash scripts/make-beginner-intro-video.sh [output.mp4]
set -euo pipefail
OUT="${1:-public/videos/lessons/tech-from-zero-intro.mp4}"
mkdir -p "$(dirname "$OUT")"
FONT="${FONT:-/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf}"
card() { # seconds, line1, line2, colour
  ffmpeg -y -loglevel error -f lavfi -i "color=c=$4:s=1280x720:d=$1:r=30" \
    -vf "drawtext=fontfile=$FONT:text='$2':fontsize=64:fontcolor=white:x=(w-text_w)/2:y=280,drawtext=fontfile=$FONT:text='$3':fontsize=36:fontcolor=0xbef264:x=(w-text_w)/2:y=380,fade=t=in:st=0:d=0.4,fade=t=out:st=$(awk "BEGIN{print $1-0.4}"):d=0.4" \
    -c:v libx264 -pix_fmt yuv420p -t "$1" "/tmp/lp-card-$2.mp4"
}
card 4 "Welcome to LivePetal Intern" "Tech from zero" 0x052e22
card 5 "Know nothing about tech?" "You are in the right place" 0x064e3b
card 5 "Watch. Pause. Do it." "Tick it off" 0x065f46
card 5 "Mistakes are normal" "Finished beats perfect" 0x047857
card 5 "One small step at a time" "You will build real proof" 0x052e22
printf "file '/tmp/lp-card-%s.mp4'\n" "Welcome to LivePetal Intern" "Know nothing about tech?" "Watch. Pause. Do it." "Mistakes are normal" "One small step at a time" > /tmp/lp-cards.txt
ffmpeg -y -loglevel error -f concat -safe 0 -i /tmp/lp-cards.txt -c copy "$OUT"
echo "Wrote $OUT"

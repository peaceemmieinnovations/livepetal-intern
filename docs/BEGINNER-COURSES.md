# Beginner courses — plain language, tasks, video

Peace's rule (21 Dec 2026): courses must teach someone who knows
nothing about tech. Every lesson works the same easy way:

**Watch first → Pause → Do the task → Tick it off.**

## What is built
- **Start here: tech from zero** — 8 tiny lessons (device, files,
  browser, email safety, searching, how websites work, first project,
  choose your path), plain words, words-to-know, task checklists,
  quiz with explanations. Seeded first in `CourseSeeder`.
- **Every catalogue lesson** (Git, HTML/CSS, JavaScript, Laravel,
  MySQL, REST APIs, Communication) gets a beginner scaffold at seed
  time: Start here, In simple words (everyday analogy), Words to know,
  Before you start checklist, Watch-first video script/storyboard,
  Do-it-now checklist built from the lesson's own steps, If you get
  stuck. Lesson headings render in plain language ("By the end, you
  can…", "See one done for you", "Mistakes everyone makes").
- **Checklists tick and remember** on the learner's device
  (localStorage), storyboard scenes render as See/Hear cards, and each
  lesson shows "Lesson N of M" plus course progress.

## Video: script first, free production
Every lesson already contains its full video script + storyboard
(4 scenes, timestamps, visual, narration, on-screen text, captions
note). To turn a storyboard into a real video for free:
1. Record narration on a phone, or use a free text-to-speech voice.
2. Screen-record the task slowly (phone recorder / OBS), zoomed in.
3. Edit in CapCut or Canva free: big captions, LivePetal green,
   pause points matching the storyboard timestamps.
4. Export 720p MP4, keep under ~15 MB for low-data learners.
5. Save as `public/videos/lessons/<course-slug>-<lesson>.mp4` and
   copy to the docroot `public_html/videos/lessons/` on deploy.
6. Captioned intro cards can be generated with no tools at all:
   `bash scripts/make-beginner-intro-video.sh` (ffmpeg).

AI-generated presenter video is welcome where a free tool allows it,
but the storyboard + captions are the source of truth, so a lesson
never waits on a video tool to be learnable.

## Deploy note
After merging, re-run `CourseSeeder` (SkillSeeder first) so the
starter course and scaffolds reach the live database, rebuild assets,
copy `public/images/lessons/tech-from-zero.svg` to the docroot, and
verify `/courses` shows the Start-from-zero banner and a lesson shows
checklists + storyboard on a phone.

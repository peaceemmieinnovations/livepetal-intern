<?php

namespace Database\Seeders\Courses;

/** Absolute-beginner starter course: plain language, tasks, storyboards. */
class BeginnerTechCourse
{
    public static function definition(): array
    {
        return [
            'title' => 'Start here: tech from zero',
            'summary' => 'Never used tech for learning? Start here. Plain words, tiny tasks, checklists, and a first project — no experience needed.',
            'description' => 'A gentle first course for absolute beginners. Learn your device, files, browser, email safety, searching, how websites work, and make your first tiny project. Every lesson: watch first, pause, do the task, tick it off.',
            'level' => 'beginner',
            'skill' => 'Tech foundations',
            'beginner_scaffold' => false,
            'modules' => [
                [
                    'title' => 'Welcome: you can learn tech',
                    'minutes' => 20,
                    'body' => <<<'TXT'
START HERE
[diagram:/images/lessons/tech-from-zero.svg|Tech from zero: watch, pause, do the task, tick it off, then build proof]
You do not need any tech knowledge for this lesson. Read slowly. Do each task before you move on. If a word is new, check WORDS TO KNOW.

IN SIMPLE WORDS
A phone or computer is a tool, like a calculator or a sewing machine. You do not need to be a genius. You only need small steps, practice, and patience.

WORDS TO KNOW
- Device = phone, tablet, or computer
- App = a tool on your device, like WhatsApp or a browser
- Tap/click = press something to open it

WATCH FIRST — VIDEO SCRIPT AND STORYBOARD
Scene 1 (0:00) — Visual: friendly presenter smiles at camera. Say: Welcome. Today is welcome: you can learn tech. We go slowly, together.
Scene 2 (0:20) — Visual: big simple picture of the main idea. Say: A phone or computer is a tool, like a calculator or a sewing machine. You do not need to be a genius. You only need small steps, practice, and patience.
Scene 3 (0:50) — Visual: hands doing the task on a phone, one step at a time. Say: Pause the video. Do this step with me. Mistakes are normal.
Scene 4 (1:40) — Visual: checklist ticks appearing one by one. Say: Tick each task only after you do it. You opened your browser by yourself. That is step one done.
On-screen text: Watch. Pause. Do it. Tick it.
Captions: turn captions on. Read along if the sound is off.

DO IT NOW — YOUR TASK CHECKLIST
[ ] Charge your device or plug it in
[ ] Open the home screen
[ ] Find and open your browser app (Chrome, Safari, or similar)
[ ] Come back to this lesson and tick this box

IF YOU GET STUCK
Stop. Breathe. Read the last step again slowly. Search the exact words on your screen. Ask in the community with a screenshot of the problem (hide passwords and codes). Getting stuck is part of learning, not failure.

YOU DID IT
You opened your browser by yourself. That is step one done.

CHECK YOURSELF
1. Can you explain today's main idea to a friend in one sentence?
2. Did you tick every task only after doing it?
3. What will you practise again tomorrow for 10 minutes?
TXT,
                ],
                [
                    'title' => 'Files and folders, like a school bag',
                    'minutes' => 20,
                    'body' => <<<'TXT'
START HERE
You do not need any tech knowledge for this lesson. Read slowly. Do each task before you move on. If a word is new, check WORDS TO KNOW.

IN SIMPLE WORDS
A file is one item, like one photo or one note. A folder is a bag that holds files. Good folders help you find your work later.

WORDS TO KNOW
- File = one photo, document, or song
- Folder = a place that holds files
- Download = copy something from the internet to your device

WATCH FIRST — VIDEO SCRIPT AND STORYBOARD
Scene 1 (0:00) — Visual: friendly presenter smiles at camera. Say: Welcome. Today is files and folders, like a school bag. We go slowly, together.
Scene 2 (0:20) — Visual: big simple picture of the main idea. Say: A file is one item, like one photo or one note. A folder is a bag that holds files. Good folders help you find your work later.
Scene 3 (0:50) — Visual: hands doing the task on a phone, one step at a time. Say: Pause the video. Do this step with me. Mistakes are normal.
Scene 4 (1:40) — Visual: checklist ticks appearing one by one. Say: Tick each task only after you do it. You can create, name, and find your own folder.
On-screen text: Watch. Pause. Do it. Tick it.
Captions: turn captions on. Read along if the sound is off.

DO IT NOW — YOUR TASK CHECKLIST
[ ] Create a folder called My Tech Learning
[ ] Put one photo or note inside it
[ ] Rename it with today's date
[ ] Open it again to prove you can find it

IF YOU GET STUCK
Stop. Breathe. Read the last step again slowly. Search the exact words on your screen. Ask in the community with a screenshot of the problem (hide passwords and codes). Getting stuck is part of learning, not failure.

YOU DID IT
You can create, name, and find your own folder.

CHECK YOURSELF
1. Can you explain today's main idea to a friend in one sentence?
2. Did you tick every task only after doing it?
3. What will you practise again tomorrow for 10 minutes?
TXT,
                ],
                [
                    'title' => 'The internet and your browser',
                    'minutes' => 20,
                    'body' => <<<'TXT'
START HERE
You do not need any tech knowledge for this lesson. Read slowly. Do each task before you move on. If a word is new, check WORDS TO KNOW.

IN SIMPLE WORDS
The internet is a big road system connecting devices. A website is a place on that road. Your browser is the vehicle you use to visit places.

WORDS TO KNOW
- Browser = app for visiting websites
- Link = words or a button that takes you somewhere
- Search = typing words to find information

WATCH FIRST — VIDEO SCRIPT AND STORYBOARD
Scene 1 (0:00) — Visual: friendly presenter smiles at camera. Say: Welcome. Today is the internet and your browser. We go slowly, together.
Scene 2 (0:20) — Visual: big simple picture of the main idea. Say: The internet is a big road system connecting devices. A website is a place on that road. Your browser is the vehicle you use to visit places.
Scene 3 (0:50) — Visual: hands doing the task on a phone, one step at a time. Say: Pause the video. Do this step with me. Mistakes are normal.
Scene 4 (1:40) — Visual: checklist ticks appearing one by one. Say: Tick each task only after you do it. You searched, opened a page, and came back safely.
On-screen text: Watch. Pause. Do it. Tick it.
Captions: turn captions on. Read along if the sound is off.

DO IT NOW — YOUR TASK CHECKLIST
[ ] Open your browser
[ ] Search: what is a website
[ ] Open one result
[ ] Press the back button to return

IF YOU GET STUCK
Stop. Breathe. Read the last step again slowly. Search the exact words on your screen. Ask in the community with a screenshot of the problem (hide passwords and codes). Getting stuck is part of learning, not failure.

YOU DID IT
You searched, opened a page, and came back safely.

CHECK YOURSELF
1. Can you explain today's main idea to a friend in one sentence?
2. Did you tick every task only after doing it?
3. What will you practise again tomorrow for 10 minutes?
TXT,
                ],
                [
                    'title' => 'Email and passwords that protect you',
                    'minutes' => 20,
                    'body' => <<<'TXT'
START HERE
You do not need any tech knowledge for this lesson. Read slowly. Do each task before you move on. If a word is new, check WORDS TO KNOW.

IN SIMPLE WORDS
Email is your online address for messages and accounts. A password is your house key. Never share your key, even if someone says they are helping you.

WORDS TO KNOW
- Email address = your online address, like name@example.com
- Password = secret key for your account
- Code/OTP = short secret number sent to you; never share it

WATCH FIRST — VIDEO SCRIPT AND STORYBOARD
Scene 1 (0:00) — Visual: friendly presenter smiles at camera. Say: Welcome. Today is email and passwords that protect you. We go slowly, together.
Scene 2 (0:20) — Visual: big simple picture of the main idea. Say: Email is your online address for messages and accounts. A password is your house key. Never share your key, even if someone says they are helping you.
Scene 3 (0:50) — Visual: hands doing the task on a phone, one step at a time. Say: Pause the video. Do this step with me. Mistakes are normal.
Scene 4 (1:40) — Visual: checklist ticks appearing one by one. Say: Tick each task only after you do it. You know your email address and how to protect your account.
On-screen text: Watch. Pause. Do it. Tick it.
Captions: turn captions on. Read along if the sound is off.

DO IT NOW — YOUR TASK CHECKLIST
[ ] Check you can open your email inbox
[ ] Write your email address in your notebook (not your password)
[ ] Turn on screen lock on your phone
[ ] Promise: I will never share my password or code

IF YOU GET STUCK
Stop. Breathe. Read the last step again slowly. Search the exact words on your screen. Ask in the community with a screenshot of the problem (hide passwords and codes). Getting stuck is part of learning, not failure.

YOU DID IT
You know your email address and how to protect your account.

CHECK YOURSELF
1. Can you explain today's main idea to a friend in one sentence?
2. Did you tick every task only after doing it?
3. What will you practise again tomorrow for 10 minutes?
TXT,
                ],
                [
                    'title' => 'Typing, searching, and asking good questions',
                    'minutes' => 20,
                    'body' => <<<'TXT'
START HERE
You do not need any tech knowledge for this lesson. Read slowly. Do each task before you move on. If a word is new, check WORDS TO KNOW.

IN SIMPLE WORDS
Good searching is a skill. Use short, clear words. Add what you want, like 'beginner', 'example', or 'step by step'.

WORDS TO KNOW
- Keyword = important word in your search
- Example = something that shows how it works
- Error = a message saying something went wrong

WATCH FIRST — VIDEO SCRIPT AND STORYBOARD
Scene 1 (0:00) — Visual: friendly presenter smiles at camera. Say: Welcome. Today is typing, searching, and asking good questions. We go slowly, together.
Scene 2 (0:20) — Visual: big simple picture of the main idea. Say: Good searching is a skill. Use short, clear words. Add what you want, like 'beginner', 'example', or 'step by step'.
Scene 3 (0:50) — Visual: hands doing the task on a phone, one step at a time. Say: Pause the video. Do this step with me. Mistakes are normal.
Scene 4 (1:40) — Visual: checklist ticks appearing one by one. Say: Tick each task only after you do it. You can find help by yourself with clear search words.
On-screen text: Watch. Pause. Do it. Tick it.
Captions: turn captions on. Read along if the sound is off.

DO IT NOW — YOUR TASK CHECKLIST
[ ] Search: how to create a folder on my phone
[ ] Open two results and compare them
[ ] Write one thing you learned in your notebook
[ ] Search one question you truly have

IF YOU GET STUCK
Stop. Breathe. Read the last step again slowly. Search the exact words on your screen. Ask in the community with a screenshot of the problem (hide passwords and codes). Getting stuck is part of learning, not failure.

YOU DID IT
You can find help by yourself with clear search words.

CHECK YOURSELF
1. Can you explain today's main idea to a friend in one sentence?
2. Did you tick every task only after doing it?
3. What will you practise again tomorrow for 10 minutes?
TXT,
                ],
                [
                    'title' => 'How websites and apps really work',
                    'minutes' => 20,
                    'body' => <<<'TXT'
START HERE
You do not need any tech knowledge for this lesson. Read slowly. Do each task before you move on. If a word is new, check WORDS TO KNOW.

IN SIMPLE WORDS
A website has three main parts. HTML is the body (words and pictures). CSS is the clothes (colours and layout). JavaScript is the movement (buttons that do things).

WORDS TO KNOW
- HTML = structure, like bones
- CSS = style, like clothes
- JavaScript = action, like muscles moving

WATCH FIRST — VIDEO SCRIPT AND STORYBOARD
Scene 1 (0:00) — Visual: friendly presenter smiles at camera. Say: Welcome. Today is how websites and apps really work. We go slowly, together.
Scene 2 (0:20) — Visual: big simple picture of the main idea. Say: A website has three main parts. HTML is the body (words and pictures). CSS is the clothes (colours and layout). JavaScript is the movement (buttons that do things).
Scene 3 (0:50) — Visual: hands doing the task on a phone, one step at a time. Say: Pause the video. Do this step with me. Mistakes are normal.
Scene 4 (1:40) — Visual: checklist ticks appearing one by one. Say: Tick each task only after you do it. You can explain the three parts of a website in simple words.
On-screen text: Watch. Pause. Do it. Tick it.
Captions: turn captions on. Read along if the sound is off.

DO IT NOW — YOUR TASK CHECKLIST
[ ] Open any website
[ ] Point to words or pictures (HTML)
[ ] Point to colours and spacing (CSS)
[ ] Tap a button that changes something (JavaScript)

IF YOU GET STUCK
Stop. Breathe. Read the last step again slowly. Search the exact words on your screen. Ask in the community with a screenshot of the problem (hide passwords and codes). Getting stuck is part of learning, not failure.

YOU DID IT
You can explain the three parts of a website in simple words.

CHECK YOURSELF
1. Can you explain today's main idea to a friend in one sentence?
2. Did you tick every task only after doing it?
3. What will you practise again tomorrow for 10 minutes?
TXT,
                ],
                [
                    'title' => 'Your first tiny project',
                    'minutes' => 20,
                    'body' => <<<'TXT'
START HERE
You do not need any tech knowledge for this lesson. Read slowly. Do each task before you move on. If a word is new, check WORDS TO KNOW.

IN SIMPLE WORDS
Learning becomes real when you make something. Today you make a one-page 'About Me' note. It does not need to be perfect. Finished is better than perfect.

WORDS TO KNOW
- Project = something you build to show your skill
- Draft = first try, allowed to be rough
- Portfolio = collection of your best work

WATCH FIRST — VIDEO SCRIPT AND STORYBOARD
Scene 1 (0:00) — Visual: friendly presenter smiles at camera. Say: Welcome. Today is your first tiny project. We go slowly, together.
Scene 2 (0:20) — Visual: big simple picture of the main idea. Say: Learning becomes real when you make something. Today you make a one-page 'About Me' note. It does not need to be perfect. Finished is better than perfect.
Scene 3 (0:50) — Visual: hands doing the task on a phone, one step at a time. Say: Pause the video. Do this step with me. Mistakes are normal.
Scene 4 (1:40) — Visual: checklist ticks appearing one by one. Say: Tick each task only after you do it. You finished your first project. Keep it; you will improve it later.
On-screen text: Watch. Pause. Do it. Tick it.
Captions: turn captions on. Read along if the sound is off.

DO IT NOW — YOUR TASK CHECKLIST
[ ] Write your name and one goal
[ ] Write three things you are learning
[ ] Add one photo or drawing if you can
[ ] Save it in My Tech Learning folder

IF YOU GET STUCK
Stop. Breathe. Read the last step again slowly. Search the exact words on your screen. Ask in the community with a screenshot of the problem (hide passwords and codes). Getting stuck is part of learning, not failure.

YOU DID IT
You finished your first project. Keep it; you will improve it later.

CHECK YOURSELF
1. Can you explain today's main idea to a friend in one sentence?
2. Did you tick every task only after doing it?
3. What will you practise again tomorrow for 10 minutes?
TXT,
                ],
                [
                    'title' => 'Choose your next path',
                    'minutes' => 20,
                    'body' => <<<'TXT'
START HERE
You do not need any tech knowledge for this lesson. Read slowly. Do each task before you move on. If a word is new, check WORDS TO KNOW.

IN SIMPLE WORDS
Now choose one path and stay with it for 30 days. Websites (HTML/CSS), then JavaScript, is a friendly first path. Small daily practice beats one long day.

WORDS TO KNOW
- Path = order of courses to follow
- Practice = doing, not only watching
- Consistency = showing up again and again

WATCH FIRST — VIDEO SCRIPT AND STORYBOARD
Scene 1 (0:00) — Visual: friendly presenter smiles at camera. Say: Welcome. Today is choose your next path. We go slowly, together.
Scene 2 (0:20) — Visual: big simple picture of the main idea. Say: Now choose one path and stay with it for 30 days. Websites (HTML/CSS), then JavaScript, is a friendly first path. Small daily practice beats one long day.
Scene 3 (0:50) — Visual: hands doing the task on a phone, one step at a time. Say: Pause the video. Do this step with me. Mistakes are normal.
Scene 4 (1:40) — Visual: checklist ticks appearing one by one. Say: Tick each task only after you do it. You have a plan, a time, and a next course. You are ready.
On-screen text: Watch. Pause. Do it. Tick it.
Captions: turn captions on. Read along if the sound is off.

DO IT NOW — YOUR TASK CHECKLIST
[ ] Pick your next course: HTML and CSS
[ ] Choose 30 minutes a day for learning
[ ] Tell one friend your goal
[ ] Start lesson one today, even for 10 minutes

IF YOU GET STUCK
Stop. Breathe. Read the last step again slowly. Search the exact words on your screen. Ask in the community with a screenshot of the problem (hide passwords and codes). Getting stuck is part of learning, not failure.

YOU DID IT
You have a plan, a time, and a next course. You are ready.

CHECK YOURSELF
1. Can you explain today's main idea to a friend in one sentence?
2. Did you tick every task only after doing it?
3. What will you practise again tomorrow for 10 minutes?
TXT,
                ],
            ],
            'quiz' => [
                [
                    'question' => 'What is an app?',
                    'options' => [
                        'A tool on your device',
                        'A type of food',
                        'A password',
                    ],
                    'correct_option' => 0,
                    'explanation' => 'An app is a tool, like a browser or WhatsApp.',
                ],
                [
                    'question' => 'A folder is most like…',
                    'options' => [
                        'A school bag holding items',
                        'A secret code',
                        'A website colour',
                    ],
                    'correct_option' => 0,
                    'explanation' => 'A folder holds files, like a bag holds books.',
                ],
                [
                    'question' => 'Your browser is used to…',
                    'options' => [
                        'Visit websites',
                        'Charge your phone',
                        'Hide your email',
                    ],
                    'correct_option' => 0,
                    'explanation' => 'The browser is your vehicle for visiting websites.',
                ],
                [
                    'question' => 'Someone asks for your OTP code. You should…',
                    'options' => [
                        'Share it quickly',
                        'Never share it',
                        'Post it online',
                    ],
                    'correct_option' => 1,
                    'explanation' => 'Codes and passwords are secret keys. Never share them.',
                ],
                [
                    'question' => 'Good search words are…',
                    'options' => [
                        'Short and clear',
                        'Very long stories',
                        'Only emojis',
                    ],
                    'correct_option' => 0,
                    'explanation' => 'Short, clear keywords find better help.',
                ],
                [
                    'question' => 'CSS is most like…',
                    'options' => [
                        'Bones',
                        'Clothes and colours',
                        'A password',
                    ],
                    'correct_option' => 1,
                    'explanation' => 'CSS is style: colours, spacing, layout.',
                ],
                [
                    'question' => 'A draft is…',
                    'options' => [
                        'A first try that can be rough',
                        'A final exam',
                        'A broken phone',
                    ],
                    'correct_option' => 0,
                    'explanation' => 'Drafts are allowed to be rough. Finished beats perfect.',
                ],
                [
                    'question' => 'Best way to learn tech is…',
                    'options' => [
                        'Small practice often',
                        'Only watching for months',
                        'Waiting to feel ready',
                    ],
                    'correct_option' => 0,
                    'explanation' => 'Small daily practice builds real skill.',
                ],
            ],
        ];
    }
}

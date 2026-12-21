<?php

namespace Database\Seeders\Courses;

class CommunicationCourse
{
    public static function definition(): array
    {
        return [
            'title' => 'Communication that gets your work approved',
            'summary' => 'Write status updates, help requests, review replies, documentation, and presentations that busy reviewers can understand, trust, and approve quickly.',
            'description' => 'Good code can still stall when nobody can tell what changed, what is blocked, or what decision is needed. This beginner course teaches the everyday writing developers use at work: short status updates, precise requests for help, calm responses to code review, useful documentation, and evidence-based presentations. Every lesson includes a before-and-after example, a reusable template, a practical exercise, and a checkpoint you can apply to your current project. By the end, you will have a small communication pack for one real piece of work: an update, a help request, a review response, a README section, and a five-minute presentation outline.',
            'level' => 'beginner',
            'skill' => 'Technical Writing',
            'modules' => [
                [
                    'title' => 'Make your progress easy to follow',
                    'lessons' => [
                        [
                            'title' => 'Write the status update people read',
                            'minutes' => 40,
                            'body' => <<<'TEXT'
OBJECTIVE
[diagram:/images/lessons/communication-loop.svg|Communication loop: update, review, revise, approve]

By the end of this lesson, you will be able to write a status update of five to eight lines that tells a supervisor exactly what changed, what evidence supports it, what is blocked, and what happens next.

WHY THIS MATTERS
Supervisors and teammates rarely ignore updates because the work is unimportant. They ignore updates that force them to guess. "Still working on the login page" could mean the design is finished, the code is broken, or nothing has moved since yesterday. A clear update removes that guesswork. It also protects you: when a deadline slips because you were waiting for access, a written update shows when you raised the problem and what you needed. Over a placement, these small messages become the record of your reliability.

LEARN
A useful status update answers four questions in order. First, what is done, stated as a visible result rather than an activity. Second, what proof exists, such as a link, screenshot, test result, or merged pull request. Third, what is blocked or risky, named early instead of hidden until the deadline. Fourth, what you will do next and when. Put the most important line first, because busy readers often stop after two lines. Use plain words, one idea per line, and dates instead of "soon" or "later." Avoid reporting hours spent unless asked; results and next steps matter more. If nothing is blocked, say so briefly rather than leaving the reader to wonder.

WORKED EXAMPLE
Before: "Good afternoon sir, I have been working on the registration form since morning and I am still on it. I faced some challenges but I am trying my best. I will update you when I am done, hopefully by tomorrow."
After: "Registration form update: the form now validates email and password and shows error messages under each field. Proof: short screen recording attached; three test cases pass. Blocked: I need the approved list of departments for the dropdown. Next: once I receive it, I will wire the dropdown and submit the form for review by 4 p.m. tomorrow."
The second version is shorter, yet it carries more information. The reader knows the state of the work, can check the proof, sees the one thing they can unblock, and knows when to expect the next step.

STEP BY STEP
1. Open your notes and list what actually changed today, not what you attempted.
2. Pick the single most important result and write it as your first line.
3. Attach or link one piece of proof: a screenshot, recording, test output, or pull request.
4. Name any blocker in one sentence, including who can remove it.
5. End with your next action and a specific time or date.
6. Read the message once and delete any line that repeats another line.
7. Send it in the channel your team already uses, at the agreed time, without waiting to be chased.

EXERCISE
Take your most recent real task and write two updates for it: one for your supervisor and one for a teammate. The supervisor version should emphasise result, risk, and timing. The teammate version should add the technical detail they need to continue your work. Keep each version under eight lines. Then swap roles mentally: read each version as if you knew nothing about the task and underline anything you would have to ask about. Rewrite those parts until no questions remain.

PROJECT CHECKPOINT
Add a short "Progress log" section to your project notes or repository. Write today's update using the four-part structure and keep adding one entry per working day. By the end of the course, this log becomes raw material for your final presentation and your placement report.

COMMON MISTAKES
Reporting activity instead of results, such as "I researched authentication" with no outcome. Hiding a blocker until the deadline because you hope it will resolve itself. Writing one long paragraph that mixes progress, problems, and requests. Promising "tomorrow" without checking whether the blocker makes that impossible. Sending updates only when asked, which trains your supervisor to chase you.

RESOURCES
Plain language guidelines: https://www.plainlanguage.gov/guidelines/
Write the Docs beginner guide: https://www.writethedocs.org/guide/writing/beginners-guide-to-docs/
GitHub Markdown basics: https://docs.github.com/en/get-started/writing-on-github/getting-started-with-writing-and-formatting-on-github/basic-writing-and-formatting-syntax

DELIVERABLE
One status update of five to eight lines about your current task, containing a result, a proof link or attachment, any blocker, and a dated next step, saved in your progress log.

CHECK YOURSELF
Can a reader tell what is finished without asking you? Is there proof they can open? If you are blocked, is the exact help you need named? Does the last line say what happens next and when? Would the message still make sense if read three days from now?
TEXT,
                        ],
                        [
                            'title' => 'Ask for help so you get a real answer',
                            'minutes' => 45,
                            'body' => <<<'TEXT'
OBJECTIVE
By the end of this lesson, you will be able to ask a technical question that contains enough context, evidence, and precision for someone to answer it in one reply instead of starting a long guessing conversation.

WHY THIS MATTERS
"Please, my code is not working" puts all the work on the helper. They must ask what you expected, what happened, what you tried, and where the code is, and each round of questions can cost hours. In a busy team, vague questions quietly sink to the bottom of the pile. A well-built question respects the helper's time and dramatically raises your chance of a fast, correct answer. It also helps you: writing down what you expected and what actually happened often reveals the bug before you even send the message.

LEARN
A strong help request has five parts. A specific title that names the problem, not your feelings about it. The goal: what you are trying to achieve in one sentence. The expected behaviour and the actual behaviour, stated separately. The evidence: the exact error message, the smallest piece of code that shows the problem, and the steps to reproduce it. Finally, what you already tried, so nobody suggests it again. Share text, not screenshots of code, because text can be searched and copied. Remove passwords, tokens, and private data before posting. Ask one question per message; if you have three problems, send three messages or rank them. End by stating what kind of answer you need, such as a pointer to documentation or a review of your approach.

WORKED EXAMPLE
Before: "Hello everyone, please I need help. My form is not submitting and I have been stuck since yesterday. I have tried everything. What should I do?"
After: "Title: Laravel form returns 419 Page Expired on submit. Goal: save a new student record from the registration form. Expected: the record is saved and I am redirected to the list page. Actual: submitting shows a 419 error page. Evidence: the form uses POST and includes the CSRF token field; the error appears only after I stay on the page for a few minutes. Tried: clearing the browser cache and regenerating the application key; neither changed it. Question: is this a session lifetime setting, and where should I check first?"
The second message can be answered immediately because the helper can see the symptom, the conditions, and the dead ends already explored.

STEP BY STEP
1. Reproduce the problem once more and note the exact steps that trigger it.
2. Copy the full error message as text, including any file names and line numbers.
3. Reduce the code to the smallest example that still fails.
4. Write expected versus actual behaviour in two separate sentences.
5. List what you tried and what each attempt changed, even if the answer is nothing.
6. Check the message for secrets and remove them.
7. Post it in the right channel with a specific title, then stay available to answer follow-up questions.
8. When solved, reply with the solution so the thread helps the next person.

EXERCISE
Find a problem you solved recently and rewrite it as a help request you could have sent at the start. Include the title, goal, expected and actual behaviour, evidence, and attempts. Then ask a friend or classmate to read only the message and tell you what they would try first. If their first idea is something you had already ruled out, your "tried" section needs work.

PROJECT CHECKPOINT
Create a "Questions and answers" note for your project. Record one real question using the five-part structure, and when it is answered, add the solution underneath. This note becomes documentation your team can search later.

COMMON MISTAKES
Posting a screenshot of an error instead of searchable text. Saying "I tried everything" without listing anything. Asking three unrelated questions in one message. Omitting the environment, such as the framework version or browser, when it matters. Disappearing after asking, so follow-up questions go unanswered. Sharing real passwords or API keys in code samples.

RESOURCES
How to ask a good question: https://stackoverflow.com/help/how-to-ask
Minimal reproducible example: https://stackoverflow.com/help/minimal-reproducible-example
GitHub issue communication guide: https://docs.github.com/en/issues/tracking-your-work-with-issues/creating-an-issue

DELIVERABLE
One complete help request about a real current or recent problem, using the five-part structure, saved in your questions-and-answers note with space for the solution.

CHECK YOURSELF
Does your title name the problem precisely? Could someone reproduce the issue from your steps alone? Did you separate expected from actual behaviour? Did you list what you tried? Is the message free of secrets and screenshots of code?
TEXT,
                        ],
                    ],
                ],
                [
                    'title' => 'Work well with reviewers',
                    'lessons' => [
                        [
                            'title' => 'Receive code review professionally',
                            'minutes' => 50,
                            'body' => <<<'TEXT'
OBJECTIVE
By the end of this lesson, you will be able to respond to code review comments calmly and usefully: understanding each comment, making or respectfully questioning changes, and closing every thread with a clear outcome.

WHY THIS MATTERS
Code review is where much of your professional reputation is built. Reviewers remember two kinds of authors: those who make review easy and those who make it a battle. Defending every line, ignoring comments, or silently pushing changes without replies slows approval and signals that working with you is costly. The opposite approach, treating comments as information about the code rather than judgement of you, gets work merged faster and teaches you standards you cannot learn alone. Every senior developer you admire has had code sent back many times; what separates them is how they respond.

LEARN
Start by reading all comments before replying to any of them, so you see the whole picture instead of reacting to the first criticism. Sort comments into three groups: clear fixes you agree with, questions that need clarification, and suggestions you believe are wrong or costly. Fix the first group and reply briefly, for example "Done, renamed in the latest commit." For questions, answer directly and add the explanation to the code or documentation if the next reader would ask the same thing. For disagreements, respond with evidence, not preference: explain the constraint, link the requirement, or propose a small test. Never argue about taste when a team style guide already settles it. If a comment stings, wait before replying; a response written in frustration usually has to be rewritten anyway. Thank reviewers for catches that prevented real bugs, specifically rather than generally.

WORKED EXAMPLE
Reviewer comment: "This function does three things and the name does not match any of them. Also, what happens if the email already exists?"
Weak reply: "That is how I was taught to write it and it works on my machine. The email case will not happen because users will be careful."
Professional reply: "You are right on both points. I have split it into validateStudent() and saveStudent(), and the duplicate-email case now returns a validation error instead of crashing. I added a test for that case. Could you check the naming in the new version when you have a moment?"
The professional reply acknowledges, acts, adds proof, and invites a focused re-check. It also turns a criticism into evidence of growth.

STEP BY STEP
1. Read every comment fully before touching the code.
2. Label each comment: fix, clarify, or discuss.
3. Make all agreed fixes, ideally in small commits that map to comments.
4. Reply to each thread stating what changed, or asking your clarifying question.
5. For disagreements, present evidence and a proposed alternative, then let the reviewer decide.
6. Re-run tests and mention the result in a summary comment.
7. Request re-review with a short note listing what changed since the last version.
8. After merging, note one lesson from the review in your project log.

EXERCISE
Take a piece of your own older code and review it as if a stranger wrote it. Write at least five comments, including one about naming, one about an unhandled edge case, and one about readability. Then switch roles and reply to each comment professionally, making the fixes you agree with. Notice which comments feel personal even though you wrote them yourself; that feeling is normal, and practising on your own code builds the pause you need with real reviewers.

PROJECT CHECKPOINT
On your current project, ensure every open review thread on your latest pull request has a reply and an outcome: fixed, clarified, or discussed with evidence. If you have no pull request yet, open one for a small change and ask a teammate to review it.

COMMON MISTAKES
Replying defensively to the first comment before reading the rest. Marking threads resolved without replying or changing anything. Making a huge unrelated rewrite that forces the reviewer to start over. Arguing from preference when a style guide or requirement already decides. Taking a comment about code as a comment about your worth. Forgetting to re-request review, leaving finished work waiting for days.

RESOURCES
Google engineering practices, handling review comments: https://google.github.io/eng-practices/review/developer/handling-comments.html
Google engineering practices, small pull requests: https://google.github.io/eng-practices/review/developer/small-cls.html
GitHub pull request reviews: https://docs.github.com/en/pull-requests/collaborating-with-pull-requests/reviewing-changes-in-pull-requests/about-pull-request-reviews

DELIVERABLE
A reviewed pull request, or a self-review exercise, where every comment has a professional reply and a visible outcome, plus one lesson from the review written in your project log.

CHECK YOURSELF
Did you read all comments before replying? Does every thread show what changed or what was decided? Were disagreements supported by evidence rather than preference? Did you summarise changes when requesting re-review? Can you name one thing the review taught you?
TEXT,
                        ],
                    ],
                ],
                [
                    'title' => 'Show your work with proof',
                    'lessons' => [
                        [
                            'title' => 'Document what you built',
                            'minutes' => 55,
                            'body' => <<<'TEXT'
OBJECTIVE
By the end of this lesson, you will be able to write documentation that lets a new teammate run, understand, and safely change your project without needing to find you and ask.

WHY THIS MATTERS
Undocumented work has a short life. When you finish a placement or move to another task, the next person must either reverse-engineer your code or rebuild it. Supervisors know this, so a clear README often counts as much as the feature itself when your work is assessed. Documentation also helps you: writing setup steps exposes missing pieces, such as an environment variable you forgot to mention, while you can still fix them. Good documentation is not long documentation. It is the smallest set of accurate pages that answers the questions readers actually bring.

LEARN
Most projects need four kinds of documentation, and mixing them up confuses readers. A README orients: what the project is, who it is for, and how to run it. How-to guides solve one task, such as deploying or resetting a password. Reference material lists exact facts, such as API endpoints or configuration options. Explanations discuss why decisions were made. Write for a specific reader at a specific moment: a new developer on their first day needs installation steps in order, with expected results, not architecture theory. Use headings that match reader questions, short paragraphs, and code blocks for commands. Test every instruction by following it yourself on a clean setup if possible. Date or version anything that can go stale, and delete documentation that is wrong, because wrong instructions are worse than none.

WORKED EXAMPLE
Before: "This is the student portal project. It was built with Laravel and MySQL. Run the usual commands to set it up. Ask me if you have issues."
After: "Student Portal: lets students view results and download transcripts. Requirements: PHP 8.2, Composer, MySQL 8. Setup: 1) Clone the repository. 2) Copy .env.example to .env and set your database name. 3) Run composer install. 4) Run php artisan migrate --seed to create tables and a demo admin account. 5) Run php artisan serve and open the local address shown. You should see the login page; sign in with the demo account from the seeder to confirm setup worked. Common problem: a database connection error usually means the database name in .env does not exist yet."
The second version can be followed by a stranger, and its final line prevents the most predictable support question.

STEP BY STEP
1. List the five questions a new teammate would ask in their first week.
2. Draft the README with purpose, requirements, setup steps, and how to run tests.
3. Follow your own setup steps exactly, noting every place you had to guess.
4. Fix the document, not just your memory, wherever you guessed.
5. Add one how-to guide for the most common task in the project.
6. Record one important decision and its reason in a short decision note.
7. Ask a teammate to follow the README and report where they got stuck.
8. Update the documentation in the same pull request as any future code change it describes.

EXERCISE
Choose a small project or feature you built and write its README from scratch without looking at the code first. Then open the code and check every claim: versions, commands, file paths, and account details. Correct each mismatch. Finally, give the README to someone else, watch silently while they follow it, and write down every hesitation. Revise until they can finish without asking you anything.

PROJECT CHECKPOINT
Bring your current project's README up to the standard in the worked example: purpose, requirements, numbered setup, a verification step, tests, and one common problem with its fix. Commit it alongside the code it describes.

COMMON MISTAKES
Writing documentation only at the end, when details are forgotten. Assuming the reader has your machine, your accounts, or your context. Pasting commands that were never tested. Documenting every file instead of the questions readers ask. Leaving outdated instructions in place after the code changes. Ending with "ask me" instead of writing the answer down.

RESOURCES
Write the Docs guide: https://www.writethedocs.org/guide/
Diataxis documentation framework: https://diataxis.fr/
GitHub README guidance: https://docs.github.com/en/repositories/managing-your-repositorys-settings-and-features/customizing-your-repository/about-readmes
Google developer documentation style guide: https://developers.google.com/style

DELIVERABLE
An updated README for your project that a new teammate can follow unaided, plus one how-to guide or decision note, committed with the code.

CHECK YOURSELF
Could a stranger run the project using only your README? Did you test every command exactly as written? Does each heading answer a reader's question? Is anything documented that is no longer true? Would the project survive your absence for a month?
TEXT,
                        ],
                        [
                            'title' => 'Present your work with proof',
                            'minutes' => 45,
                            'body' => <<<'TEXT'
OBJECTIVE
By the end of this lesson, you will be able to present a piece of work in about five minutes so that listeners understand the problem, see evidence that your solution works, and know what you recommend next.

WHY THIS MATTERS
Presentations decide whether good work gets approved, funded, or remembered. A demo that wanders through every screen while the presenter says "and then I also did this" leaves listeners unsure what was achieved. Decision-makers approve what they can understand and verify. Showing proof, such as a live flow, test results, or before-and-after numbers you honestly measured, separates your presentation from claims anyone could make. This skill matters in placement reviews, project defences, client meetings, and job interviews, where you repeatedly have a few minutes to make your work legible.

LEARN
Structure a short presentation in four moves. First, the problem: who had it, and what it cost them, in two or three sentences. Second, your approach: what you built and the key decision you made, without narrating every file. Third, the proof: demonstrate the main flow live or with a recording, show test results, and state any honest measurement, including its limits. Fourth, the next step: what you recommend, what you need from the audience, and what happens if they approve. Prepare for failure by recording a backup demo and keeping screenshots ready. Speak to the audience's decision, not to your effort; "this saves the records office an hour per day" persuades more than "this took me three weeks." End on time, then invite questions about the decision you need.

WORKED EXAMPLE
Weak opening: "Good afternoon. My project is a student portal. I used Laravel, MySQL, HTML, CSS, and JavaScript. Let me show you all the pages I created, starting from the login page."
Strong opening: "Records staff were retyping student results from paper into spreadsheets, which took about an hour a day and introduced errors. I built a portal where results are entered once and students download their own transcripts. I will show the entry flow, the transcript a student receives, and the test results. At the end I will ask whether we should pilot it with one department next term."
The strong version gives listeners a problem, a solution, a roadmap, and a decision to prepare for, all before the first screen appears.

STEP BY STEP
1. Write the one decision or judgement you want from the audience.
2. Draft the problem in three sentences with a named user and a real cost.
3. Choose one main flow to demonstrate and remove everything that does not support it.
4. Prepare proof: a live demo, a backup recording, screenshots, and test results.
5. Rehearse aloud with a timer and cut until you finish comfortably inside the limit.
6. Prepare answers for the three hardest questions you expect, including what does not work yet.
7. Present, watch the audience rather than the screen, and close by restating your recommendation.
8. Send a short written summary with links afterwards, while the meeting is fresh.

EXERCISE
Record yourself presenting a recent project in five minutes using only your phone. Watch the recording and mark every place where you described effort instead of results, read text off the screen, or showed a feature without explaining why it matters. Re-record once, fixing the three biggest issues. Compare the two versions and note which proof moment felt most convincing; that moment should come earlier in your final presentation.

PROJECT CHECKPOINT
Assemble your course communication pack for one real project: your status update, help request, review responses, README, and a five-minute presentation outline with a backup demo or screenshots. Present it to a teammate, supervisor, or classmate and record their feedback.

COMMON MISTAKES
Opening with tools and technologies instead of the problem. Demonstrating every feature instead of the one flow that proves value. Claiming improvements without measurements, or inventing numbers you did not collect. Having no backup when the live demo fails. Hiding known limitations until someone else discovers them. Ending without a recommendation or a clear request.

RESOURCES
Google developer documentation style guide, voice and tone: https://developers.google.com/style/tone
Write the Docs, documentation principles: https://www.writethedocs.org/guide/writing/docs-principles/
GitHub, communicating on GitHub: https://docs.github.com/en/get-started/using-github/communicating-on-github

DELIVERABLE
A five-minute presentation outline for your project, a rehearsed demo with a backup recording or screenshots, and a one-paragraph written summary you can send after presenting.

CHECK YOURSELF
Can listeners state the problem after your first minute? Did you show proof rather than only describing features? Are every number and claim honestly measured? Do you have a backup if the demo fails? Did you end with a recommendation and a clear request?
TEXT,
                        ],
                    ],
                ],
                [
                    'title' => 'Capstone: present and hand over your project',
                    'lessons' => [
                        [
                            'title' => 'Capstone: present and hand over your project',
                            'minutes' => 100,
                            'body' => <<<'TEXT'
OBJECTIVE
Present your project to those who must approve or inherit it, defend your decisions, and hand over a pack letting the next person run, support and extend it without you.

WHY THIS MATTERS
Projects are judged twice: whether they work, and whether others can trust, operate and continue them. A strong handover converts private knowledge into organisational property, protects users when you are unavailable, and stops you becoming the permanent help desk. Many good projects stall because the builder demonstrates features but never transfers ownership.

LEARN
Prepare for three audiences. Decision-makers need problem, outcome, limits and the decision requested. Users need the main flow and where to get help. The next developer needs setup, architecture, deployment, securely transferred credentials, known defects and reasoning behind strange choices. Structure the talk as problem, approach, proof, limits, recommendation, handover. Show proof live, with recorded backup and screenshots. State only measurements you collected. Prepare answers on what fails, what you would redo, costs, and what breaks first at scale. The pack holds a tested README, runbook, account inventory showing where secrets live (never the secrets), performed backup/restore steps, ranked known issues and a bounded support window. Close by asking explicit acceptance: who owns it now, what remains yours, by when.

WORKED EXAMPLE
Weak close: "That is my project, it works, please let me know if you need anything at any time."
Strong close: "The portal removes the daily retyping step for records staff; you saw entry, transcript download and the test results. Two limits remain: bulk import is manual, and password reset needs an admin. The handover pack contains the tested README, runbook, account inventory and known-issues list, and I restored last night's backup on a scratch server to prove recovery works. I recommend piloting with one department next term. I need your approval today; I will support the pilot for two weeks while the department's nominee shadows fixes, then ownership transfers fully."
Value, limits, evidence, ownership, dated decision: under a minute.

STEP BY STEP
1. Name the decision or acceptance needed, and who can give it.
2. Build the talk: problem, approach, proof, limits, recommendation. Rehearse; record a backup demo.
3. Assemble the pack: README, runbook, account inventory, backups, known issues.
4. Test setup and restore from the pack alone, ideally via another person.
5. Prepare honest answers on limits, costs and risks; present and invite challenge.
6. Send a same-day summary confirming ownership, support window and next steps.

EXERCISE
Swap projects with a classmate. Using only their pack, set it up, do one runbook task, list every guess, then present it back in three minutes. Gaps are pack defects; fix yours the same way.

PROJECT CHECKPOINT
Complete means your log, help requests, review responses, README, presentation and handover tell one consistent story, and someone else has run the project from the pack unaided.

COMMON MISTAKES
Demonstrating every screen instead of the flow that proves value. Hiding limitations until question time destroys trust. Writing passwords into the handover document creates a security incident. Promising unlimited support makes you permanent owner. Ending without asking who accepts the work leaves ownership, and blame, ambiguous.

RESOURCES
Write the Docs guide: https://www.writethedocs.org/guide/
Diataxis documentation framework: https://diataxis.fr/
Google developer documentation style guide: https://developers.google.com/style
Plain language guidelines: https://www.plainlanguage.gov/guidelines/

DELIVERABLE
A rehearsed presentation with backup demo, the complete handover pack, known issues ranked by impact, and a same-day written summary confirming acceptance, ownership, support window and agreed next steps.

CHECK YOURSELF
Can each audience state what they must decide or own? Did you show proof and name limits before being asked? Could a stranger set up, restore and support the project from your pack alone? Are secrets transferred securely and nowhere written down? Who owns the project tomorrow, agreed in writing?
TEXT,
                        ],
                    ],
                ],
            ],
            'quiz' => [
                [
                    'question' => 'Which opening line makes the strongest status update?',
                    'options' => [
                        'I have been very busy working hard on the form since morning.',
                        'The registration form now validates email and password; proof is attached.',
                        'The form is almost done, hopefully it will be ready soon.',
                        'Please find attached my update for today, thank you.',
                    ],
                    'correct_index' => 1,
                    'explanation' => 'A strong update leads with a visible result and offers proof. The other options report effort, vague hope, or politeness, none of which tells the reader what actually changed.',
                ],
                [
                    'question' => 'You are blocked waiting for database access and the deadline is Friday. What should your update do?',
                    'options' => [
                        'Wait until Thursday in case access arrives on its own.',
                        'Name the blocker now, say who can remove it, and give the next step once it clears.',
                        'Promise Friday anyway so the supervisor stays calm.',
                        'Report extra hours worked to show commitment.',
                    ],
                    'correct_index' => 1,
                    'explanation' => 'Blockers are most useful when raised early, while there is still time to act. Naming the blocker and its owner lets your supervisor unblock you, and it creates a written record that you escalated in time.',
                ],
                [
                    'question' => 'Which title best helps someone answer your technical question?',
                    'options' => [
                        'Please help me, urgent problem with my code',
                        'I have tried everything and nothing works',
                        'Laravel form returns 419 Page Expired after a few minutes idle',
                        'Question about my final year project',
                    ],
                    'correct_index' => 2,
                    'explanation' => 'A specific title names the technology, the symptom, and the condition that triggers it. Helpers can immediately judge whether they know the area, and future readers can find the thread by searching the error.',
                ],
                [
                    'question' => 'Why list what you already tried when asking for help?',
                    'options' => [
                        'To prove you are not lazy.',
                        'So helpers do not suggest dead ends you have already ruled out.',
                        'To make the message look longer and more serious.',
                        'Because every forum requires at least three attempts.',
                    ],
                    'correct_index' => 1,
                    'explanation' => 'Listing attempts saves everyone time. It prevents repeated suggestions, narrows the likely cause, and shows which parts of the system have already been eliminated from suspicion.',
                ],
                [
                    'question' => 'A reviewer says your function is confusing and misses an edge case. What is the most professional first move?',
                    'options' => [
                        'Reply immediately explaining why your approach is correct.',
                        'Read all comments first, then fix, clarify, or discuss each with evidence.',
                        'Rewrite the whole file so the comment no longer applies.',
                        'Resolve the thread silently and push new code.',
                    ],
                    'correct_index' => 1,
                    'explanation' => 'Reading everything first stops you reacting to one comment out of context. Sorting comments into fixes, clarifications, and discussions, then answering each with action or evidence, is what makes review fast and pleasant.',
                ],
                [
                    'question' => 'You disagree with a review suggestion. Which reply is strongest?',
                    'options' => [
                        'I prefer my way; it looks cleaner to me.',
                        'That is how I was taught, so I will keep it.',
                        'The requirement asks for offline support, which this approach provides; here is the link and a test. Happy to change if we drop that requirement.',
                        'Fine, I will change it, but it will break later.',
                    ],
                    'correct_index' => 2,
                    'explanation' => 'Evidence beats preference. Linking the requirement and showing a test lets the reviewer judge the trade-off, and offering to change if the requirement changes keeps the discussion about the product, not about winning.',
                ],
                [
                    'question' => 'What is the main job of a project README?',
                    'options' => [
                        'To describe every file in the repository.',
                        'To orient a new reader: what the project is, its requirements, and how to run and verify it.',
                        'To record the author\'s learning journey in detail.',
                        'To replace the need for code comments entirely.',
                    ],
                    'correct_index' => 1,
                    'explanation' => 'A README serves a newcomer at a specific moment: understanding the purpose and getting the project running. Exhaustive file lists and personal journals belong elsewhere, and stale detail actively misleads.',
                ],
                [
                    'question' => 'Your setup instructions worked on your laptop. What is the best next step before sharing them?',
                    'options' => [
                        'Publish immediately; your machine proves they are correct.',
                        'Add more screenshots so the steps look complete.',
                        'Follow the steps exactly as written, ideally on a clean setup, and fix every place you had to guess.',
                        'Ask readers to message you if anything is unclear.',
                    ],
                    'correct_index' => 2,
                    'explanation' => 'Your laptop hides missing steps because tools and settings are already in place. Testing the instructions literally, and repairing each guess point in the document, is what makes them work for a stranger.',
                ],
                [
                    'question' => 'Which opening best sets up a five-minute project presentation?',
                    'options' => [
                        'I used Laravel, MySQL, HTML, CSS, and JavaScript for this project.',
                        'Let me show you every page I created, starting with login.',
                        'Staff retyped results for an hour a day; I built a portal that removes that step, and I will show the flow and test results.',
                        'This project took me three weeks of hard work.',
                    ],
                    'correct_index' => 2,
                    'explanation' => 'Listeners approve what they understand. Naming the user, the cost of the problem, your solution, and the proof you will show gives them a reason to care before the first screen appears.',
                ],
                [
                    'question' => 'Your live demo fails during a presentation. What does good preparation look like?',
                    'options' => [
                        'Apologise repeatedly and end the presentation early.',
                        'Switch to your backup recording or screenshots and continue with the same story.',
                        'Blame the venue network and reschedule.',
                        'Open the code editor and debug in front of the audience.',
                    ],
                    'correct_index' => 1,
                    'explanation' => 'Demo failures are predictable, so preparation includes a recorded backup and screenshots. Switching calmly keeps the audience focused on the problem, the proof, and your recommendation instead of the failure.',
                ],
            ],
        ];
    }
}

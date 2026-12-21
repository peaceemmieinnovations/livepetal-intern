<?php

namespace Database\Seeders\Courses;

class GitCourse
{
    public static function definition(): array
    {
        return [
            'title' => 'Version control with Git for beginners',
            'summary' => 'Learn Git from your first commit to branching, pull requests, fixing mistakes, and working confidently with a remote team.',
            'description' => 'A practical, beginner-friendly introduction to version control with Git. You will set up a repository, make and inspect commits, work on branches, open pull requests for code review, recover safely from common mistakes, and collaborate through a remote such as GitHub. Every lesson uses real commands, a worked example, and a small project checkpoint so you build a portfolio-ready repository as you learn.',
            'level' => 'beginner',
            'skill' => 'Git',
            'modules' => [
                [
                    'title' => 'Why version control exists',
                    'minutes' => 35,
                    'body' => <<<'TXT'
OBJECTIVE
[diagram:/images/lessons/git-flow.svg|Git flow: working tree to staging to commit to remote, with branching and merging]

By the end of this lesson you will be able to explain, in your own words, what version control does, why teams use Git, and how a repository, a commit, and a working directory relate to each other. You will also install or confirm Git on your computer and configure your name and email.

WHY THIS MATTERS
Without version control, people copy folders and rename files like final, final-v2, and final-really-final. That approach breaks as soon as two people edit the same file, a change introduces a bug, or you need to know who changed a line and why. Git records a history of snapshots of your project, so you can compare versions, undo mistakes, work in parallel, and prove what changed. Employers expect this skill because almost every software team stores code this way.

LEARN
Git is a distributed version control system. Distributed means every clone contains the full history, not only the latest files, so you can commit and inspect history offline. A repository, often shortened to repo, is a project folder plus a hidden .git directory where Git stores history. Your working directory holds the files you edit. The staging area, also called the index, is where you prepare exactly what goes into the next commit. A commit is a saved snapshot with a message, an author, a time, and a unique hash identifier. Git tracks content, so it can show line-by-line differences between versions. GitHub, GitLab, and Bitbucket are hosting services for remote repositories; they are not Git itself, although they add collaboration features such as pull requests.

WORKED EXAMPLE
Check your installation and set your identity. Use your own name and the email you will use with your hosting account.
    git --version
    git config --global user.name "Your Name"
    git config --global user.email "you@example.com"
    git config --global init.defaultBranch main
    git config --list
The first command prints a version number if Git is installed. The next two commands are recorded on commits you create, which is why accuracy matters. Setting the default branch to main matches the current convention on GitHub. Listing your configuration lets you confirm the values before you start a project.

STEP BY STEP
1. Open a terminal. On Windows you can use Git Bash, PowerShell, or Windows Terminal. On macOS or Linux, open Terminal.
2. Run git --version. If the command is not found, install Git from git-scm.com and reopen the terminal.
3. Configure your name and email with the commands in the worked example.
4. Create a practice folder and move into it.
5. Run git init to turn that folder into a repository.
6. Run git status and read the output slowly. Notice that Git reports the current branch and whether anything is ready to commit.
7. Create a README file, then run git status again to see the untracked file.

EXERCISE
Create a folder called git-practice, initialise it as a repository, and add a README.md that introduces you and one project you want to build. Run git status before and after creating the file and write down what changed in the output. Do not worry about committing yet; the next lesson covers that in detail.

PROJECT CHECKPOINT
Your course project is a personal portfolio or practice repository that will grow across all six lessons. Today it only needs a folder, Git initialised inside it, and a README. Keep this same repository for every checkpoint so your history tells a clear story.

COMMON MISTAKES
A common mistake is initialising Git in your home folder or in a parent folder containing many unrelated projects, which makes Git track far more than intended. Always check where you are before running git init. Another mistake is confusing Git with GitHub: Git is the tool on your computer, while GitHub is one place to host a remote copy. Finally, do not edit or delete the hidden .git folder by hand; it contains your history.

RESOURCES
Official Git documentation: https://git-scm.com/docs
Pro Git book, getting started: https://git-scm.com/book/en/v2/Getting-Started-About-Version-Control
GitHub introduction to Git: https://docs.github.com/en/get-started/using-git/about-git

DELIVERABLE
A local git-practice repository containing a README.md, with Git configured under your correct name and email, and a short note explaining the difference between Git and GitHub.

CHECK YOURSELF
1. What problem does version control solve that copying folders does not?
2. What are the three areas files move through before becoming part of history?
3. Why does every clone containing full history matter when you are offline?
TXT,
                ],
                [
                    'title' => 'Committing your first changes',
                    'minutes' => 45,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you will stage files, write clear commit messages, inspect differences before committing, and read your project history with confidence. You will understand the difference between modifying, staging, and committing a change.

WHY THIS MATTERS
Commits are the building blocks of collaboration. A small, well-described commit is easy to review, easy to revert, and easy to find months later when a bug appears. A huge commit that mixes a new feature, formatting changes, and a bug fix is hard to review and risky to undo. Learning to stage deliberately and describe intent clearly is what separates a tidy history from a confusing one, and reviewers notice it immediately.

LEARN
When you edit a tracked file, Git sees it as modified. Staging with git add marks a specific version of a file for the next commit. Committing records the staged snapshot permanently in history. This two-step design lets you split work into logical commits even if you edited several files at once. Use git status to see what is modified, staged, or untracked. Use git diff to see unstaged changes and git diff --staged to review exactly what you are about to commit. A good commit message has a short imperative summary, such as Add contact section, and, when needed, a body explaining why the change was made. Use git log --oneline to see compact history and git show to inspect one commit.

WORKED EXAMPLE
Stage and commit the README from the previous lesson, then make a second small change.
    git status
    git add README.md
    git diff --staged
    git commit -m "Add project README"
    git log --oneline
Now edit README.md to add a section listing skills you are learning, review the difference, and commit again.
    git diff
    git add README.md
    git commit -m "List skills in README"
    git log --oneline
Notice that each commit has its own hash and message. The second commit builds on the first, forming a chain you can inspect at any time.

STEP BY STEP
1. Open your git-practice repository in a terminal and run git status.
2. Edit README.md or create a simple index.html file.
3. Run git diff to read every changed line before staging.
4. Stage only the file or files that belong to one logical change with git add followed by the file name.
5. Run git diff --staged to confirm the staged snapshot is correct and contains nothing accidental.
6. Commit with a short, imperative message describing what the change does.
7. Run git log --oneline and git status to confirm a clean working directory.
8. Repeat with a second small change so you have at least two commits.

EXERCISE
Make three separate commits: one adding an about section, one adding a projects section, and one fixing a typo or improving wording. Each commit should touch a clear, single purpose. Afterwards, run git show on the middle commit and explain what it changed without looking at the current file.

PROJECT CHECKPOINT
Your practice repository now has a real history of at least three commits with meaningful messages. This history becomes evidence of steady progress, and later lessons will branch from it, review it, and push it to a remote.

COMMON MISTAKES
Using git add . without checking status can stage temporary files, secrets, or unrelated edits. Prefer staging named files while you are learning, and always review the staged diff. Vague messages such as update, fix, or changes tell a reviewer nothing; say what changed. Another mistake is committing passwords or API keys. Once a secret enters history, removing it is difficult, so keep secrets out and use a .gitignore file for files that should never be tracked, such as .env.

RESOURCES
Recording changes to the repository: https://git-scm.com/book/en/v2/Git-Basics-Recording-Changes-to-the-Repository
git add documentation: https://git-scm.com/docs/git-add
git commit documentation: https://git-scm.com/docs/git-commit

DELIVERABLE
A repository with at least three small, clearly messaged commits, a clean git status, and a .gitignore file that ignores .env and common temporary files.

CHECK YOURSELF
1. Why does Git have a staging area instead of committing every edit automatically?
2. What is the difference between git diff and git diff --staged?
3. What makes a commit message useful to a future reviewer?
TXT,
                ],
                [
                    'title' => 'Branching without fear',
                    'minutes' => 50,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you will create, switch between, and merge branches, and you will understand that a branch is a lightweight pointer to a commit rather than a copy of your whole project. You will also recognise and resolve a simple merge conflict.

WHY THIS MATTERS
Branches let you try an idea, fix a bug, or build a feature without disturbing the stable version of your project. Teams rely on this constantly: the main branch stays releasable while work happens elsewhere. Beginners often fear branching because they imagine it is complicated or dangerous. In Git, creating a branch is cheap and fast, and learning it early prevents the habit of committing unfinished experiments directly to main.

LEARN
A branch is a movable label pointing at a commit. HEAD indicates which branch you are currently on. When you commit, the current branch label moves forward. Creating a branch does not copy files; it simply adds a new pointer. Switching branches updates your working directory to match that branch snapshot, so files may appear or disappear, which is normal. Merging combines the history of two branches. If the branches changed different parts, Git often merges automatically. If both changed the same lines differently, Git stops and marks a conflict for you to resolve manually. Short-lived, descriptively named branches such as feature/contact-form or fix/header-spacing are easier to review and delete after merging.

WORKED EXAMPLE
Create a branch for a new section, commit on it, then merge it back into main.
    git switch main
    git switch -c feature/projects-section
    git branch
Edit README.md or index.html on this branch, then stage and commit.
    git add README.md
    git commit -m "Add projects section"
    git switch main
    git merge feature/projects-section
    git log --oneline --graph --all
The graph view shows how the branch diverged and merged. After a successful merge, you can delete the branch label with git branch -d feature/projects-section because its commits are now part of main.

STEP BY STEP
1. Make sure git status is clean before switching branches, so unfinished work is not carried across unexpectedly.
2. Create and switch to a new branch with git switch -c followed by a descriptive name.
3. Make one focused change and commit it on that branch.
4. Switch back to main and confirm the change is not there yet.
5. Merge the branch into main and read Git output carefully.
6. Run git log --oneline --graph --all to visualise the result.
7. Delete the merged branch.
8. For conflict practice, edit the same line on two branches, merge, open the conflicted file, choose the correct content, remove the conflict markers, stage, and commit.

EXERCISE
Create two branches from main. On one, add a services section. On the other, add a testimonials section. Merge both into main one at a time. Then deliberately create a small conflict by changing the same heading on two branches, resolve it, and describe which version you kept and why.

PROJECT CHECKPOINT
Your practice repository now shows at least one merged feature branch in its history graph. Keep branch names descriptive from now on, because later pull requests will use those names to communicate intent to reviewers.

COMMON MISTAKES
Committing to the wrong branch is common; run git branch or git status to check where you are before committing. Switching branches with uncommitted changes can carry those changes along or block the switch, so commit or stash work first. Leaving conflict markers such as the angle-bracket lines in a file breaks code, so search for them after resolving. Finally, long-lived branches drift far from main and become painful to merge, so keep branches small and merge often.

RESOURCES
Branches in a nutshell: https://git-scm.com/book/en/v2/Git-Branching-Branches-in-a-Nutshell
Basic branching and merging: https://git-scm.com/book/en/v2/Git-Branching-Basic-Branching-and-Merging
git switch documentation: https://git-scm.com/docs/git-switch

DELIVERABLE
A main branch containing work merged from at least two feature branches, one resolved merge conflict, and a history graph you can explain out loud.

CHECK YOURSELF
1. Why is creating a Git branch cheap compared with copying a project folder?
2. What does HEAD tell you?
3. When does Git ask you to resolve a conflict instead of merging automatically?
TXT,
                ],
                [
                    'title' => 'Pull requests and code review',
                    'minutes' => 55,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you will push a branch to a remote repository, open a pull request, write a description a reviewer can act on, respond to review feedback, and merge through the hosting platform. You will understand pull requests as a review workflow, not a Git command.

WHY THIS MATTERS
Most professional teams do not push directly to main. Instead, they propose changes through a pull request so another person can check correctness, readability, security, and consistency before the code lands. Good review catches bugs early and spreads knowledge across the team. As a beginner, opening clear pull requests is also public evidence of how you work: your descriptions, commit messages, and responses to feedback all demonstrate professionalism to future employers and clients.

LEARN
A remote is a named reference to a repository hosted elsewhere, commonly called origin. Pushing uploads your commits and branch to that remote. A pull request, called a merge request on GitLab, asks maintainers to merge your branch into another branch, usually main. It shows the diff, commits, automated checks, and discussion in one place. Reviewers may approve, comment, or request changes. You respond by pushing new commits to the same branch, which updates the pull request automatically. A strong description explains what changed, why, how you tested it, and anything reviewers should look at closely. Screenshots help for visual changes. Keep pull requests small and focused so review stays fast and thorough.

WORKED EXAMPLE
Push a feature branch and then open the pull request in your browser on GitHub.
    git switch -c feature/contact-section
    git add index.html
    git commit -m "Add contact section"
    git push -u origin feature/contact-section
Git prints a link or instructions for creating a pull request. Open that link, choose main as the base branch, and write a description such as the following.
    Summary: Adds a contact section with email and social links.
    Why: Visitors previously had no way to reach me from the page.
    Testing: Opened the page locally and checked both links.
After a reviewer requests a change, edit the file, commit, and push again to the same branch.
    git add index.html
    git commit -m "Use clearer contact heading"
    git push

STEP BY STEP
1. Create a remote repository on GitHub without initialising it with files that would conflict with your local history, or follow the platform instructions for an existing repository.
2. Connect your local repository to the remote if needed, then confirm with git remote -v.
3. Create a feature branch, make one focused change, and commit it.
4. Push the branch with git push -u origin followed by the branch name.
5. Open a pull request into main with a clear title and a description covering summary, reason, and testing.
6. Read every review comment, ask questions politely if something is unclear, and push fix commits to the same branch.
7. Wait for required checks and approval, then merge using the method your team prefers.
8. Pull the updated main locally and delete the merged branch.

EXERCISE
Open a real pull request in your practice repository, even if you are the only reviewer. Review your own diff line by line as if a stranger wrote it, leave at least one comment, address it with a new commit, and then merge. Write the description so someone with no context understands the change.

PROJECT CHECKPOINT
Your practice project is now hosted remotely with at least one merged pull request. That pull request page, with its description and discussion, is a portfolio artefact you can link to when applying for roles or freelance work.

COMMON MISTAKES
Opening a huge pull request that mixes unrelated changes makes review slow and error-prone. Pushing directly to main when a team expects review bypasses checks and can break shared work. Writing a description that only repeats the title wastes the reviewer time. Another mistake is force-pushing over a branch under active review without telling reviewers, which makes their earlier comments hard to follow. Finally, do not merge with failing checks or unresolved requested changes unless a maintainer explicitly agrees.

RESOURCES
About pull requests on GitHub: https://docs.github.com/en/pull-requests/collaborating-with-pull-requests/proposing-changes-to-your-work-with-pull-requests/about-pull-requests
Creating a pull request: https://docs.github.com/en/pull-requests/collaborating-with-pull-requests/proposing-changes-to-your-work-with-pull-requests/creating-a-pull-request
Working with remotes: https://git-scm.com/book/en/v2/Git-Basics-Working-with-Remotes

DELIVERABLE
A merged pull request with a clear title, a summary, a reason, testing notes, and at least one review comment addressed by a follow-up commit.

CHECK YOURSELF
1. Is a pull request a Git feature or a hosting-platform workflow, and why does that distinction matter?
2. What three things should a pull request description always communicate?
3. How do you update a pull request after a reviewer requests changes?
TXT,
                ],
                [
                    'title' => 'Fixing mistakes safely',
                    'minutes' => 45,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you will undo changes at different stages using restore, amend, revert, and reset, and you will know which option is safe for shared history. You will also recover work using the reflog when a commit seems lost.

WHY THIS MATTERS
Everyone makes mistakes: editing the wrong file, committing too early, writing a poor message, or merging something broken. Git is valuable partly because it makes recovery possible, but the wrong undo command can make things worse, especially on branches other people use. Knowing the safe option for each situation turns panic into a calm, reversible step and protects your teammates work.

LEARN
Before staging, git restore discards edits to a file and returns it to the last committed version, so use it only when you truly want to lose those edits. To unstage a file while keeping your edits, use git restore --staged. To fix the most recent commit message or add a forgotten file before sharing it, use git commit --amend. For a commit already pushed and shared, git revert creates a new commit that undoes it, preserving history for everyone. Reset moves the branch pointer backwards; a soft reset keeps changes staged, a mixed reset keeps them unstaged, and a hard reset discards them, which is dangerous. Never rewrite shared history with reset and force-push without team agreement. The reflog records where HEAD has been, helping you find commits that seem to have disappeared.

WORKED EXAMPLE
Practise each recovery on a throwaway branch so mistakes cost nothing.
    git switch -c practice/undo
    git restore README.md
    git add README.md
    git restore --staged README.md
Commit a change with a weak message, then improve it before pushing.
    git add README.md
    git commit -m "update"
    git commit --amend -m "Clarify project goals in README"
Now undo a shared-style commit safely with revert.
    git log --oneline
    git revert HEAD
Git opens an editor for the revert commit message; save and close to complete it. Inspect history to confirm the original commit remains and a new commit undoes it.

STEP BY STEP
1. Stop and run git status and git log --oneline before undoing anything. Identify whether the change is unstaged, staged, committed locally, or already pushed.
2. For unstaged edits you want to discard, use git restore with the file name.
3. For staged changes you want to keep editing, use git restore --staged with the file name.
4. For the latest local commit message or a forgotten file, stage the file if needed and use git commit --amend.
5. For a pushed commit that must be undone, use git revert with its hash.
6. Use reset only on local, unshared work, and prefer soft or mixed over hard.
7. If a commit seems lost, run git reflog, find its hash, and inspect it with git show before deciding how to restore it.

EXERCISE
On a practice branch, deliberately make four mistakes and fix each one: discard an unstaged edit, unstage a file, amend a poor commit message, and revert a commit. Write one sentence for each explaining why that command was the safe choice for that stage.

PROJECT CHECKPOINT
Your practice repository history now demonstrates safe recovery, including a revert commit. Being able to explain why you reverted instead of resetting shared history is a strong signal of team readiness.

COMMON MISTAKES
The most dangerous mistake is reaching for git reset --hard or force-push in a panic, which can discard work and disrupt teammates. Another is amending a commit after pushing it, which rewrites history others may already have. Restoring a file also permanently discards unstaged edits, so check git diff first. Finally, do not delete a branch or repository to fix a small mistake; inspect status, log, and reflog first, because Git usually still has your work.

RESOURCES
Undoing things in Git: https://git-scm.com/book/en/v2/Git-Basics-Undoing-Things
git revert documentation: https://git-scm.com/docs/git-revert
git restore documentation: https://git-scm.com/docs/git-restore

DELIVERABLE
A practice branch or history showing an amend and a revert, plus written notes matching each undo command to the stage where it is safe.

CHECK YOURSELF
1. Why is revert safer than reset for a commit your team has already pulled?
2. What is the difference between restoring a file and unstaging it?
3. How can the reflog help when a commit seems to have vanished?
TXT,
                ],
                [
                    'title' => 'Working with a remote team',
                    'minutes' => 60,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you will clone a repository, fetch and pull updates, keep your branch current with main, handle a rejected push, and follow a complete team workflow from picking up a task to merging it. You will communicate clearly through commits, branches, and pull requests.

WHY THIS MATTERS
Real projects are built by several people changing the same codebase at once. Without a shared workflow, teammates overwrite each other, review stale code, and discover conflicts at the worst moment. A predictable routine of pulling often, branching for each task, pushing for review, and merging small changes keeps everyone aligned. These habits matter as much as the commands, because they show employers and clients that you can be trusted in a shared codebase.

LEARN
Cloning copies a remote repository and its history to your computer and sets up origin as the default remote. Fetch downloads new commits without changing your working files, letting you inspect what arrived. Pull fetches and then integrates the changes, usually by merging, into your current branch. Before starting work, update main. While working on a feature branch, periodically merge the latest main into your branch, or rebase if your team prefers that workflow, so conflicts stay small. If your push is rejected because the remote has commits you do not have, pull first, resolve any conflicts, test, and push again; do not force-push shared branches. Protect main where possible with branch protection rules and required reviews. Respect the team conventions for branch names, commit messages, and code style, and ask early when requirements are unclear.

WORKED EXAMPLE
Clone a project, start a task branch from updated main, and keep it current.
    git clone https://github.com/example/project.git
    cd project
    git switch main
    git pull
    git switch -c feature/update-footer
Make and commit your change, then bring in the latest main before opening a pull request.
    git add index.html
    git commit -m "Update footer links"
    git fetch origin
    git merge origin/main
    git push -u origin feature/update-footer
If Git reports a conflict during the merge, open the files, resolve the marked sections, stage them, and complete the merge commit. Then test the project before asking for review.

STEP BY STEP
1. Clone the repository or, if you already have it, switch to main and pull the latest changes.
2. Read the task carefully and create a descriptively named branch for that one task.
3. Make small commits with clear messages as you work, staging named files and reviewing diffs.
4. Fetch regularly and merge origin/main into your branch to stay current and surface conflicts early.
5. Test your change locally and note what you tested.
6. Push your branch and open a pull request with a summary, reason, and testing notes.
7. Respond to review feedback with follow-up commits and polite, specific replies.
8. After merging, pull updated main, delete your branch, and confirm git status is clean before the next task.

EXERCISE
Simulate a team of two using your practice repository. Make a change on main through a merged pull request, then, from an older feature branch, fetch and merge origin/main, resolve any conflict, and open a second pull request. If you have a study partner, review each other pull requests instead and practise giving kind, specific feedback.

PROJECT CHECKPOINT
Your practice repository now demonstrates the full team loop: updated main, task branch, small commits, staying current with the remote, a reviewed pull request, and a clean main after merging. This repository is ready to show as evidence of collaborative workflow, not only solo coding.

COMMON MISTAKES
Working for days without pulling guarantees a large, painful merge later. Committing directly to main, or force-pushing a shared branch, can overwrite teammates work. Ignoring a rejected push message and retrying blindly does not fix the cause; read it, pull, resolve, and test. Another mistake is silent work: if you are blocked, say so early in the pull request or team channel rather than disappearing. Finally, never commit secrets, personal data, or generated files your team has agreed to ignore.

RESOURCES
Distributed workflows: https://git-scm.com/book/en/v2/Distributed-Git-Distributed-Workflows
GitHub flow guide: https://docs.github.com/en/get-started/using-github/github-flow
git pull documentation: https://git-scm.com/docs/git-pull

DELIVERABLE
A completed team-style cycle in your repository: a task branch kept current with main, a reviewed and merged pull request, and a clean, updated main branch ready for the next task.

CHECK YOURSELF
1. What is the difference between fetch and pull?
2. Why should you merge main into your feature branch regularly instead of only at the end?
3. What should you do when a push is rejected because the remote has moved ahead?
TXT,
                ],
                [
                    'title' => 'Capstone: ship a team-ready repository',
                    'minutes' => 105,
                    'body' => <<<'TXT'
OBJECTIVE
Turn your practice repository into a team-ready project: clear README, sensible ignore rules, reviewed pull requests, protected main, issue and pull request templates, and a tagged v1.0.0 release another developer can clone and run unaided.

WHY THIS MATTERS
Employers rarely judge Git skill by commands memorised. They open your repository: can I understand this in one minute, is history clean, were changes reviewed, are secrets absent, is there a stable release? That evidence proves you can collaborate safely, and it helps future you resume the project months later.

LEARN
Audit before polishing: git status, git log --oneline --graph --all, git branch -a. Search history for secrets and large generated files; if a real secret was ever committed, rotate it, because deleting it later does not remove it from history. A README answers: what is this, who for, how to run, how to test, where to get help. Add .gitignore for dependencies, build output and environment files; CONTRIBUTING.md for branch naming, commit style and review expectations; templates prompting for summary, reason and testing notes. Annotated tags mark known-good releases, and branch protection can require reviews before merging into main.

WORKED EXAMPLE
Finish on a branch, as a teammate would:
    git switch main && git pull
    git switch -c chore/team-ready-repo
Write README.md, .gitignore, CONTRIBUTING.md and .github templates, then review before staging:
    git add README.md .gitignore CONTRIBUTING.md .github
    git diff --staged
    git commit -m "Document setup and contribution workflow"
    git push -u origin chore/team-ready-repo
Open a pull request, address one review comment with a follow-up commit, merge, then tag from updated main:
    git switch main && git pull
    git tag -a v1.0.0 -m "First team-ready release"
    git push origin v1.0.0

STEP BY STEP
1. Audit status, branches and history; delete merged branches.
2. Check for secrets and generated files; rotate exposed credentials, fix .gitignore.
3. Write the README: purpose, demo, setup, usage, testing, licence.
4. Add CONTRIBUTING.md plus issue and pull request templates.
5. Ship it through one small pull request with summary, reason, testing notes.
6. Enable branch protection for main if your host allows: required review, no direct pushes.
7. Merge, then run the project from a fresh clone in a new folder; fix every gap.
8. Tag v1.0.0 and publish release notes listing what shipped.

EXERCISE
Give the repository link to a study partner. They clone it and run it following only the README. Every question they ask is a documentation bug; fix them in a follow-up pull request and update the release notes.

PROJECT CHECKPOINT
Your repository shows the full professional loop: clean history, reviewed changes, documented setup, contribution guidance, protected main and a release verified from a fresh clone. That is portfolio evidence of collaboration.

COMMON MISTAKES
Polishing the README while secrets sit in history; committing node_modules or .env; tagging before testing a fresh clone; setup steps never actually followed; one giant mixed commit; force-pushing main and breaking every clone; release notes saying only "updates".

RESOURCES
Tagging: https://git-scm.com/book/en/v2/Git-Basics-Tagging
Branch protection: https://docs.github.com/en/repositories/configuring-branches-and-merges-in-your-repository/managing-protected-branches/about-protected-branches
Templates: https://docs.github.com/en/communities/using-templates-to-encourage-useful-issues-and-pull-requests
Ignoring files: https://git-scm.com/docs/gitignore

DELIVERABLE
A shareable repository with README, .gitignore, CONTRIBUTING guide, templates, one reviewed merged pull request, clean main, and an annotated v1.0.0 tag verified by a fresh clone.

CHECK YOURSELF
1. Why does deleting a committed secret in a new commit not make it safe?
2. What five questions should your README answer?
3. Why tag only after testing a fresh clone?
TXT,
                ],
            ],
            'quiz' => [
                [
                    'question' => 'What does Git record when you make a commit?',
                    'options' => ['Only the names of changed files', 'A snapshot of the staged project state with a message and author', 'A copy of your entire computer', 'Only files stored on GitHub'],
                    'correctIndex' => 1,
                    'explanation' => 'A commit saves the staged snapshot with metadata such as message, author, and time. That snapshot is what lets you inspect or return to that point in history.',
                ],
                [
                    'question' => 'What is the purpose of the staging area?',
                    'options' => ['To choose exactly what goes into the next commit', 'To store files permanently online', 'To delete old commits automatically', 'To run automated tests'],
                    'correctIndex' => 0,
                    'explanation' => 'Staging lets you build a logical commit from selected changes instead of committing every edit at once. Reviewing the staged diff helps catch accidental inclusions.',
                ],
                [
                    'question' => 'Which command shows changes you have staged but not yet committed?',
                    'options' => ['git log --oneline', 'git branch', 'git diff --staged', 'git remote -v'],
                    'correctIndex' => 2,
                    'explanation' => 'git diff --staged compares the staging area with the last commit. Plain git diff shows unstaged changes instead.',
                ],
                [
                    'question' => 'What is a Git branch?',
                    'options' => ['A full copy of the project folder', 'A separate GitHub account', 'A backup stored only on a server', 'A movable pointer to a commit'],
                    'correctIndex' => 3,
                    'explanation' => 'A branch is a lightweight label pointing at a commit, which is why creating one is fast. Committing moves the current branch label forward.',
                ],
                [
                    'question' => 'When does a merge conflict happen?',
                    'options' => ['Whenever two branches exist', 'When both branches changed the same lines in different ways', 'When you create a new branch', 'When a commit message is too short'],
                    'correctIndex' => 1,
                    'explanation' => 'Git merges automatically when changes do not overlap. It asks you to decide only when the same content was changed differently on both sides.',
                ],
                [
                    'question' => 'What is a pull request?',
                    'options' => ['A Git command that downloads code', 'A request to delete a repository', 'A hosting-platform workflow proposing to merge a branch, with review and discussion', 'An automatic backup of your computer'],
                    'correctIndex' => 2,
                    'explanation' => 'Pull requests live on platforms such as GitHub, not in Git itself. They combine the diff, checks, and review conversation before merging.',
                ],
                [
                    'question' => 'How do you update an open pull request after a reviewer requests changes?',
                    'options' => ['Push new commits to the same branch', 'Close it and delete the repository', 'Commit directly to main instead', 'Rename the branch'],
                    'correctIndex' => 0,
                    'explanation' => 'New commits pushed to the pull request branch appear in the pull request automatically. Reviewers can then check the fixes in context.',
                ],
                [
                    'question' => 'What is the safest way to undo a commit that teammates have already pulled?',
                    'options' => ['git reset --hard and force-push', 'Delete the .git folder', 'Amend the commit and force-push', 'git revert, creating a new commit that undoes it'],
                    'correctIndex' => 3,
                    'explanation' => 'Revert preserves shared history by adding an undoing commit. Resetting and force-pushing rewrites history that others already depend on.',
                ],
                [
                    'question' => 'What is the difference between git fetch and git pull?',
                    'options' => ['Fetch deletes remote branches; pull creates them', 'Fetch downloads updates without integrating them; pull also integrates them into your branch', 'They are identical in every case', 'Pull only works offline'],
                    'correctIndex' => 1,
                    'explanation' => 'Fetch is the cautious inspection step because it does not change your working files. Pull fetches and then merges or rebases according to your configuration.',
                ],
                [
                    'question' => 'Your push is rejected because the remote branch has new commits. What should you do first?',
                    'options' => ['Force-push immediately', 'Delete your local branch', 'Pull the remote changes, resolve any conflicts, test, then push again', 'Commit your secrets to trigger a reset'],
                    'correctIndex' => 2,
                    'explanation' => 'The rejection protects your teammates commits from being overwritten. Integrating their work first keeps history intact and surfaces conflicts while they are small.',
                ],
            ],
        ];
    }
}

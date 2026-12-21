<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * The free LivePetal Academy catalogue.
 *
 * Every lesson follows the same honest structure an intern can act on:
 * objective, what to learn, a hands-on practice task, and a deliverable
 * that can go into the daily log and portfolio. Every course ends with a
 * published quiz so the certificate path in the UI is real, not promised.
 */
class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->where('role', 'super_admin')->first()
            ?? User::query()->where('role', 'admin')->first();

        foreach ($this->courses() as $definition) {
            $skill = Skill::query()->where('slug', Str::slug($definition['skill']))->first();

            $course = Course::query()->updateOrCreate(
                ['slug' => Str::slug($definition['title'])],
                [
                    'title' => $definition['title'],
                    'summary' => $definition['summary'],
                    'description' => $definition['description'],
                    'level' => $definition['level'],
                    'category_id' => $skill?->id,
                    'estimated_minutes' => array_sum(array_column($definition['modules'], 'minutes')),
                    'status' => 'published',
                    'created_by' => $author?->id,
                    'published_at' => now()->subWeeks(3),
                ],
            );

            foreach ($definition['modules'] as $index => $module) {
                $course->modules()->updateOrCreate(
                    ['title' => $module['title']],
                    [
                        'content' => $module['body'],
                        'content_type' => 'text',
                        'duration_minutes' => $module['minutes'],
                        'sort_order' => $index + 1,
                        'is_published' => true,
                    ],
                );
            }

            $quiz = $course->quizzes()->updateOrCreate(
                ['title' => $definition['title'].' — final quiz'],
                [
                    'description' => 'Answer from what you practised in the lessons. You can retake the quiz.',
                    'pass_percentage' => 70,
                    'is_published' => true,
                ],
            );

            foreach ($definition['quiz'] as $index => $question) {
                $quiz->questions()->updateOrCreate(
                    ['question' => $question[0]],
                    [
                        'options' => $question[1],
                        'correct_option' => $question[2],
                        'explanation' => $question[3],
                        'sort_order' => $index + 1,
                    ],
                );
            }
        }
    }

    private function lesson(string $title, int $minutes, string $objective, string $learn, string $practice, string $deliverable): array
    {
        return [
            'title' => $title,
            'minutes' => $minutes,
            'body' => "Objective\n{$objective}\n\nLearn\n{$learn}\n\nPractice\n{$practice}\n\nDeliverable\n{$deliverable}",
        ];
    }

    private function courses(): array
    {
        return [
            [
                'title' => 'Version control with Git for beginners',
                'summary' => 'Branch, commit, review and undo confidently so you stop losing work.',
                'description' => 'The exact Git workflow used on a real team: small commits, short branches, pull requests, and safe recovery when something goes wrong. You finish with a repository history a supervisor can read.',
                'level' => 'beginner', 'skill' => 'Git',
                'modules' => [
                    $this->lesson('Why version control exists', 15, 'Explain what a repository, commit and working tree are.', 'A repository stores snapshots of a project plus the history of how it changed. Emailing final_v7 files loses that history; one shared history removes guesswork about which copy is current.', 'Create a folder, initialise Git, and write down in your log what .git stores.', 'A new repository with a README that explains the project in three lines.'),
                    $this->lesson('Committing your first changes', 25, 'Make a clean commit with a message that reads well months later.', 'git status shows what changed, git add stages what belongs in one commit, and git log shows the story. One commit should do one thing.', 'Commit three small changes separately, each with a clear message, then read git log.', 'Three readable commits in your history.'),
                    $this->lesson('Branching without fear', 30, 'Isolate a change on a branch and merge it back.', 'Teams branch per change, not per person for weeks. Main stays stable while a fix or feature is reviewed on its own branch.', 'Create a branch, change one file, commit, switch back to main, and merge.', 'A merged branch with no conflict and a clean status.'),
                    $this->lesson('Pull requests and code review', 30, 'Open a pull request a reviewer can approve quickly.', 'A good pull request states the problem, the change, and how it was tested. Small diffs get reviewed; giant diffs get ignored.', 'Push a branch and write a pull request description with problem, change and test notes.', 'One review-ready pull request description saved in your log.'),
                    $this->lesson('Fixing mistakes safely', 35, 'Choose the right undo: restore, amend, or revert.', 'Unstaged changes can be restored, a local commit can be amended, and a shared bad commit should be reverted so history stays honest.', 'Practise all three undos in a throwaway repository and note when each is safe.', 'A one-page undo cheat sheet in your notes.'),
                    $this->lesson('Working with a remote team', 40, 'Pull, push, and resolve a merge conflict by hand.', 'Diverged history and conflicts are normal. Read the conflict markers, keep the correct lines from both sides, test, then commit the resolution.', 'Create a deliberate conflict with a partner or a second clone and resolve it.', 'A resolved conflict and a pushed, up-to-date main branch.'),
                ],
                'quiz' => [
                    ['What does a commit store?', ['Only the files you changed today', 'A snapshot of the project with a message and history', 'A backup on GitHub only', 'Your password'], 1, 'A commit is a snapshot plus its place in history.'],
                    ['One commit should ideally…', ['Contain a whole week of work', 'Do one clear thing', 'Have no message', 'Include build files'], 1, 'Small, single-purpose commits are reviewable and reversible.'],
                    ['A shared bad commit should be…', ['Deleted from history', 'Reverted with a new commit', 'Ignored', 'Renamed'], 1, 'Revert keeps shared history honest.'],
                    ['A good pull request states…', ['Only the title', 'Problem, change, and how it was tested', 'Your whole diary', 'Nothing, code speaks'], 1, 'Reviewers need context and test evidence.'],
                    ['Merge conflict markers show…', ['A virus', 'The competing versions you must reconcile', 'A deleted repo', 'A failed login'], 1, 'You choose the correct lines, test, then commit.'],
                ],
            ],
            [
                'title' => 'HTML and CSS foundations',
                'summary' => 'Build clean, responsive pages with semantic HTML and modern CSS.',
                'description' => 'From semantic structure to flexbox, grid and responsive design. You build a real profile page that works on a phone first, then scales up — the same order professional teams use.',
                'level' => 'beginner', 'skill' => 'HTML & CSS',
                'modules' => [
                    $this->lesson('Semantic HTML structure', 25, 'Mark up a page with header, main, section and footer.', 'Semantic elements describe meaning, help screen readers, and make CSS easier. Headings form an outline: one h1, then h2 sections in order.', 'Rebuild a plain text profile using semantic elements only, no styling yet.', 'A semantic profile page that reads well with CSS disabled.'),
                    $this->lesson('CSS selectors and the cascade', 30, 'Predict which rule wins and why.', 'Specificity, order and inheritance decide styles. Classes are the workhorse; IDs and !important create fights you will lose later.', 'Style your profile with classes only and fix one deliberate cascade conflict.', 'A styled page with no ID selectors and no !important.'),
                    $this->lesson('Flexbox layouts', 35, 'Align navigation, cards and buttons with flexbox.', 'Flexbox lays items along one axis: direction, gap, justify-content and align-items solve most alignment problems without margins hacks.', 'Build a header with logo left, links centre, button right — then stack it on mobile.', 'A responsive header that never overlaps at 360px wide.'),
                    $this->lesson('CSS grid for page layout', 35, 'Lay out a card gallery with grid.', 'Grid controls rows and columns together. auto-fit with minmax gives a gallery that reflows from phone to desktop with no media queries.', 'Build a six-card project gallery using grid and minmax.', 'A gallery that shows 1, 2 and 3 columns as width grows.'),
                    $this->lesson('Responsive design and media queries', 30, 'Design mobile-first and enhance upward.', 'Start with the phone layout, then add min-width queries for larger screens. Test at 360px, 768px and 1280px — where real users are.', 'Audit your page at three widths and fix every overflow or tiny tap target.', 'Screenshots at three widths with no horizontal scroll.'),
                    $this->lesson('Accessibility basics', 25, 'Make your page usable with keyboard and screen reader.', 'Labels for inputs, alt text for images, visible focus, and colour contrast are not extras. They decide whether people can use what you built.', 'Tab through your page, add labels and alt text, and check contrast.', 'A page you can fully operate with the keyboard alone.'),
                ],
                'quiz' => [
                    ['Semantic HTML means…', ['Using many divs', 'Elements that describe meaning', 'Inline styles', 'Tables for layout'], 1, 'header, main and section describe the content.'],
                    ['Mobile-first CSS starts with…', ['Desktop, then shrink', 'Phone layout, then min-width enhancements', 'Print styles', 'No media queries'], 1, 'Enhance upward from the smallest screen.'],
                    ['Flexbox is best for…', ['One-axis alignment', 'Database queries', 'Animations only', 'Printing'], 0, 'Rows or columns of items.'],
                    ['A tap target should be at least about…', ['10px', '24px', '44px', '200px'], 2, 'Around 44px keeps touch targets usable.'],
                    ['Alt text should…', ['Repeat the file name', 'Describe the image purpose', 'Be empty always', 'Contain keywords'], 1, 'Describe what the image communicates.'],
                ],
            ],
            [
                'title' => 'JavaScript essentials for the web',
                'summary' => 'Variables, functions, DOM, events and fetch — the JavaScript every intern needs.',
                'description' => 'Practical JavaScript for real pages: manipulate the DOM, handle events, validate forms, and load data with fetch. Every lesson ends with something working in the browser.',
                'level' => 'beginner', 'skill' => 'JavaScript',
                'modules' => [
                    $this->lesson('Variables, types and functions', 30, 'Write small functions that take input and return output.', 'const by default, let when reassignment is needed. Functions should do one thing and return a value you can test in the console.', 'Write and test five utility functions: format price, slugify, initials, clamp, pluralise.', 'Five tested utility functions in one file.'),
                    $this->lesson('Arrays and objects', 35, 'Transform lists of data with map, filter and find.', 'Real data arrives as arrays of objects. map transforms, filter selects, find locates — without mutating the original list.', 'Given a list of students, produce names, honours list, and one student by id.', 'Three transformations with the original data unchanged.'),
                    $this->lesson('DOM selection and updates', 35, 'Change page content safely from JavaScript.', 'querySelector finds elements; textContent updates text safely. Avoid innerHTML with user data — that is how XSS happens.', 'Build a counter and a live character count for a textarea.', 'A working counter with no innerHTML for user text.'),
                    $this->lesson('Events and forms', 40, 'Handle clicks, input and form submission with validation.', 'addEventListener connects behaviour. preventDefault stops a form reload so you can validate and show errors beside fields.', 'Build a signup form that validates name, email and password before accepting.', 'A form with inline errors and a success state.'),
                    $this->lesson('Fetch and async data', 45, 'Load JSON from an API and handle loading and error states.', 'fetch returns a promise. Professional UI shows three states: loading, success, and a clear error with a retry — never a blank screen.', 'Load a public JSON list, render it, and simulate a failure to show the error state.', 'A data list with loading, success and error states.'),
                    $this->lesson('Debugging with the console', 25, 'Find a bug methodically instead of guessing.', 'Read the error, find the line, log the values, shrink the problem. The console and breakpoints beat random changes every time.', 'Take a broken script, find three bugs, and write what each error meant.', 'A short debugging log with cause and fix for each bug.'),
                ],
                'quiz' => [
                    ['const means…', ['The value can never change in any way', 'The binding cannot be reassigned', 'It is global', 'It is a number'], 1, 'Objects in const can still be mutated; the binding cannot move.'],
                    ['filter returns…', ['One item', 'A new array of matching items', 'A number', 'Nothing'], 1, 'filter selects into a new array.'],
                    ['User text should be inserted with…', ['innerHTML', 'textContent', 'document.write', 'eval'], 1, 'textContent avoids XSS.'],
                    ['preventDefault on submit…', ['Deletes the form', 'Stops the reload so you can validate', 'Sends email', 'Clears inputs'], 1, 'You handle validation yourself.'],
                    ['A professional fetch UI shows…', ['Only success', 'Loading, success and error states', 'A blank page', 'An alert'], 1, 'All three states, always.'],
                ],
            ],
            [
                'title' => 'Laravel fundamentals: from route to database',
                'summary' => 'Build a working CRUD feature and understand what each layer is responsible for.',
                'description' => 'Routes, controllers, Eloquent, validation, Blade and feature tests — the full request lifecycle, built as one honest CRUD feature you can show a supervisor.',
                'level' => 'beginner', 'skill' => 'Laravel',
                'modules' => [
                    $this->lesson('Routing and controllers', 20, 'Trace a request from URL to controller action.', 'A route matches the URL and method, then a controller action runs. Naming routes keeps URLs changeable without breaking links.', 'Create three named routes and predict each response before visiting.', 'Three working named routes.'),
                    $this->lesson('Eloquent models and migrations', 35, 'Model a resource with relationships.', 'Migrations declare table shape; Eloquent reads and writes rows. hasMany and belongsTo describe most real relationships.', 'Create a posts table with an author relationship and seed five rows.', 'A migrated table with a working relationship.'),
                    $this->lesson('Validation before you write', 25, 'Reject bad input with messages users can act on.', 'Validate at the boundary with form requests or validate(). Bad input is normal; a stack trace is a bug.', 'Add validation to a create form and test every rule failing.', 'A form that fails gracefully with clear errors.'),
                    $this->lesson('Views and the request lifecycle', 30, 'Render Blade views with data from a controller.', 'Controllers prepare data, Blade presents it. Keep queries out of views so pages stay fast and testable.', 'Build index and show pages for your resource.', 'Two rendered pages with no queries in Blade.'),
                    $this->lesson('Authentication and authorisation', 40, 'Protect routes and check who may do what.', 'Authentication asks who you are; authorisation asks what you may do. Policies keep those checks in one honest place.', 'Protect create/edit routes and add a policy so only owners can edit.', 'A feature guests can read but only owners can change.'),
                    $this->lesson('Testing the feature you just built', 40, 'Write a feature test that proves the CRUD works.', 'A feature test hits routes and asserts database rows. It is what stops your feature silently breaking next month.', 'Write tests for create, validation failure, and owner-only edit.', 'A passing test suite for your feature.'),
                ],
                'quiz' => [
                    ['A migration…', ['Moves the server', 'Declares table shape in code', 'Backs up email', 'Styles pages'], 1, 'Migrations version the schema.'],
                    ['Validation belongs…', ['In the view', 'At the boundary before writing', 'Nowhere', 'In CSS'], 1, 'Reject bad input early with clear errors.'],
                    ['belongsTo means…', ['This model owns many', 'This model belongs to one parent', 'No relationship', 'A pivot table'], 1, 'A post belongs to an author.'],
                    ['Authorisation answers…', ['Who are you?', 'What may you do?', 'Where is the server?', 'What time is it?'], 1, 'Authentication is identity; authorisation is permission.'],
                    ['A feature test asserts…', ['Colours', 'Routes and database state', 'Your feelings', 'File names'], 1, 'Real requests, real assertions.'],
                ],
            ],
            [
                'title' => 'MySQL and database design',
                'summary' => 'Design tables that stay correct, query them well, and avoid slow pages.',
                'description' => 'Keys, relationships, normalisation, joins, indexes and transactions — with the exact mistakes that make student projects fall over, and how to avoid them.',
                'level' => 'intermediate', 'skill' => 'MySQL',
                'modules' => [
                    $this->lesson('Tables, keys and relationships', 30, 'Design three related tables with primary and foreign keys.', 'Every table needs a primary key. Foreign keys enforce that a child row points at a real parent — the database protects your data.', 'Design students, courses and enrolments on paper, then create them.', 'Three tables with enforced foreign keys.'),
                    $this->lesson('Normalisation without tears', 35, 'Remove repeated data so updates happen once.', 'If a fact lives in five rows, it will disagree in one of them. Split repeating groups into their own tables and reference by key.', 'Normalise a messy spreadsheet design into clean tables.', 'A design with no repeated facts.'),
                    $this->lesson('Queries that answer real questions', 40, 'Filter, sort, group and aggregate with confidence.', 'WHERE filters rows, GROUP BY summarises, HAVING filters groups. Most reporting questions are these three ideas combined.', 'Answer five questions about enrolments using joins and aggregates.', 'Five correct queries saved with explanations.'),
                    $this->lesson('Joins explained with data', 35, 'Choose inner vs left join deliberately.', 'Inner join keeps only matches; left join keeps every left row and shows nulls. Choosing wrong silently drops students from reports.', 'List every student with their course count, including students with none.', 'A report that includes zero-count students.'),
                    $this->lesson('Indexes and slow queries', 35, 'Speed up a slow query and prove it with EXPLAIN.', 'An index is a lookup structure. Index columns you filter and join on; verify with EXPLAIN instead of guessing.', 'Find a slow query, add an index, and compare EXPLAIN before and after.', 'Before/after EXPLAIN output in your log.'),
                    $this->lesson('Transactions and data safety', 30, 'Make multi-step writes all-or-nothing.', 'A transaction commits every step or rolls back all of them. Money, enrolments and certificates should never half-save.', 'Wrap a two-table write in a transaction and force a rollback.', 'A write that never leaves half-finished data.'),
                ],
                'quiz' => [
                    ['A foreign key…', ['Is a password', 'Enforces a real parent row', 'Speeds CSS', 'Deletes duplicates'], 1, 'Referential integrity.'],
                    ['Normalisation mainly removes…', ['Tables', 'Repeated facts', 'Indexes', 'Users'], 1, 'One fact, one place.'],
                    ['Left join keeps…', ['Only matches', 'Every left row, nulls where unmatched', 'Random rows', 'Duplicates'], 1, 'That is how zero counts appear.'],
                    ['EXPLAIN shows…', ['Your password', 'How MySQL plans the query', 'Table colours', 'Backups'], 1, 'Prove the index is used.'],
                    ['A transaction guarantees…', ['Speed', 'All steps or none', 'No errors ever', 'Free storage'], 1, 'Atomicity.'],
                ],
            ],
            [
                'title' => 'REST API design and consumption',
                'summary' => 'Design clean endpoints, status codes and JSON other developers enjoy using.',
                'description' => 'Resources, verbs, status codes, pagination, errors and authentication — then consume your own API from a page, the way real products are built.',
                'level' => 'intermediate', 'skill' => 'REST API Design',
                'modules' => [
                    $this->lesson('Resources and URLs', 25, 'Name endpoints as nouns, act with verbs.', 'GET /courses reads, POST /courses creates, PATCH /courses/3 updates. URLs name things; HTTP methods say what to do.', 'Design the endpoint list for a courses API on paper.', 'A clean endpoint map with methods and URLs.'),
                    $this->lesson('Status codes that tell the truth', 25, 'Return 201, 404, 422 and 401 correctly.', 'Status codes are the first thing clients check. Created is 201, validation is 422, missing is 404 — never 200 with an error inside.', 'Audit an API response set and fix every wrong code.', 'Responses whose codes match reality.'),
                    $this->lesson('JSON shape and pagination', 35, 'Return consistent JSON with paginated lists.', 'Consistent keys, ISO dates, and pagination metadata let clients build once. Unbounded lists eventually kill your server.', 'Shape a courses response with data, links and meta.', 'A paginated JSON response a client can rely on.'),
                    $this->lesson('Errors clients can handle', 30, 'Return field errors in a predictable shape.', 'A validation error should name the field and the problem. Clients display it; users fix it; nobody reads a stack trace.', 'Design the 422 body for a signup endpoint.', 'An error shape documented with an example.'),
                    $this->lesson('Authentication with tokens', 40, 'Protect write endpoints with bearer tokens.', 'Tokens identify the caller on each request. Read endpoints may be public; writes must know who is acting and whether they may.', 'Protect create/update endpoints and test guest vs owner.', 'Writes rejected for guests, allowed for owners.'),
                    $this->lesson('Consume your API from a page', 40, 'Fetch, render, and handle errors in the browser.', 'The full loop: page loads, fetch runs, loading shows, data renders, errors explain themselves. This is how products actually work.', 'Build a page that lists courses from your API with all states.', 'A working page driven entirely by your API.'),
                ],
                'quiz' => [
                    ['Creating a resource returns…', ['200 always', '201 Created', '404', '301'], 1, '201 with the new resource.'],
                    ['Validation failure is…', ['500', '422', '200 with error text', '204'], 1, '422 with field errors.'],
                    ['Pagination prevents…', ['Design', 'Unbounded slow lists', 'Login', 'JSON'], 1, 'Bounded responses stay fast.'],
                    ['URLs should name…', ['Verbs', 'Resources (nouns)', 'Files', 'Users passwords'], 1, 'Methods carry the action.'],
                    ['Write endpoints must…', ['Be public', 'Know and authorise the caller', 'Return HTML', 'Skip validation'], 1, 'Authenticate and authorise writes.'],
                ],
            ],
            [
                'title' => 'Communication that gets your work approved',
                'summary' => 'Status updates, code review replies and asking for help without losing time.',
                'description' => 'The professional communication that separates interns who get trusted with real work: clear updates, good questions, honest blockers, and documentation people actually read.',
                'level' => 'beginner', 'skill' => 'Technical Writing',
                'modules' => [
                    $this->lesson('Write the status update people read', 15, 'Report done, next, and blocked in three lines.', 'Supervisors scan. Lead with what changed, then what is next, then what is blocking you — in that order, every time.', 'Rewrite a vague update into the three-line format.', 'A status update scannable in five seconds.'),
                    $this->lesson('Ask for help so you get a real answer', 20, 'Give context, attempts, result and expectation.', 'Context, what you tried, what happened, what you expected, plus the exact error text. That question gets answered in one round trip.', 'Turn a stuck moment into a complete help request.', 'A question a senior can answer without follow-ups.'),
                    $this->lesson('Receive code review professionally', 20, 'Act on feedback quickly without taking it personally.', 'Review comments are about the work. Clarify if unclear, change the code, reply with what changed. Speed here builds trust.', 'Reply to three review comments with changes or clear questions.', 'Review replies that close every thread.'),
                    $this->lesson('Document what you built', 30, 'Write a README a stranger can run from.', 'What it is, how to run it, how to test it, known limits. If only you can run it, it is not finished.', 'Write a README for one of your projects and test it cold.', 'A README another student successfully follows.'),
                    $this->lesson('Present your work with proof', 30, 'Demo the outcome, not the effort.', 'Show the working thing first, then how it works, then what you learned. Proof beats promises in every review meeting.', 'Prepare a three-minute demo script for your best project.', 'A demo script with a live proof moment.'),
                ],
                'quiz' => [
                    ['A status update leads with…', ['Excuses', 'What changed', 'Your mood', 'History'], 1, 'Done, next, blocked.'],
                    ['A good help request includes…', ['Only the error screenshot', 'Context, attempts, result, expectation', 'Urgency only', 'No details'], 1, 'Complete questions get one-round answers.'],
                    ['Review comments are about…', ['You personally', 'The work', 'The reviewer mood', 'Nothing'], 1, 'Act fast, reply clearly.'],
                    ['A README must let a stranger…', ['Admire it', 'Run and test the project', 'Guess setup', 'Email you'], 1, 'Runnable from the document alone.'],
                    ['A strong demo shows…', ['Effort first', 'Working proof first', 'Slides only', 'Code only'], 1, 'Outcome, then explanation.'],
                ],
            ],
        ];
    }
}

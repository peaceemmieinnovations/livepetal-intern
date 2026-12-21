<?php

namespace Database\Seeders\Courses;

class RestApiCourse
{
    public static function definition(): array
    {
        return [
            'title' => 'REST API design and consumption',
            'summary' => 'Design predictable REST endpoints in Laravel and consume them safely from a web page with fetch.',
            'description' => 'An intermediate, hands-on course on resources and URLs, honest status codes, JSON shape and pagination, client-friendly errors, token authentication, and consuming your own API from JavaScript. You will build one small API step by step and finish with a page that lists, creates, and handles errors from real endpoints.',
            'level' => 'intermediate',
            'skill' => 'REST API Design',
            'modules' => [
                [
                    'title' => 'Resources and URLs',
                    'minutes' => 45,
                    'body' => <<<'TEXT'
OBJECTIVE
[diagram:/images/lessons/rest-cycle.svg|REST request and response cycle with status codes]

By the end of this lesson you can turn a feature idea into a small set of resource URLs, choose the right HTTP method for each action, and explain why the URL names a thing while the method names the action.

WHY THIS MATTERS
A REST API is a contract other people, and your own frontend, build against. If URLs are verbs like /getUsers, /deleteUserNow, and /userList2, every client must memorise special cases and every new feature invents a new pattern. Resource URLs stay predictable: a developer who has seen /api/projects can guess /api/projects/12 and /api/projects/12/tasks without reading a manual. Predictability is what makes an API feel professional and easy to consume.

LEARN
A resource is a noun: projects, tasks, users, orders. Collections are plural nouns, and one item is the collection plus its identifier. Use lowercase, hyphens between words, and no file extensions. The HTTP method carries the verb: GET reads, POST creates, PUT replaces a whole resource, PATCH changes part of it, and DELETE removes it. GET must be safe, meaning it never changes data, so browsers, caches, and crawlers can repeat it without harm. PUT, PATCH, and DELETE should be idempotent where possible: sending the same request twice leaves the server in the same state as sending it once, which matters when a network retry happens. Nesting shows ownership, for example /api/projects/12/tasks means tasks belonging to project 12, but keep nesting shallow, usually two levels, because deep URLs are brittle. Filtering, searching, and sorting belong in the query string, such as ?status=open&sort=-created_at, not in the path. Versioning, when you need it, is commonly a prefix such as /api/v1/projects so old clients keep working while you change a new version.

WORKED EXAMPLE
A task manager API could look like this:
GET    /api/projects              list projects
POST   /api/projects              create a project
GET    /api/projects/12           show one project
PATCH  /api/projects/12           update part of it
DELETE /api/projects/12           delete it
GET    /api/projects/12/tasks     list its tasks
POST   /api/projects/12/tasks     create a task in it
GET    /api/tasks?status=open     filter across projects
In Laravel, one line registers the standard routes:
Route::apiResource('projects', ProjectController::class);
That creates index, store, show, update, and destroy routes without the HTML form routes that Route::resource adds. Check the result with: php artisan route:list --path=api

STEP BY STEP
1. Write the nouns in your feature: project, task, comment.
2. Make each noun plural for its collection URL.
3. Add an identifier segment for single items.
4. Assign methods: GET list, POST create, GET one, PATCH update, DELETE remove.
5. Move filters and search terms into query parameters.
6. Register apiResource routes and inspect route:list before writing controllers.

EXERCISE
Design URLs for a library API with books, members, and loans. Write the five standard routes for books, one nested route for a member's loans, and one filtered route for available books. Then rewrite these bad URLs properly: /getAllBooks, /book/delete/5, and /searchBooksByTitle.

PROJECT CHECKPOINT
Start the course project: a small project-and-task API. Create the Laravel routes file entries for projects and nested tasks, run route:list, and save the output. Controllers can return placeholder JSON for now; the shape comes in a later lesson.

COMMON MISTAKES
Putting verbs in URLs, mixing singular and plural names, using GET to delete or approve something, nesting four levels deep, and inventing a new URL for every filter. Another mistake is exposing database table names and internal IDs that mean nothing to clients when a stable public identifier would be safer.

RESOURCES
MDN HTTP methods: https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Methods
Laravel routing: https://laravel.com/docs/12.x/routing
Laravel controllers and resource routes: https://laravel.com/docs/12.x/controllers

DELIVERABLE
A route table for the project-and-task API showing method, URL, and purpose for every endpoint, plus the route:list output proving Laravel registered them.

CHECK YOURSELF
Why is DELETE /api/projects/12 better than GET /api/deleteProject/12? Which parts of ?status=open&sort=-created_at are filters, and why do they not belong in the path? If a client retries a PATCH that sets status to done, what should happen the second time?
TEXT,
                ],
                [
                    'title' => 'Status codes that tell the truth',
                    'minutes' => 50,
                    'body' => <<<'TEXT'
OBJECTIVE
You will choose status codes that accurately describe what happened, so clients can branch on the code instead of guessing from message text.

WHY THIS MATTERS
Clients, monitoring tools, and browsers all react to status codes. If your API returns 200 OK with a body saying "error: not found", a fetch call looks successful, retries never trigger, dashboards show perfect health, and the frontend must parse English sentences to decide what to show. Honest codes make error handling mechanical and reliable. They also protect you: a payment or form flow that checks response.ok will behave correctly only if failures really are failures.

LEARN
Codes fall into families. 2xx means success: 200 OK for a successful read or update with a body, 201 Created after POST creates a resource, and 204 No Content after a successful DELETE or an update with nothing to return. 3xx means redirection, mostly handled by browsers and rarely chosen by API code directly. 4xx means the client made a mistake it can fix: 400 Bad Request for malformed input, 401 Unauthorized when authentication is missing or invalid, 403 Forbidden when the user is known but not allowed, 404 Not Found when the resource does not exist, 409 Conflict when the request clashes with current state such as a duplicate unique value, 422 Unprocessable Content for validation errors that are well-formed but invalid, and 429 Too Many Requests when rate limited. 5xx means the server failed: 500 Internal Server Error for unexpected faults and 503 Service Unavailable for temporary overload or maintenance. The distinction between 401 and 403 matters: 401 says "who are you?", 403 says "I know who you are, and no." Never return 500 for a user's typo, and never return 200 for a failure.

WORKED EXAMPLE
Creating a project succeeds:
POST /api/projects
{"name": "Website relaunch"}
HTTP/1.1 201 Created
Location: /api/projects/12
{"data": {"id": 12, "name": "Website relaunch"}}
Asking for a missing project fails honestly:
GET /api/projects/9999
HTTP/1.1 404 Not Found
{"message": "Project not found."}
In Laravel, return response()->json($project, 201) after creation, use abort(404) or findOrFail for missing records, and let validation failures produce 422 automatically when the request expects JSON. Deleting returns response()->noContent(), which sends 204 with an empty body, so clients must not try to parse JSON from it.

STEP BY STEP
1. List each endpoint and its success outcome.
2. Choose 200, 201, or 204 for that outcome.
3. List the ways it can fail: missing, invalid, unauthorised, forbidden, conflict.
4. Map each failure to one 4xx code.
5. Reserve 5xx for genuine server faults and log those with context.
6. Test each case and record the actual code returned.

EXERCISE
Assign codes to these cases and justify each: a login token has expired; a logged-in member tries to delete another member's project; a form sends an email that already exists; a search returns zero results; a database connection drops. Note that zero search results is normally 200 with an empty list, not 404.

PROJECT CHECKPOINT
Update your project API so creation returns 201, deletion returns 204, missing projects return 404 through route model binding or findOrFail, and validation errors return 422. Write down one tested example of each.

COMMON MISTAKES
Returning 200 for everything, using 404 for validation problems, using 401 when the user is authenticated but forbidden, returning a JSON body with 204, and leaking stack traces in 500 responses. Also avoid inventing custom codes; clients only understand the standard set.

RESOURCES
MDN HTTP response status codes: https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Status
Laravel responses: https://laravel.com/docs/12.x/responses
Laravel error handling: https://laravel.com/docs/12.x/errors

DELIVERABLE
A status-code table for your API covering every endpoint's success and main failure cases, with one captured request and response proving each family you use.

CHECK YOURSELF
A client receives 403 after sending a valid token. Should it ask the user to log in again, or show a permission message? Why is an empty search result a 200? What must a client avoid doing after a 204 response?
TEXT,
                ],
                [
                    'title' => 'JSON shape and pagination',
                    'minutes' => 55,
                    'body' => <<<'TEXT'
OBJECTIVE
You will design a consistent JSON envelope for single items and lists, and paginate large collections so responses stay fast and predictable.

WHY THIS MATTERS
Frontend code is written against shapes. If one endpoint returns a bare object, another returns {project: {...}}, and a third returns an array with different field names, every screen needs custom unpacking and bugs multiply. Consistency also matters for performance: returning ten thousand tasks in one response is slow for the server, the network, and the phone rendering them. Pagination bounds every list response and gives clients a standard way to ask for more.

LEARN
Pick one envelope and use it everywhere. A common choice wraps payloads in data, with meta for list information and links for navigation. Field names should be stable, lowercase snake_case or camelCase, but never mixed, and dates should be ISO 8601 strings such as 2026-12-21T09:30:00Z so any language can parse them. Numbers must be numbers, not strings, booleans must be true or false, and missing optional values should be null rather than the string "null" or an absent key that appears and disappears. Only expose fields clients need; never include password hashes, internal flags, or other users' private data. For pagination, page-based parameters (?page=2&per_page=20) are simple and suit admin screens, while cursor pagination suits endless feeds where rows are inserted constantly and page numbers would skip or repeat items. Always cap per_page on the server, for example at 100, so a client cannot request a million rows. Include total, current_page, and last_page in meta for page-based lists so the interface can render page controls without guessing.

WORKED EXAMPLE
GET /api/projects?per_page=2&page=1
HTTP/1.1 200 OK
{
  "data": [
    {"id": 12, "name": "Website relaunch", "status": "open",
     "created_at": "2026-12-21T09:30:00Z"},
    {"id": 13, "name": "Mobile app", "status": "paused",
     "created_at": "2026-12-20T14:05:00Z"}
  ],
  "meta": {"current_page": 1, "per_page": 2, "total": 9, "last_page": 5},
  "links": {"next": "/api/projects?page=2&per_page=2", "prev": null}
}
In Laravel, an API resource controls the shape:
class ProjectResource extends JsonResource {
    public function toArray($request): array {
        return ['id' => $this->id, 'name' => $this->name,
                'status' => $this->status,
                'created_at' => $this->created_at->toIso8601String()];
    }
}
Then return ProjectResource::collection(Project::paginate(20)); which produces data, meta, and links automatically. Validate per_page with a maximum before passing it to paginate.

STEP BY STEP
1. Define the envelope: data for payloads, meta and links for lists.
2. Write one resource class per model listing exposed fields.
3. Format dates as ISO 8601 and keep types honest.
4. Paginate every list endpoint with a sensible default size.
5. Cap per_page and validate page parameters.
6. Compare two endpoints side by side to confirm identical structure.

EXERCISE
Take a messy response with fields like "ProjectName", "created", and "is_open": "yes" and rewrite it in your standard shape. Then calculate how many pages 95 items make at per_page=20, and what page 5 contains.

PROJECT CHECKPOINT
Add ProjectResource and TaskResource to your API, paginate both list endpoints, and confirm a single item and a list share the same field names and date format.

COMMON MISTAKES
Returning every column from the database, changing field names between endpoints, sending dates in local formats like 21/12/2026, paginating without meta, trusting an uncapped per_page, and nesting related objects so deeply that responses balloon. Load relationships deliberately, only when clients need them.

RESOURCES
MDN JSON guide: https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Scripting/JSON
Laravel API resources: https://laravel.com/docs/12.x/eloquent-resources
Laravel pagination: https://laravel.com/docs/12.x/pagination

DELIVERABLE
Example JSON for one project and one paginated project list from your running API, plus the resource classes that produce them.

CHECK YOURSELF
Why cap per_page on the server even if your own frontend never asks for more? When would cursor pagination beat page numbers? What breaks if created_at is sometimes a string and sometimes null without warning?
TEXT,
                ],
                [
                    'title' => 'Errors clients can handle',
                    'minutes' => 50,
                    'body' => <<<'TEXT'
OBJECTIVE
You will return structured, consistent error bodies that a client can act on without parsing sentences, covering validation, missing resources, and unexpected failures.

WHY THIS MATTERS
Errors are part of the interface, not an afterthought. A form needs to know which field failed and why, so it can highlight that input. A mobile app needs a stable error code to decide between retrying, logging out, or showing a message. If every endpoint invents its own error format, client code grows fragile string-matching logic, and users see raw technical messages that help nobody. A predictable error shape is what separates an API that is pleasant to build on from one developers abandon.

LEARN
Use one error envelope everywhere. A practical shape contains a human-readable message, a stable machine-readable code, and, for validation, an errors object keyed by field name with an array of messages per field. Laravel's default validation response already follows this pattern, returning 422 with message and errors when the request expects JSON, so do not fight the framework. Field keys must match the names the client sent, or the form cannot attach messages to inputs. Keep messages helpful and safe: say "The email has already been taken", never reveal whether an account exists on a login endpoint, and never include SQL, file paths, or stack traces in production responses. Log the full exception server-side with a request identifier, and consider returning that identifier so a user report can be matched to logs. For unexpected faults return a generic 500 message; the detail belongs in logs, not in the response. Clients should branch on status code and error code, and display message text only as a fallback.

WORKED EXAMPLE
A validation failure:
POST /api/projects
{"name": "", "status": "banana"}
HTTP/1.1 422 Unprocessable Content
{
  "message": "The name field is required. (and 1 more error)",
  "errors": {
    "name": ["The name field is required."],
    "status": ["The selected status is invalid."]
  }
}
A missing resource keeps the same outer shape:
GET /api/projects/9999
HTTP/1.1 404 Not Found
{"message": "Project not found.", "code": "project_not_found"}
In Laravel, validate in the controller or a form request:
$validated = $request->validate([
    'name' => ['required', 'string', 'max:120'],
    'status' => ['required', 'in:open,paused,done'],
]);
Failed validation throws an exception that Laravel renders as the 422 JSON above for API requests. Customise rendering in bootstrap/app.php only if you keep the same shape for every error type.

STEP BY STEP
1. Decide the error envelope: message, code, and errors for validation.
2. Add validation rules for every writable field.
3. Confirm missing records return your 404 shape.
4. Confirm unauthenticated requests return 401 in the same shape.
5. Trigger a deliberate server error locally and check the 500 body is generic.
6. Verify production settings hide debug detail, with APP_DEBUG=false.

EXERCISE
Write error responses for: a duplicate email on registration, a task created inside a project that does not exist, and a rate-limit rejection. For each, give the status code, code value, and message, and state what the client should do next.

PROJECT CHECKPOINT
Add validation to project and task creation and updates in your API. Capture one 422, one 404, and one 401 response and confirm all three share the same envelope keys.

COMMON MISTAKES
Returning HTML error pages to API clients because the Accept header was ignored, renaming fields in errors so forms cannot map them, exposing exception messages from the database, using different shapes per endpoint, and writing messages that blame the user. Also avoid returning 422 for malformed JSON; that is a 400.

RESOURCES
MDN HTTP status codes: https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Status
Laravel validation: https://laravel.com/docs/12.x/validation
Laravel error handling: https://laravel.com/docs/12.x/errors

DELIVERABLE
Three captured error responses from your API, 422, 404, and 401, each matching your documented error envelope, with a note on what the client does for each.

CHECK YOURSELF
Why should clients branch on code rather than message text? Which errors belong in the errors object and which do not? What information must a production 500 response never contain, and where should that detail go instead?
TEXT,
                ],
                [
                    'title' => 'Authentication with tokens',
                    'minutes' => 60,
                    'body' => <<<'TEXT'
OBJECTIVE
You will protect API routes with bearer tokens using Laravel Sanctum, issue a token at login, send it correctly from a client, and revoke it at logout.

WHY THIS MATTERS
Most APIs act on behalf of a user, so the server must know who is calling before it shows or changes their data. Session cookies suit same-site web pages, but mobile apps, separate frontends, and third-party clients need a credential they can attach to each request. Bearer tokens fill that role. Handling them carelessly, however, creates account-takeover risks: a leaked token is a key to the account, so transport, storage, expiry, and revocation all matter as much as issuing the token.

LEARN
In token authentication the client logs in once with credentials, receives a token, and sends it on every later request in the Authorization header as "Bearer" followed by the token. The server hashes stored tokens, so a database leak does not hand out usable credentials; Laravel Sanctum does this for personal access tokens. Tokens can carry abilities, which are scopes such as projects:read or projects:write, so a read-only integration cannot delete data. Give tokens sensible expiry where your product allows it, and always provide revocation: deleting the token record makes it stop working immediately, which is how logout and "sign out all devices" are implemented. Only ever send tokens over HTTPS, because anyone who can read the traffic can replay the header. On the client, store tokens with care: in a browser, an httpOnly cookie set by the server resists script theft better than localStorage, while native apps should use the platform secure storage. Authentication answers who you are; authorisation, through policies and checks, answers what you may touch, and both are required. A valid token must never let one user read another user's projects by guessing IDs.

WORKED EXAMPLE
Logging in returns a token once:
POST /api/login
{"email": "ada@example.com", "password": "secret-password"}
HTTP/1.1 200 OK
{"token": "3|aBcDeFgHiJkLmNoPqRsTuVwXyZ0123456789"}
Later requests carry it:
GET /api/projects
Authorization: Bearer 3|aBcDeFgHiJkLmNoPqRsTuVwXyZ0123456789
Accept: application/json
Without the header, the same request returns 401 with a JSON message. In Laravel, install Sanctum, add the HasApiTokens trait to the User model, then issue and protect:
$token = $user->createToken('web', ['projects:read'])->plainTextToken;
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('projects', ProjectController::class);
});
Logout revokes the current token: $request->user()->currentAccessToken()->delete();

STEP BY STEP
1. Install and configure Sanctum, and add HasApiTokens to User.
2. Build a login endpoint that verifies credentials and issues a token.
3. Protect resource routes with the auth:sanctum middleware.
4. Scope every query to the authenticated user or check a policy.
5. Add logout that deletes the current token.
6. Test three cases: no token, valid token, and revoked token.

EXERCISE
Using a REST client or curl, log in, list projects with the token, list them without it, then log out and retry with the same token. Record the status code at each step and explain why the last request fails even though the token string is unchanged.

PROJECT CHECKPOINT
Your project API now requires a token for all project and task routes, login issues one, logout revokes it, and one user cannot fetch another user's project by ID.

COMMON MISTAKES
Sending tokens in URLs where they land in logs, storing plain-text tokens in the database, never expiring or revoking them, checking authentication but forgetting authorisation, returning different login errors for unknown email versus wrong password, and committing real tokens to source control.

RESOURCES
MDN Authorization header: https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/Authorization
Laravel Sanctum: https://laravel.com/docs/12.x/sanctum
Laravel authorisation and policies: https://laravel.com/docs/12.x/authorization

DELIVERABLE
A short test log showing login, an authorised request, an unauthorised request, logout, and the revoked token failing, with status codes for each step.

CHECK YOURSELF
Why does the server store a hash of the token instead of the token itself? What is the difference between authentication and authorisation in your project endpoints? Where should a browser app keep a token, and what attack does that choice reduce?
TEXT,
                ],
                [
                    'title' => 'Consume your API from a page',
                    'minutes' => 60,
                    'body' => <<<'TEXT'
OBJECTIVE
You will call your API from a web page with fetch, render lists and validation errors, send the bearer token, and handle loading, empty, and failure states deliberately.

WHY THIS MATTERS
An API only proves its design when a real client uses it. Consuming your own endpoints exposes awkward shapes, missing fields, and unclear errors faster than any review. It also teaches the client-side discipline every frontend needs: fetch does not reject on HTTP error statuses, networks fail, users double-click submit buttons, and lists can be empty. Handling those states calmly is the difference between a demo that works once and an interface people trust.

LEARN
The fetch API returns a promise that resolves for any HTTP response, including 404 and 422, and rejects only on network failure or abort. You must therefore check response.ok yourself and branch on response.status. Always send Accept: application/json so Laravel returns JSON errors instead of redirects, and Content-Type: application/json when sending a JSON body, which you build with JSON.stringify. Attach the Authorization bearer header when the endpoint is protected. Cross-origin calls, where the page and API live on different domains, are governed by CORS: the browser asks the server for permission, and Laravel's CORS configuration must allow your frontend origin, methods, and headers; a CORS failure appears in the console and the response is hidden from your code. Render defensively: escape text before inserting it into HTML, or use textContent, so a project named with script tags cannot inject markup. Design four states for every list: loading, loaded with items, loaded empty, and failed with a retry option. Disable submit buttons while a request is in flight to prevent duplicate creations, and map 422 errors back onto form fields using the errors object from the previous lessons.

WORKED EXAMPLE
Loading and rendering projects:
const response = await fetch('/api/projects?per_page=20', {
  headers: {
    'Accept': 'application/json',
    'Authorization': 'Bearer ' + token,
  },
});
if (response.status === 401) { showLoginMessage(); }
else if (!response.ok) { showError('Could not load projects.'); }
else {
  const body = await response.json();
  list.replaceChildren(...body.data.map(project => {
    const item = document.createElement('li');
    item.textContent = project.name + ' (' + project.status + ')';
    return item;
  }));
}
Creating one handles validation:
const res = await fetch('/api/projects', {
  method: 'POST',
  headers: {'Accept': 'application/json',
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + token},
  body: JSON.stringify({name: nameInput.value, status: 'open'}),
});
if (res.status === 422) {
  const body = await res.json();
  nameError.textContent = body.errors.name?.[0] ?? '';
}

STEP BY STEP
1. Build a page with a list area, a create form, and an error area.
2. Fetch the list on load, showing a loading state first.
3. Render items with textContent and handle the empty list.
4. Submit the form with fetch, disabling the button while waiting.
5. Display 422 field errors beside their inputs.
6. Handle 401 by prompting login, and network failure with a retry message.
7. Refresh the list after a successful creation.

EXERCISE
Extend the page with a delete button per project that sends DELETE, removes the item only after a 204 response, and restores it with an error message if the request fails. Then break the API URL on purpose and confirm the page shows a friendly failure instead of a blank screen.

PROJECT CHECKPOINT
Your finished project has a working page that logs in or uses a stored token, lists paginated projects, creates projects with inline validation errors, and handles empty, loading, unauthorised, and network-failure states.

COMMON MISTAKES
Assuming fetch rejects on 404, forgetting the Accept header and receiving HTML, building HTML strings from unescaped API data, leaving buttons enabled during submission, ignoring CORS configuration for separate domains, and showing raw error JSON to users instead of a clear message.

RESOURCES
MDN Fetch API: https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch
MDN CORS: https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/CORS
Laravel CORS configuration: https://laravel.com/docs/12.x/routing#cors

DELIVERABLE
The finished page plus a short note listing how it behaves in the loading, empty, success, validation-error, unauthorised, and network-failure states.

CHECK YOURSELF
Why does a 422 response not trigger fetch's catch block? Which two headers does a JSON POST need, and what does each do? How does using textContent protect the page from malicious project names?
TEXT,
                ],
                [
                    'title' => 'Capstone: publish a documented API',
                    'minutes' => 105,
                    'body' => <<<'TEXT'
OBJECTIVE
Publish your projects API as a documented product usable without reading your code: OpenAPI description, worked examples, versioning and deprecation rules, contract tests, and a release checklist you run.

WHY THIS MATTERS
An undocumented API is a private arrangement, not a product. Consumers guess field names, error shapes and auth behaviour; each guess becomes a support question or broken integration. Publishing forces the hard decisions open: what is stable, what may change, how clients learn of versions. Documentation tested against the real API stays true; prose drifts within one release.

LEARN
Describe paths, methods, schemas, status codes and the security scheme in OpenAPI, with a real example per response, including 401, 403, 404, 409 and 422. Reuse pagination and error components so shapes cannot diverge. Version deliberately: adding optional fields is safe; removing or renaming fields or tightening validation breaks clients and needs a new major version, changelog entry and deprecation window. Make retries safe with idempotency keys on creation endpoints, bound lists with capped pagination, and publish rate limits with the headers clients should watch. Contract tests run documented examples against real endpoints in CI, so a renamed field fails the build, not a consumer. Ship a quickstart to first success in minutes and a fake-data sandbox. After release, monitor errors by status and clients on deprecated versions.

WORKED EXAMPLE
One endpoint, documented completely enough to implement against:
POST /api/v1/projects
Authorization: Bearer <token>
Idempotency-Key: 9f1c2a-example-key
Content-Type: application/json
{ "name": "Portal redesign", "status": "open" }
201 Created
Location: /api/v1/projects/42
{ "data": { "id": 42, "name": "Portal redesign", "status": "open" } }
422 Unprocessable Content
{ "message": "The name field is required.",
  "errors": { "name": ["The name field is required."] } }
Repeating the POST with the same key returns the original 201, not project 43. A contract test posts exactly this example and asserts the documented shape.

STEP BY STEP
1. Freeze the surface: endpoints, methods and status codes you will support.
2. Write OpenAPI with shared error and pagination components and runnable examples, errors included.
3. Decide versioning, deprecation and changelog rules; put them where consumers land first.
4. Add idempotency keys, rate limits and capped pagination where docs promise them.
5. Contract-test the documented examples in CI.
6. Publish quickstart, reference and changelog; test as a stranger, announce, watch error rates, log questions as documentation bugs.

EXERCISE
Give a classmate only your documentation. Watch silently as they authenticate, create a project, trigger a validation error and page results. Every question is a defect: fix docs or API, rerun tests, repeat until unaided.

PROJECT CHECKPOINT
Publishable means: first success from the quickstart alone, every example passing as a contract test, and a changelog stating changes, deprecations and removal dates.

COMMON MISTAKES
Documenting only the happy path leaves clients inventing error handling. Examples from an older version teach shapes the API no longer returns. Breaking changes in a minor release destroy trust faster than any outage. Real tokens or customer data in examples are a security incident. Publishing without monitoring means learning about breakage from angry users, not dashboards.

RESOURCES
OpenAPI Specification: https://spec.openapis.org/oas/latest.html
Laravel API resources: https://laravel.com/docs/12.x/eloquent-resources
HTTP status codes, MDN: https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Status
Sunset header, RFC 8594: https://www.rfc-editor.org/rfc/rfc8594

DELIVERABLE
The published OpenAPI description, quickstart, changelog with versioning and deprecation policy, contract test results, and a release note listing endpoints, limits, known issues and how consumers get help.

CHECK YOURSELF
Which of your last three changes were breaking, and how would a consumer know? What happens when a client retries a creation after a timeout? Where does a new developer get a token, and how long until their first 201?
TEXT,
                ],
            ],
            'quiz' => [
                [
                    'question' => 'Which URL and method best deletes project 12?',
                    'options' => ['DELETE /api/projects/12', 'GET /api/deleteProject/12', 'POST /api/projects/delete', 'GET /api/projects/12?delete=1'],
                    'correctIndex' => 0,
                    'explanation' => 'The URL names the resource and the method names the action. GET must be safe and never change data, so deletion belongs to DELETE on the item URL.',
                ],
                [
                    'question' => 'A POST creates a new task and returns the task in the body. Which status code fits best?',
                    'options' => ['200 OK', '204 No Content', '201 Created', '302 Found'],
                    'correctIndex' => 2,
                    'explanation' => '201 Created signals a new resource was made, ideally with a Location header. 204 would mean there is no body to return, which contradicts returning the task.',
                ],
                [
                    'question' => 'A search for projects matching "zebra" finds none. What should the API return?',
                    'options' => ['404 Not Found', '200 OK with an empty data list', '422 Unprocessable Content', '500 Internal Server Error'],
                    'correctIndex' => 1,
                    'explanation' => 'The collection exists; it simply has no matches. Returning 200 with empty data and pagination meta lets clients render an empty state without treating it as an error.',
                ],
                [
                    'question' => 'A logged-in user with a valid token tries to edit another user\'s project. Which code is correct?',
                    'options' => ['401 Unauthorized', '400 Bad Request', '403 Forbidden', '409 Conflict'],
                    'correctIndex' => 2,
                    'explanation' => '401 means identity is missing or invalid. Here identity is known but permission is denied, which is exactly what 403 Forbidden describes.',
                ],
                [
                    'question' => 'Why cap per_page on the server, for example at 100?',
                    'options' => ['To make URLs shorter', 'Because JSON cannot hold more than 100 items', 'To hide older records permanently', 'So no client can force an enormous, slow response'],
                    'correctIndex' => 3,
                    'explanation' => 'Pagination bounds response size and server work. Without a cap, one request for a million rows can exhaust memory and bandwidth; clients page through results instead.',
                ],
                [
                    'question' => 'A form submits an empty name and an invalid status. What should the API return?',
                    'options' => ['200 with an error message in the body', '422 with an errors object keyed by field name', '404 because the project does not exist yet', 'An HTML page listing the problems'],
                    'correctIndex' => 1,
                    'explanation' => 'Validation failures are 422, and keying messages by field name lets the form attach each message to its input without parsing sentences.',
                ],
                [
                    'question' => 'Where should a bearer token be sent on each request?',
                    'options' => ['In the URL query string', 'In a cookie named token on every domain', 'In the Authorization header as Bearer followed by the token', 'In the JSON body of every request'],
                    'correctIndex' => 2,
                    'explanation' => 'The Authorization header is the standard place for bearer tokens. URLs get logged and shared, and bodies do not exist on GET requests.',
                ],
                [
                    'question' => 'After logout deletes the current Sanctum token, the client retries with the same token string. What happens?',
                    'options' => ['It still works until it expires', 'It returns 401 because the token record no longer exists', 'It returns 403 because the user is known', 'It works for reads but not writes'],
                    'correctIndex' => 1,
                    'explanation' => 'Revocation works by deleting the stored token record, so the presented string no longer matches anything and authentication fails immediately with 401.',
                ],
                [
                    'question' => 'fetch receives a 422 response. What does the promise do?',
                    'options' => ['It resolves; you must check response.ok or status yourself', 'It rejects, so catch runs', 'It retries automatically', 'It throws a SyntaxError'],
                    'correctIndex' => 0,
                    'explanation' => 'fetch rejects only on network failure or abort. HTTP error statuses resolve normally, which is why client code must branch on response.status.',
                ],
                [
                    'question' => 'A page on app.example.com calls an API on api.example.com and the browser blocks reading the response. What is the likely cause?',
                    'options' => ['The JSON is too large', 'The token needs to go in the URL', 'fetch cannot call other domains at all', 'CORS is not configured to allow that origin'],
                    'correctIndex' => 3,
                    'explanation' => 'Cross-origin reads need the API to grant permission through CORS headers for the page origin, methods, and headers. Without that, the browser hides the response from JavaScript.',
                ],
            ],
        ];
    }
}

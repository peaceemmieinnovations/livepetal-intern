<?php

namespace Database\Seeders\Courses;

class LaravelCourse
{
    public static function definition(): array
    {
        return [
            'title' => 'Laravel fundamentals: from route to database',
            'summary' => 'Build one complete posts feature while learning routing, controllers, Eloquent, validation, Blade views, authentication, authorisation and feature tests.',
            'description' => 'A beginner, project-first introduction to modern Laravel 11 and 12. Across six lessons you will build a small posts application step by step: first the routes and controller, then the database table and Eloquent model, safe validation, Blade views, login-only access with ownership rules, and finally feature tests that prove the behaviour. Every lesson adds to the same feature, so by the end you can explain how a request travels through Laravel and back to the browser.',
            'level' => 'beginner',
            'skill' => 'Laravel',
            'modules' => [
                [
                    'title' => 'Routing and controllers',
                    'minutes' => 45,
                    'body' => <<<'TXT'
OBJECTIVE
[diagram:/images/lessons/laravel-lifecycle.svg|Laravel request lifecycle from route to controller to model to view]

By the end of this lesson you can define web routes, name them, pass values from the URL, and hand each request to a controller method instead of putting logic in the route file. You will create the first version of our posts feature, which we will keep improving for the whole course.

WHY THIS MATTERS
Every page in a Laravel application starts with a route. If routes are messy, URLs break, forms point to the wrong place, and nobody can tell which code handles a request. Controllers give that handling code a clear home, so later lessons can add database queries, validation and security without rewriting everything.

LEARN
Web routes live in routes/web.php. A route combines an HTTP verb, a URL pattern and an action. GET reads a page, POST creates something, PUT or PATCH updates, and DELETE removes. Route parameters in curly braces capture part of the URL, and naming a route with name() lets the rest of the app generate URLs with the route() helper instead of hard-coding paths. A controller is a class, usually in app/Http/Controllers, whose public methods each handle one action. The conventional resource actions are index, create, store, show, edit, update and destroy. Keep controllers focused: receive the request, coordinate the work, return a response such as a view or a redirect.

WORKED EXAMPLE
Create the controller from your project folder, then register explicit routes so you can see every verb:

php artisan make:controller PostController

In routes/web.php:

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

In app/Http/Controllers/PostController.php:

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return view('posts.index');
    }

    public function show(string $post)
    {
        return view('posts.show', ['postId' => $post]);
    }
}

Run php artisan route:list to inspect the result. Notice /posts/create is registered before /posts/{post}; otherwise Laravel could treat the word create as a post identifier. Once the pattern is familiar, Route::resource('posts', PostController::class) registers all seven conventional routes in one line.

STEP BY STEP
1. Run php artisan make:controller PostController.
2. Add the four routes above to routes/web.php and import the controller.
3. Add index, create, store and show methods that return simple views or, for store, a redirect to route('posts.index').
4. Run php artisan route:list --name=posts and confirm each verb, URI and name.
5. Visit /posts and /posts/7 in the browser, even if the views only contain placeholder text for now.

EXERCISE
Add edit, update and destroy routes using GET /posts/{post}/edit, PATCH /posts/{post} and DELETE /posts/{post}, named posts.edit, posts.update and posts.destroy. Then replace all seven explicit routes with one Route::resource line and compare the route:list output before and after.

PROJECT CHECKPOINT
Your posts feature now has a controller and named routes for listing, creating, storing and viewing posts. No database exists yet; that is deliberate, because the URL structure should be clear before data arrives.

COMMON MISTAKES
Putting database queries or long logic inside route closures makes code hard to test and reuse. Forgetting the controller import causes a class-not-found error. Using POST for a page that only displays data breaks browser expectations. Hard-coding /posts everywhere means a URL change requires hunting through views; named routes prevent that. Finally, ordering matters: put specific routes such as /posts/create before wildcard routes such as /posts/{post}.

RESOURCES
Routing: https://laravel.com/docs/12.x/routing
Controllers: https://laravel.com/docs/12.x/controllers
Artisan commands: https://laravel.com/docs/12.x/artisan

DELIVERABLE
A PostController, working named post routes verified with route:list, and placeholder responses for index and show.

CHECK YOURSELF
Can you explain the difference between GET /posts and POST /posts? Why is posts.create registered before posts.show? What does route('posts.show', 7) generate, and why is that safer than typing the URL by hand?
TXT,
                ],
                [
                    'title' => 'Eloquent models and migrations',
                    'minutes' => 60,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you can create a database table with a migration, represent it with an Eloquent model, insert and read records safely, and use route model binding so Laravel fetches a post for you automatically.

WHY THIS MATTERS
Real applications must remember data between requests. Migrations describe the database structure in version-controlled PHP, so every developer and server can build the same tables. Eloquent lets you work with rows as objects and relationships instead of writing raw SQL for everyday operations, while still allowing query builder control when you need it.

LEARN
A migration has an up() method that applies a change and a down() method that reverses it. The Schema builder creates tables and columns; id() adds an auto-incrementing primary key and timestamps() adds created_at and updated_at. An Eloquent model, by default, maps to a plural snake_case table: Post maps to posts. The $fillable property lists attributes allowed for mass assignment, protecting you from a request quietly setting fields such as an owner id. Eloquent methods include create(), all(), latest(), findOrFail() and query chaining with where() and orderBy(). Route model binding means type-hinting Post $post in a controller makes Laravel look up the matching row and return a 404 automatically when it does not exist.

WORKED EXAMPLE
Generate the model and migration together:

php artisan make:model Post -m

In the generated migration, define the table:

public function up(): void
{
    Schema::create('posts', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('body');
        $table->timestamps();
    });
}

Run php artisan migrate. Then set mass assignment in app/Models/Post.php:

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['title', 'body'];
}

Create a record in php artisan tinker:

Post::create(['title' => 'Hello Laravel', 'body' => 'Our first post.']);

Now use the model in PostController:

use App\Models\Post;

public function index()
{
    $posts = Post::latest()->get();
    return view('posts.index', ['posts' => $posts]);
}

public function show(Post $post)
{
    return view('posts.show', ['post' => $post]);
}

The show route parameter must be named {post} to match the $post variable for implicit binding. Visiting /posts/9999 now returns a proper 404 instead of an error page you wrote yourself.

STEP BY STEP
1. Run php artisan make:model Post -m and edit the migration columns.
2. Run php artisan migrate and confirm the posts table exists.
3. Add title and body to $fillable in the Post model.
4. Create two posts in tinker with Post::create().
5. Update index() to pass Post::latest()->get() to the view and show() to use route model binding.
6. Test a real id and a missing id, and confirm the missing one returns 404.

EXERCISE
In tinker, fetch only posts whose title contains Laravel using Post::where('title', 'like', '%Laravel%')->get(). Then update one post with $post->update(['title' => 'Updated title']) and delete a throwaway post with $post->delete(). Notice you never wrote SQL.

PROJECT CHECKPOINT
Your posts feature now stores real data. Routes reach the controller, the controller asks Eloquent for posts, and individual posts are resolved automatically from the URL.

COMMON MISTAKES
Editing a migration that has already run on a shared database instead of creating a new migration causes environments to drift apart. Forgetting $fillable triggers a mass assignment exception, which is Laravel protecting you, not a bug. Calling Post::all() on a huge table loads everything into memory; prefer pagination or targeted queries as data grows. Mismatching the route parameter name and the controller variable name silently disables implicit binding. Never store passwords or secrets in plain columns; hashing is covered by authentication tools later.

RESOURCES
Migrations: https://laravel.com/docs/12.x/migrations
Eloquent models: https://laravel.com/docs/12.x/eloquent
Route model binding: https://laravel.com/docs/12.x/routing#route-model-binding
Database seeding and factories: https://laravel.com/docs/12.x/eloquent-factories

DELIVERABLE
A migrated posts table, a Post model with $fillable set, at least two sample posts, and controller actions reading real records.

CHECK YOURSELF
What do up() and down() do? Why does Post map to the posts table without configuration? What happens when a mass-assigned attribute is not in $fillable, and why is that behaviour desirable?
TXT,
                ],
                [
                    'title' => 'Validation before you write',
                    'minutes' => 50,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you can validate incoming form data before saving it, return helpful errors and old input to the form, and move rules into a form request class so controllers stay clean.

WHY THIS MATTERS
Users make mistakes and attackers send data you never expected. Writing unvalidated input straight to the database creates broken records, confusing errors and security holes. Validation is the gatekeeper: only data that matches your rules reaches Eloquent, and everyone else gets a clear message about what to fix.

LEARN
Calling $request->validate() with an array of rules returns only the validated data when everything passes. When validation fails, Laravel automatically redirects back, flashes error messages to the session, and preserves the submitted input so old('title') can refill the form. Common rules include required, string, max, min, email, unique and exists. You can write rules as strings separated by pipes or as arrays; arrays are clearer when rules take parameters. A form request class, generated with make:request, holds authorize() and rules() methods. Type-hinting it in a controller method runs validation before your method body executes, and $request->validated() returns the safe subset. This separation keeps controllers readable as rules grow.

WORKED EXAMPLE
Generate a form request:

php artisan make:request StorePostRequest

In app/Http/Requests/StorePostRequest.php:

public function authorize(): bool
{
    return true;
}

public function rules(): array
{
    return [
        'title' => ['required', 'string', 'max:120'],
        'body' => ['required', 'string', 'min:10'],
    ];
}

Use it in the controller store and update actions:

use App\Http\Requests\StorePostRequest;
use App\Models\Post;

public function store(StorePostRequest $request)
{
    $post = Post::create($request->validated());

    return redirect()
        ->route('posts.show', $post)
        ->with('status', 'Post created.');
}

public function update(StorePostRequest $request, Post $post)
{
    $post->update($request->validated());

    return redirect()->route('posts.show', $post);
}

Because validated() only returns title and body, extra submitted fields cannot sneak into mass assignment. In the Blade form, show errors and refill fields:

<input name="title" value="{{ old('title') }}">
@error('title')
    <p>{{ $message }}</p>
@enderror

For a quick one-off check inside a controller, $validated = $request->validate([...]) works the same way, but the form request scales better.

STEP BY STEP
1. Run php artisan make:request StorePostRequest.
2. Set authorize() to return true for now and add title and body rules.
3. Type-hint StorePostRequest in store() and update(), and save only $request->validated().
4. Add @error blocks and old() values to your create form.
5. Submit an empty form, a title over 120 characters, and a valid post; confirm each behaves correctly.
6. Try adding an unexpected field to the request and confirm it is ignored.

EXERCISE
Add a rule that title must be unique in the posts table for new posts. Then think about updates: the same rule would reject a post keeping its own title. Research Rule::unique('posts')->ignore($post) in the validation docs and note how you would apply it in an UpdatePostRequest.

PROJECT CHECKPOINT
Posts can now be created and updated safely. Invalid data never reaches the database, and users see specific errors with their input preserved instead of losing their work.

COMMON MISTAKES
Saving $request->all() instead of validated data reopens mass assignment risks. Validating only in JavaScript is not validation at all, because requests can bypass the browser. Rules that are too strict, such as a tiny max length, frustrate legitimate users; rules that are too loose store junk. Forgetting old() makes users retype everything after one small error. Returning authorize() as false by default in a generated form request causes a mysterious 403 until you change it. Finally, validation messages should tell users how to fix the problem, not merely that something failed.

RESOURCES
Validation: https://laravel.com/docs/12.x/validation
Form requests: https://laravel.com/docs/12.x/validation#form-request-validation
Available validation rules: https://laravel.com/docs/12.x/validation#available-validation-rules

DELIVERABLE
A StorePostRequest with title and body rules, controller actions saving only validated data, and a form that displays errors and old input.

CHECK YOURSELF
What does validated() return that all() does not guarantee? What does Laravel do automatically when validation fails? When would you choose a form request over validating inside the controller?
TXT,
                ],
                [
                    'title' => 'Views and the request lifecycle',
                    'minutes' => 55,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you can build Blade templates with a shared layout, display posts safely, build create and edit forms with CSRF protection, and trace a request from the browser through Laravel and back as a response.

WHY THIS MATTERS
Users judge your application by what they see and how forms behave. Blade gives you layouts, components and escaped output so pages stay consistent and safe. Understanding the request lifecycle turns mysterious errors into a checklist: was it routing, middleware, the controller, the model, or the view?

LEARN
Blade templates live in resources/views and end in .blade.php. A layout defines the page shell with @yield('content'); child views use @extends and fill @section('content'). Double curly braces echo escaped output, which prevents user-supplied HTML and scripts from running in other visitors' browsers; only use unescaped output for content you fully trust and have sanitised. Control structures include @foreach, @if and @empty. Every form that changes data needs @csrf, which inserts a token Laravel verifies to block cross-site request forgery. HTML forms only send GET or POST natively, so @method('PATCH') or @method('DELETE') spoofs the verb Laravel routing expects. The lifecycle is: public/index.php receives the request, the framework bootstraps, middleware runs, the router matches a route, the controller executes, Eloquent may query the database, a view or redirect becomes the response, and middleware runs again on the way out. In Laravel 11 and 12, middleware and routing are configured in bootstrap/app.php rather than the old HTTP kernel.

WORKED EXAMPLE
Create resources/views/layouts/app.blade.php:

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Posts</title>
</head>
<body>
    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif
    @yield('content')
</body>
</html>

Create resources/views/posts/index.blade.php:

@extends('layouts.app')

@section('content')
    <h1>Posts</h1>
    <a href="{{ route('posts.create') }}">New post</a>
    @forelse ($posts as $post)
        <article>
            <h2>
                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
            </h2>
            <p>{{ $post->created_at->diffForHumans() }}</p>
        </article>
    @empty
        <p>No posts yet. Write the first one.</p>
    @endforelse
@endsection

The create form in resources/views/posts/create.blade.php:

@extends('layouts.app')

@section('content')
    <form method="POST" action="{{ route('posts.store') }}">
        @csrf
        <label>Title <input name="title" value="{{ old('title') }}"></label>
        @error('title') <p>{{ $message }}</p> @enderror
        <label>Body <textarea name="body">{{ old('body') }}</textarea></label>
        @error('body') <p>{{ $message }}</p> @enderror
        <button type="submit">Publish</button>
    </form>
@endsection

An edit form is the same shape, posting to route('posts.update', $post) with @method('PATCH') added after @csrf, and values filled from old('title', $post->title).

STEP BY STEP
1. Create the layout with a status message area and @yield('content').
2. Build index, show, create and edit Blade views extending the layout.
3. Link between pages only with named routes.
4. Add @csrf to every form and @method('PATCH') or @method('DELETE') where needed.
5. Create, edit and delete a post through the browser and watch each redirect.
6. Temporarily remove @csrf, submit, and observe the 419 response, then restore it.

EXERCISE
Add a delete button on the show page as its own small form using @method('DELETE'), with a JavaScript confirm prompt. Then break one thing at a time, such as renaming a view variable, and practise reading the error page to identify which lifecycle stage failed.

PROJECT CHECKPOINT
Your posts feature is now usable in a browser: list, read, create, edit and delete, with consistent layout, escaped output and protected forms.

COMMON MISTAKES
Echoing user content unescaped invites cross-site scripting. Forgetting @csrf produces a 419 Page Expired error. Using a plain link for delete performs a GET that changes data, which crawlers and prefetchers can trigger accidentally. Putting queries inside Blade views hides logic where it is hard to test; prepare data in the controller. Duplicating the full HTML shell in every view makes design changes painful, which layouts solve. Finally, a view-not-found error usually means the file path or dot notation is wrong: posts.index means resources/views/posts/index.blade.php.

RESOURCES
Blade templates: https://laravel.com/docs/12.x/blade
Request lifecycle: https://laravel.com/docs/12.x/lifecycle
CSRF protection: https://laravel.com/docs/12.x/csrf
Responses and redirects: https://laravel.com/docs/12.x/responses

DELIVERABLE
A shared layout plus index, show, create and edit views, with CSRF-protected forms and named-route links throughout.

CHECK YOURSELF
Why does {{ $post->title }} protect visitors? What does @method('PATCH') actually do? Walk through the lifecycle stages for submitting the create form, naming where validation and the database write happen.
TXT,
                ],
                [
                    'title' => 'Authentication and authorisation',
                    'minutes' => 65,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you can require login for creating and editing posts, record which user owns each post, and use a policy so only the owner can change or delete it, while anyone can still read published posts.

WHY THIS MATTERS
Authentication answers who are you; authorisation answers what may you do. Confusing the two is how applications end up letting any logged-in user edit everyone else's content. Ownership rules are the difference between a demo and a product people can trust with their work.

LEARN
Laravel starter kits such as Breeze, and the Laravel 12 starter kits, scaffold registration, login, password reset and email verification so you do not hand-roll password handling. The auth middleware redirects guests to the login page; apply it to routes or in the controller constructor pattern your version supports, and in Laravel 11 and 12 you can also configure middleware in bootstrap/app.php. Auth::user() and $request->user() return the logged-in user, and auth()->check() tells you whether someone is signed in. To record ownership, add a user_id foreign key to posts and define relationships: a User hasMany Post, and a Post belongsTo User. Creating through the relationship, $request->user()->posts()->create(...), sets the owner automatically. A policy class holds authorisation rules per model, such as update and delete methods returning true only when $user->id === $post->user_id. Call Gate::authorize('update', $post) in the controller (import Illuminate\Support\Facades\Gate), or use @can in Blade to hide buttons, remembering that hiding a button is presentation, not protection.

WORKED EXAMPLE
Install authentication with a starter kit following the official docs, then add ownership. Create a migration:

php artisan make:migration add_user_id_to_posts_table

Schema::table('posts', function (Blueprint $table) {
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
});

Add relationships. In app/Models/Post.php:

public function user()
{
    return $this->belongsTo(User::class);
}

In app/Models/User.php:

public function posts()
{
    return $this->hasMany(Post::class);
}

Protect write routes in routes/web.php, leaving reading public:

Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

Route::middleware('auth')->group(function () {
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::patch('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
});

Create through the owner in store():

$post = $request->user()->posts()->create($request->validated());

Generate and complete a policy:

php artisan make:policy PostPolicy --model=Post

public function update(User $user, Post $post): bool
{
    return $user->id === $post->user_id;
}

public function delete(User $user, Post $post): bool
{
    return $user->id === $post->user_id;
}

Enforce it in edit, update and destroy with Gate::authorize('update', $post); or Gate::authorize('delete', $post);, importing Illuminate\Support\Facades\Gate in the controller. Note the slim Laravel 11 and 12 base controller does not include the old authorisation trait, so the Gate facade is the reliable default. A non-owner receives a 403 response. In Blade, wrap the edit link in @can('update', $post) ... @endcan so the interface matches the rule.

STEP BY STEP
1. Install a starter kit, register an account, and confirm login and logout work.
2. Add the user_id migration, run it, and define both relationships.
3. Move write routes inside the auth middleware group; keep index and show public.
4. Change store() to create through $request->user()->posts().
5. Generate PostPolicy, implement update and delete, and call Gate::authorize() in edit, update and destroy.
6. Register a second user and prove they can read the post but get 403 on edit, update and delete.

EXERCISE
Add an admin flag discussion to your notes: should an administrator override ownership? Implement it carefully using a policy before() method that returns true for admins, then test that normal users are still restricted. Reflect on why this power must be deliberate and audited.

PROJECT CHECKPOINT
Your posts feature now has real users, recorded ownership and enforced permissions. Guests read, members write, and only owners modify their own posts.

COMMON MISTAKES
Hiding edit buttons without server-side authorisation leaves the endpoint open to anyone who crafts a request. Trusting a user_id submitted from a form lets users assign posts to other people; always derive the owner from the authenticated session. Adding user_id to $fillable is risky for the same reason; the relationship sets it safely. Forgetting cascade behaviour can leave orphaned posts or block user deletion unexpectedly, so choose deliberately. Rolling your own password hashing or reset tokens invites serious vulnerabilities; use the framework tools. Finally, testing only as the owner hides permission bugs, so always test as a second user and as a guest.

RESOURCES
Authentication: https://laravel.com/docs/12.x/authentication
Authorisation and policies: https://laravel.com/docs/12.x/authorization
Eloquent relationships: https://laravel.com/docs/12.x/eloquent-relationships
Middleware: https://laravel.com/docs/12.x/middleware

DELIVERABLE
Login-protected write routes, posts owned by users through relationships, and a PostPolicy enforced in the controller and reflected in Blade.

CHECK YOURSELF
What is the difference between a 403 and a redirect to login? Why must ownership come from the session rather than form input? Where exactly is authorisation enforced, and why is @can alone not enough?
TXT,
                ],
                [
                    'title' => 'Testing the feature you just built',
                    'minutes' => 60,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you can write feature tests that simulate real HTTP requests to your posts feature, use factories to arrange data, and prove that guests, owners and other users each get exactly the access they should.

WHY THIS MATTERS
Manual clicking checks today's behaviour once; tests check it every time you change code. Feature tests are especially valuable in Laravel because they exercise routing, middleware, validation, policies, the database and responses together, catching the integration mistakes unit tests miss. They turn the rules from earlier lessons into permanent, executable evidence.

LEARN
Tests live in tests/Feature and tests/Unit, and run with php artisan test. A feature test makes requests with methods such as $this->get(), $this->post() and $this->patch(), then asserts on the response with assertOk(), assertRedirect(), assertForbidden() and assertSessionHasErrors(). The RefreshDatabase trait rebuilds the test database for each test so tests stay independent; configure a separate testing database, commonly SQLite in memory, so real data is never touched. Factories generate model instances with realistic fake data: php artisan make:factory PostFactory creates a definition, and Post::factory()->create() inserts a row, optionally with ->for($user) to set the owner. actingAs($user) signs a user in for the request. assertDatabaseHas() checks a row exists, and assertDatabaseMissing() checks it does not. Follow arrange, act, assert: set up users and posts, make one request, then verify the outcome. Test behaviour and rules, not internal implementation details, so refactoring does not break tests unnecessarily.

WORKED EXAMPLE
Generate a factory and a test:

php artisan make:factory PostFactory
php artisan make:test PostTest

In database/factories/PostFactory.php:

public function definition(): array
{
    return [
        'title' => fake()->sentence(),
        'body' => fake()->paragraphs(3, true),
        'user_id' => User::factory(),
    ];
}

In tests/Feature/PostTest.php:

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_read_posts(): void
    {
        $post = Post::factory()->create();

        $this->get(route('posts.index'))->assertOk();
        $this->get(route('posts.show', $post))->assertOk();
    }

    public function test_guests_cannot_create_posts(): void
    {
        $this->post(route('posts.store'), [
            'title' => 'Nope',
            'body' => 'Guests must not write posts.',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_a_user_can_create_a_post(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('posts.store'), [
            'title' => 'My first tested post',
            'body' => 'This body is long enough to pass validation.',
        ]);

        $post = Post::first();
        $response->assertRedirect(route('posts.show', $post));
        $this->assertDatabaseHas('posts', [
            'title' => 'My first tested post',
            'user_id' => $user->id,
        ]);
    }

    public function test_invalid_data_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('posts.store'), ['title' => '', 'body' => 'short'])
            ->assertSessionHasErrors(['title', 'body']);

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_only_the_owner_can_update_a_post(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $post = Post::factory()->for($owner)->create();

        $this->actingAs($other)
            ->patch(route('posts.update', $post), [
                'title' => 'Hijacked',
                'body' => 'This change must never be saved.',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => $post->title]);
    }
}

Run php artisan test --filter=PostTest and watch each rule pass.

STEP BY STEP
1. Confirm your testing database is separate from development data.
2. Create PostFactory with title, body and an owning user.
3. Write the guest reading and guest creation tests first.
4. Add owner creation, validation failure and non-owner update tests.
5. Run php artisan test --filter=PostTest and fix failures by reading the first error carefully.
6. Deliberately break one rule, such as removing the Gate::authorize() call, confirm a test fails, then restore it.

EXERCISE
Add tests that the owner can update and delete their post, that deleting removes the row, and that a missing post returns 404 with assertNotFound(). Then run the full suite with php artisan test, not only your file.

PROJECT CHECKPOINT
The complete posts feature, from route to database to policy, is now guarded by automated tests. You can refactor or extend it and know within seconds whether the core rules still hold.

COMMON MISTAKES
Running tests against your development database destroys real data; always use a dedicated testing connection. Tests that depend on execution order or leftover rows pass locally and fail in CI, which RefreshDatabase and factories prevent. Asserting only the status code misses wrong data being saved, so pair response assertions with database assertions. Testing implementation details, such as exact internal method calls, makes tests brittle. Writing tests after a bug without first seeing them fail can produce tests that prove nothing; the break-it step above guards against that. Finally, one giant test covering everything is hard to debug; small tests with descriptive names point straight at the broken rule.

RESOURCES
Testing: https://laravel.com/docs/12.x/testing
HTTP tests: https://laravel.com/docs/12.x/http-tests
Database testing: https://laravel.com/docs/12.x/database-testing
Model factories: https://laravel.com/docs/12.x/eloquent-factories

DELIVERABLE
A PostFactory and a passing PostTest covering guest access, creation, validation and ownership, run with php artisan test.

CHECK YOURSELF
Why do feature tests catch mistakes unit tests miss? What does RefreshDatabase protect you from? Which test would fail first if you removed the auth middleware, and which if you removed the policy check?
TXT,
                ],
                [
                    'title' => 'Capstone: ship a tested CRUD feature',
                    'minutes' => 110,
                    'body' => <<<'TXT'
OBJECTIVE
Ship one complete, tested CRUD feature of your own, such as personal notes or project tasks: migration, model, factory, resource controller, form requests, policy, Blade views, and tests for guests, owners, other users and invalid data.

WHY THIS MATTERS
Tutorials prove you can follow steps; a self-built feature proves you can decide. Clients need this loop delivered safely: data modelled correctly, only validated input saved, users restricted to their own records, tests guarding every rule. Building it without copying the posts lesson is the beginner-to-professional jump.

LEARN
Start from rules, not code. Write the contract: who can create, view, update, delete; which fields exist; validation per field; what guests and non-owners see. Generate pieces with Artisan: model with migration, factory and resource controller, then form requests and a policy. Route model binding returns 404 for missing records; named routes keep Blade and tests free of hard-coded URLs. Keep controllers thin: form requests validate, policy authorises, model owns relationships, Blade displays escaped data. Only validated data reaches create and update, and user_id comes from the authenticated user, never submitted input. Tests mirror the contract, one rule each, using factories and RefreshDatabase, asserting response and database. Seed demo data so reviewers see it working immediately.

WORKED EXAMPLE
Scaffold notes and wire the safe write path:
    php artisan make:model Note -mfc --resource
    php artisan make:request StoreNoteRequest
    php artisan make:policy NotePolicy --model=Note
    Route::resource('notes', NoteController::class)->middleware('auth');
    public function store(StoreNoteRequest $request)
    {
        $note = $request->user()->notes()->create($request->validated());
        return redirect()->route('notes.show', $note);
    }
    public function update(UpdateNoteRequest $request, Note $note)
    {
        Gate::authorize('update', $note);
        $note->update($request->validated());
        return redirect()->route('notes.show', $note);
    }
Creating through the user relationship sets ownership server-side; a tampered form cannot assign notes to someone else.

STEP BY STEP
1. Write the contract: fields, validation, permissions per user type.
2. Generate model, migration, factory, resource controller, form requests, policy.
3. Define schema: foreign key to users, fillable fields, relationship.
4. Register resource routes; build index, show, create, edit views with old input and errors.
5. Implement store, update, destroy with validated data and Gate authorisation.
6. Test: guest redirected, owner creates, invalid rejected, non-owner forbidden, owner updates/deletes, missing record 404.
7. Run php artisan test; break one rule, watch a test fail, restore it.
8. Add demo seed data, run the full suite, document setup in the README.

EXERCISE
Add one professional touch: title search via query scope, index pagination, unique-title-per-user rule, or soft deletes. Write its test first, watch it fail, implement until green, keeping the whole suite passing.

PROJECT CHECKPOINT
You shipped a feature nobody handed you: modelled, validated, authorised, rendered, proven by tests, with demo data and docs. With the posts app, you can explain two complete request lifecycles and every decision.

COMMON MISTAKES
Trusting user_id from the form; copy-pasted validation drifting between store and update; ownership checked in Blade but not the controller, so crafted requests bypass it; status-only assertions while wrong data saves; tests against the development database; stopping before non-owner and invalid cases pass.

RESOURCES
Resource controllers: https://laravel.com/docs/12.x/controllers#resource-controllers
Form requests: https://laravel.com/docs/12.x/validation#form-request-validation
Policies: https://laravel.com/docs/12.x/authorization
HTTP tests: https://laravel.com/docs/12.x/http-tests

DELIVERABLE
A CRUD feature with migration, model, factory, resource controller, form requests, policy and Blade views; passing tests for guest, owner, non-owner, validation and 404; demo seed data; README setup instructions.

CHECK YOURSELF
1. Why must user_id come from the authenticated user, never form input?
2. Which layer owns validation, authorisation and display, and why separate them?
3. Which test proves the policy holds against a crafted request?
TXT,
                ],
            ],
            'quiz' => [
                [
                    'question' => 'Which route definition correctly handles creating a new post when a form is submitted?',
                    'options' => [
                        'Route::get(\'/posts\', [PostController::class, \'store\'])',
                        'Route::post(\'/posts\', [PostController::class, \'store\'])->name(\'posts.store\')',
                        'Route::delete(\'/posts\', [PostController::class, \'store\'])',
                        'Route::view(\'/posts\', \'posts.store\')',
                    ],
                    'correct_index' => 1,
                    'explanation' => 'Creating data uses POST to the collection URL, conventionally handled by the store action. GET should only read, DELETE removes, and a view route cannot process a submission.',
                ],
                [
                    'question' => 'Why should the /posts/create route be registered before /posts/{post}?',
                    'options' => [
                        'Alphabetical order is required by Laravel',
                        'Create routes must always come first in the file',
                        'Otherwise the word create can be captured as the {post} parameter',
                        'It makes the route list load faster',
                    ],
                    'correct_index' => 2,
                    'explanation' => 'Laravel matches routes in registration order. If the wildcard route comes first, create is treated as a post identifier instead of reaching the create action.',
                ],
                [
                    'question' => 'What does the $fillable property on the Post model control?',
                    'options' => [
                        'Which attributes may be set through mass assignment such as Post::create()',
                        'Which columns are shown in Blade views',
                        'Which fields are required by validation',
                        'Which users may edit the post',
                    ],
                    'correct_index' => 0,
                    'explanation' => '$fillable is a mass-assignment allow list. Attributes not listed, such as user_id, cannot be set by passing an array to create() or update(), which blocks attackers from injecting unexpected fields.',
                ],
                [
                    'question' => 'In a controller method show(Post $post), with a route parameter named {post}, what does Laravel do automatically?',
                    'options' => [
                        'Creates a new empty post',
                        'Validates the post title and body',
                        'Checks the current user owns the post',
                        'Looks up the post by id and returns a 404 if it does not exist',
                    ],
                    'correct_index' => 3,
                    'explanation' => 'This is implicit route model binding. Laravel resolves the model from the URL segment and responds with 404 when no matching row exists. Ownership still needs a separate policy check.',
                ],
                [
                    'question' => 'After validation fails in a form request, what does Laravel do by default?',
                    'options' => [
                        'Saves the record anyway and logs a warning',
                        'Redirects back with errors and old input flashed to the session',
                        'Returns a 500 error page',
                        'Clears the form and redirects to the homepage',
                    ],
                    'correct_index' => 1,
                    'explanation' => 'Laravel redirects back automatically, flashing validation errors and submitted input so Blade can show messages with @error and refill fields with old(). Nothing is written to the database.',
                ],
                [
                    'question' => 'Why save $request->validated() instead of $request->all()?',
                    'options' => [
                        'validated() is faster on large forms',
                        'all() only works for GET requests',
                        'validated() returns only fields covered by rules, so extra submitted fields cannot reach mass assignment',
                        'validated() also hashes every value',
                    ],
                    'correct_index' => 2,
                    'explanation' => 'validated() returns the safe subset defined by your rules. Using all() would pass any extra fields a user submits, weakening the protection $fillable and validation provide together.',
                ],
                [
                    'question' => 'What happens when a form that changes data is submitted without @csrf?',
                    'options' => [
                        'Laravel accepts it but shows a warning',
                        'The request is converted to GET',
                        'Only administrators can submit it',
                        'Laravel rejects it, typically with a 419 Page Expired response',
                    ],
                    'correct_index' => 3,
                    'explanation' => 'The CSRF token proves the submission came from your own site. Without a valid token, Laravel blocks the request to prevent cross-site request forgery.',
                ],
                [
                    'question' => 'Why does {{ $post->title }} in Blade protect visitors?',
                    'options' => [
                        'It escapes HTML, so user-supplied markup and scripts are displayed as text instead of running',
                        'It encrypts the title in the database',
                        'It hides the title from guests',
                        'It validates the title length',
                    ],
                    'correct_index' => 0,
                    'explanation' => 'Double curly braces echo escaped output. If a title contains script tags, browsers show them as harmless text rather than executing them, preventing cross-site scripting.',
                ],
                [
                    'question' => 'A logged-in user tries to update another user\'s post and your policy returns false. What is the correct outcome?',
                    'options' => [
                        'A redirect to the login page',
                        'The update succeeds because they are authenticated',
                        'A 403 Forbidden response and no change to the post',
                        'The post is transferred to them',
                    ],
                    'correct_index' => 2,
                    'explanation' => 'Authentication proves identity, but authorisation decides permission. A policy denial produces 403 Forbidden; a login redirect is for guests who are not authenticated at all.',
                ],
                [
                    'question' => 'In a feature test, what is the safest way to arrange a post owned by a specific user?',
                    'options' => [
                        'Insert rows into the production database before testing',
                        'Use Post::factory()->for($user)->create() with RefreshDatabase and a testing database',
                        'Copy an existing post from the live site',
                        'Disable the database and mock every model',
                    ],
                    'correct_index' => 1,
                    'explanation' => 'Factories create realistic test data quickly, for() sets the owner relationship, and RefreshDatabase with a dedicated testing database keeps tests independent and real data untouched.',
                ],
            ],
        ];
    }
}

<?php

namespace Database\Seeders\Courses;

class JavaScriptCourse
{
    public static function definition(): array
    {
        return [
            'title' => 'JavaScript essentials for the web',
            'summary' => 'Learn the JavaScript you need to make web pages respond, update, collect input, load data, and recover from bugs with confidence.',
            'description' => 'A practical beginner course for students who know basic HTML and CSS. Across six hands-on lessons you will build one small study-task app step by step: first storing values and writing functions, then organising tasks in arrays and objects, rendering them into the page, handling clicks and form submissions, loading sample data with fetch, and finally debugging calmly with the browser console. Every lesson includes a worked example you can run, a guided exercise, and a checkpoint for your project, so you finish with working code and a clear mental model rather than memorised syntax.',
            'level' => 'beginner',
            'skill' => 'JavaScript',
            'modules' => [
                [
                    'title' => 'Variables, types and functions',
                    'minutes' => 45,
                    'body' => <<<'TXT'
OBJECTIVE
[diagram:/images/lessons/javascript-fetch.svg|Fetch states: idle, loading, success or error]

By the end of this lesson you will declare variables with let and const, recognise the main JavaScript types, combine values safely, and write small functions that take input and return a result. You will start the course project, a study-task planner, by calculating study time in code.

WHY THIS MATTERS
Every interactive page is built from values that change: a name typed by a user, a price, a score, whether a task is done. Variables give those values names so your code can read clearly. Functions package a repeated calculation once, so fixing it in one place fixes it everywhere.

LEARN
Use const for a value that will not be reassigned, and let for a value that will change. Prefer const by default; reach for let only when reassignment is truly needed. Avoid var in new code, because its scoping rules surprise beginners. Names should describe the value: minutesPerSession is clearer than m. JavaScript is case-sensitive, so total and Total are different names.
The common types are string for text in quotes, number for integers and decimals, boolean for true or false, undefined for a declared variable with no value yet, and null for an intentionally empty value. Use typeof to ask what type a value is, for example typeof 42 returns "number". Beware one famous quirk: typeof null returns "object", a historical bug kept for compatibility.
Template literals use backticks and let you insert values with dollar-brace syntax, which is cleaner than joining many pieces with plus signs. Comparison needs care too: use === for strict equality, because == converts types before comparing and can give surprising answers, such as "5" == 5 being true while "5" === 5 is false.
A function declaration names a reusable block. Parameters are placeholders for input, arguments are the real values you pass, and return sends a result back to the caller. Code after return in the same function does not run. Arrow functions are a shorter syntax you will see often.

WORKED EXAMPLE
const learnerName = "Ada";
let sessionsDone = 3;
const minutesPerSession = 25;
const isReady = true;

function totalStudyMinutes(sessions, minutesEach) {
  return sessions * minutesEach;
}

const total = totalStudyMinutes(sessionsDone, minutesPerSession);
console.log(`${learnerName} studied ${total} minutes.`);
console.log(typeof total, typeof learnerName, typeof isReady);

sessionsDone = sessionsDone + 1;
console.log(totalStudyMinutes(sessionsDone, minutesPerSession));

The first log prints "Ada studied 75 minutes." Notice sessionsDone can change because it was declared with let, while minutesPerSession cannot be reassigned because it is const.

STEP BY STEP
1. Open your browser console, or create app.js and link it from an HTML page with a script tag placed before the closing body tag.
2. Declare your name with const and a session count with let, then log both.
3. Log typeof for a string, a number, and a boolean, and predict each answer before pressing Enter.
4. Write totalStudyMinutes exactly as above and call it with two different pairs of numbers.
5. Change the session count, call the function again, and confirm the new result.
6. Try reassigning a const once, read the error, then undo it. Meeting that error now makes it familiar later.

EXERCISE
Write a function greetLearner(name, topic) that returns a sentence such as "Hello Ada, today we practise JavaScript." Call it for two different people and topics. Then write remainingMinutes(goal, done) that returns goal minus done, and test it with goal 120 and done 75. If the result is negative, that simply means the goal was exceeded; note that thought for later lessons.

PROJECT CHECKPOINT
Create your study-task planner folder with index.html and app.js. In app.js, store the learner name, a daily goal in minutes, and sessions completed. Add totalStudyMinutes and log a friendly progress sentence using a template literal. This small file is the seed of the whole project.

COMMON MISTAKES
Reassigning a const and assuming the code is broken, when the error is actually protecting you. Using == instead of === and getting confused by type conversion. Forgetting return, so the function runs but gives back undefined. Naming variables vaguely, then forgetting what they hold. Putting text in quotes when you meant a variable name, which logs the word itself instead of its value.

RESOURCES
MDN grammar and types: https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide/Grammar_and_types
MDN functions guide: https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide/Functions
MDN template literals: https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Template_literals

DELIVERABLE
A running app.js that declares at least one const and one let, defines two functions with parameters and return values, and logs a progress sentence built with a template literal, with no errors in the console.

CHECK YOURSELF
1. When should you choose let instead of const?
2. What does a function return if it has no return statement?
3. Why is === usually safer than == when comparing values?
TXT,
                ],
                [
                    'title' => 'Arrays and objects',
                    'minutes' => 50,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you will store a list of study tasks in an array, describe each task as an object, read and update their properties, and transform the list with map, filter, and find. Your planner will move from single values to real, organised data.

WHY THIS MATTERS
Real apps rarely handle one value at a time. A task list, a cart, a class register, and a feed of posts are all collections. Arrays keep items in order, objects keep related facts together, and together they are the shape of almost all data you will receive from an API later.

LEARN
An array is an ordered list in square brackets. Items are reached by index, and counting starts at zero, so tasks[0] is the first task. The length property tells you how many items exist. push adds an item to the end, and pop removes the last one. A for...of loop visits each item in turn without you managing an index counter.
An object groups named properties in curly braces, such as title, minutes, and done. Read a property with dot notation, tasks[0].title, and update it the same way, tasks[0].done = true. Because objects and arrays are reference types, a const array can still have items added or changed; const only prevents reassigning the variable itself to a different array.
Three methods do most everyday work. map builds a new array by transforming every item, ideal for turning tasks into display strings. filter builds a new array containing only items that pass a test, such as unfinished tasks. find returns the first matching item, or undefined when nothing matches. Each takes a callback function, often written as a short arrow function. Importantly, map and filter do not change the original array, which keeps your data predictable.
Destructuring pulls properties into variables: const { title, minutes } = task;. Spread copies an object or array, so you can update a copy without mutating the original.

WORKED EXAMPLE
const tasks = [
  { id: 1, title: "Revise JavaScript variables", minutes: 25, done: true },
  { id: 2, title: "Practise array methods", minutes: 40, done: false },
  { id: 3, title: "Build the task list page", minutes: 60, done: false },
];

tasks.push({ id: 4, title: "Write project notes", minutes: 15, done: false });

const openTasks = tasks.filter((task) => !task.done);
const titles = tasks.map((task) => task.title);
const nextTask = tasks.find((task) => !task.done);

console.log(tasks.length);
console.log(openTasks.length);
console.log(titles);
console.log(nextTask.title);

const updated = { ...nextTask, done: true };
console.log(updated);

Here length is 4, openTasks has 3 items, and nextTask is the array-methods task. The spread copy marks it done without changing the original object in the array.

STEP BY STEP
1. Type the tasks array into app.js and log it; expand it in the console to inspect each object.
2. Log tasks[0].title, then change its done value and log it again.
3. Push a fourth task of your own and confirm length increased.
4. Use filter to list unfinished tasks and map to list all titles.
5. Use find to get the first unfinished task, then deliberately search for an id that does not exist and observe undefined.
6. Copy one task with spread, change a property on the copy, and prove the original is untouched.

EXERCISE
Add a priority property to each task with values such as "high" or "low". Then write code that filters only high-priority unfinished tasks, maps them to their titles, and logs the result. Finally, total all task minutes with a for...of loop and a let total starting at zero.

PROJECT CHECKPOINT
Replace the single progress values in your planner with the tasks array of at least four objects, each with id, title, minutes, and done. Log the number of open tasks and the title of the next task. Keep the totalStudyMinutes function from lesson one; you will reuse it when displaying progress.

COMMON MISTAKES
Starting indexes at one and reading the wrong item, or reading past the end and getting undefined. Confusing map, which transforms every item, with filter, which keeps some items. Forgetting that find can return undefined, then crashing when reading .title from it. Mutating an object you meant to copy. Using an equals sign instead of === inside a filter test.

RESOURCES
MDN arrays: https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Array
MDN working with objects: https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide/Working_with_objects
MDN destructuring: https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Operators/Destructuring

DELIVERABLE
An app.js containing a tasks array of objects, one push, one filter, one map, and one find, each logged so you can show the result, plus a total-minutes calculation over the whole list.

CHECK YOURSELF
1. What is the index of the first item in an array, and what does length count?
2. How do map and filter differ in what they return?
3. Why can you push into a const array but not reassign it?
TXT,
                ],
                [
                    'title' => 'DOM selection and updates',
                    'minutes' => 55,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you will select elements from the page, read and change their text and classes, create new elements, and render your whole task list from data. Your planner stops being console-only and becomes something a visitor can actually see.

WHY THIS MATTERS
The DOM, short for Document Object Model, is the browser's live representation of your HTML. JavaScript does not edit your HTML file; it edits this in-memory tree, and the browser repaints the result. Almost every visible change on a modern page, from a cart count to a chat message, is a DOM update. Rendering from data lets the same code show ten tasks or ten thousand.

LEARN
document.querySelector takes a CSS selector and returns the first matching element, or null if there is none. document.querySelectorAll returns all matches as a NodeList, which you can loop over with for...of or forEach. Select by id with a hash, by class with a dot, exactly as in CSS. A missing element gives null, and touching a property of null is a common beginner error, so check selectors and run the script after the elements exist (end of body, or defer).
textContent reads or sets plain text safely, because the browser treats it as text, never as markup. Prefer it whenever the content comes from data or a user. innerHTML parses a string as HTML, which is powerful but risky with untrusted input, since injected markup can run scripts; avoid it for user content.
classList gives you add, remove, toggle, and contains for styling state, so JavaScript decides what is true and CSS decides how it looks. To build elements, use document.createElement, set their text and classes, then append them to a parent with append. Clearing a container before re-rendering is as simple as setting its textContent to an empty string.
The key pattern is a render function: given the current data, rebuild the visible list. When data changes, call render again instead of patching pieces by hand. This single source of truth prevents the page and the data drifting apart.

WORKED EXAMPLE
Assume index.html contains a heading with id "heading", a paragraph with id "summary", and an empty list with id "task-list".

const heading = document.querySelector("#heading");
const summary = document.querySelector("#summary");
const list = document.querySelector("#task-list");

heading.textContent = "My study tasks";

function renderTasks(tasks) {
  list.textContent = "";
  for (const task of tasks) {
    const item = document.createElement("li");
    item.textContent = `${task.title} (${task.minutes} min)`;
    if (task.done) {
      item.classList.add("done");
    }
    list.append(item);
  }
  const open = tasks.filter((task) => !task.done).length;
  summary.textContent = `${open} tasks still to do`;
}

renderTasks(tasks);

With a CSS rule such as .done { text-decoration: line-through; } completed tasks appear crossed out, and the summary always matches the data because renderTasks recomputes it every time.

STEP BY STEP
1. Add the heading, summary paragraph, and empty list to index.html, plus a .done style in your CSS.
2. Select each element in app.js and log them to confirm none is null.
3. Set the heading text from JavaScript and refresh to see it change.
4. Write renderTasks as above and call it with your tasks array.
5. In the console, mark a task done, call renderTasks(tasks) again, and watch the page update.
6. Push a new task in the console, re-render, and confirm it appears without editing HTML.

EXERCISE
Extend renderTasks so each item also shows a priority label when the task has one, for example "Revise variables (25 min) - high". Then add a second summary line showing total planned minutes, reusing a loop or your earlier calculation. Finally, toggle the done class on the heading from the console just to prove classList works on any element.

PROJECT CHECKPOINT
Your planner page now displays the task list and an open-task count, both rendered from the tasks array. The HTML contains only empty containers; everything visible comes from data. Keep renderTasks as the one place that updates the list.

COMMON MISTAKES
Running the script before the elements exist and getting null. Misspelling a selector, such as forgetting the hash for an id. Appending items repeatedly without clearing first, so the list duplicates on every render. Using innerHTML with user text and opening a security hole. Updating the page by hand in several places instead of re-rendering from data, until page and data disagree.

RESOURCES
MDN DOM introduction: https://developer.mozilla.org/en-US/docs/Web/API/Document_Object_Model/Introduction
MDN querySelector: https://developer.mozilla.org/en-US/docs/Web/API/Document/querySelector
MDN createElement: https://developer.mozilla.org/en-US/docs/Web/API/Document/createElement

DELIVERABLE
A page that renders all tasks and the open count from the array, styles completed tasks with a class, and updates correctly when you change the data and call renderTasks again.

CHECK YOURSELF
1. What does querySelector return when nothing matches, and why does that matter?
2. Why is textContent safer than innerHTML for user-provided text?
3. Why clear the list at the start of renderTasks?
TXT,
                ],
                [
                    'title' => 'Events and forms',
                    'minutes' => 60,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you will respond to clicks, handle a form submission without reloading the page, read and validate input values, and let users add tasks and mark them complete. Your planner becomes genuinely interactive.

WHY THIS MATTERS
Events are how a page listens. A click, a key press, a submitted form, and a finished load are all events the browser announces, and your code decides how to react. Forms deserve care because their default behaviour, reloading the page, is rarely what a JavaScript app wants.

LEARN
element.addEventListener("click", handler) registers a function to run when that event happens. The handler receives an event object describing what occurred, including event.target, the element actually clicked. You pass the function itself, without brackets; writing handler() would call it immediately instead of waiting.
Because your list items are re-created on every render, attaching a listener to each item is fragile. Event delegation solves this: attach one listener to the parent list, and use event.target to work out which item was clicked. Storing the task id on the element with dataset, for example item.dataset.id = task.id, lets you find the matching object in your array. Remember dataset values are always strings, so convert with Number before comparing to numeric ids.
A form fires a submit event. Calling event.preventDefault() stops the reload so your code can handle the data. Read field values through the form elements or FormData, trim whitespace, and validate before accepting: an empty title should produce a helpful message, not a blank task. After a successful add, reset the form and return focus to the first field so the user can type the next task immediately. Use proper label elements tied to inputs; they help every user, especially with screen readers.

WORKED EXAMPLE
Assume the page has a form with id "task-form" containing inputs named "title" and "minutes", a button, and a paragraph with id "form-message". In renderTasks, also set item.dataset.id = task.id on each list item.

const form = document.querySelector("#task-form");
const message = document.querySelector("#form-message");
let nextId = 5;

form.addEventListener("submit", (event) => {
  event.preventDefault();
  const data = new FormData(form);
  const title = String(data.get("title")).trim();
  const minutes = Number(data.get("minutes"));

  if (title === "" || Number.isNaN(minutes) || minutes <= 0) {
    message.textContent = "Please enter a title and minutes above zero.";
    return;
  }

  tasks.push({ id: nextId, title, minutes, done: false });
  nextId = nextId + 1;
  message.textContent = "";
  form.reset();
  renderTasks(tasks);
});

list.addEventListener("click", (event) => {
  const item = event.target.closest("li");
  if (!item) return;
  const task = tasks.find((entry) => entry.id === Number(item.dataset.id));
  if (task) {
    task.done = !task.done;
    renderTasks(tasks);
  }
});

Submitting adds a task and re-renders; clicking a task toggles its done state. The data changes first, then the page follows, exactly as in the previous lesson.

STEP BY STEP
1. Build the form in HTML with labelled title and minutes inputs and a submit button.
2. Add dataset.id to each rendered item and confirm it in the elements panel.
3. Attach the submit handler, prevent the default, and log the raw values before validating.
4. Add the validation branch and test empty, text, and negative minutes entries.
5. Push valid tasks, reset the form, and re-render; check the summary count updates.
6. Add the delegated click handler and toggle tasks done and back again.

EXERCISE
Add a priority select field to the form with low and high options, store it on new tasks, and show it in the list. Then add a "Clear completed" button outside the form that removes finished tasks. Because tasks is const, either declare it with let so you can filter it, or empty and refill it; be able to explain your choice.

PROJECT CHECKPOINT
Your planner now accepts new tasks through a validated form and toggles completion by clicking. Data remains the single source of truth, renderTasks remains the only list updater, and invalid input produces a clear message instead of a broken entry.

COMMON MISTAKES
Forgetting preventDefault, so the page reloads and your new task vanishes. Calling the handler with brackets when registering it. Comparing a dataset string to a numeric id with === and never matching. Trusting input without trimming or checking for NaN. Attaching listeners to items that get destroyed on re-render, then wondering why clicks stopped working.

RESOURCES
MDN addEventListener: https://developer.mozilla.org/en-US/docs/Web/API/EventTarget/addEventListener
MDN preventDefault: https://developer.mozilla.org/en-US/docs/Web/API/Event/preventDefault
MDN FormData: https://developer.mozilla.org/en-US/docs/Web/API/FormData

DELIVERABLE
A working form that adds validated tasks without reloading, click-to-toggle completion using delegation, and a clear error message for invalid input, all reflected immediately in the rendered list.

CHECK YOURSELF
1. What does event.preventDefault() stop on a form, and why do you want that here?
2. Why is one delegated listener on the list better than a listener on every item?
3. Why must you convert item.dataset.id with Number before comparing it?
TXT,
                ],
                [
                    'title' => 'Fetch and async data',
                    'minutes' => 60,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you will load data from an API with fetch, handle it with async and await, show loading and error states, and map the response into your task format. Your planner will work with data that arrives over the network, not just data typed into the file.

WHY THIS MATTERS
Almost every useful app talks to a server: loading posts, saving a form, checking a price. Network requests take time and can fail, so JavaScript handles them asynchronously, meaning the page stays responsive while waiting. Designing for loading, success, and error from the start is a professional habit.

LEARN
fetch(url) returns a promise, an object representing a value that will arrive later. Marking a function async lets you use await inside it to pause that function, not the whole page, until the promise settles. The first await gives you a response object; response.json() is itself asynchronous, so you await it too to get the parsed data.
A crucial detail: fetch only rejects its promise on network failure, such as no connection. An HTTP error status like 404 or 500 still resolves, so you must check response.ok yourself and throw an error when it is false. Wrap the whole flow in try and catch so both kinds of failure land in one place, and use a finally block for work that must happen either way, such as hiding a spinner.
Always give feedback: a loading message, then content on success or a plain-language error on failure. Also transform API data into your own task objects with map, so the rest of your code never needs the API's field names.
For practice, JSONPlaceholder is a free fake API. Its todos endpoint returns items with userId, id, title, and completed fields, which map neatly onto your planner.

WORKED EXAMPLE
const status = document.querySelector("#status");
const loadButton = document.querySelector("#load-button");

async function loadSampleTasks() {
  status.textContent = "Loading sample tasks...";
  loadButton.disabled = true;
  try {
    const response = await fetch("https://jsonplaceholder.typicode.com/todos?_limit=5");
    if (!response.ok) {
      throw new Error(`Request failed with status ${response.status}`);
    }
    const data = await response.json();
    const imported = data.map((item) => ({
      id: item.id,
      title: item.title,
      minutes: 30,
      done: item.completed,
    }));
    tasks.length = 0;
    tasks.push(...imported);
    renderTasks(tasks);
    status.textContent = `Loaded ${imported.length} sample tasks.`;
  } catch (error) {
    console.error(error);
    status.textContent = "Could not load tasks. Check your connection and try again.";
  } finally {
    loadButton.disabled = false;
  }
}

loadButton.addEventListener("click", loadSampleTasks);

Notice tasks is emptied and refilled rather than reassigned, which works even though it was declared with const. The button is disabled during loading so impatient double-clicks cannot start overlapping requests.

STEP BY STEP
1. Add a status paragraph and a load button to the page.
2. Write loadSampleTasks and click the button; watch the loading message appear, then the imported tasks.
3. Log the raw data before mapping, and compare its fields with your task shape.
4. Break the URL on purpose, reload, and confirm your error message appears instead of a silent failure.
5. Restore the URL, then test with your network throttled in developer tools so the loading state is easy to see.
6. Confirm the button re-enables after both success and failure, thanks to finally.

EXERCISE
Change the request to load eight todos, give each a minutes value based on its id, for example 15 plus id times 5, and show the total planned minutes after loading. Then load a deliberately wrong address and confirm your handling catches the bad status, not just network failures.

PROJECT CHECKPOINT
Your planner can now replace its tasks with live sample data, with honest loading and error states, and the imported items work with your existing form, toggling, and summary because you mapped them into your own shape. This is the same pattern real apps use with real backends.

COMMON MISTAKES
Forgetting await, then trying to read properties of a promise and getting undefined. Assuming fetch rejects on a 404, so error pages get treated as data. No loading or error UI, leaving users staring at nothing. Letting API field names leak through the whole app instead of mapping once at the boundary. Firing overlapping requests by leaving the button enabled.

RESOURCES
MDN using fetch: https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch
MDN async function: https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Statements/async_function
MDN promises guide: https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide/Using_promises

DELIVERABLE
A load button that fetches sample tasks, maps them into your format, renders them, and shows clear loading, success, and error messages, with the button disabled while a request is in flight.

CHECK YOURSELF
1. Why do you need to check response.ok even when fetch did not throw?
2. What does await pause, and what keeps running meanwhile?
3. Why map API data into your own shape instead of using it directly everywhere?
TXT,
                ],
                [
                    'title' => 'Debugging with the console',
                    'minutes' => 45,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you will read error messages properly, inspect values with console methods, set breakpoints, and follow a repeatable process for finding why code misbehaves. You will finish the course by deliberately breaking your planner and fixing it like a professional.

WHY THIS MATTERS
Bugs are the normal state of software. Confident developers use a calm method: reproduce, read the evidence, narrow down where reality diverges from expectation, fix the smallest thing, and verify. Guessing is slow and creates new bugs.

LEARN
Start with the error message itself. It names the error type, describes the problem, and gives the file and line number. A ReferenceError usually means a name is misspelled or used before declaration. A TypeError often means you called something that is not a function, or read a property of null or undefined, such as a failed querySelector. A SyntaxError means the code could not even be parsed, often a missing bracket or quote. Clicking the line reference in the console jumps straight to the offending code.
console.log is the workhorse, but label your logs so you know what you are seeing, and log objects directly so you can expand them. console.table displays an array of objects as a neat grid, perfect for your tasks. console.warn and console.error mark severity. Logging an object shows its live state when expanded, which can mislead if it changed later; a copied snapshot avoids that.
Breakpoints pause execution at a chosen line so you can inspect every variable in scope and step through line by line. Set one by clicking a line number in the sources panel, or write the debugger statement in code during development and remove it afterwards. The call stack shows who called whom, and the network panel shows fetch status codes and response bodies.

WORKED EXAMPLE
Suppose clicking a task throws "Cannot read properties of undefined (reading title)". Work the method. First reproduce it reliably: which task, which click? Then inspect the data before the failing line:

console.table(tasks);
const task = tasks.find((entry) => entry.id === Number(item.dataset.id));
console.log("clicked id:", item.dataset.id, "found:", task);

If found is undefined, the id comparison is failing. Logging typeof item.dataset.id reveals it is a string, and if you had forgotten Number, strict equality with a numeric id would never match. The fix is one conversion, verified by clicking again and watching the task toggle. Notice the process: evidence first, one small change, then re-test the exact action that failed.

STEP BY STEP
1. Open developer tools and find the console, sources, and network panels in your browser.
2. Introduce a typo in a variable name, read the ReferenceError, and jump to the line from the console.
3. Add console.table(tasks) after loading sample data and inspect the grid.
4. Set a breakpoint inside renderTasks, reload, and step through one loop iteration while watching variables.
5. Remove the breakpoint, break the fetch URL, and use the network panel to see the failed request and status.
6. Fix everything, remove temporary logs and any debugger statement, and confirm a clean console on reload.

EXERCISE
Plant three bugs in a copy of your planner: one syntax error, one wrong selector returning null, and one logic error such as filtering done tasks instead of open ones. For each, write down the symptom, the evidence you gathered, the cause, and the fix before changing code. Time yourself; the goal is method, not speed, but you will feel the method getting faster.

PROJECT CHECKPOINT
Your finished planner loads sample data, accepts new tasks, toggles completion, and shows honest status messages, with a clean console and no leftover debug code. Write a short README noting how to run it, what each function does, and one bug you fixed during the course and how you found it.

COMMON MISTAKES
Changing several things at once, so you never learn which change mattered. Ignoring the line number and re-reading the whole file. Logging without labels and drowning in mystery values. Leaving debugger statements and noisy logs in finished work. Assuming the bug is in the newest code, when the evidence points elsewhere. Declaring victory without re-testing the original failing action.

RESOURCES
MDN console API: https://developer.mozilla.org/en-US/docs/Web/API/console
MDN try and catch: https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Statements/try...catch
MDN JavaScript error reference: https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Error

DELIVERABLE
A bug-free planner with a clean console, plus a short debugging log describing at least three bugs you reproduced, diagnosed with evidence, fixed, and verified, and a README for the project.

CHECK YOURSELF
1. What three pieces of information does a good error message give you?
2. When is a breakpoint better than adding more console.log lines?
3. Why change only one thing at a time when fixing a bug?
TXT,
                ],
                [
                    'title' => 'Capstone: build a data-driven web app',
                    'minutes' => 120,
                    'body' => <<<'TXT'
OBJECTIVE
Build and finish a data-driven web app: fetch real data, keep one clear state object, render from that state, support search, filtering and sorting, handle loading, empty and error states, and persist user changes in localStorage.

WHY THIS MATTERS
Most front-end work is this pattern at larger scale: fetch data, hold state, render UI, respond to events, survive failures. Frameworks automate parts, but developers who understand the flow debug faster and learn any framework quickly. Honest error and empty states separate an app from a demo.

LEARN
Keep a single source of truth: one state object holding items, query, filter, sort and status. Every event updates state, then calls render. Render rebuilds the list with textContent and createElement, never injecting untrusted strings as HTML. Derive visible items with filter and sort on copies, so display choices never mutate original data. Fetch with async/await in try/catch, check response.ok before parsing JSON, and show loading while waiting. Distinguish loading, empty (search matched nothing) and error (request failed), each offering a next action such as retry. Persist only user data, like saved ids, as JSON in localStorage, guarding JSON.parse against corrupted storage. Keep functions small: loadData, getVisibleItems, render, saveState.

WORKED EXAMPLE
The core loop, for a study-resources list:
    const state = { items: [], query: "", onlySaved: false,
      savedIds: new Set(JSON.parse(localStorage.getItem("saved") || "[]")) };
    async function loadData() {
      renderStatus("Loading resources...");
      try {
        const res = await fetch("https://jsonplaceholder.typicode.com/todos?_limit=20");
        if (!res.ok) throw new Error("Request failed: " + res.status);
        state.items = await res.json();
        render();
      } catch {
        renderStatus("Could not load data. Check connection and retry.");
      }
    }
    const getVisibleItems = () => state.items
      .filter((i) => i.title.toLowerCase().includes(state.query))
      .filter((i) => !state.onlySaved || state.savedIds.has(i.id));
Controls only change state; render always draws getVisibleItems(), so screen and data cannot disagree.

STEP BY STEP
1. Sketch the app: data source, state shape, controls, four display states.
2. Build labelled HTML controls: search, filter, sort, list region, status line.
3. Implement loadData with response.ok, try/catch and a retry button.
4. Write render building items safely with textContent, plus an empty-state message.
5. Wire events with delegation on the list: search, filter, sort, save buttons.
6. Persist saved ids on every change; restore them on load.
7. Test deliberately: slow network, wrong URL, no-match search, reload after saving, keyboard-only.
8. Clean the console and write a README explaining state and data flow.

EXERCISE
Add one feature fitting the pattern: sorting, a live results count, or clear-all-filters. Implement it by extending state and getVisibleItems only; if you edit the DOM in several places, refactor back to render.

PROJECT CHECKPOINT
Your planner is now real app architecture: fetched data, central state, derived views, persisted choices, honest failures. You can explain how data flows from network to screen and back, the core front-end interview story.

COMMON MISTAKES
Truth scattered across DOM and variables; innerHTML with API data opening an XSS hole; forgetting response.ok so HTTP errors look like success; blank page instead of loading or empty states; sorting mutating the original array; stale whole objects in localStorage; crashing on corrupted saved JSON.

RESOURCES
Fetch API: https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch
localStorage: https://developer.mozilla.org/en-US/docs/Web/API/Window/localStorage
Array methods: https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Array
JSONPlaceholder: https://jsonplaceholder.typicode.com/guide/

DELIVERABLE
A working app with fetched data, central state, search, filter and sort, loading, empty and error states with retry, persistence surviving reload, clean console, and a README on data flow.

CHECK YOURSELF
1. Why render from one state object instead of editing the DOM per handler?
2. Which three non-happy states must the UI handle, offering what?
3. Why persist saved ids rather than whole objects?
TXT,
                ],
            ],
            'quiz' => [
                [
                    'question' => 'Which declaration should you use for a value that will never be reassigned?',
                    'options' => ['var', 'const', 'let', 'function'],
                    'correctIndex' => 1,
                    'explanation' => 'const prevents reassignment, which makes your intent clear and catches accidental changes early. Use let only when the value truly needs to change.',
                ],
                [
                    'question' => 'What does the expression "5" === 5 evaluate to?',
                    'options' => ['true, because the values look the same', 'An error', 'false, because the types differ', 'undefined'],
                    'correctIndex' => 2,
                    'explanation' => 'Strict equality compares type as well as value, so a string is never strictly equal to a number. The loose == would convert types and return true, which is why === is preferred.',
                ],
                [
                    'question' => 'Given const tasks = ["a", "b", "c"], what is tasks[1]?',
                    'options' => ['"b"', '"a"', '"c"', 'undefined'],
                    'correctIndex' => 0,
                    'explanation' => 'Array indexes start at zero, so index 0 is "a", index 1 is "b", and index 2 is "c". The length of this array is 3.',
                ],
                [
                    'question' => 'Which method returns a new array containing only the items that pass a test?',
                    'options' => ['map', 'push', 'find', 'filter'],
                    'correctIndex' => 3,
                    'explanation' => 'filter keeps items whose callback returns true. map transforms every item, find returns one item, and push adds to the original array.',
                ],
                [
                    'question' => 'What does document.querySelector("#missing") return if no element has that id?',
                    'options' => ['An empty string', 'null', 'undefined', 'An empty array'],
                    'correctIndex' => 1,
                    'explanation' => 'querySelector returns null when nothing matches. Reading a property of null throws a TypeError, so check selectors and script placement when you see that error.',
                ],
                [
                    'question' => 'Why is textContent usually safer than innerHTML for displaying user input?',
                    'options' => ['It treats the value as plain text, not markup', 'It is always faster', 'It automatically styles the text', 'It works without a DOM'],
                    'correctIndex' => 0,
                    'explanation' => 'innerHTML parses strings as HTML, so malicious input could inject markup or scripts. textContent displays the characters literally, which is what you want for user data.',
                ],
                [
                    'question' => 'In a form submit handler, what does event.preventDefault() do?',
                    'options' => ['Clears all the form fields', 'Validates the inputs automatically', 'Stops the browser reloading the page so your code can handle the data', 'Sends the form to the server in the background'],
                    'correctIndex' => 2,
                    'explanation' => 'A form normally reloads or navigates away on submit. preventDefault stops that default so JavaScript can read, validate, and use the values in place.',
                ],
                [
                    'question' => 'A list item has data-id="3". What type is item.dataset.id, and how do you compare it with a numeric id?',
                    'options' => ['Number; compare directly with ===', 'Boolean; convert with String()', 'Object; read its value property', 'String; convert with Number() before using ==='],
                    'correctIndex' => 3,
                    'explanation' => 'Dataset values are always strings. Converting with Number(item.dataset.id) lets strict equality match numeric ids stored in your data.',
                ],
                [
                    'question' => 'When fetch receives an HTTP 404 response, what happens?',
                    'options' => ['The promise rejects automatically', 'The promise resolves, so you must check response.ok yourself', 'The browser shows an alert', 'response.json() returns null'],
                    'correctIndex' => 1,
                    'explanation' => 'fetch only rejects on network failure. HTTP error statuses still resolve, which is why checking response.ok and throwing your own error is essential.',
                ],
                [
                    'question' => 'An error says "Cannot read properties of null (reading textContent)". What is the most likely cause?',
                    'options' => ['The CSS file failed to load', 'A variable was declared with const', 'querySelector found no matching element', 'The function returned undefined'],
                    'correctIndex' => 2,
                    'explanation' => 'This TypeError means the value before .textContent is null, which is exactly what querySelector returns when the selector matches nothing or the script ran too early.',
                ],
            ],
        ];
    }
}

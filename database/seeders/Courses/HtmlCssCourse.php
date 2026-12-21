<?php

namespace Database\Seeders\Courses;

class HtmlCssCourse
{
    public static function definition(): array
    {
        return [
            'title' => 'HTML and CSS foundations',
            'summary' => 'Build a real, responsive, accessible profile page from scratch with semantic HTML and modern CSS.',
            'description' => 'A beginner course that takes you from an empty file to a finished personal profile page. You will structure content with semantic HTML, style it with selectors and the cascade, lay it out with Flexbox and CSS Grid, make it responsive with media queries, and finish with accessibility basics so every visitor can use your page. Each lesson builds on the same profile page, so by the end you have a complete project, not just notes.',
            'level' => 'beginner',
            'skill' => 'HTML & CSS',
            'modules' => [
                [
                    'title' => 'Semantic HTML structure',
                    'minutes' => 45,
                    'body' => <<<'TXT'
OBJECTIVE
[diagram:/images/lessons/html-css-layout.svg|Semantic HTML page beside Flexbox row and CSS Grid layout]

By the end of this lesson you will be able to build the skeleton of a web page using semantic HTML elements such as header, nav, main, section, article, and footer, and explain why the choice of element matters as much as how the page looks.

WHY THIS MATTERS
HTML is not only about appearance. Browsers, search engines, and assistive technologies such as screen readers all read your markup to understand what each part of the page means. A page built from generic div elements can look identical to a semantic page, yet be far harder to navigate with a keyboard or screen reader, and harder for search engines to summarise. Semantic markup is free: it costs no extra effort once you know the elements, and it makes your code easier for other developers to read and maintain.

LEARN
Every HTML document starts with a doctype declaration, then an html element containing a head and a body. The head holds metadata: the character encoding, the page title shown in the browser tab, and the viewport setting that mobile browsers need. The body holds everything visible. Inside the body, use landmarks to divide the page: header for introductory content and navigation, nav for major navigation links, main for the unique central content (only one visible main per page), section for a thematic grouping that usually has a heading, article for self-contained content such as a blog post or project card, aside for related side content, and footer for closing information such as contact details and copyright. Headings run from h1 to h6 and must form a logical outline: one h1 for the page title, then h2 for main sections, h3 for subsections, never skipping levels just to change font size. Lists use ul or ol with li items. Links use a with href, and images use img with src and meaningful alt text.

WORKED EXAMPLE
Here is a small but complete semantic page skeleton. Notice that the meaning is clear even before any CSS exists.

    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Ada Lovelace - Profile</title>
    </head>
    <body>
      <header>
        <h1>Ada Lovelace</h1>
        <nav aria-label="Main">
          <ul>
            <li><a href="#about">About</a></li>
            <li><a href="#projects">Projects</a></li>
            <li><a href="#contact">Contact</a></li>
          </ul>
        </nav>
      </header>
      <main>
        <section id="about">
          <h2>About me</h2>
          <p>I am a student learning web development.</p>
        </section>
        <section id="projects">
          <h2>Projects</h2>
          <article>
            <h3>Profile page</h3>
            <p>My first hand-coded page.</p>
          </article>
        </section>
      </main>
      <footer>
        <p>Contact: <a href="mailto:ada@example.com">ada@example.com</a></p>
      </footer>
    </body>
    </html>

STEP BY STEP
1. Create a folder called profile-page and inside it a file called index.html.
2. Type the doctype, html, head, and body structure from the example, setting lang to your language.
3. Add the charset and viewport meta elements and a descriptive title.
4. Add a header containing your name as the single h1 and a nav with three links.
5. Add a main element with at least two sections, each starting with an h2.
6. Add a footer with a contact link, then open the file in a browser to check the outline reads sensibly without styling.

EXERCISE
Take a page you know well, such as a news article, and list which parts you would mark up as header, nav, main, article, aside, and footer. Then write the heading outline you would use, checking that no level is skipped.

PROJECT CHECKPOINT
This course builds one personal profile page from start to finish. In this lesson, create the semantic skeleton only: header with your name and navigation, main with About, Skills, Projects, and Contact sections, and a footer. Do not worry that it looks plain; styling arrives in the next lesson.

COMMON MISTAKES
Using div for everything; using several h1 elements or skipping heading levels for visual size; forgetting the lang attribute; leaving out the viewport meta element so phones render a shrunken desktop page; writing link text such as "click here" that means nothing out of context; and leaving alt empty on informative images.

RESOURCES
MDN HTML elements reference: https://developer.mozilla.org/en-US/docs/Web/HTML/Element
MDN structuring content guide: https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Structuring_content

DELIVERABLE
An index.html file containing a valid semantic skeleton for your profile page, with one h1, logical headings, landmarks, and working in-page navigation links.

CHECK YOURSELF
1. Why is main better than a div with a class of main for the central content?
2. Your page has an h1 and then jumps straight to h3 for section titles. What is wrong?
3. Which two meta elements should almost every page include in its head, and why?
TXT,
                ],
                [
                    'title' => 'CSS selectors and the cascade',
                    'minutes' => 50,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you will be able to target elements with type, class, id, descendant, and pseudo-class selectors, and predict which rule wins when several rules compete, using the cascade, specificity, and inheritance.

WHY THIS MATTERS
CSS frustration usually comes from one mystery: you wrote a rule, and nothing changed, or the wrong thing changed. Almost every time, the explanation is the cascade, the algorithm browsers use to decide which declaration applies when more than one could. Understanding selectors and specificity turns guesswork into prediction, and it stops you reaching for heavy-handed fixes such as !important that make stylesheets impossible to maintain later.

LEARN
A CSS rule has a selector and a declaration block of property and value pairs. Type selectors match element names, such as p. Class selectors start with a dot and match any element carrying that class, and one element can carry several classes. Id selectors start with a hash and should match one unique element; because ids are so specific, prefer classes for styling. Descendant selectors, written with a space, match elements inside other elements, so nav a styles links inside navigation only. Pseudo-classes such as :hover and :focus describe a state. When rules conflict, the cascade considers origin and importance first, then specificity, then source order: later rules win ties. Specificity is compared in three columns: id count, then class and pseudo-class count, then type count. A single id beats any number of classes. Some properties, such as color and font-family, inherit from parent to child; others, such as margin and border, do not. The box model also matters from day one: every element is a box of content, padding, border, and margin, and setting box-sizing: border-box makes width include padding and border, which is far easier to reason about.

WORKED EXAMPLE
The rules below style the profile header. Notice the class-based approach and the focus state for keyboard users.

    * {
      box-sizing: border-box;
    }

    body {
      font-family: Arial, Helvetica, sans-serif;
      color: #1f2937;
      line-height: 1.6;
      margin: 0;
    }

    .site-header {
      background-color: #111827;
      color: #ffffff;
      padding: 1rem;
    }

    .site-header a {
      color: #93c5fd;
      text-decoration: none;
    }

    .site-header a:hover,
    .site-header a:focus {
      text-decoration: underline;
    }

    .card {
      border: 1px solid #d1d5db;
      border-radius: 8px;
      padding: 1rem;
    }

STEP BY STEP
1. Create styles.css in the same folder as index.html.
2. Link it from the head with a link element whose rel is stylesheet and href is styles.css.
3. Add the universal box-sizing rule and base body typography.
4. Give your header, sections, and project articles class names in the HTML.
5. Style those classes, then add hover and focus states for links.
6. Deliberately create a conflict, such as two color rules for the same class, and confirm the later one wins. Then make the first rule more specific and confirm it now wins instead.

EXERCISE
Predict the winning color for a paragraph with class intro inside a section with id about, given these rules in order: p { color: black; } .intro { color: blue; } #about p { color: green; } .intro { color: red; } Write your reasoning in terms of specificity before testing it in the browser.

PROJECT CHECKPOINT
Style your profile page skeleton: set a readable font stack, a colour scheme with good contrast, spacing around sections, and card styling for each project article. Keep every selector class-based where you can, and check links show a visible hover and focus state.

COMMON MISTAKES
Styling with ids everywhere and then being unable to override them; using !important to force a win instead of fixing specificity; forgetting to link the stylesheet or linking it with a wrong path; expecting margin to inherit like color does; and removing the focus outline without replacing it, which hides keyboard position.

RESOURCES
MDN CSS selectors: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_selectors
MDN cascade and specificity: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_cascade/Cascade
MDN box model: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_box_model/Introduction_to_the_CSS_box_model

DELIVERABLE
A linked styles.css that styles your profile page with class selectors, a border-box reset, base typography, and visible link hover and focus states.

CHECK YOURSELF
1. Which selector is more specific: .card p or #projects p? Why?
2. Two identical class rules set different colors. Which one applies, and what decides it?
3. Name two properties that inherit and two that do not.
TXT,
                ],
                [
                    'title' => 'Flexbox layouts',
                    'minutes' => 55,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you will be able to use Flexbox to align and distribute items along one direction, building navigation bars, button rows, and card rows that adapt gracefully to different widths.

WHY THIS MATTERS
Before Flexbox, centring something vertically or spacing a row of items evenly required hacks with floats and tables. Flexbox was designed for exactly these one-dimensional jobs: a row or a column of items that should align, stretch, wrap, and share space sensibly. Navigation bars, toolbars, tag lists, and rows of cards appear on almost every page, so Flexbox is likely the layout tool you will reach for most often.

LEARN
Flexbox starts when you set display: flex on a container; its direct children become flex items. The main axis runs in the direction set by flex-direction, row by default or column. justify-content distributes items along the main axis: flex-start, center, space-between, space-around, and space-evenly are common values. align-items aligns items on the cross axis, so in a row it controls vertical alignment, with stretch as the default and center used for vertical centring. gap adds consistent spacing between items without margins that collapse or double up. flex-wrap: wrap lets items move onto new lines instead of overflowing. On the items themselves, flex-grow lets an item absorb extra space, flex-shrink lets it give space back, and flex-basis sets its starting size; the shorthand flex: 1 makes items share space equally. Remember that justify-content and align-items swap visual meaning when flex-direction becomes column, because the axes swap.

WORKED EXAMPLE
This navigation bar pushes the logo left and links right, centres them vertically, and wraps on narrow screens. The card row below shares space equally and wraps.

    .site-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 1rem;
    }

    .nav-list {
      display: flex;
      gap: 1rem;
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .card-row {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
    }

    .card {
      flex: 1 1 220px;
    }

In the card rule, flex: 1 1 220px means each card starts at 220 pixels, grows to fill spare room, and wraps to a new line when it cannot fit, so three cards sit side by side on desktop and stack on a phone without any media query.

STEP BY STEP
1. Turn your header into a flex container with space-between and centered alignment.
2. Remove list styling from the navigation list and lay its items out with flex and gap.
3. Wrap your project articles in a container and make it a wrapping flex row.
4. Give each card flex: 1 1 220px and resize the browser to watch wrapping happen.
5. Centre a call-to-action button row using justify-content: center.
6. Inspect one flex container in browser developer tools and toggle justify-content values to see the effect live.

EXERCISE
Build a row of four skill tags that centres as a group, wraps onto two lines on a narrow screen, and keeps even spacing. Then change flex-direction to column and describe what justify-content and align-items now control.

PROJECT CHECKPOINT
Use Flexbox on your profile page for the header and navigation, the skills list, and the project cards row. The page should already look tidy at desktop width and should not overflow horizontally when you narrow the window.

COMMON MISTAKES
Applying justify-content to items instead of the container; forgetting that only direct children become flex items; using margins for spacing and getting uneven edges instead of gap; setting fixed widths on items so they overflow small screens; and confusing the axes after switching to flex-direction: column.

RESOURCES
MDN Flexbox basic concepts: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_flexible_box_layout/Basic_concepts_of_flexbox
MDN aligning items in a flex container: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_flexible_box_layout/Aligning_items_in_a_flex_container

DELIVERABLE
Your profile page header, navigation, skills, and project cards laid out with Flexbox, wrapping cleanly with no horizontal scrollbar at narrow widths.

CHECK YOURSELF
1. In a row-direction flex container, which property controls vertical alignment?
2. What does flex: 1 1 220px tell the browser about a card?
3. Why is gap usually better than margins for spacing flex items?
TXT,
                ],
                [
                    'title' => 'CSS grid for page layout',
                    'minutes' => 55,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you will be able to use CSS Grid to lay out content in rows and columns at the same time, define flexible tracks with the fr unit, and place items precisely across a page layout.

WHY THIS MATTERS
Flexbox handles one direction at a time. Real page layouts are two-dimensional: a sidebar beside main content, a gallery of equal tiles, a dashboard of panels. Grid was built for this. It lets you declare the column and row structure once, on the container, and have items fall into place, instead of calculating percentage widths and clearing floats on every item. Grid and Flexbox are partners, not rivals: grid for the overall page structure, flex for rows inside components.

LEARN
Setting display: grid on a container makes its children grid items. grid-template-columns defines the columns; repeat(3, 1fr) creates three equal columns, where 1fr is one fraction of the available space after gaps. You can mix fixed and flexible tracks, such as 240px 1fr for a sidebar layout. grid-template-rows does the same for rows, though rows often size automatically to content. gap sets row and column spacing. A powerful responsive pattern is repeat(auto-fit, minmax(220px, 1fr)): the browser fits as many columns of at least 220 pixels as will fit, stretching them to fill the row, with no media queries needed. Items can span tracks with grid-column: span 2, or be placed by line numbers, such as grid-column: 1 / -1 to stretch across the full width. Named areas with grid-template-areas let you draw the layout in text, assigning header, main, aside, and footer regions that read like a map of the page.

WORKED EXAMPLE
This layout gives the profile page a sidebar on wide screens and an auto-fitting project gallery.

    .layout {
      display: grid;
      grid-template-columns: 240px 1fr;
      gap: 1.5rem;
      max-width: 1100px;
      margin: 0 auto;
      padding: 1rem;
    }

    .projects-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1rem;
    }

    .featured {
      grid-column: span 2;
    }

The sidebar track stays at 240 pixels while the main column takes every remaining fraction of space. In the gallery, each card is at least 220 pixels wide; as the window narrows, the browser reduces the column count automatically, and a featured project can span two columns for emphasis.

STEP BY STEP
1. Wrap your main content and a new aside element in a layout container.
2. Make the container a grid with a 240px sidebar column and a 1fr main column.
3. Centre the layout with a max-width and automatic side margins.
4. Convert the project cards container from flex to the auto-fit minmax grid.
5. Make your best project span two columns and check the result at several widths.
6. Open the grid overlay in browser developer tools to see track lines and gaps.

EXERCISE
Create a photo-style gallery of six boxes using repeat(auto-fit, minmax(160px, 1fr)). Resize the window slowly and note the widths at which the column count changes. Then rebuild it with a fixed repeat(3, 1fr) and compare how each version behaves on a phone-width screen.

PROJECT CHECKPOINT
Restructure your profile page with Grid: a two-column layout holding an aside with your photo, contact details, and skills beside the main sections, plus an auto-fitting grid for project cards. Keep Flexbox for the header and navigation inside those regions.

COMMON MISTAKES
Using grid for a simple one-row job where flex is simpler; forgetting gap and then adding margins to every item; setting rigid pixel columns that overflow small screens; confusing fr with percentages, since fr shares only the space left after fixed tracks and gaps; and spanning an item beyond the columns that exist, which creates implicit tracks you did not plan.

RESOURCES
MDN Grid basic concepts: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_grid_layout/Basic_concepts_of_grid_layout
MDN grid template areas: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_grid_layout/Grid_template_areas

DELIVERABLE
Your profile page using Grid for the sidebar-plus-main layout and the project gallery, with Flexbox retained for one-dimensional rows inside components.

CHECK YOURSELF
1. What does the fr unit measure, and how is it different from a percentage?
2. Explain in plain words what repeat(auto-fit, minmax(220px, 1fr)) does as a window narrows.
3. When would you choose Flexbox over Grid, and when Grid over Flexbox?
TXT,
                ],
                [
                    'title' => 'Responsive design and media queries',
                    'minutes' => 50,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you will be able to make a page adapt to phones, tablets, and desktops using fluid sizing, the viewport meta element, and media queries written mobile-first.

WHY THIS MATTERS
Most web visits now happen on phones, often on slow connections and small screens. A page designed only for a wide desktop forces those visitors to pinch, zoom, and scroll sideways, and many simply leave. Responsive design is not a separate mobile site; it is one flexible page that rearranges itself to fit the space available. It is also a baseline expectation from employers and clients, so it belongs in your foundations, not as an afterthought.

LEARN
Three ingredients make a page responsive. First, the viewport meta element, width=device-width, initial-scale=1, tells mobile browsers to use the real device width instead of pretending to be a desktop. Second, fluid sizing: use percentages, fr units, max-width, and relative units such as rem instead of fixed pixel widths, and make images flexible with max-width: 100% and height: auto so they never overflow their container. Third, media queries apply styles only when conditions match, most often a minimum or maximum width. Mobile-first means writing base styles for narrow screens, then layering on min-width queries that add columns and space as width grows. This keeps small-screen CSS simple and avoids undoing desktop rules. Choose breakpoints where your content starts to look broken, not at specific device widths, because devices change every year. Relative units help throughout: rem scales with the root font size, so spacing and type stay proportional when users increase their browser font size.

WORKED EXAMPLE
The profile layout stacks on phones and gains its sidebar only when there is room.

    .layout {
      display: grid;
      grid-template-columns: 1fr;
      gap: 1rem;
      padding: 1rem;
    }

    img {
      max-width: 100%;
      height: auto;
    }

    @media (min-width: 700px) {
      .layout {
        grid-template-columns: 240px 1fr;
        gap: 1.5rem;
      }

      body {
        font-size: 1.125rem;
      }
    }

    @media (min-width: 1100px) {
      .layout {
        max-width: 1100px;
        margin: 0 auto;
      }
    }

Notice the direction: nothing is removed for mobile. The base is the simple single column, and each query adds capability for wider screens.

STEP BY STEP
1. Confirm the viewport meta element is present in your head.
2. Add the flexible image rule and replace any fixed pixel widths with max-width.
3. Rewrite your layout CSS mobile-first: single column as the base.
4. Add a min-width media query at the point where the sidebar fits comfortably.
5. Test by dragging the browser window narrow and wide, watching for overflow, cramped text, and tiny tap targets.
6. Use the device toolbar in developer tools to check a couple of common phone widths.

EXERCISE
Find the exact width at which your navigation starts to crowd. Add a media query at that breakpoint that stacks the header vertically and centres the links. Explain why you chose that width based on content rather than a named device.

PROJECT CHECKPOINT
Make your profile page fully responsive: single column with stacked navigation on phones, sidebar layout from tablet width upward, flexible images, and no horizontal scrolling at any width from 320 pixels up. This is the version you could now share with a real visitor.

COMMON MISTAKES
Forgetting the viewport meta element, which silently disables your media queries on phones; designing desktop-first and fighting your own rules with max-width overrides; picking breakpoints from a device chart instead of your content; fixed-height containers that clip text when it wraps; and tap targets smaller than about 44 pixels, which are hard to touch accurately.

RESOURCES
MDN responsive design: https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/CSS_layout/Responsive_Design
MDN using media queries: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_media_queries/Using_media_queries

DELIVERABLE
A mobile-first responsive profile page with at least two min-width breakpoints, flexible images, and no horizontal overflow at phone, tablet, or desktop widths.

CHECK YOURSELF
1. What happens on a phone if the viewport meta element is missing?
2. Why is mobile-first with min-width queries usually easier to maintain than desktop-first?
3. How should breakpoints be chosen, and why not by device name?
TXT,
                ],
                [
                    'title' => 'Accessibility basics',
                    'minutes' => 45,
                    'body' => <<<'TXT'
OBJECTIVE
By the end of this lesson you will be able to check and improve a page for keyboard users, screen reader users, and people with low vision, covering alt text, labels, focus visibility, colour contrast, and semantic structure.

WHY THIS MATTERS
Accessibility is not a niche feature. It covers permanent disabilities, temporary injuries, ageing eyes, bright sunlight on a phone, and anyone navigating by keyboard. Clear headings, descriptive links, and good contrast help every visitor and help search engines understand your page. Accessible websites are also a legal expectation for many businesses and public services.

LEARN
Start with the semantics from lesson one: landmarks and a logical heading outline let screen reader users jump between sections instead of listening to the whole page. Images need alt text that conveys their purpose: describe informative images briefly, and use empty alt, alt="", for purely decorative images so screen readers skip them. Never put essential text only inside an image. Every form input needs a label element connected with matching for and id attributes; placeholder text is not a label because it disappears and is often low contrast. Keyboard access means everything interactive must be reachable with the Tab key in a logical order and operable with Enter or Space, which native links and buttons give you for free. The focus indicator must stay visible; if you restyle it, make it at least as clear as the browser default. Colour contrast for normal text should reach at least 4.5 to 1 against its background under WCAG AA, and information must never be conveyed by colour alone, so pair a red error border with an error message in words. Link text should describe its destination, so "View my projects" beats "click here". ARIA attributes can add meaning where HTML cannot, but the first rule of ARIA is to prefer native HTML elements, which already carry the right roles and behaviour.

WORKED EXAMPLE
This contact form fragment shows labelled inputs, descriptive text, and a visible focus style.

    <form>
      <label for="visitor-name">Your name</label>
      <input id="visitor-name" name="visitor-name" type="text" autocomplete="name">

      <label for="visitor-email">Your email</label>
      <input id="visitor-email" name="visitor-email" type="email" autocomplete="email">

      <button type="submit">Send message</button>
    </form>

    :focus-visible {
      outline: 3px solid #2563eb;
      outline-offset: 2px;
    }

Each label is programmatically tied to its input, so clicking the label focuses the field and screen readers announce the label when the field receives focus. The focus style is strong and offset so it is easy to see against any background.

STEP BY STEP
1. Tab through your whole profile page without touching the mouse and note where focus goes and whether you can always see it.
2. Check every image has appropriate alt text, or empty alt if decorative.
3. Rewrite any vague link text so each link makes sense read on its own.
4. Test your text and background colour pairs in a contrast checker and fix anything below 4.5 to 1.
5. Add a labelled contact form to the Contact section using native inputs and a real button.
6. Zoom the browser to 200 percent and confirm content reflows without horizontal scrolling or clipped text.

EXERCISE
Run an automated accessibility check on your page with your browser developer tools or an online checker, fix the three most serious issues it reports, and write down one issue automation cannot judge, such as whether alt text actually describes the image well.

PROJECT CHECKPOINT
Finish your profile page with an accessibility pass: semantic landmarks confirmed, alt text written, descriptive links, visible focus, passing contrast, and a labelled contact form. Your finished project is now a responsive, accessible page you can publish and show as portfolio evidence.

COMMON MISTAKES
Removing focus outlines for appearance; using placeholder as the only label; writing alt text such as "image of" or repeating the file name; conveying errors or required fields by colour alone; building clickable div elements instead of buttons, which keyboards cannot reach; and adding ARIA roles that contradict the native element instead of using the right element first.

RESOURCES
MDN accessibility hub: https://developer.mozilla.org/en-US/docs/Web/Accessibility
MDN ARIA basics: https://developer.mozilla.org/en-US/docs/Web/Accessibility/ARIA
MDN HTML form labels: https://developer.mozilla.org/en-US/docs/Web/HTML/Element/label

DELIVERABLE
Your completed profile page passing a keyboard-only walkthrough, with alt text, descriptive links, visible focus, WCAG AA contrast for text, and a properly labelled contact form.

CHECK YOURSELF
1. When should an image have empty alt text instead of a description?
2. Why is placeholder text not a substitute for a label element?
3. What contrast ratio does WCAG AA require for normal text, and why is colour alone not enough to show an error?
TXT,
                ],
                [
                    'title' => 'Capstone: build and publish a portfolio page',
                    'minutes' => 120,
                    'body' => <<<'TXT'
OBJECTIVE
Design, build and publish a complete portfolio page: semantic about, projects, skills and contact sections; responsive Flexbox and Grid layout; accessible forms and focus; optimised images; and a live URL you can share with employers and clients.

WHY THIS MATTERS
A portfolio turns exercises into evidence. Recruiters open it on a phone, keyboard users tab through it, slow connections punish heavy images. Publishing teaches the professional last mile: sharing metadata, validation, performance checks and deployment. One finished live page beats ten unfinished tutorials.

LEARN
Write content before code: a one-line value statement, three projects with problem, your role and result, a skills list, one clear contact route. Structure with header, nav, main, section, article and footer, one h1, headings in order. Style mobile-first, adding a project grid with repeat(auto-fit, minmax(240px, 1fr)) as width grows. CSS custom properties keep colour and spacing consistent. Add title, meta description and Open Graph tags for share previews. Optimise images: right dimensions, width and height attributes against layout shift, loading="lazy" below the fold. Finish with alt text, labels, visible focus, 4.5 to 1 contrast, keyboard walkthrough, validation and a Lighthouse check.

WORKED EXAMPLE
A semantic, honest project card:
    <article class="card">
      <img src="images/shop.webp" width="640" height="400"
           alt="Redesigned shop homepage on a phone" loading="lazy">
      <h3>Shop homepage redesign</h3>
      <p>Rebuilt with semantic HTML and Grid; client-reported
         mobile layout issues dropped to zero.</p>
      <a href="https://example.com/case-study">Read the shop redesign case study</a>
    </article>
    .projects { display: grid; gap: 1.5rem;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); }
It reads correctly without CSS or with a screen reader, joins a fluid grid as space allows, and its link text describes the destination.

STEP BY STEP
1. Write all copy first; cut anything vague or untrue.
2. Build semantic HTML for header, about, projects, skills, contact, footer.
3. Add mobile-first CSS: custom properties, Flexbox navigation, project grid.
4. Add media queries where the layout actually breaks, not per device.
5. Optimise images, add dimensions, lazy loading and purposeful alt text.
6. Add title, meta description and Open Graph tags; test the share preview.
7. Validate HTML, tab through keyboard-only, check contrast and 200 percent zoom.
8. Publish on GitHub Pages or Netlify; open the live URL on your phone and fix differences.

EXERCISE
Run Lighthouse on the live page, fix the three highest-impact issues, re-running after each. Then watch someone find your best project and contact route within thirty seconds; improve wherever they hesitate.

PROJECT CHECKPOINT
You own a published portfolio: responsive, accessible, validated and fast on a real phone. Semantics, cascade, Flexbox, Grid, media queries and accessibility now work together as one product.

COMMON MISTAKES
Desktop-only design squeezed later; placeholder projects left live; huge hero images; divs instead of landmarks; removed focus outlines; "click here" links; skipping validation; never opening the live URL on a real device, where paths and case-sensitive file names break.

RESOURCES
MDN HTML elements: https://developer.mozilla.org/en-US/docs/Web/HTML/Element
Responsive design: https://developer.mozilla.org/en-US/docs/Learn/CSS/CSS_layout/Responsive_Design
W3C validator: https://validator.w3.org/
GitHub Pages: https://docs.github.com/en/pages/getting-started-with-github-pages

DELIVERABLE
A live portfolio URL: semantic structure, responsive Grid and Flexbox, three real project cards, labelled contact section, optimised images, sharing metadata, passing validation, no horizontal scrolling at any width.

CHECK YOURSELF
1. Why write copy before code, and what makes a project card convincing?
2. How do image dimensions and lazy loading help perceived performance?
3. What did the live URL check prove that local testing could not?
TXT,
                ],
            ],
            'quiz' => [
                [
                    'question' => 'Which element should contain the unique central content of a page, appearing once per page?',
                    'options' => ['div', 'main', 'section', 'span'],
                    'correctIndex' => 1,
                    'explanation' => 'The main element is the landmark for the dominant, unique content of the page. Screen reader users can jump straight to it, which a generic div does not allow.',
                ],
                [
                    'question' => 'A page jumps from an h1 straight to h3 headings to get a smaller font. What is the problem?',
                    'options' => ['The heading outline skips a level, confusing assistive technology navigation', 'Nothing, heading size is purely visual', 'h3 elements cannot follow h1 in valid HTML', 'Search engines will refuse to index the page'],
                    'correctIndex' => 0,
                    'explanation' => 'Headings form a document outline. Skipping levels breaks that outline for screen reader users; use CSS to change size instead of choosing headings for appearance.',
                ],
                [
                    'question' => 'Which selector has the highest specificity?',
                    'options' => ['.card p', 'p.intro', '#projects p', 'section article p'],
                    'correctIndex' => 2,
                    'explanation' => 'Specificity compares id count first. One id beats any number of classes or type selectors, so #projects p wins over the class and type based selectors.',
                ],
                [
                    'question' => 'Two rules with identical selectors set different colors for the same element. Which applies?',
                    'options' => ['The first rule in the stylesheet', 'Neither, the browser uses the default color', 'The shorter color value', 'The later rule in the stylesheet'],
                    'correctIndex' => 3,
                    'explanation' => 'When origin, importance, and specificity are equal, source order decides: the later declaration wins. This is the final step of the cascade.',
                ],
                [
                    'question' => 'In a flex container with flex-direction: row, which property aligns items vertically?',
                    'options' => ['align-items', 'justify-content', 'flex-wrap', 'gap'],
                    'correctIndex' => 0,
                    'explanation' => 'justify-content works along the main axis, which is horizontal in a row. align-items works on the cross axis, which is vertical in a row, so it controls vertical alignment.',
                ],
                [
                    'question' => 'What does flex: 1 1 220px on a card mean?',
                    'options' => ['The card is always exactly 220px wide', 'The card starts at 220px, can grow to fill space, and can shrink when needed', 'The card takes one column of a 220px grid', 'The card has 220px of padding'],
                    'correctIndex' => 1,
                    'explanation' => 'The shorthand sets flex-grow 1, flex-shrink 1, and flex-basis 220px. Combined with flex-wrap, cards share rows evenly and wrap when they no longer fit.',
                ],
                [
                    'question' => 'What does grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)) do?',
                    'options' => ['Creates exactly 220 columns', 'Makes every column 220px and hides overflow', 'Only works inside a media query', 'Fits as many columns of at least 220px as the width allows, stretching them to fill the row'],
                    'correctIndex' => 3,
                    'explanation' => 'auto-fit with minmax creates a responsive gallery without media queries: columns are never narrower than 220px, the count drops as width shrinks, and 1fr stretches them to fill each row.',
                ],
                [
                    'question' => 'Why is the viewport meta element essential for responsive design on phones?',
                    'options' => ['It loads the stylesheet faster', 'It enables Flexbox on mobile browsers', 'It tells the phone to use its real width instead of rendering a shrunken desktop layout', 'It sets the page zoom permanently to 200 percent'],
                    'correctIndex' => 2,
                    'explanation' => 'Without width=device-width, mobile browsers assume a desktop-width page and scale it down, so media queries based on small widths never match as intended.',
                ],
                [
                    'question' => 'In mobile-first CSS, how are media queries typically written?',
                    'options' => ['Base styles for narrow screens, min-width queries adding layout as width grows', 'Base styles for desktop, max-width queries removing features for phones', 'One query per named phone model', 'Media queries are not needed if you use Grid'],
                    'correctIndex' => 0,
                    'explanation' => 'Mobile-first keeps the simple single-column layout as the base and layers on min-width queries. This avoids undoing desktop rules and keeps small-screen CSS lean.',
                ],
                [
                    'question' => 'Which practice best supports keyboard and screen reader users in a contact form?',
                    'options' => ['Placeholder text instead of labels to save space', 'A clickable div styled as a submit button', 'Label elements tied to inputs with for and id, native buttons, and a visible focus indicator', 'Removing focus outlines so the design looks clean'],
                    'correctIndex' => 2,
                    'explanation' => 'Connected labels are announced by screen readers and enlarge the click target, native buttons are keyboard operable by default, and a visible focus indicator shows keyboard users where they are.',
                ],
            ],
        ];
    }
}

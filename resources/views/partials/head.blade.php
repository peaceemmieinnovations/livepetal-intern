<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="description" content="{{ $description ?? __('LivePetal Intern: courses, quizzes, a six-month skill plan, daily records, verified portfolios and community for LivePetal IT students.') }}" />
<meta name="theme-color" content="#022c22" />
<meta property="og:type" content="website" />
<meta property="og:site_name" content="LivePetal Intern" />
<meta property="og:title" content="{{ filled($title ?? null) ? $title.' - LivePetal Intern' : 'LivePetal Intern' }}" />
<meta property="og:description" content="{{ $description ?? __('Learn it. Build it. Prove it.') }}" />
<meta name="twitter:card" content="summary" />

<title>
    {{ filled($title ?? null) ? $title.' - LivePetal Intern' : 'LivePetal Intern' }}
</title>

<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance

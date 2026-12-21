<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Serif, serif; font-size: 12pt; line-height: 1.6; color: #18181b; }
        .cover { text-align: center; padding-top: 140px; page-break-after: always; }
        .cover h1 { font-size: 22pt; text-transform: uppercase; }
        .cover p { margin: 28px 0; }
        h1.chapter { text-align: center; text-transform: uppercase; page-break-before: always; font-size: 16pt; }
        h2 { font-size: 13pt; margin-top: 24px; }
        .toc p { margin: 6px 0; }
        .sig { margin-top: 60px; }
    </style>
</head>
<body>
    <div class="cover">
        <h1>A Technical Report on the Students Industrial Work Experience Scheme (SIWES)</h1>
        <p>Undertaken at {{ $organisation }}</p>
        <p>Presented by<br><strong>{{ $studentName }}</strong><br>Matric No: ____________________</p>
        <p>Submitted to the Department<br>{{ $institution }}</p>
        <p>In partial fulfilment of the requirements for the award of degree in {{ $programme }}</p>
        <p>{{ $generatedOn->format('F Y') }}</p>
    </div>

    <h1 class="chapter">Certification</h1>
    <p>I hereby certify that this report is a true record of the industrial training undertaken by {{ $studentName }} at {{ $organisation }}.</p>
    <p class="sig">Student signature: ____________________ &nbsp; Date: ____________</p>
    <p class="sig">Industry supervisor: ____________________ &nbsp; Date: ____________</p>
    <p class="sig">Institution supervisor: ____________________ &nbsp; Date: ____________</p>

    <h1 class="chapter">Dedication</h1>
    <p>To be completed by the student.</p>

    <h1 class="chapter">Acknowledgements</h1>
    <p>The student thanks the management and staff of {{ $organisation }}, supervisors, lecturers, family and fellow trainees. Edit this section in your own words.</p>

    <h1 class="chapter">Summary</h1>
    <p>This report documents six months of industrial training: {{ $activities->count() }} recorded activities, {{ $projects->count() }} projects and {{ $skills->count() }} skills, compiled from daily records kept on LivePetal Intern.</p>

    <h1 class="chapter">Table of Contents</h1>
    <div class="toc">
        @foreach (['Certification', 'Dedication', 'Acknowledgements', 'Summary', 'List of Figures', 'Chapter One: Introduction', 'Chapter Two: Training Experiences', 'Chapter Three: Contributions and Projects', 'Chapter Four: Skills, Problems, Lessons and Conclusion', 'References', 'Appendices'] as $item)
            <p>{{ $item }}</p>
        @endforeach
    </div>

    <h1 class="chapter">List of Figures</h1>
    @foreach ($figures as $figure)
        <p>{{ $figure['title'] }}: {{ $figure['caption'] }}</p>
    @endforeach

    <h1 class="chapter">Chapter One: Introduction</h1>
    <h2>1.1 Introduction</h2>
    <p>The Students Industrial Work Experience Scheme (SIWES) exposes students to the work environment of their course and bridges classroom learning and professional practice.</p>
    <h2>1.2 Objectives</h2>
    <p>Apply course concepts to practical tasks; learn development tools and working procedures; understand APIs, databases and services; test software and correct errors; gain exposure to IT support and teamwork.</p>
    <h2>1.3 Scope</h2>
    <p>Training covered the skills and projects recorded in this report over the placement period.</p>
    <h2>1.4 The Organisation</h2>
    <p>{{ $organisation }} builds custom software and ready-to-deploy products. Describe the unit where you worked and its structure.</p>
    <h2>1.5 Method</h2>
    <p>Daily activity records, weekly summaries, supervisor review and project evidence were kept throughout the placement and compiled into this report.</p>

    <h1 class="chapter">Chapter Two: Training Experiences</h1>
    @foreach ($skills as $entry)
        <h2>{{ $entry->skill?->name }}</h2>
        <p>Level: {{ $entry->level->label() }}. {{ $entry->evidence ?? 'Describe what you learned and built with this skill.' }}</p>
    @endforeach
    @foreach ($activities as $activity)
        <p><strong>{{ $activity->activity_date?->format('d M Y') }} — {{ $activity->title }}.</strong> {{ $activity->description }} @if ($activity->learned) Learned: {{ $activity->learned }} @endif</p>
    @endforeach

    <h1 class="chapter">Chapter Three: Contributions and Projects</h1>
    @foreach ($projects as $project)
        <h2>{{ $project->name }}</h2>
        <p>{{ $project->description }}</p>
        @if ($project->problem)<p>Problem: {{ $project->problem }}</p>@endif
        @if ($project->solution)<p>Solution: {{ $project->solution }}</p>@endif
        @if ($project->technologies)<p>Technologies: {{ implode(', ', $project->technologies) }}</p>@endif
    @endforeach
    <h2>Teaching and Leadership</h2>
    <p>Describe any teaching, presenting, team leadership or design work, with dates and evidence.</p>

    <h1 class="chapter">Chapter Four: Skills, Problems, Lessons and Conclusion</h1>
    <h2>4.1 Skills Gained</h2>
    <p>{{ $skills->map(fn ($entry) => $entry->skill?->name)->filter()->implode(', ') }}</p>
    <h2>4.2 Problems Encountered and Solutions</h2>
    @foreach ($challenges as $activity)
        <p>{{ $activity->challenge }} @if ($activity->resolution) Solution: {{ $activity->resolution }} @endif</p>
    @endforeach
    <h2>4.3 Lessons Learnt</h2>
    <p>Summarise the most important technical and professional lessons from the placement.</p>
    <h2>4.4 Conclusion</h2>
    <p>The placement connected classroom learning to real software and IT work, and the SIWES objectives were met through honest daily documentation.</p>
    <h2>4.5 Recommendations</h2>
    <p>Organisation: clear task requirements and current API documentation. Institution: guide students on report evidence and link supervisors. Future trainees: keep a daily record, debug systematically and protect credentials.</p>

    <h1 class="chapter">References</h1>
    <p>List books, documentation and websites consulted, in your institution format.</p>

    <h1 class="chapter">Appendices</h1>
    <h2>Appendix A: Screenshots and Photos</h2>
    <p>Insert project screenshots and training photos here, each with a caption.</p>
    <h2>Appendix B: Daily and Weekly Logs</h2>
    @foreach ($weekly as $week)
        <p>Week of {{ $week->week_starts_on?->format('d M Y') }}: {{ $week->summary ?? $week->achievements }}</p>
    @endforeach
</body>
</html>

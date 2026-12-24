<?php

namespace App\Services;

use App\Models\StudentProfile;
use Illuminate\Support\Collection;

/**
 * Compiles a student's own records into the standard SIWES technical
 * report structure: cover, certification, dedication, acknowledgements,
 * summary, contents, figures, chapters 1-4, references and appendices.
 * Personal identifiers such as matric numbers are never filled in.
 */
class SiwesReportGenerator
{
    /**
     * @return array<string, mixed>
     */
    public function data(StudentProfile $profile): array
    {
        $profile->loadMissing(['user', 'institution', 'programme', 'department', 'cohort', 'placement.supervisor']);

        $activities = $profile->activities()->whereIn('status', ['submitted', 'published'])->orderBy('activity_date')->get();
        $projects = $profile->projects()->orderBy('starts_on')->get();
        $skills = $profile->skills()->with('skill')->get();
        $weekly = $profile->weeklySummaries()->whereIn('status', ['submitted', 'published'])->orderBy('week_starts_on')->get();

        return [
            'profile' => $profile,
            'studentName' => $profile->user?->name ?? 'Student',
            'institution' => $profile->institution?->name ?? 'Institution',
            'programme' => $profile->programme?->name ?? 'Programme',
            'organisation' => 'LivePetal Systems Limited, Akure',
            'activities' => $activities,
            'projects' => $projects,
            'skills' => $skills,
            'weekly' => $weekly,
            'challenges' => $activities->filter(fn ($a) => filled($a->challenge))->values(),
            'figures' => $this->figures($projects),
            'generatedOn' => now(),
        ];
    }

    /**
     * @return Collection<int, array{title: string, caption: string}>
     */
    private function figures(Collection $projects): Collection
    {
        return $projects->values()->map(fn ($project, int $index): array => [
            'title' => 'Figure '.($index + 1),
            'caption' => $project->name.' — screenshot to be inserted by the student.',
        ]);
    }

    /**
     * Plain-text lines used by the DOCX export.
     *
     * @param  array<string, mixed>  $data
     * @return array<int, array{style: string, text: string}>
     */
    public function lines(array $data): array
    {
        $lines = [];
        $add = function (string $style, string $text) use (&$lines): void {
            $lines[] = ['style' => $style, 'text' => $text];
        };

        $add('Title', 'A Technical Report on the Students Industrial Work Experience Scheme (SIWES)');
        $add('Normal', 'Undertaken at '.$data['organisation']);
        $add('Normal', 'Presented by '.$data['studentName']);
        $add('Normal', 'Matric No: ____________________');
        $add('Normal', 'Submitted to the Department, '.$data['institution']);
        $add('Normal', 'In partial fulfilment of the requirements for the award of degree in '.$data['programme']);

        $add('Heading1', 'Certification');
        $add('Normal', 'I hereby certify that this report is a true record of the industrial training undertaken by '.$data['studentName'].' at '.$data['organisation'].'.');
        $add('Normal', 'Student signature: ____________________    Date: ____________');
        $add('Normal', 'Industry supervisor: ____________________    Date: ____________');
        $add('Normal', 'Institution supervisor: ____________________    Date: ____________');

        $add('Heading1', 'Dedication');
        $add('Normal', 'To be completed by the student.');

        $add('Heading1', 'Acknowledgements');
        $add('Normal', 'The student thanks the management and staff of '.$data['organisation'].', supervisors, lecturers, family and fellow trainees. Edit this section in your own words.');

        $add('Heading1', 'Summary');
        $add('Normal', 'This report documents six months of industrial training: '.$data['activities']->count().' recorded activities, '.$data['projects']->count().' projects and '.$data['skills']->count().' skills, compiled from daily records kept on LivePetal Intern.');

        $add('Heading1', 'Table of Contents');
        foreach (['Certification', 'Dedication', 'Acknowledgements', 'Summary', 'List of Figures', 'Chapter One: Introduction', 'Chapter Two: Training Experiences', 'Chapter Three: Contributions and Projects', 'Chapter Four: Skills, Problems, Lessons and Conclusion', 'References', 'Appendices'] as $item) {
            $add('Normal', $item);
        }

        $add('Heading1', 'List of Figures');
        foreach ($data['figures'] as $figure) {
            $add('Normal', $figure['title'].': '.$figure['caption']);
        }

        $add('Heading1', 'Chapter One: Introduction');
        $add('Heading2', '1.1 Introduction');
        $add('Normal', 'The Students Industrial Work Experience Scheme (SIWES) exposes students to the work environment of their course and bridges classroom learning and professional practice.');
        $add('Heading2', '1.2 Objectives');
        $add('Normal', 'Apply course concepts to practical tasks; learn development tools and working procedures; understand APIs, databases and services; test software and correct errors; gain exposure to IT support and teamwork.');
        $add('Heading2', '1.3 Scope');
        $add('Normal', 'Training covered the skills and projects recorded in this report over the placement period.');
        $add('Heading2', '1.4 The Organisation');
        $add('Normal', $data['organisation'].' builds custom software and ready-to-deploy products. Describe the unit where you worked and its structure.');
        $add('Heading2', '1.5 Method');
        $add('Normal', 'Daily activity records, weekly summaries, supervisor review and project evidence were kept throughout the placement and compiled into this report.');

        $add('Heading1', 'Chapter Two: Training Experiences');
        foreach ($data['skills'] as $entry) {
            $add('Heading2', $entry->skill?->name ?? 'Skill');
            $add('Normal', 'Level: '.$entry->level->label().'. '.($entry->evidence ?? 'Describe what you learned and built with this skill.'));
        }
        foreach ($data['activities'] as $activity) {
            $add('Normal', $activity->activity_date?->format('d M Y').' — '.$activity->title.'. '.($activity->description ?? '').' '.($activity->learned ? 'Learned: '.$activity->learned : ''));
        }

        $add('Heading1', 'Chapter Three: Contributions and Projects');
        foreach ($data['projects'] as $project) {
            $add('Heading2', $project->name);
            $add('Normal', ($project->description ?? '').' '.($project->problem ? 'Problem: '.$project->problem.' ' : '').($project->solution ? 'Solution: '.$project->solution : ''));
            if ($project->technologies) {
                $add('Normal', 'Technologies: '.implode(', ', $project->technologies));
            }
        }
        $add('Heading2', 'Teaching and Leadership');
        $add('Normal', 'Describe any teaching, presenting, team leadership or design work, with dates and evidence.');

        $add('Heading1', 'Chapter Four: Skills, Problems, Lessons and Conclusion');
        $add('Heading2', '4.1 Skills Gained');
        $add('Normal', $data['skills']->map(fn ($entry) => $entry->skill?->name)->filter()->implode(', '));
        $add('Heading2', '4.2 Problems Encountered and Solutions');
        foreach ($data['challenges'] as $activity) {
            $add('Normal', $activity->challenge.($activity->resolution ? ' Solution: '.$activity->resolution : ''));
        }
        $add('Heading2', '4.3 Lessons Learnt');
        $add('Normal', 'Summarise the most important technical and professional lessons from the placement.');
        $add('Heading2', '4.4 Conclusion');
        $add('Normal', 'The placement connected classroom learning to real software and IT work, and the SIWES objectives were met through honest daily documentation.');
        $add('Heading2', '4.5 Recommendations');
        $add('Normal', 'Organisation: clear task requirements and current API documentation. Institution: guide students on report evidence and link supervisors. Future trainees: keep a daily record, debug systematically and protect credentials.');

        $add('Heading1', 'References');
        $add('Normal', 'List books, documentation and websites consulted, in your institution format.');

        $add('Heading1', 'Appendices');
        $add('Heading2', 'Appendix A: Screenshots and Photos');
        $add('Normal', 'Insert project screenshots and training photos here, each with a caption.');
        $add('Heading2', 'Appendix B: Daily and Weekly Logs');
        foreach ($data['weekly'] as $week) {
            $add('Normal', 'Week of '.$week->week_starts_on?->format('d M Y').': '.($week->summary ?? $week->achievements ?? ''));
        }

        return $lines;
    }

    /**
     * Slide outline following the 18-slide SIWES defence model.
     *
     * @param  array<string, mixed>  $data
     * @return array<int, array{title: string, bullets: array<int, string>}>
     */
    public function slides(array $data): array
    {
        $slides = [
            ['title' => 'SIWES Defence', 'bullets' => [$data['studentName'], $data['organisation'], 'Matric No: ____________________']],
            ['title' => 'Introduction: Purpose and Objectives', 'bullets' => ['Apply course concepts to practical tasks', 'Learn tools, frameworks and procedures', 'Test software and correct errors']],
            ['title' => 'The Organisation', 'bullets' => [$data['organisation'], 'Custom software and ready-to-deploy products']],
            ['title' => 'Organisational Structure', 'bullets' => ['Where I worked: the technical and engineering unit', 'Weekly logbook reviewed by supervisors']],
            ['title' => 'Training Experience', 'bullets' => [$data['activities']->count().' recorded activities', $data['projects']->count().' projects', $data['skills']->count().' skills']],
        ];

        foreach ($data['projects']->take(8) as $project) {
            $slides[] = [
                'title' => $project->name,
                'bullets' => array_values(array_filter([
                    $project->description,
                    $project->technologies ? implode(' · ', $project->technologies) : null,
                    $project->live_url,
                ])),
            ];
        }

        $slides[] = ['title' => 'Teaching and Leadership', 'bullets' => ['Teaching, presenting and team leadership evidence']];
        $slides[] = ['title' => 'Challenges and How I Solved Them', 'bullets' => $data['challenges']->take(5)->map(fn ($a) => $a->challenge)->all() ?: ['Describe challenges and solutions']];
        $slides[] = ['title' => 'Contributions and Skills', 'bullets' => $data['skills']->map(fn ($entry) => $entry->skill?->name)->filter()->take(8)->all()];
        $slides[] = ['title' => 'Recommendations and Conclusion', 'bullets' => ['Clear requirements and current documentation', 'Keep a daily record of work', 'SIWES objectives were met']];
        $slides[] = ['title' => 'Thank You', 'bullets' => ['Questions are welcome.', $data['studentName']]];

        return $slides;
    }
}

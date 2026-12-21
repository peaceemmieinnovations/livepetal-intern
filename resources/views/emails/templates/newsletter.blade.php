@extends('emails.layout')
@section('content')
@include('emails.partials.hero',['eyebrow'=>'Newsletter','heading'=>"{{ $heading ?? 'LivePetal Intern newsletter' }}",'intro'=>"{{ $intro ?? 'Courses, cohort stories and practical IT growth — no noise.' }}"])
@if(!empty($body))<div style="font-size:15px;line-height:1.8;color:#d6e2d9">{!! nl2br(e($body)) !!}</div>@endif
@include('emails.partials.stats')
@include('emails.partials.cta')
@endsection

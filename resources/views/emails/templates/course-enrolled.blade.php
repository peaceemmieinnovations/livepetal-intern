@extends('emails.layout')
@section('content')
@include('emails.partials.hero',['eyebrow'=>'Course enrolment','heading'=>"You are enrolled: {{ $courseTitle ?? 'your course' }}.",'intro'=>"Your learning path is open. Finish each lesson, unlock the quiz and earn your certificate honestly."])
@include('emails.partials.stats')
@include('emails.partials.cta')
@endsection

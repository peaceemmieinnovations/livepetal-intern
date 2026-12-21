@extends('emails.layout')
@section('content')
@include('emails.partials.hero',['eyebrow'=>'Internship approved','heading'=>"You are approved as a LivePetal intern.",'intro'=>"Your cohort, placement and supervisor are ready. Start your six-month plan, log daily activities and build your portfolio."])
@include('emails.partials.stats')
@include('emails.partials.cta')
@endsection

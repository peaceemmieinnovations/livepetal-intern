@extends('emails.layout')
@section('content')
@include('emails.partials.hero',['eyebrow'=>'Quiz result','heading'=>"{{ !empty($passed) ? 'You passed' : 'Quiz result recorded' }}.",'intro'=>"Your score for {{ $quizTitle ?? 'the quiz' }} is {{ $score ?? 0 }}/{{ $total ?? 0 }}. {{ !empty($passed) ? 'Excellent work — your certificate path continues.' : 'Review the lessons and try again when ready.' }}"])
@include('emails.partials.stats')
@include('emails.partials.cta')
@endsection

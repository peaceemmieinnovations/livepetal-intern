@extends('emails.layout')
@section('content')
@include('emails.partials.hero',['eyebrow'=>'Certificate earned','heading'=>"Certificate earned. Proof unlocked.",'intro'=>"Congratulations {{ $name ?? '' }} — you completed {{ $courseTitle ?? 'your course' }}. Your serial is {{ $serial ?? '' }} and anyone can verify it."])
@include('emails.partials.stats')
@include('emails.partials.cta')
@endsection

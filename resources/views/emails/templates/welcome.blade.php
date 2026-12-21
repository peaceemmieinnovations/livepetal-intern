@extends('emails.layout')
@section('content')
@include('emails.partials.hero',['eyebrow'=>'Welcome','heading'=>"Welcome to LivePetal Intern, {{ $name ?? 'friend' }}.",'intro'=>"Your account is ready. Verify your email, explore free courses, join the community and start building proof of your skills."])
@include('emails.partials.stats')
@include('emails.partials.cta')
@endsection

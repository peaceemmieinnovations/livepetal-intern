@extends('emails.layout')
@section('content')
@include('emails.partials.hero',['eyebrow'=>'Verify email','heading'=>"Confirm your email, {{ $name ?? 'friend' }}.",'intro'=>"One tap confirms this address belongs to you and unlocks your LivePetal Intern account."])
@include('emails.partials.stats')
@include('emails.partials.cta')
@endsection

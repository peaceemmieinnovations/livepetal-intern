@extends('emails.layout')
@section('content')
@include('emails.partials.hero',['eyebrow'=>'Password reset','heading'=>"Reset your password securely.",'intro'=>"Use the button below to choose a new password. This link expires in {{ $expires ?? 60 }} minutes. If you did not request it, ignore this email."])
@include('emails.partials.stats')
@include('emails.partials.cta')
@endsection

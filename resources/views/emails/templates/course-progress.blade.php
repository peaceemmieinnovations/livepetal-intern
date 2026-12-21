@extends('emails.layout')
@section('content')
@include('emails.partials.hero',['eyebrow'=>'Course progress','heading'=>"{{ $progress ?? 0 }}% complete — keep going.",'intro'=>"You are making real progress in {{ $courseTitle ?? 'your course' }}. One more lesson moves your proof forward."])
@include('emails.partials.stats')
@include('emails.partials.cta')
@endsection

@extends('emails.layout')
@section('content')
@include('emails.partials.hero',['eyebrow'=>'Weekly digest','heading'=>"Your week, honestly documented.",'intro'=>"Here is your LivePetal progress this week — lessons, activities and the next best step."])
@include('emails.partials.stats')
@include('emails.partials.cta')
@endsection

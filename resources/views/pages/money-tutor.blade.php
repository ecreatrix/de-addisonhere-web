@extends('layouts.app')

@section('title', 'Fees')

@section('content')
<x-larastrap::jumbotron classes="entry-block">
    <h1>Tutor<br/>Assessment</h3>
</x-larastrap::jumbotron>

<x-larastrap::jumbotron classes="jumbotron form-block signup-form bg-gray-100"><div class="row justify-content-center"><div class="col-12 col-md-8">
<p>Thank you for your interest in becoming an AddisonHere Technology Tutor. Please fill out this assessment so we can get to know you better and gauge your technical skillset. Answer the questions as accurately as possible. Information retrieved from the assessment is confidential and will be kept in the IdeaCase database in order to effectively match clients with tutors.</p>

@livewire('assessment-form')

</div></div></x-larastrap::jumbotron>
@stop
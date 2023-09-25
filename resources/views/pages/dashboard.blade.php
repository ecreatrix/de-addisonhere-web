@extends('layouts.app')

@section('title', 'Dashboard')
@section('admin', true)
@section('page-class', 'dashboard-page')

@section('content')
<div id="adminContent" class="flow bg-gray-200 min-h-screen">
	@livewire('dashboard.sidebar')

	<div class="ml-60 p-5 min-h-screen">
		@livewire('dashboard.overview')
		livewire('dashboard.profile')
		@livewire('dashboard.settings')
		livewire('dashboard.lessons')
		livewire('dashboard.calendar')
		livewire('dashboard.messages')

		@php clock(App\Livewire\Dashboard\Sidebar::checkActiveSection('assessment')) @endphp
		@if( Illuminate\Support\Facades\Auth::user()->is_tutor() )<div id="admin-assessment" class="bg-white p-4 rounded-md  @if(App\Livewire\Dashboard\Sidebar::checkActiveSection('assessment')) show @else hidden @endif">
			<div class="layout-item">
				<h4>Assessment</h4>

				@livewire('tutor-assessment')
			</div>
		</div>@endif
	</div>

	</div>
@stop

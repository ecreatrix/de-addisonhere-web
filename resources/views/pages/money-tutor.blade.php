@extends('layouts.app')

@section('title', 'Fees')

@section('content')
<x-larastrap::jumbotron classes="entry-block">
    <h1>Tutor<br/>Assessment</h3>
</x-larastrap::jumbotron>

<x-larastrap::jumbotron classes="jumbotron form-block signup-form bg-gray-100"><div class="row justify-content-center"><div class="col-12 col-md-8">
<p>Thank you for your interest in becoming an AddisonHere Technology Tutor. Please fill out this assessment so we can get to know you better and gauge your technical skillset. Answer the questions as accurately as possible. Information retrieved from the assessment is confidential and will be kept in the IdeaCase database in order to effectively match clients with tutors.</p>

<form action="{{ route('register.custom') }}" method="POST">
	@csrf
    @if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    @if (Session::has('success'))
    <div class="alert alert-success text-center">
        <p>{{ Session::get('success') }}</p>
    </div>
    @endif

	<div class="row">
		<div class="col form-floating mb-3">
			<input type="text" placeholder="Name" id="first-name" class="form-control" name="first-name" required autofocus>
			<label for="first-name">First Name</label>
			@if ($errors->has('first-name'))
				<span class="text-danger">{{ $errors->first('first-name') }}</span>
			@endif
		</div>
		<div class="col form-floating mb-3">
			<input type="text" placeholder="Name" id="last-name" class="form-control" name="last-name" required autofocus>
			<label for="last-name">Last Name</label>
			@if ($errors->has('last-name'))
				<span class="text-danger">{{ $errors->first('last-name') }}</span>
			@endif
		</div>
	</div>
	<div class="row">
		<div class="col col-md-6 form-floating mb-3">
			<input type="text" placeholder="(000) 000-0000" id="phone" class="form-control" name="phone" required autofocus>
			<label for="phone">Phone Number</label>
			@if ($errors->has('phone'))
				<span class="text-danger">{{ $errors->first('phone') }}</span>
			@endif
		</div>
		<div class="col col-md-6 form-floating mb-3">
			<input type="text" placeholder="name@example.com" id="email_address" class="form-control" name="email" required autofocus>
			<label for="email_address">Email address</label>
			@if ($errors->has('email'))
				<span class="text-danger">{{ $errors->first('email') }}</span>
			@endif
		</div>
	</div>

	<div class="demographic my-4">
		<h4 class="">Demographic</h4>
		<div class="row">
			<bold class="text-black mt-2 mb-2">What gender do you identify as?</bold>
			<div class="col col-md-12 form-floating mb-3">
				<select id="gender" class="form-select" aria-label="Select">
					<option selected>Select</option>
					<option value="male">Male</option>
					<option value="female">Female</option>
					<option value="other">Other</option>
					<option value="prefer">Prefer not to say</option>
				</select>
				<label for="gender">Gender</label>
				@if ($errors->has('gender'))
					<span class="text-danger">{{ $errors->first('gender') }}</span>
				@endif
			</div>

			<bold class="text-black mt-3 mb-2">Which category below includes your age?</bold>
			<div class="col col-md-12 form-floating mb-3">
				<select id="age" class="form-select" aria-label="Select">
					<option selected>Select Age</option>
					<option value="17-younger">17 or younger</option>
					<option value="18-25">18-25</option>
					<option value="26-34">26-34</option>
					<option value="35-39">35-39</option>
					<option value="40-over">Over 40</option>
				</select>
				<label for="age">Age</label>
				@if ($errors->has('age'))
					<span class="text-danger">{{ $errors->first('age') }}</span>
				@endif
			</div>

			<bold class="text-black mt-3 mb-2">What is the highest degree or level of education you have completed?</bold>
			<div class="col col-md-12 form-floating mb-3">
				<select id="education" class="form-select" aria-label="Select">
					<option selected>Select Education</option>
					<option value="high-school">High School degree or equivalent</option>
					<option value="some-university">Some university but no degree</option>
					<option value="bachelors">Bachelor’s Degree</option>
					<option value="masters">Master’s Degree</option>
					<option value="phd">PhD</option>
				</select>
				<label for="education">Education</label>
				@if ($errors->has('education'))
					<span class="text-danger">{{ $errors->first('education') }}</span>
				@endif
			</div>

			<bold class="text-black mt-3 mb-2">How many hours a week are you available?</bold>
			<div class="col col-md-12 form-floating mb-3">
				<select id="availability" class="form-select" aria-label="Select">
					<option selected>Select</option>
					<option value="5-less">Less than five</option>
					<option value="6-10">6-10</option>
					<option value="11-20">11-20</option>
					<option value="21-30">21-30</option>
					<option value="30-over">Over 30</option>
				</select>
				<label for="availability">Availability</label>
				@if ($errors->has('availability'))
					<span class="text-danger">{{ $errors->first('availability') }}</span>
				@endif
			</div>

			<bold class="text-black mt-3 mb-2">Do you have the means to travel to a client’s home if necessary?</bold>
			<div class="col col-md-12 form-floating mb-3">
				<select id="travel" class="form-select" aria-label="Select">
					<option selected>Select</option>
					<option value="yes">Yes</option>
					<option value="no">No</option>
					<option value="unsure">Unsure</option>
				</select>
				<label for="travel">Travel means</label>
				@if ($errors->has('travel'))
					<span class="text-danger">{{ $errors->first('travel') }}</span>
				@endif
			</div>

			<bold class="text-black mt-3 mb-2">What is your native language (mother tongue)?</bold>
			<div class="col form-floating mb-3">
				<input type="text" placeholder="Name" id="language-main" class="form-control" name="language" required autofocus>
				<label for="language-main">Language</label>
				@if ($errors->has('language-main'))
					<span class="text-danger">{{ $errors->first('language-main') }}</span>
				@endif
			</div>

			<bold class="text-black mt-3 mb-2">Do you speak any additional languages? If yes, name them and rate your proficiency using the following terms: beginner, intermediate, advanced, fluent. (i.e. Mandarin, Fluent)</bold>

			@foreach([1,2,3] as $language)
				<div class="row">
					<div class="col-12 mb-1">Language {{ $language }}</div>
					<div class="form-floating mb-3 col-6">
						<input type="text" placeholder="Name" id="language-{{ $language }}-name" class="form-control" name="language-{{ $language }}-name" required autofocus>
						<label for="language-{{ $language }}-name">Name</label>
					</div>
					<div class="form-floating mb-3 col-6">
						<select id="language-{{ $language }}-proficiency" class="form-select" aria-label="Select">
							<option selected>Select</option>
							<option value="beginner">Beginner</option>
							<option value="intermediate">Intermediate</option>
							<option value="advanced">Advanced</option>
							<option value="fluent">Fluent</option>
						</select>
						<label for="language-{{ $language }}-proficiency">Proficiency</label>
					</div>
				</div>
			@endforeach
		</div>
	</div>

	<div class="technical my-4">
		<h4 class="">Technical Questions</h4>
			<bold class="text-black mt-2 mb-2">What kind of electronic devices do you use daily? Please fill in the table below.</bold>
			<div class="col col-md-12 form-floating mb-3">
				Type of device (i.e. phone, tablet, laptop, desktop, including brand, model number)
				
				@foreach([1,2,3] as $device)
					<div class="row">
						<div class="col mb-1 mt-2">Device {{ $device }}</div>
						<div class="form-floating mb-2">
							<input type="text" placeholder="Name" id="device-{{ $device }}-name" class="form-control" name="device-{{ $device }}-name" required autofocus>
							<label for="device-{{ $device }}-name">Name</label>
						</div>
						<div class="form-floating mb-3 col-6">
							<input type="text" placeholder="Name" id="device-{{ $device }}-length" class="form-control" name="device-{{ $device }}-length" required autofocus>
							<label for="device-{{ $device }}-length">Length of use</label>
						</div>
						<div class="form-floating mb-3 col-6">
							<input type="text" placeholder="Name" id="device-{{ $device }}-purpose" class="form-control" name="device-{{ $device }}-purpose" required autofocus>
							<label for="device-{{ $device }}-purpose">Purpose</label>
						</div>
					</div>
				@endforeach
			</div>

			<bold class="text-black mt-3 mb-2">How would you rate your ability to use the Internet? (i.e. perform basic functions like checking email, browsing social media, shopping online, basic troubleshooting)</bold>
			<div class="col col-md-12 form-floating mb-3">
				<select id="" class="form-select" aria-label="Select">
					<option selected>Select</option>
					<option value="very-poor">Very Poor</option>
					<option value="poor">Poor</option>
					<option value="average">Average</option>
					<option value="good">Good</option>
					<option value="excellent">Excellent</option>
				</select>
				<label for=""></label>
				@if ($errors->has(''))
					<span class="text-danger">{{ $errors->first('') }}</span>
				@endif
			</div>

			<bold class="text-black mt-3 mb-2">Approximately how many hours per week do you spend using a computer/tablet/ laptop for personal activities?</bold>
			<div class="col col-md-12 form-floating mb-3">
				<select id="" class="form-select" aria-label="Select">
					<option selected>Select</option>
					<option value="none">none</option>
					<option value="2-less">Less than 2 hours</option>
					<option value="3-6">3-6 hours</option>
					<option value="7-9">7-9 hours</option>
					<option value="10-over">Over 10 hours</option>
				</select>
				<label for=""></label>
				@if ($errors->has(''))
					<span class="text-danger">{{ $errors->first('') }}</span>
				@endif
			</div>

			<bold class="text-black mt-3 mb-2">What computer software do you have experience using? (Check all that apply)</bold>
			<div class="col col-md-12 mb-3">
				<input class="form-check-input" type="checkbox" value="" id="windows">
				<label class="form-check-label" for="windows">
				    Windows
				</label>
				@if ($errors->has('windows'))
					<span class="text-danger">{{ $errors->first('windows') }}</span>
				@endif
			</div>
			<div class="col col-md-12 mb-3">
				<input class="form-check-input" type="checkbox" value="" id="mac">
				<label class="form-check-label" for="mac">
				    MacOS
				</label>
				@if ($errors->has('mac'))
					<span class="text-danger">{{ $errors->first('mac') }}</span>
				@endif
			</div>
			<div class="col col-md-12 mb-3">
				<input class="form-check-input" type="checkbox" value="" id="linux">
				<label class="form-check-label" for="linux">
				    Windows
				</label>
				@if ($errors->has('linux'))
					<span class="text-danger">{{ $errors->first('linux') }}</span>
				@endif
			</div>
			<div class="col col-md-12 mb-3">
				<input class="form-check-input" type="checkbox" value="" id="other">
				<label class="form-check-label" for="other">
				    Other (please specify)
				</label>
				@if ($errors->has('other'))
					<span class="text-danger">{{ $errors->first('other') }}</span>
				@endif
			</div>

			<bold class="text-black mt-3 mb-2">Do you have experience working with the following applications? (Check all that apply)</bold>
			<div class="col col-md-12 mb-3">
				<input class="form-check-input" type="checkbox" value="" id="microsoft">
				<label class="form-check-label" for="microsoft">
				    Microsoft Office (Word, Excel, PowerPoint)
				</label>
				@if ($errors->has('microsoft'))
					<span class="text-danger">{{ $errors->first('microsoft') }}</span>
				@endif
			</div>
			<div class="col col-md-12 mb-3">
				<input class="form-check-input" type="checkbox" value="" id="google">
				<label class="form-check-label" for="google">
				    G Suite (Gmail, Google Docs)
				</label>
				@if ($errors->has('google'))
					<span class="text-danger">{{ $errors->first('google') }}</span>
				@endif
			</div>
			<div class="col col-md-12 mb-3">
				<input class="form-check-input" type="checkbox" value="" id="comm-tools">
				<label class="form-check-label" for="comm-tools">
				    Communication tools (Microsoft Teams, Slack, Skype)
				</label>
				@if ($errors->has('comm-tools'))
					<span class="text-danger">{{ $errors->first('comm-tools') }}</span>
				@endif
			</div>

			<bold class="text-black mt-3 mb-2">Which type of apps do you currently have on your digital devices? (Check all that apply)</bold>
			<div class="col col-md-12 form-floating mb-3">
				<input class="form-check-input" type="checkbox" value="" id="">
				<label class="form-check-label" for="">
				    
				</label>
				@if ($errors->has(''))
					<span class="text-danger">{{ $errors->first('') }}</span>
				@endif
			</div>

			<bold class="text-black mt-3 mb-2">If you are faced with a technical situation that you don’t know how to solve immediately, are you able to find possible solutions on the Internet?</bold>
			<div class="col col-md-12 form-floating mb-3">
				<div class="form-check form-switch">
				  <input class="form-check-input" type="checkbox" role="switch" id="experience">
				  <label class="form-check-label" for="experience">Yes, I am able to find possible solutions on the Internet</label>
				</div>
			</div>

			<bold class="text-black mt-3 mb-2">Do you have experience setting up a printer or scanner?</bold>
			<div class="col col-md-12 form-floating mb-3">
				<div class="form-check form-switch">
				  <input class="form-check-input" type="checkbox" role="switch" id="experience">
				  <label class="form-check-label" for="experience">Yes, I have experience setting up a printer or scanner</label>
				</div>
			</div>

			<bold class="text-black mt-3 mb-2">Do you have experience tutoring?</bold>
			<div class="col col-md-12 form-floating mb-3">
				<div class="form-check form-switch">
				  <input class="form-check-input" type="checkbox" role="switch" id="experience">
				  <label class="form-check-label" for="experience">Yes, I have experience tutoring</label>
				</div>
			</div>

			<bold class="text-black mt-3 mb-2">Have you ever assisted one of your older relatives with their technology issues?</bold>
			<div class="col col-md-12 form-floating mb-3">
				<div class="form-check form-switch">
				  <input class="form-check-input" type="checkbox" role="switch" id="experience">
				  <label class="form-check-label" for="experience">Yes, I have assisted one of my older relatives with their technology issues</label>
				</div>
			</div>

			<div class="col col-md-12 form-floating mb-3">
				<textarea class="form-control" placeholder="Leave a comment here" id="situation"></textarea>
				<label for="situation">If you answered yes to the question above, describe the situation and how you provided assistance.</label>
				    
				</label>
				@if ($errors->has('situation'))
					<span class="text-danger">{{ $errors->first('situation') }}</span>
				@endif
			</div>

			<div class="col col-md-12 form-floating mb-3">
				<textarea class="form-control" placeholder="Leave a comment here" id="comment"></textarea>
				<label for="comment">Do you have any comments, questions or concerns?</label>
				    
				</label>
				@if ($errors->has('comment'))
					<span class="text-danger">{{ $errors->first('comment') }}</span>
				@endif
			</div>
		</div>
		
		<div class="d-grid">
			<button type="submit" class="btn btn-lg btn-secondary">Submit</button>
		</div>
	</div>
</form>
</div></div></x-larastrap::jumbotron>
@stop
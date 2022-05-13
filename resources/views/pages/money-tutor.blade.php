@extends('layouts.app')

@section('title', 'Fees')

@section('content')
    <x-larastrap::jumbotron classes="entry-block">
        <h1>Tutor<br/>Assessment</h3>
    </x-larastrap::jumbotron>

    <x-larastrap::jumbotron classes="jumbotron form-block signup-form bg-gray-100">
		<div class="row justify-content-center">
			<div class="col-12 col-md-8">
				Thank you for your interest in becoming an AddisonHere Technology Tutor. Please fill out this assessment so we can get to know you better and gauge your technical skillset. Answer the questions as accurately as possible. Information retrieved from the assessment is confidential and will be kept in the IdeaCase database in order to effectively match clients with tutors. 
				<h4>Sign up to get started</h4>
				<form action="{{ route('register.custom') }}" method="POST">
					@csrf
					<div class="row">
						<div class="col col-6 form-floating mb-3">
							<input type="text" placeholder="Name" id="first-name" class="form-control" name="first-name"
							required autofocus>
							<label for="first-name">First Name</label>
							@if ($errors->has('first-name'))
								<span class="text-danger">{{ $errors->first('first-name') }}</span>
							@endif
						</div>
						<div class="col col-6 form-floating mb-3">
							<input type="text" placeholder="Name" id="last-name" class="form-control" name="last-name"
							required autofocus>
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
					<div class="row">
						<div class="col col-md-12 form-floating mb-3">
							<input type="text" placeholder="User Name" id="username" class="form-control" name="username" required autofocus>
							<label for="username">Username</label>
							@if ($errors->has('username'))
								<span class="text-danger">{{ $errors->first('username') }}</span>
							@endif
						</div>
					</div>
					<div class="row">
						<div class="col col-md-6 form-floating mb-3">
							<input type="password" placeholder="Password" id="password" class="form-control" name="password" required>
							<label for="password">Password</label>
							@if ($errors->has('password'))
								<span class="text-danger">{{ $errors->first('password') }}</span>
							@endif
						</div>
						<div class="col col-md-6 form-floating mb-3">
							<input type="password" placeholder="Confirm Password" id="confirm-password" class="form-control" name="confirm-password" required>
							<label for="confirm-password">Confirm Password</label>
							@if ($errors->has('confirm-password'))
								<span class="text-danger">{{ $errors->first('confirm-password') }}</span>
							@endif
						</div>
					</div>

					<div class="demographic my-4">
						<h4 class="">Demographic</h4>
						<div class="row">

							<bold class="text-black mt-3">What gender do you identify as?</bold>
							<div class="col col-md-12 form-floating mb-3">
								<select id="gender" class="form-select" aria-label="Default select example">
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

							<bold class="text-black mt-3">Which category below includes your age?</bold>
							<div class="col col-md-12 form-floating mb-3">
								<select id="age" class="form-select" aria-label="Default select example">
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

							<bold class="text-black mt-3">What is the highest degree or level of education you have completed?</bold>
							<div class="col col-md-12 form-floating mb-3">
								<select id="education" class="form-select" aria-label="Default select example">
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

							<bold class="text-black mt-3">How many hours a week are you available?</bold>
							<div class="col col-md-12 form-floating mb-3">
								<select id="availability" class="form-select" aria-label="Default select example">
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
						</div>
					</div>
					<div class="d-grid">
						<button type="submit" class="btn btn-lg btn-secondary">Submit</button>
					</div>
				</form>
			</div>
		</div>
    </x-larastrap::jumbotron>
@stop
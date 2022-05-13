@extends('layouts.app')

@section('title', 'Sign Up')

@section('content')
	<main class="signup-form">
		<div class="cotainer">
			<div class="row justify-content-center">
				<div class="col-md-4">
					<div class="card">
						<h3 class="card-header text-center">Sign up to get started</h3>
						<div class="card-body">
							<form action="{{ route('register.custom') }}" method="POST">
								@csrf
								<div class="d-flex">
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
								<div class="d-flex">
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
								<div class="d-flex">
									<div class="col col-md-6 form-floating mb-3">
										<input type="text" placeholder="Address" id="address" class="form-control" name="address" required autofocus>
										<label for="address">Street Address</label>
										@if ($errors->has('address'))
											<span class="text-danger">{{ $errors->first('address') }}</span>
										@endif
									</div>
									<div class="col col-md-6 form-floating mb-3">
										<input type="text" placeholder="City/Town" id="city" class="form-control" name="city" required autofocus>
										<label for="city">City/Town</label>
										@if ($errors->has('city'))
											<span class="text-danger">{{ $errors->first('city') }}</span>
										@endif
									</div>
								</div>
								<div class="row form-floating mb-3">
									<input type="text" placeholder="User Name" id="username" class="form-control" name="username" required autofocus>
									<label for="username">Username</label>
									@if ($errors->has('username'))
										<span class="text-danger">{{ $errors->first('username') }}</span>
									@endif
								</div>
								<div class="d-flex">
									<div class="col col-md-6 form-floating mb-3">
										<select id="province" class="form-select" aria-label="Default select example">
											<option selected>Select Province</option>
											<option value="AB">Alberta</option>
											<option value="BC">British Columbia</option>
											<option value="MB">Manitoba</option>
											<option value="NB">New Brunswick</option>
											<option value="NL">Newfoundland and Labrador</option>
											<option value="NS">Nova Scotia</option>
											<option value="NT">Northwest Territories</option>
											<option value="NU">Nunavut</option>
											<option value="ON">Ontario</option>
											<option value="PE">Prince Edward Island</option>
											<option value="QC">Quebec</option>
											<option value="SK">Saskatchewan</option>
											<option value="YT">Yukon</option>
										</select>
										<label for="province">Province</label>
										@if ($errors->has('province'))
											<span class="text-danger">{{ $errors->first('province') }}</span>
										@endif
									</div>
									<div class="col col-md-6 form-floating mb-3">
										<input type="text" placeholder="X0X 0X0" id="postal_code" class="form-control" name="postal_code" required autofocus>
										<label for="postal_code">Postal Code</label>
										@if ($errors->has('postal_code'))
											<span class="text-danger">{{ $errors->first('postal_code') }}</span>
										@endif
									</div>
								</div>
								<div class="d-flex">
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
								<div class="d-grid mx-auto">
									<button type="submit" class="btn btn-secondary mx-auto">Create Account</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>
@stop
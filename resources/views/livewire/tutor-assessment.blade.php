<div class="form">
    <form wire:submit.prevent="store" @if(session()->has('message')) class="d-none" @endif>
        @csrf
        
	    <div class="profile mt-5 mb-4">
	        <h4 class="section-heading mb-3">Profile</h4>
	        <div class="mb-3 row"> 
	            <x-larastrap::text container_classes="col-6" id="firstName" label="First Name" wire:model.defer="firstName"></x-larastrap::text>
	            <x-larastrap::text container_classes="col-6" id="lastName" label="Last Name" wire:model.defer="lastName"></x-larastrap::text>
	        </div>
	        
	        <div class="mb-3 row"> 
	            <x-larastrap::text container_classes="col-6" id="phone" label="Mobile" wire:model.defer="phone"></x-larastrap::text>
	            <x-larastrap::text container_classes="col-6" id="email" label="Email" wire:model.defer="email"></x-larastrap::text>
	        </div>

	        <div class="mb-3 row"> 
	            <x-larastrap::text container_classes="col-6" id="address" label="Address" wire:model.defer="address"></x-larastrap::text>
	            <x-larastrap::text container_classes="col-6" id="city" label="City/Town" wire:model.defer="city"></x-larastrap::text>
	        </div>
	        
	        <div class="mb-3 row"> 
	            <x-larastrap::text container_classes="col-6" id="province" label="Province" wire:model.defer="province"></x-larastrap::text>
	            <x-larastrap::text container_classes="col-6" id="postalCode" label="Postal Code" wire:model.defer="postalCode"></x-larastrap::text>
	        </div>
	    </div>

	    <div class="demographic mt-5 mb-4">
	        <h4 class="section-heading mb-3">Demographic</h4>

            <div class="mt-3">
                <div class="question">What gender do you identify as?</div>
	            <x-larastrap::select id="gender" label="Select" wire:model.defer="gender" :options="[
                        'male' => 'Male',
                        'female' => 'Female',
                        'other' => 'Other',
                        'prefer' => 'Prefer not to say',
                ]"></x-larastrap::select>
	        </div>

            <div class="my-3"> 
	        	<div class="question">Which category below includes your age?</div>
	            <x-larastrap::select id="age" label="Select Age" wire:model.defer="age" :options="[
                        '17-younger' => '17 or younger',
                        '18-25' => '18-25',
                        '26-34' => '26-34',
                        '35-39' => '35-39',
                        '40-over' => 'Over 40',
                ]"></x-larastrap::select>
	        </div>

            <div class="my-3"> 
	        	<div class="question">What is the highest degree or level of education you have completed?</div>
	            <x-larastrap::select id="education" label="Select Education" wire:model.defer="education" :options="[
                        'high-school' => 'High School degree or equivalent',
                        'some-university' => 'Some university but no degree',
                        'bachelors' => 'Bachelor’s Degree',
                        'masters' => 'Master’s Degree',
                        'phd' => 'PhD',
                ]"></x-larastrap::select>
	        </div>

            <div class="my-3"> 
	        	<div class="question">How many hours a week are you available?</div>
	            <x-larastrap::select id="availability" label="Select" wire:model.defer="availability" :options="[
                        '5-less' => 'Less than five',
                        '6-10' => '6-10',
                        '11-20' => '11-20',
                        '21-30' => '21-30',
                        '30-over' => 'Over 30',
                ]"></x-larastrap::select>
	        </div>

            <div class="my-3"> 
	        	<div class="question">Do you have the means to travel to a client’s home if necessary?</div>
	            <x-larastrap::select id="travel" label="Select" wire:model.defer="travel" :options="[
                        'yes' => 'Yes',
                        'no' => 'No',
                        'unsure' => 'Unsure',
                ]"></x-larastrap::select>
	        </div>

	        <div class="my-3"> 
	        	<div class="question">What is your native language (mother tongue)?</div>
	            <x-larastrap::text id="nativeLanguage" label="Language" wire:model.defer="nativeLanguage"></x-larastrap::text>
	        </div>


	        <div class="my-3"> 
	        	<div class="question">Do you speak any additional languages? If yes, name them and rate your proficiency using the following terms: beginner, intermediate, advanced, fluent. (i.e. Mandarin, Fluent)</div>
                <div name="addLanguage" class="btn btn-outline-primary mt-3" wire:model.defer="addLanguage">Add Language</div>
	        </div>
	    </div>

	    <div class="technical mt-5 mb-4">
	        <h4 class="section-heading mb-3">Technical Questions</h4>

	        <div class="my-3"> 
	        	<div class="question">What kind of electronic devices do you use daily? Please fill in the type of device (i.e. phone, tablet, laptop, desktop, including brand, model number), how long you've be using it and what you use it for.</div>
	            <table class="table table-responsive">
	            	<thead>
	            		<tr><td>Type of device</td><td>Length of use</td><td>Purposes</td></tr>
	            	</thead>
	            	<tbody><tr>
	            		<td><x-larastrap::text id="device1Type" label="Type" wire:model.defer="device1Type"></x-larastrap::text></td>
	            		<td><x-larastrap::text id="device1UseLength" label="Length of use" wire:model.defer="device1UseLength"></x-larastrap::text></td>
	            		<td><x-larastrap::text id="device1Purposes" label="Purposes" wire:model.defer="device1Purposes"></x-larastrap::text></td>
	            	</tr></tbody>
	            </table>
	            <div name="addDevice" class="btn btn-outline-primary mb-3" wire:model.defer="addDevice">Add Device</div>
	        </div>

	        <div class="my-3"> 
	        	<div class="question"></div>
	            <x-larastrap::select id="" label="" wire:model.defer="" :options="[
		            '' => '',
	            ]"></x-larastrap::select>
	        </div>

	        <div class="my-3"> 
	        	<div class="question"></div>
	            <x-larastrap::select id="" label="" wire:model.defer="" :options="[
		            '' => '',
	            ]"></x-larastrap::select>
	        </div>

	        <div class="my-3"> 
	        	<div class="question"></div>
	            <x-larastrap::select id="" label="" wire:model.defer="" :options="[
		            '' => '',
	            ]"></x-larastrap::select>
	        </div>

	        <div class="my-3"> 
	        	<div class="question"></div>
	            <x-larastrap::select id="" label="" wire:model.defer="" :options="[
		            '' => '',
	            ]"></x-larastrap::select>
	        </div>

	        <div class="my-3"> 
	        	<div class="question"></div>
	            <x-larastrap::select id="" label="" wire:model.defer="" :options="[
		            '' => '',
	            ]"></x-larastrap::select>
	        </div>

	        <div class="my-3"> 
	        	<div class="question"></div>
	            <x-larastrap::select id="" label="" wire:model.defer="" :options="[
		            '' => '',
	            ]"></x-larastrap::select>
	        </div>

	        <div class="my-3"> 
	        	<div class="question"></div>
	            <x-larastrap::select id="" label="" wire:model.defer="" :options="[
		            '' => '',
	            ]"></x-larastrap::select>
	        </div>

	        <div class="my-3"> 
	        	<div class="question"></div>
	            <x-larastrap::select id="" label="" wire:model.defer="" :options="[
		            '' => '',
	            ]"></x-larastrap::select>
	        </div>

	        <div class="my-3"> 
	        	<div class="question"></div>
	            <x-larastrap::select id="" label="" wire:model.defer="" :options="[
		            '' => '',
	            ]"></x-larastrap::select>
	        </div>

	        <div class="my-3"> 
	        	<div class="question"></div>
	            <x-larastrap::select id="" label="" wire:model.defer="" :options="[
		            '' => '',
	            ]"></x-larastrap::select>
	        </div>

	        <div class="my-3"> 
	        	<div class="question"></div>
	            <x-larastrap::select id="" label="" wire:model.defer="" :options="[
		            '' => '',
	            ]"></x-larastrap::select>
	        </div>

	        <div class="my-3"> 
	        	<div class="question"></div>
	            <x-larastrap::select id="" label="" wire:model.defer="" :options="[
		            '' => '',
	            ]"></x-larastrap::select>
	        </div>

	        <div class="my-3"> 
	        	<div class="question"></div>
	            <x-larastrap::select id="" label="" wire:model.defer="" :options="[
		            '' => '',
	            ]"></x-larastrap::select>
	        </div>

	        <div class="my-3"> 
	        	<div class="question"></div>
	            <x-larastrap::select id="" label="" wire:model.defer="" :options="[
		            '' => '',
	            ]"></x-larastrap::select>
	        </div>

	        <div class="my-3"> 
	        	<div class="question"></div>
	            <x-larastrap::select id="" label="" wire:model.defer="" :options="[
		            '' => '',
	            ]"></x-larastrap::select>
	        </div>

	        <div class="my-3"> 
	        	<div class="question"></div>
	            <x-larastrap::select id="" label="" wire:model.defer="" :options="[
		            '' => '',
	            ]"></x-larastrap::select>
	        </div>
		</div>

        <div class="">
            <button type="submit" class="btn btn-lg btn-outline-secondary">Submit</button>
        </div>

        <x-form-alert tag="h3" />
    </form>
    <x-form-message tag="h6" />
</div>
<div class="form assessment">
    <form wire:submit.prevent="store" @if(session()->has('message')) class="d-none needs-validation" @endif wire:loading.class="loading">
        @csrf
        <x-form-loading />

	    <div class="profile section">
	        <h4 class="section-heading">Profile</h4>
	        <div class="part row"> 
	            <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="firstName" label="First Name" wire:model.defer="firstName"></x-larastrap::text>
	            <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="lastName" label="Last Name" wire:model.defer="lastName"></x-larastrap::text>
	        </div>
	        
	        <div class="part row"> 
	            <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="phone" label="Mobile" wire:model.defer="phone"></x-larastrap::text>
	            <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="email" label="Email" wire:model.defer="email"></x-larastrap::text>
	        </div>

	        <div class="part row"> 
	            <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="address" label="Address" wire:model.defer="address"></x-larastrap::text>
	            <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="city" label="City/Town" wire:model.defer="city"></x-larastrap::text>
	        </div>
	        
	        <div class="part row"> 
	            <x-larastrap::select error_object="{{ $errors->__toString() }}" container_classes="col-6" id="province" label="Province" wire:model.defer="province" :options="[
                    'AB' => 'Alberta',
                    'BC' => 'British Columbia',
                    'MB' => 'Manitoba',
                    'NB' => 'New Brunswick',
                    'NL' => 'Newfoundland and Labrador',
                    'NS' => 'Nova Scotia',
                    'NT' => 'Northwest Territories',
                    'NU' => 'Nunavut',
                    'ON' => 'Ontario',
                    'PE' => 'Prince Edward Island',
                    'QC' => 'Quebec',
                    'SK' => 'Saskatchewan',
                    'YT' => 'Yukon',
                    ]">
                </x-larastrap::select>
	            <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="postalCode" label="Postal Code" wire:model.defer="postalCode"></x-larastrap::text>
	        </div>
	    </div>

	    <div class="demographic section">
	        <h4 class="section-heading">Demographic</h4>

            <div class="part">
                <div class="question">What gender do you identify as?</div>
	            <x-larastrap::select error_object="{{ $errors->__toString() }}" id="gender" container_classes="required" label="Select Gender" wire:model.defer="gender" :options="[
                        'male' => 'Male',
                        'female' => 'Female',
                        'other' => 'Other',
                        'prefer' => 'Prefer not to say',
                ]"></x-larastrap::select>
	        </div>

            <div class="part">
                <div class="question">Which category below includes your age?</div>
	            <x-larastrap::select error_object="{{ $errors->__toString() }}" id="age" label="Select Age" wire:model.defer="age" :options="[
                        '17-younger' => '17 or younger',
                        '18-25' => '18-25',
                        '26-34' => '26-34',
                        '35-39' => '35-39',
                        '40-over' => 'Over 40',
                ]"></x-larastrap::select>
	        </div>

            <div class="part">
                <div class="question">What is the highest degree or level of education you have completed?</div>
	            <x-larastrap::select error_object="{{ $errors->__toString() }}" id="education" label="Select Education" wire:model.defer="education" :options="[
                        'high-school' => 'High School degree or equivalent',
                        'some-university' => 'Some university but no degree',
                        'bachelors' => 'Bachelor’s Degree',
                        'masters' => 'Master’s Degree',
                        'phd' => 'PhD',
                ]"></x-larastrap::select>
	        </div>

            <div class="part">
                <div class="question">How many hours a week are you available?</div>
	            <x-larastrap::select error_object="{{ $errors->__toString() }}" id="availability" label="Select Availability" wire:model.defer="availability" :options="[
                        '5-less' => 'Less than five',
                        '6-10' => '6-10',
                        '11-20' => '11-20',
                        '21-30' => '21-30',
                        '30-over' => 'Over 30',
                ]"></x-larastrap::select>
	        </div>

            <div class="part">
                <div class="question">Do you have the means to travel to a client’s home if necessary?</div>
	            <x-larastrap::select error_object="{{ $errors->__toString() }}" id="travel" label="Select Travel Availability" wire:model.defer="travel" :options="[
                        'yes' => 'Yes',
                        'no' => 'No',
                        'unsure' => 'Unsure',
                ]"></x-larastrap::select>
	        </div>

	        <div class="part">
                <div class="question">What is your native language (mother tongue)?</div>
	            <x-larastrap::text error_object="{{ $errors->__toString() }}" id="nativeLanguage" label="Language" wire:model.defer="nativeLanguage"></x-larastrap::text>
	        </div>

	        <div class="part">
                <div class="question">Do you speak any additional languages? If yes, name them and rate your proficiency using the following terms: beginner, intermediate, advanced, fluent. (i.e. Mandarin, Fluent)</div>
            	<div class="row align-items-center">
                    <x-larastrap::text id="languages.0.name" container_classes="col col-md-5" label="Language Name" wire:model.defer="languages.0.name"></x-larastrap::text>
                    <x-larastrap::text id="languages.0.proficiency" container_classes="col col-md-5" label="Language Proficiency" wire:model.defer="languages.0.proficiency"></x-larastrap::text>

	                <div class="add-button text-end col col-md-2">
		            	<div name="addLanguage" class="btn btn-outline-primary" wire:click.prevent="languageAdd({{$language_inputs['i']}})">Add Language</div>
		            </div>
		        </div>

                @foreach($language_inputs['inputs'] as $key => $value)
                    <div class="extra row">
                    	<x-larastrap::text id="languages.{{ $value }}.name" container_classes="col col-md-5" label="Language Name" wire:model.defer="languages.{{ $value }}.name"></x-larastrap::text>
	                    <x-larastrap::text id="language.{{ $value }}.proficiency" container_classes="col col-md-5" label="Language Proficiency" wire:model.defer="languages.{{ $value }}.proficiency"></x-larastrap::text>

		                <div class="remove-button text-end col col-md-2">
			            	<button class="btn btn-outline-primary" wire:click.prevent="languageRemove({{$key}})">Remove Language</button>
			            </div>
			        </div>
               @endforeach
	        </div>
	    </div>

	    <div class="technical section">
	        <h4 class="section-heading">Technical Questions</h4>

	        <div class="part">
	        	<div class="question">For each device that you use daily, please fill in the type of device (i.e. phone, tablet, laptop, desktop, including brand, model number), how long you've be using it and what you use it for.</div>
            	<div class="row align-items-center">
	            	<x-larastrap::text id="devices.0.type" container_classes="col-12 col-md-4" label="Type of device" wire:model.defer="devices.0.type"></x-larastrap::text>
            		<x-larastrap::text id="devices.0.useLength" container_classes="col-12 col-md-3" label="Length of use" wire:model.defer="devices.0.useLength"></x-larastrap::text>
            		<x-larastrap::text id="devices.0.purposes" container_classes="col-12 col-md-3" label="Purposes" wire:model.defer="devices.0.purposes"></x-larastrap::text>

	                <div class="add-button text-end col col-md-2">
		            	<div name="addDevice" class="btn btn-outline-primary" wire:click.prevent="deviceAdd({{$device_inputs['i']}})">Add Device</div>
		            </div>
	            </div>

                @foreach($device_inputs['inputs'] as $key => $value)
                    <div class="extra row">
	            		<x-larastrap::text id="devices.{{ $value }}.type" container_classes="col-12 col-md-4" label="Type of device" wire:model.defer="devices.{{ $value }}.type"></x-larastrap::text>
	            		<x-larastrap::text id="devices.{{ $value }}.useLength" container_classes="col-12 col-md-3" label="Length of use" wire:model.defer="devices.{{ $value }}.useLength"></x-larastrap::text>
	            		<x-larastrap::text id="devices.{{ $value }}.purposes" container_classes="col-12 col-md-3" label="Purposes" wire:model.defer="devices.{{ $value }}.purposes"></x-larastrap::text>

		                <div class="remove-button text-end col col-md-2">
			            	<button class="btn btn-outline-primary" wire:click.prevent="deviceRemove({{$key}})">Remove Device</button>
			            </div>
			        </div>
               @endforeach
	        </div>

            <div class="part">
                <div class="question">How would you rate your ability to use the Internet? (i.e. perform basic functions like checking email, browsing social media, shopping online, basic troubleshooting)</div>
	            <x-larastrap::select error_object="{{ $errors->__toString() }}" id="internetProficiency" label="Select internet proficiency" wire:model.defer="internetProficiency" :options="[
                        'very-poor' => 'Very Poor',
                        'poor' => 'Poor',
                        'average' => 'Average',
                        'good' => 'Good',
                        'excellent' => 'Excellent',
                ]"></x-larastrap::select>
	        </div>

            <div class="part">
                <div class="question">Approximately how many hours per week do you spend using a computer/tablet/ laptop for personal activities?</div>
	            <x-larastrap::select error_object="{{ $errors->__toString() }}" id="techTime" label="Select tech usage" wire:model.defer="techTime" :options="[
                        'none' => 'None',
                        '2-less' => 'Less than 2 hours',
                        '3-6' => '3-6 hours',
                        '7-9' => '7-9 hours',
                        '10-over' => 'Over 10 hours',
                ]"></x-larastrap::select>
	        </div>

	        <div class="part">
                <div class="question">What computer software do you have experience using? (Check all that apply)</div>
	            <x-larastrap::checklist id="software" wire:change="classChangeSoftware" wire:model="software" :options="[
		            'windows' => 'Windows',
		            'macos' => 'MacOS',
		            'linux' => 'Linux',
		            'other' => 'Other (please specify)',
	            ]"></x-larastrap::checklist>
	            <x-larastrap::textarea error_object="{{ $errors->__toString() }}" rows=4 style="height:100%;" id="otherSoftware" label="Other Software(s)" container_classes="{{ $otherSoftwareClass }}" wire:model="otherSoftware"></x-larastrap::textarea>
	        </div>

	        <div class="part">
                <div class="question">Do you have experience working with the following applications? (Check all that apply)</div>
	            <x-larastrap::checklist id="app" wire:change="classChangeApp" wire:model="app" :options="[
		            'microsoft' => 'Microsoft Office (Word, Excel, PowerPoint)',
		            'google' => 'G Suite (Gmail, Google Docs)',
		            'comm-tools' => 'Communication tools (Microsoft Teams, Slack, Skype)',
		            'other' => 'Other (please specify)',
	            ]"></x-larastrap::checklist>
	            <x-larastrap::textarea error_object="{{ $errors->__toString() }}" rows=4 style="height:100%;" id="otherApp" label="Other App(s)" container_classes="{{ $otherAppClass }}" wire:model.defer="otherApp"></x-larastrap::textarea>
	        </div>

	        <div class="part">
                <div class="question">Which type of apps do you currently have on your digital devices? (Check all that apply)</div>
	            <x-larastrap::checklist id="appsUsed" label="" wire:change="classChangeAppsUsed" wire:model="appsUsed" :options="[
		            'social' => 'Social media apps (Facebook, Instagram, Twitter)',
					'utility' => 'Utility apps (Email)',
					'entertainment' => 'Entertainment apps (YouTube, Netflix, Disney +, Amazon Prime Video)',
					'news' => 'News apps',
					'gaming' => 'Gaming apps',
					'online' => 'Online banking apps',
					'weather' => 'Weather apps',
					'transport' => 'Transportation apps (Uber, Lyft)',
					'video' => 'Video-calling apps (Facetime, WhatsApp, Zoom)',
					'music' => 'Music streaming apps (Apple Music, Spotify)',
					'other' => 'Other (please specify)'
	            ]"></x-larastrap::checklist>
	            <x-larastrap::textarea error_object="{{ $errors->__toString() }}" rows=4 style="height:100%;" id="otherAppsUsed" label="Other App(s)" container_classes="{{ $otherAppsUsedClass }}" wire:model.defer="otherAppsUsed"></x-larastrap::textarea>
	        </div>

	        <div class="part">
                <div class="question">If you are faced with a technical situation that you don’t know how to solve immediately, are you able to find possible solutions on the Internet?</div>
	            <x-larastrap::check switch=true id="internetSolutions" label="Yes, I am able to find possible solutions on the Internet" wire:change="classInternetSolutionsExtra" wire:model.defer="internetSolutions"></x-larastrap::check>
	            <x-larastrap::textarea error_object="{{ $errors->__toString() }}" rows=6 style="height:100%;" id="internetSolutionsExtra" label="More Info" container_classes="{{ $internetSolutionsExtraClass }}" wire:model.defer="internetSolutionsExtra"></x-larastrap::textarea>
	        </div>

	        <div class="part">
                <div class="question">Do you have experience setting up a printer or scanner?</div>
	            <x-larastrap::check switch=true id="printerExperience" label="Yes, I have experience setting up a printer or scanner" wire:change="classPrinterExperienceExtra" wire:model.defer="printerExperience"></x-larastrap::check>
	            <x-larastrap::textarea error_object="{{ $errors->__toString() }}" rows=6 style="height:100%;" id="printerExperienceExtra" label="More Info" container_classes="{{ $printerExperienceExtraClass }}" wire:model.defer="printerExperienceExtra"></x-larastrap::textarea>
	        </div>

	        <div class="part">
                <div class="question">Do you have experience tutoring?</div>
	            <x-larastrap::check switch=true id="tutoringExperience" label="Yes, I have experience tutoring" wire:change="classTutoringExperienceExtra" wire:model.defer="tutoringExperience"></x-larastrap::check>
	            <x-larastrap::textarea error_object="{{ $errors->__toString() }}" rows=6 style="height:100%;" id="tutoringExperienceExtra" label="More Info" container_classes="{{ $tutoringExperienceExtraClass }}" wire:model.defer="tutoringExperienceExtra"></x-larastrap::textarea>
	        </div>

	        <div class="part">
                <div class="question">Have you ever assisted one of your older relatives with their technology issues?</div>
	            <x-larastrap::check switch=true id="assistedRelativesExperience" label="Yes, I have assisted one of my older relatives with their technology issues" wire:change="classAssistedRelativesExperienceExtra" wire:model.defer="assistedRelativesExperience"></x-larastrap::check>
	            <x-larastrap::textarea error_object="{{ $errors->__toString() }}" rows=6 style="height:100%;" id="assistedRelativesExperiencesExtra" label="More Info" container_classes="{{ $assistedRelativesExperienceExtraClass }}" wire:model.defer="assistedRelativesExperienceExtra"></x-larastrap::textarea>
	        </div>

	        <div class="part mt-5">
	            <x-larastrap::textarea error_object="{{ $errors->__toString() }}" rows=10 style="height:100%;" id="comments" label="Do you have any comments, questions or concerns?" wire:model.defer="comments"></x-larastrap::textarea>
	        </div>
		</div>

        <div class="mt-4">
            <button type="submit" class="btn btn-lg btn-outline-secondary">Submit</button>
        </div>

        <x-form-alert tag="h3" />
    </form>
    <x-form-message tag="h6" />
</div>
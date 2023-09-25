<div class="form assessment">
    <form wire:submit.prevent="store" @if(session()->has('assessment-message')) class="d-none needs-validation" @endif wire:loading.class="loading">
        @csrf
        <x-form.loading />
        <div class="profile section">
		    <h4 class="section-heading">Profile</h4>
		    <div class="part flex">
		        <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6 required" id="firstName" label="First Name" wire:model.defer="firstName" />
		        <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6 required" id="lastName" label="Last Name" wire:model.defer="lastName" />
		    </div>

		    <div class="part flex">
		        <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6 required" id="phone" label="Mobile" wire:model.defer="phone" />
		        <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6 required" id="email" label="Email" wire:model.defer="email" />
		    </div>

		    <div class="part flex">
		        <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6 required" id="address" label="Address" wire:model.defer="address" />
		        <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6 required" id="city" label="City/Town" wire:model.defer="city" />
		    </div>

		    <div class="part flex">
		        <x-form.select-province />
		        <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6 required" id="postalCode" label="Postal Code" wire:model.defer="postalCode" />
		    </div>
		</div>

		<div class="demographic section">
		    <h4 class="section-heading">Demographic</h4>

		    <div class="part">
		        <div class="question">What gender do you identify as?</div>
		        <select  error_object="{{ $errors->__toString() }}" id="gender" container_classes="required" label="Select Gender" wire:model.defer="gender">
		                <option value="male">Male</option>
		                <option value="female">Female</option>
		                <option value="other">Other</option>
		                <option value="prefer">Prefer not to say</option>
				</select>
		    </div>

		    <div class="part">
		        <div class="question">Which category below includes your age?</div>
		        <select error_object="{{ $errors->__toString() }}" id="age" label="Select Age" wire:model.defer="age">
		                <option value="17-younger">17 or younger</option>
		                <option value="18-25">18-25</option>
		                <option value="26-34">26-34</option>
		                <option value="35-39">35-39</option>
		                <option value="40-over">Over 40</option>
		        </select>
		    </div>

		    <div class="part">
		        <div class="question">What is the highest degree or level of education you have completed?</div>
		        <select error_object="{{ $errors->__toString() }}" id="education" label="Select Education" wire:model.defer="education">
		                <option value="high-school">High School degree or equivalent</option>
		                <option value="some-university">Some university but no degree</option>
		                <option value="bachelors">Bachelor’s Degree</option>
		                <option value="masters">Master’s Degree</option>
		                <option value="phd">PhD</option>
		        </select>
		    </div>

		    <div class="part">
		        <div class="question">How many hours a week are you available?</div>
		        <select error_object="{{ $errors->__toString() }}" id="availability" label="Select Availability" wire:model.defer="availability">
		                <option value="5-less">Less than five</option>
		                <option value="6-10">6-10</option>
		                <option value="11-20">11-20</option>
		                <option value="21-30">21-30</option>
		                <option value="30-over">Over 30</option>
		        </select>
		    </div>

		    <div class="part">
		        <div class="question">Do you have the means to travel to a client’s home if necessary?</div>
		        <select error_object="{{ $errors->__toString() }}" id="travel" label="Select Travel Availability" wire:model.defer="travel">
		                <option value="yes">Yes</option>
		                <option value="no">No</option>
		                <option value="unsure">Unsure</option>
		        ]"></select>
		    </div>

		    <div class="part">
		        <div class="question">What is your native language (mother tongue)?</div>
		        <input type="text" error_object="{{ $errors->__toString() }}" id="nativeLanguage" label="Language" wire:model.defer="nativeLanguage" />
		    </div>

		    <div class="part">
		        <div class="question">Do you speak any additional languages? If yes, name them and rate your proficiency using the following terms: beginner, intermediate, advanced, fluent. (i.e. Mandarin, Fluent)</div>
		    	<div class="flex align-items-center">
		            <input type="text" id="languages.0.name" container_classes="col col-12 col-md-5" label="Language Name" wire:model.defer="languages.0.name" />
		            <input type="text" id="languages.0.proficiency" container_classes="col col-12 col-md-5" label="Language Proficiency" wire:model.defer="languages.0.proficiency" />

		            <div class="add-button text-end col col-12 col-md-2">
		            	<div name="addLanguage" class="btn btn-outline-primary" wire:click.prevent="languageAdd({{$language_inputs['i']}})">Add Language</div>
		            </div>
		        </div>

		        @foreach($language_inputs['inputs'] as $key => $value)
		            <div class="extra flex">
		            	<input type="text" id="languages.{{ $value }}.name" container_classes="col col-12 col-md-5" label="Language Name" wire:model.defer="languages.{{ $value }}.name" />
		                <input type="text" id="language.{{ $value }}.proficiency" container_classes="col col-12 col-md-5" label="Language Proficiency" wire:model.defer="languages.{{ $value }}.proficiency" />

		                <div class="remove-button text-end col col-12 col-md-2">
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
		    	<div class="flex align-items-center">
		        	<input type="text" id="devices.0.type" container_classes="col-12 col-md-12 col-12 col-md-4" label="Type of device" wire:model.defer="devices.0.type" />
		    		<input type="text" id="devices.0.useLength" container_classes="col-12 col-md-12 col-12 col-md-3" label="Length of use" wire:model.defer="devices.0.useLength" />
		    		<input type="text" id="devices.0.purposes" container_classes="col-12 col-md-12 col-12 col-md-3" label="Purposes" wire:model.defer="devices.0.purposes" />

		            <div class="add-button text-end col col-12 col-md-2">
		            	<div name="addDevice" class="btn btn-outline-primary" wire:click.prevent="deviceAdd({{$device_inputs['i']}})">Add Device</div>
		            </div>
		        </div>

		        @foreach($device_inputs['inputs'] as $key => $value)
		            <div class="extra flex">
		        		<input type="text" id="devices.{{ $value }}.type" container_classes="col-12 col-md-12 col-12 col-md-4" label="Type of device" wire:model.defer="devices.{{ $value }}.type" />
		        		<input type="text" id="devices.{{ $value }}.useLength" container_classes="col-12 col-md-12 col-12 col-md-3" label="Length of use" wire:model.defer="devices.{{ $value }}.useLength" />
		        		<input type="text" id="devices.{{ $value }}.purposes" container_classes="col-12 col-md-12 col-12 col-md-3" label="Purposes" wire:model.defer="devices.{{ $value }}.purposes" />

		                <div class="remove-button text-end col col-12 col-md-2">
			            	<button class="btn btn-outline-primary" wire:click.prevent="deviceRemove({{$key}})">Remove Device</button>
			            </div>
			        </div>
		       @endforeach
		    </div>

		    <div class="part">
		        <div class="question">How would you rate your ability to use the Internet? (i.e. perform basic functions like checking email, bflexsing social media, shopping online, basic troubleshooting)</div>
		        <select error_object="{{ $errors->__toString() }}" id="internetProficiency" label="Select internet proficiency" wire:model.defer="internetProficiency">
		                <option value="very-poor">Very Poor</option>
		                <option value="poor">Poor</option>
		                <option value="average">Average</option>
		                <option value="good">Good</option>
		                <option value="excellent">Excellent</option>
		        ]"></select>
		    </div>

		    <div class="part">
		        <div class="question">Approximately how many hours per week do you spend using a computer/tablet/ laptop for personal activities?</div>
		        <select error_object="{{ $errors->__toString() }}" id="techTime" label="Select tech usage" wire:model.defer="techTime">
		                <option value="none">None</option>
		                <option value="2-less">Less than 2 hours</option>
		                <option value="3-6">3-6 hours</option>
		                <option value="7-9">7-9 hours</option>
		                <option value="10-over">Over 10 hours</option>
		        ]"></select>
		    </div>

		    <div class="part">
		        <div class="question">What computer software do you have experience using? (Check all that apply)</div>
		        <checklist id="software" wire:change="classChangeSoftware" wire:model="software" :options="[
		            <option value="windows">Windows</option>
		            <option value="macos">MacOS</option>
		            <option value="linux">Linux</option>
		            <option value="other">Other (please specify)</option>
		        ]" />
		        <input type="textarea" error_object="{{ $errors->__toString() }}" flexs=4 style="height:100%;" id="otherSoftware" label="Other Software(s)" container_classes="{{ $otherSoftwareClass }}" wire:model="otherSoftware" />
		    </div>

		    <div class="part">
		        <div class="question">Do you have experience working with the following applications? (Check all that apply)</div>
		        <checklist id="app" wire:change="classChangeApp" wire:model="app" :options="[
		            <option value="microsoft">Microsoft Office (Word, Excel, PowerPoint)</option>
		            <option value="google">G Suite (Gmail, Google Docs)</option>
		            <option value="comm-tools">Communication tools (Microsoft Teams, Slack, Skype)</option>
		            <option value="other">Other (please specify)</option>
		        ]" />
		        <input type="textarea" error_object="{{ $errors->__toString() }}" flexs=4 style="height:100%;" id="otherApp" label="Other App(s)" container_classes="{{ $otherAppClass }}" wire:model.defer="otherApp" />
		    </div>

		    <div class="part">
		        <div class="question">Which type of apps do you currently have on your digital devices? (Check all that apply)</div>
		        <checklist id="appsUsed" label="" wire:change="classChangeAppsUsed" wire:model="appsUsed" :options="[
		            <option value="social">Social media apps (Facebook, Instagram, Twitter)</option>
					'utility">Utility apps (Email)</option>
					'entertainment">Entertainment apps (YouTube, Netflix, Disney +, Amazon Prime Video)</option>
					'news">News apps</option>
					'gaming">Gaming apps</option>
					'online">Online banking apps</option>
					'weather">Weather apps</option>
					'transport">Transportation apps (Uber, Lyft)</option>
					'video">Video-calling apps (Facetime, WhatsApp, Zoom)</option>
					'music">Music streaming apps (Apple Music, Spotify)</option>
					'other">Other (please specify)'
		        ]" />
		        <input type="textarea" error_object="{{ $errors->__toString() }}" flexs=4 style="height:100%;" id="otherAppsUsed" label="Other App(s)" container_classes="{{ $otherAppsUsedClass }}" wire:model.defer="otherAppsUsed" />
		    </div>

		    <div class="part">
		        <div class="question">If you are faced with a technical situation that you don’t know how to solve immediately, are you able to find possible solutions on the Internet?</div>
		        <div class="check" switch=true id="internetSolutions" label="Yes, I am able to find possible solutions on the Internet" wire:change="classInternetSolutionsExtra" wire:model.defer="internetSolutions"> />
		        <input type="textarea" error_object="{{ $errors->__toString() }}" flexs=6 style="height:100%;" id="internetSolutionsExtra" label="More Info" container_classes="{{ $internetSolutionsExtraClass }}" wire:model.defer="internetSolutionsExtra" />
		    </div>

		    <div class="part">
		        <div class="question">Do you have experience setting up a printer or scanner?</div>
		        <div class="check" switch=true id="printerExperience" label="Yes, I have experience setting up a printer or scanner" wire:change="classPrinterExperienceExtra" wire:model.defer="printerExperience"> />
		        <input type="textarea" error_object="{{ $errors->__toString() }}" flexs=6 style="height:100%;" id="printerExperienceExtra" label="More Info" container_classes="{{ $printerExperienceExtraClass }}" wire:model.defer="printerExperienceExtra" />
		    </div>

		    <div class="part">
		        <div class="question">Do you have experience tutoring?</div>
		        <div class="check" switch=true id="tutoringExperience" label="Yes, I have experience tutoring" wire:change="classTutoringExperienceExtra" wire:model.defer="tutoringExperience"> />
		        <input type="textarea" error_object="{{ $errors->__toString() }}" flexs=6 style="height:100%;" id="tutoringExperienceExtra" label="More Info" container_classes="{{ $tutoringExperienceExtraClass }}" wire:model.defer="tutoringExperienceExtra" />
		    </div>

		    <div class="part">
		        <div class="question">Have you ever assisted one of your older relatives with their technology issues?</div>
		        <div class="check" switch=true id="assistedRelativesExperience" label="Yes, I have assisted one of my older relatives with their technology issues" wire:change="classAssistedRelativesExperienceExtra" wire:model.defer="assistedRelativesExperience"> />
		        <input type="textarea" error_object="{{ $errors->__toString() }}" flexs=6 style="height:100%;" id="assistedRelativesExperiencesExtra" label="More Info" container_classes="{{ $assistedRelativesExperienceExtraClass }}" wire:model.defer="assistedRelativesExperienceExtra" />
		    </div>

		    <div class="part mt-5">
		        <input type="textarea" error_object="{{ $errors->__toString() }}" flexs=10 style="height:100%;" id="comments" label="Do you have any comments, questions or concerns?" wire:model.defer="comments" />
		    </div>
		</div>

        <div class="mt-4">
            <button type="submit" class="btn btn-lg btn-outline-secondary">Submit Assessment</button>
        </div>
    </form>

    <x-form.alert tag="h3" alert="assessment-alert" />
    <x-form.message tag="h6" message="assessment-message" />
</div>

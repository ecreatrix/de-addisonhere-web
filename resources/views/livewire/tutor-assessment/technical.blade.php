<div class="technical section hidden">
    <h4 class="section-heading">Technical Questions</h4>

    <div class="part">
    	<div class="question">For each device that you use daily, please fill in the type of device (i.e. phone, tablet, laptop, desktop, including brand, model number), how long you've be using it and what you use it for.</div>
    	<div class="flex items-center">
        	<input type="text" id="devices.0.type" container_classes="col-12 col-md-4" label="Type of device" wire:model.defer="devices.0.type" />
    		<input type="text" id="devices.0.useLength" container_classes="col-12 col-md-3" label="Length of use" wire:model.defer="devices.0.useLength" />
    		<input type="text" id="devices.0.purposes" container_classes="col-12 col-md-3" label="Purposes" wire:model.defer="devices.0.purposes" />

            <div class="add-button text-end col col-md-2">
            	<div name="addDevice" class="btn btn-outline-primary" wire:click.prevent="deviceAdd({{$device_inputs['i']}})">Add Device</div>
            </div>
        </div>

        @foreach($device_inputs['inputs'] as $key => $value)
            <div class="extra flex">
        		<input type="text" id="devices.{{ $value }}.type" container_classes="col-12 col-md-4" label="Type of device" wire:model.defer="devices.{{ $value }}.type" />
        		<input type="text" id="devices.{{ $value }}.useLength" container_classes="col-12 col-md-3" label="Length of use" wire:model.defer="devices.{{ $value }}.useLength" />
        		<input type="text" id="devices.{{ $value }}.purposes" container_classes="col-12 col-md-3" label="Purposes" wire:model.defer="devices.{{ $value }}.purposes" />

                <div class="remove-button text-end col col-md-2">
	            	<button class="btn btn-outline-primary" wire:click.prevent="deviceRemove({{$key}})">Remove Device</button>
	            </div>
	        </div>
       @endforeach
    </div>

    <div class="part">
        <div class="question">How would you rate your ability to use the Internet? (i.e. perform basic functions like checking email, bflexsing social media, shopping online, basic troubleshooting)</div>
        <select error_object="{{ $errors->__toString() }}" id="internetProficiency" label="Select internet proficiency" wire:model.defer="internetProficiency" :options="[
                'very-poor' => 'Very Poor',
                'poor' => 'Poor',
                'average' => 'Average',
                'good' => 'Good',
                'excellent' => 'Excellent',
        ]"></select>
    </div>

    <div class="part">
        <div class="question">Approximately how many hours per week do you spend using a computer/tablet/ laptop for personal activities?</div>
        <select error_object="{{ $errors->__toString() }}" id="techTime" label="Select tech usage" wire:model.defer="techTime" :options="[
                'none' => 'None',
                '2-less' => 'Less than 2 hours',
                '3-6' => '3-6 hours',
                '7-9' => '7-9 hours',
                '10-over' => 'Over 10 hours',
        ]"></select>
    </div>

    <div class="part">
        <div class="question">What computer software do you have experience using? (Check all that apply)</div>
        <checklist id="software" wire:change="classChangeSoftware" wire:model="software" :options="[
            'windows' => 'Windows',
            'macos' => 'MacOS',
            'linux' => 'Linux',
            'other' => 'Other (please specify)',
        ]" />
        <input type="textarea" error_object="{{ $errors->__toString() }}" flexs=4 style="height:100%;" id="otherSoftware" label="Other Software(s)" container_classes="{{ $otherSoftwareClass }}" wire:model="otherSoftware" />
    </div>

    <div class="part">
        <div class="question">Do you have experience working with the following applications? (Check all that apply)</div>
        <checklist id="app" wire:change="classChangeApp" wire:model="app" :options="[
            'microsoft' => 'Microsoft Office (Word, Excel, PowerPoint)',
            'google' => 'G Suite (Gmail, Google Docs)',
            'comm-tools' => 'Communication tools (Microsoft Teams, Slack, Skype)',
            'other' => 'Other (please specify)',
        ]" />
        <input type="textarea" error_object="{{ $errors->__toString() }}" flexs=4 style="height:100%;" id="otherApp" label="Other App(s)" container_classes="{{ $otherAppClass }}" wire:model.defer="otherApp" />
    </div>

    <div class="part">
        <div class="question">Which type of apps do you currently have on your digital devices? (Check all that apply)</div>
        <checklist id="appsUsed" label="" wire:change="classChangeAppsUsed" wire:model="appsUsed" :options="[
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

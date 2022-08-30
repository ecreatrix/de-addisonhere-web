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
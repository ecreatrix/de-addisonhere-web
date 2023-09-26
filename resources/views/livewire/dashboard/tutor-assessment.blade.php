<div id="admin-assessment" class="bg-white p-4 rounded-md hidden opacity-100 transition-opacity duration-150 ease-linear data-[te-tab-active]:block" @if(App\Livewire\Dashboard\Sidebar::checkActiveSection('assessment'))data-te-tab-active @endif role="tabpanel" aria-labelledby="admin-assessment-tab">
    <h4>Assessment</h4>

    <form wire:submit.prevent="store" @if(session()->has('assessment-message')) class="d-none needs-validation" @endif wire:loading.class="loading">
        @csrf
        <x-form.loading />
        <div class="demographic section">
            <h4 class="section-heading mb-4">Demographic</h4>

            <div class="justify-between items-end mb-6 flex md:-mx-3">
                <div class="md:w-45/100 md:mx-3">
                    <div class="question mb-2">What gender do you identify as?</div>

                    <x-form.select label="Select Gender" :errors="$errors" id="gender" :options="[
                            'male' => 'Male',
                            'female' => 'Female',
                            'other' => 'Other',
                            'prefer' => 'Prefer not to say',
                    ]" />
                </div>

                <div class="md:w-45/100 md:mx-3">
                    <div class="question mb-2">Which category below includes your age?</div>

                    <x-form.select :errors="$errors" id="age" label="Select Age" :options="[
                            '17-younger' => '17 or younger',
                            '18-25' => '18-25',
                            '26-34' => '26-34',
                            '35-39' => '35-39',
                            '40-over' => 'Over 40',
                    ]" />
                </div>
            </div>

            <div class="justify-between items-end mb-6 flex md:-mx-3">
                <div class="md:w-45/100 md:mx-3">
                    <div class="question mb-2">What is the highest degree or level of education you have completed?</div>
                    <x-form.select :errors="$errors" id="education" label="Select Education" wire:model.defer="education" :options="[
                            'high-school' => 'High School degree or equivalent',
                            'some-university' => 'Some university but no degree',
                            'bachelors' => 'Bachelor’s Degree',
                            'masters' => 'Master’s Degree',
                            'phd' => 'PhD',
                    ]" />
                </div>
            </div>

            <div class="justify-between items-end mb-6 flex md:-mx-3">
                <div class="md:w-45/100 md:mx-3">
                    <div class="question mb-2">Do you have the means to travel to a client’s home if necessary?</div>
                    <x-form.select :errors="$errors" id="travel" label="Select Travel Availability" wire:model.defer="travel" :options="[
                            'yes' => 'Yes',
                            'no' => 'No',
                            'unsure' => 'Unsure',
                    ]" />
                </div>

                <div class="md:w-45/100 md:mx-3">
                    <div class="question mb-2">How many hours a week are you available?</div>
                    <x-form.select :errors="$errors" id="availability" label="Select Availability" wire:model.defer="availability" :options="[
                            '5-less' => 'Less than five',
                            '6-10' => '6-10',
                            '11-20' => '11-20',
                            '21-30' => '21-30',
                            '30-over' => 'Over 30',
                    ]" />
                </div>
            </div>

            <div class="justify-between items-end mb-2 flex md:-mx-3">
                <div class="question md:w-45/100 md:mx-3">What is your native language (mother tongue)?</div>
                <div class="question md:w-45/100 md:mx-3">Do you speak any additional languages? If yes, name them and rate your proficiency using the following terms: beginner, intermediate, advanced, fluent. (i.e. Mandarin, Fluent)</div>
            </div>

            <div class="justify-between items-start mb-6 mt-4 flex md:-mx-3">
                <div class="md:w-45/100 md:mx-3">
                    <x-form.input wrapperClass="" :errors="$errors" id="nativeLanguage" label="false" wire-model="nativeLanguage" value="{{ $nativeLanguage }}" />
                </div>

                <div class="md:w-45/100 md:mx-3">
                    <div class="flex items-center justify-between">
                        <x-form.input wrapperClass="md:w-45/100 mr-3" :errors="$errors" id="languages.0.name" label="Language Name" wire-model="languages.0.name" value="{{ array_key_exists(0, $languages) && array_key_exists('name', $languages[0]) }}" />

                        <x-form.input wrapperClass="md:w-45/100" :errors="$errors" id="languages.0.proficiency" label="Language Proficiency" wire-model="languages.0.proficiency" value="{{ array_key_exists(0, $languages) && array_key_exists('proficiency', $languages[0]) }}" />

                        @foreach($language_inputs['inputs'] as $key => $value)
                            <div class="extra flex">
                            <x-form.input wrapperClass="md:w-45/100 mr-3" :errors="$errors" id="languages.{{ $value }}.name" label="Language Name" wire-model="languages.{{ $value }}.name" value="{{ array_key_exists($value, $languages) && array_key_exists('name', $languages[$value]) }}" />

                            <x-form.input wrapperClass="md:w-45/100" :errors="$errors" id="languages.{{ $value }}.proficiency" label="Language Proficiency" wire-model="languages.{{ $value }}.proficiency" value="{{ array_key_exists($value, $languages) && array_key_exists('proficiency', $languages[$value]) }}" />

                                <div class="remove-button text-end col col-12 col-md-2">
                                    <button class="btn btn-outline-primary" wire:click.prevent="languageRemove({{$key}})">Remove Language</button>
                                </div>
                            </div>
                       @endforeach

                        <div class="add-button text-end w-full">
                            <button class="btn-outline-green hover:bg-green hover:text-white mt-2" wire:click.prevent="languageAdd({{$language_inputs['i']}})">Add Language</button>
                        </div>
                    </div>
               </div>
            </div>
        </div>

        <div class="technical section">
            <h4 class="section-heading mb-4">Technical Questions</h4>

            <div class="md:w-45/100 md:mx-3">
                <div class="question mb-2">For each device that you use daily, please fill in the type of device (i.e. phone, tablet, laptop, desktop, including brand, model number), how long you've be using it and what you use it for.</div>
                <div class="flex items-center">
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

            <div class="md:w-45/100 md:mx-3">
                <div class="question mb-2">How would you rate your ability to use the Internet? (i.e. perform basic functions like checking email, bflexsing social media, shopping online, basic troubleshooting)</div>
                <x-form.select :errors="$errors" id="internetProficiency" label="Select internet proficiency" wire:model.defer="internetProficiency" :options="[
                        'very-poor' => 'Very Poor',
                        'poor' => 'Poor',
                        'average' => 'Average',
                        'good' => 'Good',
                        'excellent' => 'Excellent',
                ]" />
            </div>

            <div class="md:w-45/100 md:mx-3">
                <div class="question mb-2">Approximately how many hours per week do you spend using a computer/tablet/ laptop for personal activities?</div>
                <x-form.select :errors="$errors" id="techTime" label="Select tech usage" wire:model.defer="techTime" :options="[
                        'none' => 'None',
                        '2-less' => 'Less than 2 hours',
                        '3-6' => '3-6 hours',
                        '7-9' => '7-9 hours',
                        '10-over' => 'Over 10 hours',
                ]" />
            </div>

            <div class="md:w-45/100 md:mx-3">
                <div class="question mb-2">What computer software do you have experience using? (Check all that apply)</div>
                <x-form.checklist id="software" wire:change="classChangeSoftware" wire:model="software" :options="[
                    'windows' => 'Windows',
                    'macos' => 'MacOS',
                    'linux' => 'Linux',
                    'other' => 'Other (please specify)',
                ]" />

                <x-form.input type="textarea" wrapperClass="{{ $otherSoftwareClass }}" :errors="$errors" id="otherSoftware" label="false" wire-model="otherSoftware" value="{{ $otherSoftware }}" style="height:100%;" />
            </div>

            <div class="md:w-45/100 md:mx-3">
                <div class="question mb-2">Do you have experience working with the following applications? (Check all that apply)</div>
                <x-form.checklist id="app" wire:change="classChangeApp" wire:model="app" :options="[
                    'microsoft' => 'Microsoft Office (Word, Excel, PowerPoint)',
                    'google' => 'G Suite (Gmail, Google Docs)',
                    'comm-tools' => 'Communication tools (Microsoft Teams, Slack, Skype)',
                    'other' => 'Other (please specify)',
                ]" />

                <x-form.input wrapperClass="{{ $otherAppClass }}" :errors="$errors" id="Other App(s)" label="false" wire-model="otherApp" value="{{ $otherApp }}" style="height:100%;" />
            </div>

            <div class="md:w-45/100 md:mx-3">
                <div class="question mb-2">Which type of apps do you currently have on your digital devices? (Check all that apply)</div>
                <x-form.checklist id="appsUsed" label="" wire:change="classChangeAppsUsed" wire:model="appsUsed" :options="[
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

                <x-form.input wrapperClass="{{ $otherAppsUsedClass }}" :errors="$errors" id="otherAppsUsed" label="Other App(s)" wire-model="otherAppsUsed" value="{{ $otherAppsUsed }}" />
            </div>

            <div class="md:w-45/100 md:mx-3">
                <div class="question mb-2">If you are faced with a technical situation that you don’t know how to solve immediately, are you able to find possible solutions on the Internet?</div>
                div class="check" switch=true id="internetSolutions" label="Yes, I am able to find possible solutions on the Internet" wire:change="classInternetSolutionsExtra" wire:model.defer="internetSolutions">

                <x-form.input type="textarea" wrapperClass="{{ $internetSolutionsExtraClass }}" :errors="$errors" id="internetSolutionsExtra" label="false" wire-model="internetSolutionsExtra" value="{{ $internetSolutionsExtra }}" style="height:100%;" />
            </div>

            <div class="md:w-45/100 md:mx-3">
                <div class="question mb-2">Do you have experience setting up a printer or scanner?</div>
                div class="check" switch=true id="printerExperience" label="Yes, I have experience setting up a printer or scanner" wire:change="classPrinterExperienceExtra" wire:model.defer="printerExperience">

                <x-form.input type="textarea" wrapperClass="{{ $printerExperienceExtraClass }}" :errors="$errors" id="printerExperienceExtraClass" label="false" wire-model="printerExperienceExtraClass" value="{{ $printerExperienceExtraClass }}" style="height:100%;" />
            </div>

            <div class="md:w-45/100 md:mx-3">
                <div class="question mb-2">Do you have experience tutoring?</div>
                div class="check" switch=true id="tutoringExperience" label="Yes, I have experience tutoring" wire:change="classTutoringExperienceExtra" wire:model.defer="tutoringExperience">

                <x-form.input wrapperClass="{{ $tutoringExperienceExtraClass }}" :errors="$errors" id="tutoringExperienceExtra" label="false" wire-model="tutoringExperienceExtra" value="{{ $tutoringExperienceExtra }}" style="height:100%;" />
            </div>

            <div class="md:w-45/100 md:mx-3">
                <div class="question mb-2">Have you ever assisted one of your older relatives with their technology issues?</div>
                div class="check" switch=true id="assistedRelativesExperience" label="Yes, I have assisted one of my older relatives with their technology issues" wire:change="classAssistedRelativesExperienceExtra" wire:model.defer="assistedRelativesExperience">

                <x-form.input type="textarea" wrapperClass="{{ $assistedRelativesExperienceExtraClass }}" :errors="$errors" id="assistedRelativesExperienceExtra" label="false" wire-model="assistedRelativesExperienceExtra" value="{{ $assistedRelativesExperienceExtra }}" style="height:100%;" />
            </div>

            <div class="part mt-5">
                <div class="question mb-2">Do you have any comments, questions or concerns?</div>
                <x-form.input type="textarea" wrapperClass="" :errors="$errors" id="comments" label="false" wire-model="comments" value="{{ $comments }}" />
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn-outline-green hover:btn-green">Submit Assessment</button>
        </div>
    </form>

    <x-form.alert tag="h3" alert="assessment-alert" />
    <x-form.message tag="h6" message="assessment-message" />
</div>

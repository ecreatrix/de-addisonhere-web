<?php

namespace App\Http\Livewire;

use Illuminate\Validation\Rule;
use Livewire\Component;
use \App\Models\TutorAssessment as AssessmentModel;

class TutorAssessment extends Component {
    public $firstName, $lastName, $phone, $email, $address, $city, $province, $postalCode, $gender, $age, $education, $availability, $travel, $nativeLanguage, $internetProficiency, $techTime, $software, $otherSoftware, $app, $otherApp, $appsUsed, $otherAppsUsed, $internetSolutions, $internetSolutionsExtra, $printerExperience, $printerExperienceExtra, $tutoringExperience, $tutoringExperienceExtra, $assistedRelativesExperience, $assistedRelativesExperienceExtra, $comments, $languageName, $languageProficiency, $deviceName, $deviceProficiency;

    public $languages = [
        'i'      => 1,
        'inputs' => [],
    ], $devices = [
        'i'      => 1,
        'inputs' => [],
    ];

    public $otherSoftwareClass = 'd-none', $otherAppClass = 'd-none', $otherAppsUsedClass = 'd-none';

    public $user;

    protected $messages = [
        'firstName.required'                        => 'Please enter your first name.',
        'lastName.required'                         => 'Please enter your last name.',

        'email.required'                            => 'Please enter your email.',
        //'email.unique'             => 'This email is in use.',

        'phone.required'                            => 'Please enter your phone number.',

        'address.required'                          => 'Please enter your street address.',
        'city.required'                             => 'Please enter your city/town.',
        'province.required'                         => 'Please enter your province.',
        'postalCode.required'                       => 'Please enter your postal code.',

        'gender.required'                           => 'This field is required',
        'age.required'                              => 'This field is required',
        'education.required'                        => 'This field is required',
        'availability.required'                     => 'This field is required',
        'travel.required'                           => 'This field is required',
        'nativeLanguage.required'                   => 'This field is required',
        //'languageName.0.required'                   => 'This field is required',
        //'languageProficiency.0.required'            => 'This field is required',
        //'languageName.*.required'                   => 'This field is required',
        //'languageProficiency.*.required'            => 'This field is required',
        'deviceName.0.required'                     => 'This field is required',
        'deviceProficiency.0.required'              => 'This field is required',
        'deviceName.*.required'                     => 'This field is required',
        'deviceProficiency.*.required'              => 'This field is required',
        'internetProficiency.required'              => 'This field is required',
        'techTime.required'                         => 'This field is required',
        'software.required'                         => 'This field is required',
        'otherSoftware.required'                    => 'This field is required',
        'app.required'                              => 'This field is required',
        'otherApp.required'                         => 'This field is required',
        'appsUsed.required'                         => 'This field is required',
        'otherAppsUsed.required'                    => 'This field is required',
        'internetSolutions.required'                => 'This field is required',
        'internetSolutionsExtra.required'           => 'This field is required',
        'printerExperience.required'                => 'This field is required',
        'printerExperienceExtra.required'           => 'This field is required',
        'tutoringExperience.required'               => 'This field is required',
        'tutoringExperienceExtra.required'          => 'This field is required',
        'assistedRelativesExperience.required'      => 'This field is required',
        'assistedRelativesExperienceExtra.required' => 'This field is required',

    ];

    public function classChangeApp() {
        $this->otherAppClass = $this->classChangeField( 'other', $this->app );
    }

    public function classChangeAppsUsed() {
        $this->otherAppsUsedClass = $this->classChangeField( 'other', $this->appsUsed );
    }

    public function classChangeField( $other_field_key, $field ) {
        if ( in_array( $other_field_key, $field, ) ) {
            $class = '';
        } else {
            $class = 'd-none';
        }

        return $class;
    }

    public function classChangeSoftware() {
        $this->otherSoftwareClass = $this->classChangeField( 'other', $this->software );
    }

    public function deviceAdd( $device_i ) {
        $device_i           = $device_i + 1;
        $this->devices['i'] = $device_i;
        array_push( $this->devices['inputs'], $device_i );
    }

    public function deviceRemove( $device_i ) {
        unset( $this->devices['inputs'][$device_i] );
    }

    public function languageAdd( $language_i ) {
        $language_i           = $language_i + 1;
        $this->languages['i'] = $language_i;
        array_push( $this->languages['inputs'], $language_i );
    }

    public function languageRemove( $language_i ) {
        unset( $this->languages['inputs'][$language_i] );
    }

    public function mount() {
        //$this->messages = array_merge( $this->set_default_message(), $this->messages );
        $user            = auth()->user();
        $this->firstName = $user->firstName;
        $this->lastName  = $user->lastName;

        $this->phone = $user->phone;
        $this->email = $user->email;

        $this->address    = $user->address;
        $this->city       = $user->city;
        $this->province   = $user->province;
        $this->postalCode = $user->postalCode;
    }

    public function render() {
        //$this->contacts = TutorAssessment::all();
        //clock( $this->messages );
        return view( 'livewire.tutor-assessment' );
    }

    public function set_default_message() {
        $messages = [];
        //clock( $this->validation );
        foreach ( $this->validation as $key => $field ) {
            $validate = explode( '|', $field );
            if ( in_array( 'required', $validate ) ) {
                $messages[$key . '.required'] = 'This field is required';
            }
        }

        return $messages;
    }

    public function store() {
        $validated = $this->validate();
        $user      = auth()->user();

        //TODO add save

        //$assesment = AssessmentModel::firstOrNew($user->id);

        //foreach ( $this->name as $key => $value ) {
        //    TutorAssessment::create( ['name' => $this->name[$key], 'phone' => $this->phone[$key]] );
        //}

        //$this->inputs = [];

        //$this->resetInputFields();

        session()->flash( 'message', 'Assessment has been submitted successfully.' );
    }

    protected function rules() {
        $user = auth()->user();
        return [
            'firstName'                        => 'required|string',
            'lastName'                         => 'required|string',

            'phone'                            => 'required|digits:10',
            'email'                            => 'required|string|email|max:255|unique:users,email,' . $user->id,

            'address'                          => 'required',
            'city'                             => 'required|string',
            'province'                         => 'required',
            'postalCode'                       => 'required',
            'gender'                           => 'required|string',
            'age'                              => 'required|string',
            'education'                        => 'required|string',
            'availability'                     => 'required|string',
            'travel'                           => 'required|string',
            'nativeLanguage'                   => 'required|string',

            'languageName.0'                   => 'required',
            'languageProficiency.0'            => 'required',
            'languageName.*'                   => 'required',
            'languageProficiency.*'            => 'required',

            'deviceName.0'                     => 'required',
            'deviceProficiency.0'              => 'required',
            'deviceName.*'                     => 'required',
            'deviceProficiency.*'              => 'required',

            'internetProficiency'              => 'required|string',

            'techTime'                         => 'required|string',

            'software'                         => 'required|string',
            'otherSoftware'                    => 'required|string',

            'app'                              => 'required|string',
            'otherApp'                         => 'required|string',

            'appsUsed'                         => 'required|string',
            'otherAppsUsed'                    => 'required|string',

            'internetSolutions'                => 'required|string',
            'internetSolutionsExtra'           => 'required|string',

            'printerExperience'                => 'required|string',
            'printerExperienceExtra'           => 'required|string',

            'tutoringExperience'               => 'required|string',
            'tutoringExperienceExtra'          => 'required|string',

            'assistedRelativesExperience'      => 'required|string',
            'assistedRelativesExperienceExtra' => 'required|string',

            'comments'                         => '',
        ];
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    private function resetInputFields() {
        $this->name  = '';
        $this->phone = '';
    }
}

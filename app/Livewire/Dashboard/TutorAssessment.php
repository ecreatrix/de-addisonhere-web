<?php

namespace App\Livewire\Dashboard;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use \App\Models\Tutor as AssessmentModel;

class TutorAssessment extends Component
{
    public $firstName, $lastName, $phone, $email, $address, $city, $province, $postalCode, $gender, $age, $education, $availability, $travel, $nativeLanguage, $internetProficiency, $techTime, $software, $otherSoftware, $app, $otherApp, $appsUsed, $otherAppsUsed, $internetSolutions, $internetSolutionsExtra, $printerExperience, $printerExperienceExtra, $tutoringExperience, $tutoringExperienceExtra, $assistedRelativesExperience, $assistedRelativesExperienceExtra, $comments, $languages = [], $devices = [];

    public $internetSolutionsExtraClass = 'd-none', $printerExperienceExtraClass = 'd-none', $tutoringExperienceExtraClass = 'd-none', $assistedRelativesExperienceExtraClass = 'd-none';

    public $language_inputs = [
        'i'      => 1,
        'inputs' => [],
    ], $device_inputs = [
        'i'      => 1,
        'inputs' => [],
    ];

    public $otherSoftwareClass = 'd-none', $otherAppClass = 'd-none', $otherAppsUsedClass = 'd-none';

    public $user;

    protected $messages = [
        'firstName.required'                             => 'Please enter your first name.',
        'lastName.required'                              => 'Please enter your last name.',

        'email.required'                                 => 'Please enter your email.',
        //'email.unique'             => 'This email is in use.',

        'phone.required'                                 => 'Please enter your phone number.',

        'address.required'                               => 'Please enter your street address.',
        'city.required'                                  => 'Please enter your city/town.',
        'province.required'                              => 'Please enter your province.',
        'postalCode.required'                            => 'Please enter your postal code.',

        'gender.required'                                => 'This field is required',
        'age.required'                                   => 'This field is required',
        'education.required'                             => 'This field is required',
        'availability.required'                          => 'This field is required',
        'travel.required'                                => 'This field is required',
        'nativeLanguage.required'                        => 'This field is required',

        //'languageName.0.required'                   => 'This field is required',
        //'languageProficiency.0.required'            => 'This field is required',
        //'languageName.*.required'                   => 'This field is required',
        //'languageProficiency.*.required'            => 'This field is required',
        'deviceName.0.required'                          => 'This field is required',
        'deviceProficiency.0.required'                   => 'This field is required',
        'deviceName.*.required'                          => 'This field is required',
        'deviceProficiency.*.required'                   => 'This field is required',

        'internetProficiency.required'                   => 'This field is required',
        'techTime.required'                              => 'This field is required',
        'software.required'                              => 'This field is required',
        'otherSoftware.required_if'                      => 'This field is required',
        'app.required'                                   => 'This field is required',
        'otherApp.required_if'                           => 'This field is required',
        'appsUsed.required'                              => 'This field is required',
        'otherAppsUsed.required_if'                      => 'This field is required',

        'internetSolutions.required'                     => 'This field is required',
        'internetSolutionsExtra.required_with'           => 'This field is required',
        'printerExperience.required'                     => 'This field is required',
        'printerExperienceExtra.required_with'           => 'This field is required',
        'tutoringExperience.required'                    => 'This field is required',
        'tutoringExperienceExtra.required_with'          => 'This field is required',
        'assistedRelativesExperience.required'           => 'This field is required',
        'assistedRelativesExperienceExtra.required_with' => 'This field is required',

    ];

    public function classAssistedRelativesExperienceExtra()
    {
        $this->assistedRelativesExperienceExtraClass = $this->classChangeField( true, $this->assistedRelativesExperience );
    }

    public function classChangeApp()
    {
        $this->otherAppClass = $this->classChangeField( 'other', $this->app );
    }

    public function classChangeAppsUsed()
    {
        $this->otherAppsUsedClass = $this->classChangeField( 'other', $this->appsUsed );
    }

    public function classChangeField( $other_field_key, $field )
    {
        if ( is_array( $field ) && in_array( $other_field_key, $field ) ) {
            $class = '';
        } else if ( is_bool( $field ) && $field === $other_field_key ) {
            $class = '';
        } else if ( is_string( $field ) && $field === $other_field_key ) {
            $class = '';
        } else {
            $class = 'd-none';
        }

        return $class;
    }

    public function classChangeSoftware()
    {
        $this->otherSoftwareClass = $this->classChangeField( 'other', $this->software );
    }

    public function classInternetSolutionsExtra()
    {
        $this->internetSolutionsExtraClass = $this->classChangeField( true, $this->internetSolutions );
    }

    public function classPrinterExperienceExtra()
    {
        $this->printerExperienceExtraClass = $this->classChangeField( true, $this->printerExperience );
    }

    public function classTutoringExperienceExtra()
    {
        $this->tutoringExperienceExtraClass = $this->classChangeField( true, $this->tutoringExperience );
    }

    public function deviceAdd( $device_i )
    {
        $device_i                 = $device_i + 1;
        $this->device_inputs['i'] = $device_i;
        array_push( $this->device_inputs['inputs'], $device_i );
    }

    public function deviceRemove( $device_i )
    {
        unset( $this->device_inputs['inputs'][$device_i] );
    }

    public function languageAdd( $language_i )
    {
        $language_i                 = $language_i + 1;
        $this->language_inputs['i'] = $language_i;
        array_push( $this->language_inputs['inputs'], $language_i );
    }

    public function languageRemove( $language_i )
    {
        unset( $this->language_inputs['inputs'][$language_i] );
    }

    public function mount()
    {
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

        $assessment = AssessmentModel::where( 'user_id', $user->id )->first();
        if ( $assessment ) {
            $this->gender         = $assessment->gender;
            $this->age            = $assessment->age;
            $this->education      = $assessment->education;
            $this->availability   = $assessment->availability;
            $this->travel         = $assessment->travel;
            $this->nativeLanguage = $assessment->nativeLanguage;

            if (  ! is_null( $assessment->languages ) && "null" !== $assessment->languages ) {
                $i = 0;
                foreach ( json_decode( $assessment->languages ) as $language ) {
                    $this->languageAdd( $i );
                    $this->languages[] = [
                        'name'        => $language->name,
                        'proficiency' => $language->proficiency,
                    ];
                    //$this->languages

                    $i++;
                }
            }
            if (  ! is_null( $assessment->devices ) && "null" !== $assessment->devices ) {
                $i = 0;
                foreach ( json_decode( $assessment->devices ) as $device ) {
                    $this->deviceAdd( $i );
                    $this->devices[] = [
                        'type'      => $device->type,
                        'useLength' => $device->useLength,
                        'purposes'  => $device->purposes,
                    ];
                    //$this->devices

                    $i++;
                }
            }

            $this->internetProficiency = $assessment->internetProficiency;

            $this->techTime = $assessment->techTime;

            if (  ! is_null( $assessment->software ) && "null" !== $assessment->software ) {
                foreach ( json_decode( $assessment->software ) as $software ) {
                    $this->software[$software] = $software;
                }
            }
            $this->otherSoftware = $assessment->otherSoftware;

            if (  ! is_null( $assessment->app ) && "null" !== $assessment->app ) {
                foreach ( json_decode( $assessment->app ) as $app ) {
                    $this->app[$app] = $app;
                }
            }
            $this->otherApp = $assessment->otherApp;

            if (  ! is_null( $assessment->appsUsed ) && "null" !== $assessment->appsUsed ) {
                foreach ( json_decode( $assessment->appsUsed ) as $appsUsed ) {
                    $this->appsUsed[$appsUsed] = $appsUsed;
                }
            }
            $this->otherAppsUsed = $assessment->otherAppsUsed;

            $this->internetSolutions      = true == $assessment->internetSolutions ? true : null;
            $this->internetSolutionsExtra = $assessment->internetSolutionsExtra;

            $this->printerExperience      = true == $assessment->printerExperience ? true : null;
            $this->printerExperienceExtra = $assessment->printerExperienceExtra;

            $this->tutoringExperience      = true == $assessment->tutoringExperience ? true : null;
            $this->tutoringExperienceExtra = $assessment->tutoringExperienceExtra;

            $this->assistedRelativesExperience      = true == $assessment->assistedRelativesExperience ? true : null;
            $this->assistedRelativesExperienceExtra = $assessment->assistedRelativesExperienceExtra;

            $this->comments = $assessment->comments;

            $this->classInternetSolutionsExtra();
            $this->classPrinterExperienceExtra();
            $this->classTutoringExperienceExtra();
            $this->classChangeApp();
            $this->classChangeAppsUsed();
            $this->classChangeSoftware();
            $this->classAssistedRelativesExperienceExtra();
        }
    }

    public function render()
    {
        if ( count( $this->getErrorBag()->all() ) > 0 ) {
            session()->flash( 'assessment-alert', 'Submission unsuccessful, look for errors in the form above.' );
        }

        return view( 'livewire.dashboard.tutor-assessment' );
    }

    public function set_default_message()
    {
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

    public function store()
    {
        $user      = auth()->user();
        $validator = Validator::make( [
            'firstName'                        => $this->firstName,
            'lastName'                         => $this->lastName,

            'phone'                            => $this->phone,
            'email'                            => $this->email,

            'address'                          => $this->address,
            'city'                             => $this->city,
            'province'                         => $this->province,
            'postalCode'                       => $this->postalCode,

            'gender'                           => $this->gender,
            'age'                              => $this->age,
            'education'                        => $this->education,
            'availability'                     => $this->availability,
            'travel'                           => $this->travel,
            'nativeLanguage'                   => $this->nativeLanguage,

            'languages'                        => $this->languages,

            'devices'                          => $this->devices,

            'internetProficiency'              => $this->internetProficiency,

            'techTime'                         => $this->techTime,

            'software'                         => $this->software,
            'otherSoftware'                    => $this->otherSoftware,

            'app'                              => $this->app,
            'otherApp'                         => $this->otherApp,

            'appsUsed'                         => $this->appsUsed,
            'otherAppsUsed'                    => $this->otherAppsUsed,

            'internetSolutions'                => $this->internetSolutions,
            'internetSolutionsExtra'           => $this->internetSolutionsExtra,

            'printerExperience'                => $this->printerExperience,
            'printerExperienceExtra'           => $this->printerExperienceExtra,

            'tutoringExperience'               => $this->tutoringExperience,
            'tutoringExperienceExtra'          => $this->tutoringExperienceExtra,

            'assistedRelativesExperience'      => $this->assistedRelativesExperience,
            'assistedRelativesExperienceExtra' => $this->assistedRelativesExperienceExtra,

            'comments'                         => $this->comments,
        ], [
            'firstName'                        => ['required', 'string'],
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

            //'languageName.0'                   => 'required',
            //'languageProficiency.0'            => 'required',
            //'languageName.*'                   => 'required',
            //'languageProficiency.*'            => 'required',

            //'deviceName.0'                     => 'required',
            //'deviceProficiency.0'              => 'required',
            //'deviceName.*'                     => 'required',
            //'deviceProficiency.*'              => 'required',

            'internetProficiency'              => 'required|string',

            'techTime'                         => 'required|string',

            //'software'                         => 'required|array',
            'otherSoftware'                    => 'required_if:software.other,other',

            //'app'                              => 'required|array',
            'otherApp'                         => 'required_if:app.other,other',

            //'appsUsed'                         => 'required|array',
            'otherAppsUsed'                    => 'required_if:appsUsed.other,other',

            //'internetSolutions'                => '',
            'internetSolutionsExtra'           => 'required_with:internetSolutions',

            'printerExperience'                => '',
            'printerExperienceExtra'           => 'required_with:printerExperience',

            'tutoringExperience'               => '',
            'tutoringExperienceExtra'          => 'required_with:tutoringExperience',

            'assistedRelativesExperience'      => '',
            'assistedRelativesExperienceExtra' => 'required_with:assistedRelativesExperience',

            'comments'                         => '',
        ] );

        clock( $validator->errors()->all() );
        clock( $this->messages );
        if ( $validator->fails() ) {
            session()->flash( 'assessment-alert', 'Please fix above errors and try again.' );
            throw new ValidationException( $validator );
        }

        $this->resetErrorBag();

        $validated = $validator->validate();

        $user = auth()->user();

        $assessment      = AssessmentModel::firstOrNew( ['user_id' => $user->id] );
        $user->firstName = $this->firstName;
        $user->lastName  = $this->lastName;

        $user->phone = $this->phone;
        $user->email = $this->email;

        $user->address    = $this->address;
        $user->city       = $this->city;
        $user->province   = $this->province;
        $user->postalCode = $this->postalCode;
        $user->save();

        $assessment = AssessmentModel::firstOrNew( ['user_id' => $user->id] );

        $assessment->gender         = $this->gender;
        $assessment->age            = $this->age;
        $assessment->education      = $this->education;
        $assessment->availability   = $this->availability;
        $assessment->travel         = $this->travel;
        $assessment->nativeLanguage = $this->nativeLanguage;

        $assessment->languages = json_encode( $this->languages );
        $assessment->devices   = json_encode( $this->devices );

        $assessment->internetProficiency = $this->internetProficiency;

        $assessment->techTime = $this->techTime;

        $assessment->software      = json_encode( $this->software );
        $assessment->otherSoftware = $this->otherSoftware;

        $assessment->app      = json_encode( $this->app );
        $assessment->otherApp = $this->otherApp;

        $assessment->appsUsed      = json_encode( $this->appsUsed );
        $assessment->otherAppsUsed = $this->otherAppsUsed;

        $assessment->internetSolutions      = true == $this->internetSolutions ? true : false;
        $assessment->internetSolutionsExtra = $this->internetSolutionsExtra;

        $assessment->printerExperience      = true == $this->printerExperience ? true : false;
        $assessment->printerExperienceExtra = $this->printerExperienceExtra;

        $assessment->tutoringExperience      = true == $this->tutoringExperience ? true : false;
        $assessment->tutoringExperienceExtra = $this->tutoringExperienceExtra;

        $assessment->assistedRelativesExperience      = true == $this->assistedRelativesExperience ? true : false;
        $assessment->assistedRelativesExperienceExtra = $this->assistedRelativesExperienceExtra;

        $assessment->comments = $this->comments;

        $assessment->save();

        session()->flash( 'assessment-message', 'Your assessment has been submitted successfully.' );
    }

    protected function rules()
    {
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

            //'languageName.0'                   => 'required',
            //'languageProficiency.0'            => 'required',
            //'languageName.*'                   => 'required',
            //'languageProficiency.*'            => 'required',

            //'deviceName.0'                     => 'required',
            //'deviceProficiency.0'              => 'required',
            //'deviceName.*'                     => 'required',
            //'deviceProficiency.*'              => 'required',

            'internetProficiency'              => 'required|string',

            'techTime'                         => 'required|string',

            //'software'                         => 'required|array',
            'otherSoftware'                    => 'required_if:software.other,other',

            //'app'                              => 'required|array',
            'otherApp'                         => 'required_if:app.other,other',

            //'appsUsed'                         => 'required|array',
            'otherAppsUsed'                    => 'required_if:appsUsed.other,other',

            //'internetSolutions'                => '',
            'internetSolutionsExtra'           => 'required_with:internetSolutions',

            'printerExperience'                => '',
            'printerExperienceExtra'           => 'required_with:printerExperience',

            'tutoringExperience'               => '',
            'tutoringExperienceExtra'          => 'required_with:tutoringExperience',

            'assistedRelativesExperience'      => '',
            'assistedRelativesExperienceExtra' => 'required_with:assistedRelativesExperience',

            'comments'                         => '',
        ];
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    private function resetInputFields()
    {
        $this->name  = '';
        $this->phone = '';
    }
}

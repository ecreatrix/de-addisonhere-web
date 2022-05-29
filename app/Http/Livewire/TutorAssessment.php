<?php

namespace App\Http\Livewire;

use Livewire\Component;

class TutorAssessment extends Component {
    public $firstName, $lastName, $phone, $email, $address, $city, $province, $postalCode;

    public $language_i = 1;

    public $language_inputs = [];

    private $user;

    public function language_add( $i ) {
        $language_i       = $language_i + 1;
        $this->language_i = $language_i;
        array_push( $this->language_inputs, $language_i );
    }

    public function language_remove( $language_i ) {
        unset( $this->language_inputs[$language_i] );
    }

    public function mount() {
        $user            = auth()->user();
        $this->firstName = $user->firstName;
        $this->lastName  = $user->lastName;

        $this->phone = $user->phone;
        $this->email = $user->email;

        $this->address    = $user->address;
        $this->city       = $user->city;
        $this->province   = $user->province;
        $this->postalCode = $user->postalCode;

        $this->user = $user;
    }

    public function render() {
        clock( $this->user );
        //$this->contacts = TutorAssessment::all();
        return view( 'livewire.tutor-assessment' );
    }

    public function store() {
        $validatedDate = $this->validate( [
            'languageName.0'        => 'required',
            'languageProficiency.0' => 'required',
            'languageName.*'        => 'required',
            'languageProficiency.*' => 'required',
        ],
            [
                'name.0.required'  => 'name field is required',
                'phone.0.required' => 'phone field is required',
                'name.*.required'  => 'name field is required',
                'phone.*.required' => 'phone field is required',
            ]
        );

        //foreach ( $this->name as $key => $value ) {
        //    TutorAssessment::create( ['name' => $this->name[$key], 'phone' => $this->phone[$key]] );
        //}

        $this->inputs = [];

        $this->resetInputFields();

        session()->flash( 'message', 'Contact Has Been Created Successfully.' );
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

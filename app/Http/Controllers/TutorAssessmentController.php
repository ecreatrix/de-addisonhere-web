<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TutorAssessmentController extends Controller {
    public function index() {
        return view( 'pages.money-tutor' );
    }

    public function store( Request $request ) {
        $request->validate( [
            'addMoreInputFields.*.subject' => 'required',
        ] );

        foreach ( $request->addMoreInputFields as $key => $value ) {
            Student::create( $value );
        }

        return back()->with( 'success', 'New subject has been added.' );
    }
}

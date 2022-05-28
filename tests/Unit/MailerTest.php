<?php

namespace Tests\Unit;

use App\Mail\SendForgotPassword;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\TestCase;

class MailerTest extends TestCase {
    /**
     * A basic unit test example.
     *
     * @return void
     */
    public function testSending() {
        Mail::fake();

        Mail::send( new SendForgotPassword( 'test' ) );

        Mail::assertSent( SendForgotPassword::class );

        Mail::assertSent( SendForgotPassword::class, function ( $mail ) {
            $mail->build();
            $this->assertTrue( $mail->hasFrom( 'hello@addisonhere.com' ) );
            $this->assertTrue( $mail->hasName( 'Addison Here' ) );

            return true;
        } );
    }
}
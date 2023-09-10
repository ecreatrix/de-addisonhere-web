<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tutor>
 */
class TutorFactory extends Factory {
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition() {
        $gender    = ['male', 'female', 'other', 'prefer'];
        $age       = ['17-younger', '18-25', '26-34', '35-39', '40-over'];
        $education = [
            'high-school'     => 'High School degree or equivalent',
            'some-university' => 'Some university but no degree',
            'bachelors'       => 'Bachelor’s Degree',
            'masters'         => 'Master’s Degree',
            'phd'             => 'PhD',
        ];

        $availability = [
            '5-less'  => 'Less than five',
            '6-10'    => '6-10',
            '11-20'   => '11-20',
            '21-30'   => '21-30',
            '30-over' => 'Over 30',
        ];

        $travel = [
            'yes'    => 'Yes',
            'no'     => 'No',
            'unsure' => 'Unsure',
        ];

        $internet = [
            'very-poor' => 'Very Poor',
            'poor'      => 'Poor',
            'average'   => 'Average',
            'good'      => 'Good',
            'excellent' => 'Excellent',
        ];

        $techTime = [
            'none'    => 'None',
            '2-less'  => 'Less than 2 hours',
            '3-6'     => '3-6 hours',
            '7-9'     => '7-9 hours',
            '10-over' => 'Over 10 hours',
        ];

        $software = [
            'windows' => 'Windows',
            'macos'   => 'MacOS',
            'linux'   => 'Linux',
            'other'   => 'Other (please specify)',
        ];

        $app = [
            'microsoft'  => 'Microsoft Office (Word, Excel, PowerPoint)',
            'google'     => 'G Suite (Gmail, Google Docs)',
            'comm-tools' => 'Communication tools (Microsoft Teams, Slack, Skype)',
            'other'      => 'Other (please specify)',
        ];

        $appsUsed = [
            'social'        => 'Social media apps (Facebook, Instagram, Twitter)',
            'utility'       => 'Utility apps (Email)',
            'entertainment' => 'Entertainment apps (YouTube, Netflix, Disney +, Amazon Prime Video)',
            'news'          => 'News apps',
            'gaming'        => 'Gaming apps',
            'online'        => 'Online banking apps',
            'weather'       => 'Weather apps',
            'transport'     => 'Transportation apps (Uber, Lyft)',
            'video'         => 'Video-calling apps (Facetime, WhatsApp, Zoom)',
            'music'         => 'Music streaming apps (Apple Music, Spotify)',
            'other'         => 'Other (please specify)',
        ];
        return [
            'user_id'                          => \App\Models\User::inRandomOrder()->first()->id,

            'gender'                           => $gender[array_rand( $gender )],

            'age'                              => $age[array_rand( $age )],
            'education'                        => $education[array_rand( $education )],
            'availability'                     => $availability[array_rand( $availability )],
            'travel'                           => $travel[array_rand( $travel )],

            'nativeLanguage'                   => $this->faker->languageCode(),

            //Langagues
            //Devices

            'internetProficiency'              => $internet[array_rand( $internet )],
            'techTime'                         => $techTime[array_rand( $techTime )],
            'software'                         => json_encode( [$software[array_rand( $software )]] ),

            'app'                              => json_encode( [$app[array_rand( $app )]] ),
            'otherApp'                         => $this->faker->sentence(),

            'appsUsed'                         => json_encode( [$appsUsed[array_rand( $appsUsed )]] ),
            'otherAppsUsed'                    => $this->faker->sentence(),

            'internetSolutions'                => $this->faker->boolean(),
            'internetSolutionsExtra'           => $this->faker->sentence(),

            'printerExperience'                => $this->faker->boolean(),
            'printerExperienceExtra'           => $this->faker->sentence(),

            'tutoringExperience'               => $this->faker->boolean(),
            'tutoringExperienceExtra'          => $this->faker->sentence(),

            'assistedRelativesExperience'      => $this->faker->boolean(),
            'assistedRelativesExperienceExtra' => $this->faker->sentence(),

            'comments'                         => $this->faker->sentence(),

        ];
    }
}

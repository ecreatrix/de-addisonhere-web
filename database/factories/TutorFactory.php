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
        return [
            'gender'                           => array_rand( ['male', 'female', 'other', 'prefer'] ),

            'age'                              => array_rand( ['17-younger', '18-25', '26-34', '35-39', '40-over'] ),
            'education'                        => array_rand( [
                'high-school'     => 'High School degree or equivalent',
                'some-university' => 'Some university but no degree',
                'bachelors'       => 'Bachelor’s Degree',
                'masters'         => 'Master’s Degree',
                'phd'             => 'PhD',
            ] ),
            'availability'                     => array_rand( [
                '5-less'  => 'Less than five',
                '6-10'    => '6-10',
                '11-20'   => '11-20',
                '21-30'   => '21-30',
                '30-over' => 'Over 30',
            ] ),
            'travel'                           => array_rand( [
                'yes'    => 'Yes',
                'no'     => 'No',
                'unsure' => 'Unsure',
            ] ),

            'nativeLanguage'                   => $this->faker->languageCode(),

            //Langagues
            //Devices

            'internetProficiency'              => array_rand( [
                'very-poor' => 'Very Poor',
                'poor'      => 'Poor',
                'average'   => 'Average',
                'good'      => 'Good',
                'excellent' => 'Excellent',
            ] ),
            'techTime'                         => array_rand( [
                'none'    => 'None',
                '2-less'  => 'Less than 2 hours',
                '3-6'     => '3-6 hours',
                '7-9'     => '7-9 hours',
                '10-over' => 'Over 10 hours',
            ] ),
            'software'                         => json_encode( [array_rand( [
                'windows' => 'Windows',
                'macos'   => 'MacOS',
                'linux'   => 'Linux',
                'other'   => 'Other (please specify)',
            ] )] ),

            'app'                              => json_encode( [array_rand( [
                'microsoft'  => 'Microsoft Office (Word, Excel, PowerPoint)',
                'google'     => 'G Suite (Gmail, Google Docs)',
                'comm-tools' => 'Communication tools (Microsoft Teams, Slack, Skype)',
                'other'      => 'Other (please specify)',
            ] )] ),
            'otherApp'                         => $this->faker->sentence(),

            'appsUsed'                         => json_encode( [array_rand( [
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
            ] )] ),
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

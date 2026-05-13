<?php
namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'agency_name',
                'value' => 'Social Welfare and Development Office',
                'description' => 'Official name of the social welfare agency',
            ],
            [
                'key' => 'agency_address',
                'value' => '123 Government Center, Barangay Poblacion, Manila',
                'description' => 'Office address of the agency',
            ],
            [
                'key' => 'agency_hotline',
                'value' => '(02) 8123-4567',
                'description' => 'Main hotline number',
            ],
            [
                'key' => 'agency_email',
                'value' => 'info@socialwelfare.gov',
                'description' => 'Official email address',
            ],
            [
                'key' => 'emergency_hotline',
                'value' => '134-5678',
                'description' => 'Emergency hotline number',
            ],
            [
                'key' => 'application_processing_days',
                'value' => '15',
                'description' => 'Standard number of days for application processing',
            ],
            [
                'key' => 'data_privacy_consent',
                'value' => 'I hereby consent to the collection, use, processing, and storage of my personal information by the Social Welfare and Development Office (SWDO) in accordance with the Data Privacy Act of 2012 (Republic Act No. 10173). I understand that my data will be used solely for the purpose of processing my application for social welfare programs and services, including verification of eligibility, coordination with other government agencies, and statistical reporting. I acknowledge that I have the right to access, correct, and request the deletion of my personal data as provided by law. I confirm that all information I have provided is true and correct to the best of my knowledge.',
                'description' => 'Standard data privacy consent text',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}

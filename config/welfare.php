<?php

return [
    'beneficiary_categories' => [
        'senior_citizen' => 'Senior Citizen',
        'person_with_disability' => 'Person with Disability',
        'solo_parent' => 'Solo Parent',
        'indigenous_people' => 'Indigenous People',
        'child_in_need' => 'Child in Need',
        'youth_at_risk' => 'Youth at Risk',
        'displaced_person' => 'Displaced Person',
        'low_income' => 'Low Income Family',
        'pregnant_lactating' => 'Pregnant / Lactating Mother',
        'victim_of_disaster' => 'Victim of Disaster',
        'street_individual' => 'Street Individual / Family',
        'farmers_fisherfolk' => 'Farmer / Fisherfolk',
    ],

    'program_types' => [
        'financial' => 'Financial Assistance',
        'food' => 'Food Assistance',
        'medical' => 'Medical Assistance',
        'educational' => 'Educational Assistance',
        'livelihood' => 'Livelihood Assistance',
        'emergency' => 'Emergency Assistance',
    ],

    'grievance_types' => [
        'Against Social Worker',
        'Delayed Aid',
        'Unfair Rejection',
        'Missing Benefits',
        'Harassment',
        'Others',
    ],

    'statuses' => [
        'application' => ['submitted', 'under_review', 'interview_scheduled', 'approved', 'rejected'],
        'distribution' => ['pending', 'scheduled', 'completed', 'cancelled'],
        'beneficiary' => ['active', 'inactive', 'suspended', 'pending_verification'],
        'case' => ['open', 'in_progress', 'resolved', 'closed'],
        'grievance' => ['pending', 'under_investigation', 'resolved', 'dismissed'],
    ],

    'default_settings' => [
        'site_name' => 'Social Welfare Management System',
        'site_email' => 'admin@socialwelfare.gov',
        'pagination_per_page' => 15,
        'enable_online_registration' => true,
        'enable_notifications' => true,
        'maintenance_mode' => false,
    ],
];

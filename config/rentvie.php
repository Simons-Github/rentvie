<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Public registration
    |--------------------------------------------------------------------------
    |
    | Open signup is for local and automated tests. Production and staging
    | always keep registration closed so strangers cannot upload identity
    | documents to a portfolio demo.
    |
    */

    'registration_enabled' => filter_var(env('REGISTRATION_ENABLED', true), FILTER_VALIDATE_BOOLEAN),

    /*
    |--------------------------------------------------------------------------
    | Search indexing
    |--------------------------------------------------------------------------
    |
    | Keep the public demo out of search indexes unless you explicitly opt in.
    |
    */

    'indexable' => filter_var(env('RENTVIE_INDEXABLE', false), FILTER_VALIDATE_BOOLEAN),

    /*
    |--------------------------------------------------------------------------
    | Sample application documents
    |--------------------------------------------------------------------------
    |
    | Local/testing only. Production and staging always attach sample PDFs
    | and ignore a false override so identity uploads cannot be re-opened.
    |
    */

    'sample_documents_only' => env('RENTVIE_SAMPLE_DOCUMENTS_ONLY'),

    'show_demo_accounts' => filter_var(env('RENTVIE_SHOW_DEMO_ACCOUNTS', true), FILTER_VALIDATE_BOOLEAN),

    'demo_applicant_email' => env('RENTVIE_DEMO_APPLICANT_EMAIL', 'maya@example.com'),

    'demo_applicant_password' => env('RENTVIE_DEMO_APPLICANT_PASSWORD', 'password'),

    'force_https' => filter_var(env('FORCE_HTTPS', false), FILTER_VALIDATE_BOOLEAN),

    'operator_name' => env('RENTVIE_OPERATOR_NAME', 'RentVie (portfolio project)'),

    'operator_email' => env('RENTVIE_OPERATOR_EMAIL', 'hello@rentvie.test'),

    'showcase' => [
        'admin_email' => env('SHOWCASE_ADMIN_EMAIL'),
        'admin_password' => env('SHOWCASE_ADMIN_PASSWORD'),
        'applicant_password' => env('SHOWCASE_APPLICANT_PASSWORD'),
    ],

];

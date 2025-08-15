<?php
// This file is part of Moodle - http://moodle.org/

$functions = array(
    'local_custom_service_create_user' => array(
        'classname'   => 'local_custom_service_external',  // The class in externallib.php.
        'methodname'  => 'create_user',                    // The method in that class.
        'classpath'   => 'local/custom_service/externallib.php',  // Path to the file with the class.
        'description' => 'Create a new user with admin-provided details and auto-generated ID.',
        'type'        => 'write',                          // This function writes data (creates a user).
        'capabilities' => 'moodle/user:create',            // Capability required to create users.
        'services'    => array(MOODLE_OFFICIAL_MOBILE_SERVICE),  // Available in the official mobile app.
    ),
    'local_custom_service_enroll_user_in_courses' => array(
    'classname'   => 'local_custom_service_external',
    'methodname'  => 'enroll_user_in_courses',
    'classpath'   => 'local/custom_service/externallib.php',
    'description' => 'Enroll a user in multiple courses by email',
    'type'        => 'write',
    'capabilities'=> 'moodle/course:enrolreview',
    'services'    => array(MOODLE_OFFICIAL_MOBILE_SERVICE),  // Available in the official mobile app.
),
);

$services = array(
    'Custom User Creation Service' => array(
        'functions' => array('local_custom_service_create_user'),
        'restrictedusers' => 0,  // Allow all users to use this service.
        'enabled' => 1,          // Enable the service by default.
    ),
    'Custom User Enroll Service' => array(
        'functions' => array(
            'local_custom_service_enroll_user_in_courses'
        ),
        'restrictedusers' => 0,
        'enabled' => 1,
    ),
);
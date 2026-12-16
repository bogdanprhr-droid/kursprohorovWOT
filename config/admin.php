<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin registration code
    |--------------------------------------------------------------------------
    |
    | Anyone may register a regular player account. Creating an administrator
    | account requires this invitation code. Leave it empty to disable public
    | administrator registration entirely.
    |
    */
    'registration_code' => env('ADMIN_REGISTRATION_CODE'),
];

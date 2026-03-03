<?php
// Google OAuth configuration
// Replace the placeholders with values from your Google Cloud Console.
return [
    'client_id'     => '119348809749-4g553jbh9vnem4a7dp86fceqssod1ckd.apps.googleusercontent.com',
    'client_secret' => 'client secret here',
    // make sure this matches the redirect URI you configure in Google API settings
    'redirect_uri'  => 'http://localhost/Midterm%20exam/index.php?action=googleCallback',
    // optional: scope list (default covers email and profile)
    // using raw URLs here so the file can be loaded even if the library isn't installed yet
    'scopes'        => [
        'https://www.googleapis.com/auth/userinfo.email',
        'https://www.googleapis.com/auth/userinfo.profile',
    ],
];

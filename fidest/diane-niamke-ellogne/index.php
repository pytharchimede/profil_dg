<?php
$_GET['brand'] = 'fidest'; $_GET['slug'] = 'diane-niamke-ellogne'; require dirname(__DIR__, 2) . '/public-profile.php'; exit;
$profile = [
    'name' => 'Diane Niamké ELLOGNE',
    'initials' => 'DE',
    'jobTitle' => 'Commerciale',
    'company' => 'BANAMUR',
    'email' => 'ellognediane@banamur.com',
    'phone' => '0759788645',
    'website' => 'https://www.banamur.com',
    'location' => 'Boulevard du Gabon prolongé',
    'activities' => ['Bâtiments', 'Travaux Publics', 'Génie Civil', 'Charpente Métallique', 'Aménagements', 'Travaux Neufs', 'Chaudronnerie'],
];
require dirname(__DIR__) . '/profile-template.php';

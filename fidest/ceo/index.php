<?php
$_GET['brand'] = 'fidest'; $_GET['slug'] = 'ceo'; require dirname(__DIR__, 2) . '/public-profile.php'; exit;
$profile = [
    'name' => 'Paul-Alex BRAUD',
    'initials' => 'PB',
    'jobTitle' => 'Directeur Général',
    'company' => 'BANAMUR INDUSTRIES & TECHNOLOGIES',
    'email' => 'braud@banamur.com',
    'phone' => '0505055262',
    'website' => 'https://www.banamur.com',
    'location' => 'Boulevard du Gabon prolongé',
    'activities' => ['Bâtiments', 'Travaux Publics', 'Génie Civil', 'Charpente Métallique', 'Aménagements', 'Travaux Neufs', 'Chaudronnerie'],
];
require dirname(__DIR__) . '/profile-template.php';

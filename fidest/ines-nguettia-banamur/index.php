<?php
$_GET['brand'] = 'fidest'; $_GET['slug'] = 'ines-nguettia-banamur'; require dirname(__DIR__, 2) . '/public-profile.php'; exit;
$profile = [
    'name' => 'Ines N’GUETTIA',
    'initials' => 'IN',
    'jobTitle' => 'Responsable Commerciale',
    'company' => 'BANAMUR',
    'email' => 'ines@banamur.com',
    'phone' => '0758230728',
    'website' => 'https://www.banamur.com',
    'location' => 'Boulevard du Gabon prolongé',
    'activities' => ['Bâtiments', 'Travaux Publics', 'Génie Civil', 'Charpente Métallique', 'Aménagements', 'Travaux Neufs', 'Chaudronnerie'],
];
require dirname(__DIR__) . '/profile-template.php';

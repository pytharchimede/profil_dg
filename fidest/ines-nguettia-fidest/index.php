<?php
$_GET['brand'] = 'fidest'; $_GET['slug'] = 'ines-nguettia-fidest'; require dirname(__DIR__, 2) . '/public-profile.php'; exit;
$profile = [
    'name' => 'Ines N’GUETTIA',
    'initials' => 'IN',
    'jobTitle' => 'Responsable Commerciale',
    'company' => 'FIDEST',
    'email' => 'ines@fidest.org',
    'phone' => '0758230728',
    'website' => 'https://www.fidest.org',
    'location' => 'Boulevard du Gabon prolongé',
    'activities' => ['Traitement Anti Corrosion', 'Résine Epoxy', 'Fournitures Industrielles', 'Stratification', 'Chaudronnerie'],
];
require dirname(__DIR__) . '/profile-template.php';

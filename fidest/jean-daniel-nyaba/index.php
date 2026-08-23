<?php
$_GET['brand'] = 'fidest'; $_GET['slug'] = 'jean-daniel-nyaba'; require dirname(__DIR__, 2) . '/public-profile.php'; exit;
$profile = [
    'name' => 'Jean Daniel N’YABA',
    'initials' => 'JN',
    'jobTitle' => 'Responsable Achat',
    'company' => 'FIDEST',
    'email' => 'daniel@fidest.org',
    'phone' => '0767942146',
    'website' => 'https://www.fidest.org',
    'location' => 'Boulevard du Gabon prolongé',
    'activities' => ['Traitement Anti Corrosion', 'Résine Epoxy', 'Fournitures Industrielles', 'Stratification', 'Chaudronnerie'],
];
require dirname(__DIR__) . '/profile-template.php';

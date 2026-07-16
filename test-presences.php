<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Presence;

echo "=== Testing Presences ===" . PHP_EOL . PHP_EOL;

// Test fetching all presences
$allPresences = Presence::with('classe', 'matiere', 'professeur', 'etudiant')->latest('date')->get();
echo "Total presences found: " . $allPresences->count() . PHP_EOL;
foreach ($allPresences as $presence) {
    echo "- ID: {$presence->id}" . PHP_EOL;
    echo "  Date: {$presence->date}" . PHP_EOL;
    echo "  Classe: " . ($presence->classe?->libelle ?? 'NOT FOUND') . PHP_EOL;
    echo "  Matiere: " . ($presence->matiere?->libelle ?? 'NOT FOUND') . PHP_EOL;
    echo "  Professeur: " . ($presence->professeur?->name ?? 'NOT FOUND') . PHP_EOL;
    echo "  Etudiant: " . ($presence->etudiant?->name ?? 'NOT FOUND') . PHP_EOL;
    echo PHP_EOL;
}

echo "=== Done! ===" . PHP_EOL;

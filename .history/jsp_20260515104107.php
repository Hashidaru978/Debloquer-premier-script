<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

// Fonction qui vérifie si une recette est activée
function isValidRecipe(array $recipe): bool
{
    if (array_key_exists('is_enabled', $recipe)) {
        return $recipe['is_enabled'];
    }

    return false;
}

// Fonction qui retourne uniquement les recettes valides
function getRecipes(array $recipes): array
{
    $validRecipes = [];

    foreach ($recipes as $recipe) {
        if (isValidRecipe($recipe)) {
            $validRecipes[] = $recipe;
        }
    }

    return $validRecipes;
}

// Exemple 1
$romanSalad = [
    'title' => 'Salade Romaine',
    'recipe' => 'Etape 1 : Lavez la salade ; Etape 2 : euh ...',
    'author' => 'laurene.castor@exemple.com',
    'is_enabled' => true,
];

// Exemple 2
$sushis = [
    'title' => 'Sushis',
    'recipe' => 'Etape 1 : du saumon ; Etape 2 : du riz',
    'author' => 'laurene.castor@exemple.com',
    'is_enabled' => false,
];

// Tableau contenant toutes les recettes
$recipes = [$romanSalad, $sushis];

// Tests
$isRomanSaladValid = isValidRecipe($romanSalad);
$isSushisValid = isValidRecipe($sushis);

var_dump($isRomanSaladValid); // true
var_dump($isSushisValid); // false

// Affichage des recettes valides
foreach (getRecipes($recipes) as $recipe) {
    echo $recipe['title'] . '<br>';
}
    ?>
</body>
</html>
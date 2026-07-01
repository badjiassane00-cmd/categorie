<?php

$categories = [
    0 => [
        "code" => "coo0",
        "nom" => "categorie0",
        "produits" => [
            0 => ["nom" => "produit1", "reference" => "ref1", "prix" => 3000, "quantite" => 5],
            1 => ["nom" => "produit2", "reference" => "ref2", "prix" => 2000, "quantite" => 3]
        ]
    ],
    1 => [
        "code" => "coo1",
        "nom" => "categorie1",
        "produits" => []
    ]
];


function afficheCategorieSansProduit(array $categories): void
{
    foreach ($categories as $categorie) {
        if (empty($categorie["produits"])) {
            echo $categorie["nom"] . "\n";
        }
    }
}

afficheCategorieSansProduit($categories);

function saisieChaine(string $message): string
{
    return readline($message);
}

function champObligatoire(string $value, string $message): bool
{
    if (empty($value)) {
        echo $message . "\n";
        return false;
    }
    return true;
}

function rechercheCategorieParCle(array $categories, string $key, string $value): int|bool
{
    foreach ($categories as $index => $categorie) {
        if ($categorie[$key] === $value) {
            return $index;
        }
    }
    return false;
}

function saisieChampObligatoireEtUnique(array $categories, string $smsSaisie, string $smsError, string $key): string
{
    $valueIsValid = true;
    do {
        $value = saisieChaine($smsSaisie);
        $valueIsValid = champObligatoire($value, $smsError);
        if ($valueIsValid) {
            $valueIsValid = rechercheCategorieParCle($categories, $key, $value) === false;
            if (!$valueIsValid) {
                echo "$key existe deja ...\n";
            }
        }
    } while (!$valueIsValid);
    return $value;
}

function enregistrerCategorie(array &$categories): void
{
    $code = saisieChampObligatoireEtUnique($categories, "Entrez le code : ", "champ obligatoire", "code");
    $nom = saisieChampObligatoireEtUnique($categories, "Entrez le nom : ", "champ obligatoire", "nom");
    $categories[] = ["code" => $code, "nom" => $nom, "produits" => []];
}

enregistrerCategorie($categories);
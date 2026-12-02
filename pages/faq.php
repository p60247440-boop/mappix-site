<h2>Foire Aux Questions (FAQ)</h2>

<?php
$questions = [
    "Comment fonctionne la navigation du site ?" => "Elle utilise un routeur PHP dans index.php qui vérifie le paramètre GET 'page' dans une liste autorisée.",
    "Comment le formulaire de contact est-il sécurisé ?" => "Nous utilisons la fonction htmlspecialchars() pour éviter l'injection de code HTML/JavaScript.",
    "Où est hébergé le code source ?" => "Le projet est versionné avec Git en local et synchronisé sur un dépôt distant GitHub."
];

foreach ($questions as $question => $reponse) {
    echo "<h3>" . htmlspecialchars($question) . "</h3>";
    echo "<p>" . htmlspecialchars($reponse) . "</p>";
}
?>

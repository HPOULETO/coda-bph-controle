<?php

require_once 'inc/page.inc.php';



$take = 0; //nombre d'allumettes retirées
$remaining = 21; // Nombre initial d'allumettes
$allumettes = str_repeat('|', $remaining); //  Pour afficher les allumettes au début de parties 

$take = (int)$_POST['take'];
$takePhp = rand(1, 3); // Valeur aléatoire en 1 et 3 pour PhP
if ($take > 3 || $takePhp > 3) {
    if ($take > 3) {
        $take = 3;
        $takePhp = 3;
    }
}
if ($take < 1 || $takePhp < 1 ) {
    if ($take < 1) {
        $take = 1;
        $takePhp = 1;
    }
}
$remaining -= $take;
$remaining -= $takePhp;
$allumettes = str_repeat('|', $remaining); // Sert à mettre à jour le nombre d'allumettes dans le str

if ($remaining <= 0) {
    $remaining = 0;
}
$remaining -= $take;
$remaining -= $takePhp;
$take = 0;
$allumettes = str_repeat('|', $remaining); // Sert à mettre à jour le nombre d'allumettes dans le str






$page = new HTMLPage('Le jeu des allumettes');
echo <<<HTML
<h1>Le jeu des allumettes</h1>
<p>$allumettes</p>
<p>Nombre d'allumettes restantes : $remaining</p>
<p>Vous avez retiré : $take</p>
<p>Php a retiré $takePhp</p>


<form method="post">
  <label for="nb">Nombre d'allumettes que vous voulez retirer :</label>
  <input type="number" id="take" name="take" />
  <input type="hidden" name="remaining" value="$remaining">
  <button type="submit">Retirer</button>
</form>










HTML;

echo $page->render();

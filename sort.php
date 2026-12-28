<?php
 /*
  @name: sort.php
  @author: Sylvain Maltais (support@gladir.com)
  @created: 2026
  @website(https://www.gladir.com/corail-darkslateblue)
  @abstract(Target: PHP)
 */

function afficherAide() {
	$langue = strtoupper(substr(ltrim((string)getenv('LANGUAGE'), '"'), 0, 2));
	if($langue == 'GR') {
		echo "Gibt die Eingabe sortiert auf Bildschirm, Datei oder anderes Gerät aus.\n";
		echo "\n";
		echo "SORT [/R] [Laufwerk1:][Pfad1]Datename1\n";
		echo "\n";
		echo "[Laufwerk1:][Pfad1]Datename1 Datei, die sortiert werden soll.\n";
		echo "/+n                          Sortiert die Eingabe nach den Zeichen ab Spalte n.\n";
		echo "/R                           Dreht die Sortierreihenfolge um (von Z nach A, von 9 nach 0).\n";
	} elseif($langue == 'EN') {
		echo "Sorts input and writes results to the screen, a file, or another device.\n";
		echo "\n";
		echo "SORT [/R] [/+n] [drive1:][path1]filename1\n";
		echo "\n";
		echo "[drive1:][path1]filename1  Specifies file(s) to be sorted\n";
		echo "/+n                        Sorts the file according to characters in column n.\n";
		echo "/R                         Reverses the sort order; this is, sorts Z to A, \n";
		echo "                           then 9 to 0.\n";
	} else {
		echo "SORT : Cette commande permet de trier un fichier texte ASCII.\n";
		echo "\n";
		echo "Syntaxe : SORT [/R] [/+n] fichier\n";
		echo "\n";
		echo "fichier  Indique le fichier à trier.\n";
		echo "/+n      Trie l'entrée par les caractères de la colonne n.\n";
		echo "/R       Tri dans le sens inverse\n";
	}
}

/** Lit toutes les lignes d'un flux (fins de ligne LF, CR+LF ou CR). */
function lireLignes($flux) {
	$lignes = array();
	while(($bloc = fgets($flux)) !== false) {
		$bloc = preg_replace('/\r?\n\z|\r\z/', '', $bloc);
		foreach(explode("\r", $bloc) as $ligne) $lignes[] = $ligne;
	}
	return $lignes;
}

/**
 * Trie selon le code des octets (les majuscules précèdent les minuscules), à
 * partir de la colonne demandée, puis affiche les lignes.
 */
function trierEtAfficher(array $lignes, $colonne, $inverse) {
	usort($lignes, function($a, $b) use ($colonne, $inverse) {
		$resultat = 0;
		if($colonne > 1) {
			$resultat = strcmp((string)substr($a, $colonne - 1), (string)substr($b, $colonne - 1));
		}
		// À clés égales, on départage avec la ligne complète
		if($resultat == 0) $resultat = strcmp($a, $b);
		return $inverse ? -$resultat : $resultat;
	});
	foreach($lignes as $ligne) echo $ligne."\n";
}

$arguments = array_slice($argv, 1);

if($arguments && in_array($arguments[0], array('/?', '--help', '-h'), true)) {
	afficherAide();
	exit(0);
}

$colonne = 1;
$inverse = false;
$fichiers = array();
foreach($arguments as $argument) {
	if(substr($argument, 0, 2) == '/+') {
		$nombre = (string)substr($argument, 2);
		if(!ctype_digit($nombre)) {
			echo "Nombre invalide dans le paramètre /+\n";
			exit(1);
		}
		$colonne = (int)$nombre;
	} elseif(strtoupper($argument) == '/R') {
		$inverse = true;
	} else {
		$fichiers[] = $argument;
	}
}

if(!$fichiers) {
	trierEtAfficher(lireLignes(STDIN), $colonne, $inverse);
	exit(0);
}

// Comme l'original, chaque fichier est trié et affiché séparément
foreach($fichiers as $nom) {
	$flux = is_dir($nom) ? false : @fopen($nom, 'rb');
	if($flux === false) {
		echo "Impossible d'ouvrir le fichier : ".$nom."\n";
		exit(2);
	}
	trierEtAfficher(lireLignes($flux), $colonne, $inverse);
	fclose($flux);
}
?>

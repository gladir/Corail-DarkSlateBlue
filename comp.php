<?php
 /*
  @name: comp.php
  @author: Sylvain Maltais (support@gladir.com)
  @created: 2026
  @website(https://www.gladir.com/corail-darkslateblue)
  @abstract(Target: PHP)
 */

function obtenirLangue() {
	$langue = strtoupper(substr(ltrim((string)getenv('LANGUAGE'), '"'), 0, 2));
	$connues = array('EN' => 'en', 'GR' => 'de');
	return isset($connues[$langue]) ? $connues[$langue] : 'fr';
}

function traduire($francais, $anglais) {
	return obtenirLangue() == 'en' ? $anglais : $francais;
}

function afficherAide() {
	if(obtenirLangue() == 'en') {
		echo <<<'AIDE'
COMP : This command compares the contents of two files or sets 
       of files byte-by-byte.

Syntax : COMP file1 file2 [file3] [/A] [/C] [/D] [/L] [/M] [/GUI]

  file1     First file to compare
  file2     Second file to compare
  file3     File containing the results of the analysis
  /A        Displays differences as characters.
  /C        Performs a comparison that is not case-sensitive.
  /D        Displays differences in decimal format.
            (The default format is hexadecimal)
  /GUI      Use a GUI to enter the two files to compare
  /L        Displays the number of the line where a difference occurs, 
            instead of displaying the byte offset.
  /M        Do not ask for further comparisons
 --version  Output version information and exit

AIDE;
	} elseif(obtenirLangue() == 'de') {
		echo <<<'AIDE'
COMP : Vergleicht den Inhalt von zwei Dateien oder Sätzen 
       von Dateien Byte für Byte.

Syntax : COMP file1 file2 [file3] [/A] [/C] [/D] [/L] [/M] [/GUI]

  file1     Gibt den Speicherort und den Namen der ersten Datei 
            oder des Dateisatzes an.
  file2     Gibt den Speicherort und den Namen der zweiten Datei 
            oder des Dateisatzes an.
  file3     Datei mit den Ergebnissen der Analyse
  /A        Zeigt Unterschiede als Zeichen an. 
  /C        Führt einen Vergleich aus, bei dem die Groß-/Kleinschreibung 
            nicht beachtet wird.
  /D        Zeigt Unterschiede im Dezimalformat an.
            (Das Standardformat ist hexadezimal.)
  /GUI      Verwenden Sie eine GUI, um die beiden zu vergleichenden 
            Dateien einzugeben
  /L        Zeigt die Nummer der Zeile an, in der ein Unterschied auftritt,
            anstelle des Byte-Offsets.
  /M        Fordern Sie keine weiteren Vergleiche an
 --version  Versionsinformationen ausgeben und beenden

AIDE;
	} else {
		echo <<<'AIDE'
COMP : Cette commande permet de comparer deux fichiers.

Syntaxe : COMP fichier1 fichier2 [fichier3] [/A] [/C] [/D] [/L] [/M] [/GUI]

  fichier1  Premier fichier à comparer
  fichier2  Deuxième fichier à comparer
  fichier3  Fichier allant contenir les résultats de l'analyse
  /A        Affiche la différence en ASCII
  /C        Compare sans tenir compte des majuscules et des minuscules
  /D        Affiche la différence en décimale
  /GUI      Utiliser un GUI pour entrez les deux fichiers à comparer
  /L        Affiche le numéro de ligne plutôt que le déplacement
  /M        Ne pas poser de question pour d'autres comparaisons
 --version  Demande la version de la commande

AIDE;
	}
}

/** Lit une ligne au clavier, ou retourne null à la fin de l'entrée. */
function lireLigne() {
	$ligne = fgets(STDIN);
	return $ligne === false ? null : rtrim($ligne, "\r\n");
}

/**
 * Boîte de dialogue en mode texte (séquences ANSI) pour saisir les deux noms
 * de fichiers. Chaque saisie est validée par Entrée.
 */
function dialogueFichiers(&$nom1, &$nom2) {
	if(function_exists('sapi_windows_vt100_support')) @sapi_windows_vt100_support(STDOUT, true);
	$aller = function($x, $y) { echo "\033[{$y};{$x}H"; };
	$gris = "\033[30;47m";
	$champ = "\033[30;106m";
	$normal = "\033[0m";
	$quitter = function() use ($aller, $normal) {
		echo $normal."\033[2J";
		$aller(1, 1);
		exit(1);
	};

	// Cadre gris avec son titre
	echo "\033[2J".$gris;
	for($y = 6; $y <= 17; $y++) {
		$aller(3, $y);
		if($y == 6) echo '┌'.str_repeat('─', 72).'┐';
		elseif($y == 17) echo '└'.str_repeat('─', 72).'┘';
		else echo '│'.str_repeat(' ', 72).'│';
	}
	$aller(34, 6);
	echo ' Comparaison ';
	$aller(9, 8);
	echo traduire('Entrez le nom du premier fichier :', 'Enter the name of the first file:');
	$aller(9, 12);
	echo traduire('Entrez le nom du deuxième fichier :', 'Enter the name of the second file:');
	$aller(9, 15);
	echo traduire('Entrée vide : garder le nom affiché. Échap puis Entrée : annuler.',
	              'Empty entry: keep shown name. Esc then Enter: cancel.');

	foreach(array(array(9, &$nom1), array(13, &$nom2)) as $saisie) {
		$y = $saisie[0];
		$aller(9, $y);
		echo $champ.str_repeat(' ', 62);
		$aller(9, $y);
		echo $saisie[1];
		$aller(9, $y + 1);
		echo $champ.'> ';
		$texte = lireLigne();
		if($texte === null || strpos($texte, "\033") !== false) $quitter();
		if($texte !== '') $saisie[1] = $texte;
		$aller(9, $y);
		echo $champ.str_pad($saisie[1], 62);
		$aller(9, $y + 1);
		echo $gris.str_repeat(' ', 62);
	}

	$aller(9, 16);
	echo $gris.traduire('[C]omparer (Entrée) ou [A]nnuler ? ', '[C]ompare (Enter) or C[a]ncel? ');
	$choix = lireLigne();
	if($choix === null || preg_match('/^\s*(a|n|\x1B)/i', $choix)) $quitter();
	echo $normal."\033[2J";
	$aller(1, 1);
}

/** Représentation d'un octet selon le format demandé. */
function formaterOctet($octet, $format) {
	if($format == 'D') return (string)ord($octet);
	if($format == 'A') return $octet;
	return strtoupper(bin2hex($octet));
}

/** Lit un bloc complet, même à partir d'un tube. */
function lireBloc($flux) {
	$bloc = '';
	while(strlen($bloc) < 4096) {
		$lu = fread($flux, 4096 - strlen($bloc));
		if($lu === false || $lu === '') break;
		$bloc .= $lu;
	}
	return $bloc;
}

/** Compare deux flux et écrit les différences dans $sortie. */
function comparer($flux1, $flux2, $sortie, array $options) {
	$prefixe = traduire('fichier', 'file');
	$position = 0;
	$ligne = 1;
	$retourChariot = false;
	while(true) {
		$bloc1 = lireBloc($flux1);
		$bloc2 = lireBloc($flux2);
		$n = min(strlen($bloc1), strlen($bloc2));
		for($i = 0; $i < $n; $i++) {
			$a = $bloc1[$i];
			$b = $bloc2[$i];
			// Fins de ligne du premier fichier : LF, CR+LF ou CR seul
			if($retourChariot && $a != "\n") $ligne++;
			$retourChariot = ($a == "\r");
			if($a !== $b && !($options['casse'] && strtoupper($a) === strtoupper($b))) {
				if($options['ligne']) {
					fwrite($sortie, 'Erreur de comparaison à la ligne '.$ligne."\n");
				} else {
					fwrite($sortie, sprintf("Erreur de comparaison au déplacement %04X\n", $position + $i));
				}
				fwrite($sortie, $prefixe.'1 = '.formaterOctet($a, $options['format'])."\n");
				fwrite($sortie, $prefixe.'2 = '.formaterOctet($b, $options['format'])."\n");
			}
			if($a == "\n") $ligne++;
		}
		if(strlen($bloc1) != strlen($bloc2)) {
			if(strlen($bloc2) < strlen($bloc1)) {
				echo traduire('Deuxième fichier plus court !', 'Second shorter file!')."\n";
			} else {
				echo traduire('Premier fichier plus court !', 'First shorter file!')."\n";
			}
			return;
		}
		if($n == 0) return;
		$position += $n;
	}
}

function ouvrirFichier($nom, $message, $code) {
	$flux = is_dir($nom) ? false : @fopen($nom, 'rb');
	if($flux === false) {
		echo $message."\n";
		exit($code);
	}
	return $flux;
}

$arguments = array_slice($argv, 1);

if($arguments && in_array($arguments[0], array('/?', '--help', '-h'), true)) {
	afficherAide();
	exit(0);
}
if($arguments && $arguments[0] === '--version') {
	echo "COMP 1.0.2 - Clone PHP de COMP, MSDOS-0, PCDOS-0, OS2-0 ou Corail\n";
	echo "Licence MIT\n\n";
	echo "Écrit par Sylvain Maltais\n";
	exit(0);
}
if(!$arguments) {
	echo traduire('Paramètre requis !', 'Missing parameter!')."\n";
	exit(2);
}

$options = array('format' => 'H', 'casse' => false, 'ligne' => false);
$gui = false;
$terminer = false;
$noms = array('', '', '');   // Fichier 1, fichier 2, fichier de résultat
foreach($arguments as $argument) {
	switch(strtoupper($argument)) {
		case '/A': $options['format'] = 'A'; break;
		case '/C': $options['casse'] = true; break;
		case '/D': $options['format'] = 'D'; break;
		case '/GUI': $gui = true; break;
		case '/L': $options['ligne'] = true; break;
		case '/M': $terminer = true; break;
		default:
			if($noms[0] === '') $noms[0] = $argument;
			elseif($noms[1] === '') $noms[1] = $argument;
			else $noms[2] = $argument;
	}
}
list($nom1, $nom2, $nomResultat) = $noms;

$modeResultat = 'w';
do {
	if($gui) {
		$terminer = true;
		dialogueFichiers($nom1, $nom2);
	}
	if($nom1 === '' || $nom2 === '') {
		echo traduire('2 noms de fichiers sont requis !', '2 file names are required!')."\n";
	} else {
		$flux1 = ouvrirFichier($nom1, 'Erreur de lecture du premier fichier', 4);
		$flux2 = ouvrirFichier($nom2, 'Erreur de lecture du deuxième fichier', 5);
		$sortie = STDOUT;
		if($nomResultat !== '') {
			// On refuse d'écraser l'un des fichiers comparés
			$reel = realpath($nomResultat);
			$sortie = ($reel !== false && ($reel === realpath($nom1) || $reel === realpath($nom2)))
			          ? false : @fopen($nomResultat, $modeResultat);
			if($sortie === false) {
				echo "Erreur d'écriture du fichier de résultat\n";
				exit(6);
			}
			$modeResultat = 'a';   // Les comparaisons suivantes s'ajoutent
		}
		comparer($flux1, $flux2, $sortie, $options);
		if($nomResultat !== '') fclose($sortie);
		fclose($flux1);
		fclose($flux2);
	}
	if(!$terminer) {
		$langue = obtenirLangue();
		if($langue == 'en') echo 'Compare more files (Y/N) ? ';
		elseif($langue == 'de') echo 'Weitere Dateien vergleichen (J/N)?';
		else echo "Comparer d'autres fichiers (O/N) ? ";
		$reponse = (string)lireLigne();
		if($reponse !== '' && stripos('OYJS', $reponse[0]) !== false) {
			echo traduire('Nom du premier fichier a comparer : ', 'Name of the first file to compare: ');
			$nom1 = (string)lireLigne();
			echo traduire('Nom du deuxième fichier a comparer : ', 'Name of the second file to compare: ');
			$nom2 = (string)lireLigne();
		} else {
			// Fin de l'entrée ou réponse négative
			if($langue == 'en') echo "No\n";
			elseif($langue == 'de') echo "Nein\n";
			else echo "Non\n";
			$terminer = true;
		}
	}
} while(!$terminer);
?>

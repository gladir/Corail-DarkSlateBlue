<?php
 /*
  @name: od.php
  @author: Sylvain Maltais (support@gladir.com)
  @created: 2026
  @website(https://www.gladir.com/corail-darkslateblue)
  @abstract(Target: PHP)
 */

function afficherAide() {
	echo "OD : Cette commande permet d'afficher le contenu d'un fichier selon un format specifique.\n";
	echo "\n";
	echo "Syntaxe : OD [-b|-c|-d|-o|-x] fichier\n";
	echo "\n";
	echo "  -b    Affiche en octal en caracteres\n";
	echo "  -c    Affiche en caracteres avec echappement\n";
	echo "  -d    Affiche en decimales\n";
	echo "  -o    Affiche en octal\n";
	echo "  -x    Affiche en hexadecimal\n";
}

/** Représentation d'un octet avec l'option -c. */
function formaterCaractere($octet) {
	static $echappements = array(0 => '\0', 7 => '\a', 8 => '\b', 9 => '\t',
	                             10 => '\n', 12 => '\f', 13 => '\r');
	if(isset($echappements[$octet])) return $echappements[$octet];
	if($octet > 32 && $octet < 127) return chr($octet);
	return sprintf('%03o', $octet);
}

/** Formate un bloc d'au plus 16 octets selon l'option choisie. */
function formaterBloc($bloc, $option) {
	$sortie = '';
	$octets = array_values(unpack('C*', $bloc));
	$n = count($octets);
	switch($option) {
		case '-b':
			foreach($octets as $octet) $sortie .= sprintf(' %03o', $octet);
			break;
		case '-c':
			foreach($octets as $octet) $sortie .= sprintf('%4s', formaterCaractere($octet));
			break;
		case '-d':
		case '-o':
			// Mots de 16 bits, octet de poids fort en premier. Un dernier
			// octet isolé est complété par zéro.
			for($i = 0; $i < $n; $i += 2) {
				$mot = ($octets[$i] << 8) | ($i + 1 < $n ? $octets[$i+1] : 0);
				$sortie .= sprintf($option == '-d' ? '%5d ' : '%06o ', $mot);
			}
			break;
		case '-x':
			for($i = 0; $i < $n; $i++) {
				$sortie .= sprintf('%02X', $octets[$i]);
				if($i & 1) $sortie .= ' ';
			}
			break;
	}
	return $sortie;
}

$arguments = array_slice($argv, 1);

if($arguments && in_array($arguments[0], array('/?', '--help', '-h', '/h', '/H'), true)) {
	afficherAide();
	exit(0);
}

$option = '-b';
$nom = '';
foreach($arguments as $argument) {
	if(in_array($argument, array('-b', '-c', '-d', '-o', '-x'), true)) {
		$option = $argument;
	} else {
		$nom = $argument;
	}
}

if($nom === '') {
	echo "Fichier requis !\n";
	exit(1);
}

$fichier = is_dir($nom) ? false : @fopen($nom, 'rb');
if($fichier === false) {
	echo "Impossible d'ouvrir le fichier : ".$nom."\n";
	exit(2);
}

$position = 0;
while(true) {
	// Un tube peut retourner moins d'octets que demandé : on complète le bloc
	$bloc = '';
	while(strlen($bloc) < 16) {
		$lu = fread($fichier, 16 - strlen($bloc));
		if($lu === false || $lu === '') break;
		$bloc .= $lu;
	}
	if($bloc === '') break;
	printf("%08X %s\n", $position, formaterBloc($bloc, $option));
	$position += strlen($bloc);
}
fclose($fichier);
?>

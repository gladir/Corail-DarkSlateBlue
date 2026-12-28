<?php
 /*
  @name: ls.php
  @author: Sylvain Maltais (support@gladir.com)
  @created: 2026
  @website(https://www.gladir.com/corail-darkslateblue)
  @abstract(Target: PHP)
 */

function afficherAide() {
	echo "LS : Cette commande permet d'afficher les fichiers d'un répertoire.\n";
	echo "\n";
	echo "Syntaxe : LS [-l] [-s] [-t] [repertoire]\n";
	echo "\n";
	echo " repertoire Ce paramètre permet d'indiquer le répertoire à afficher.\n";
	echo " -l         Ce paramètre permet d'effectuer un affichage détails\n";
	echo " -s         Ce paramètre permet d'afficher le nombre de secteurs\n";
	echo " -t         Ce paramètre permet d'afficher le contenu d'un répertoire en ordre de temps.\n";
}

/**
 * Comme une commande Unix, on utilise le fuseau horaire du système (variable
 * TZ, sinon /etc/localtime) plutôt que celui de php.ini, quand il est connu.
 */
function choisirFuseauHoraire() {
	$fuseau = ltrim((string)getenv('TZ'), ':');
	if($fuseau === '' && is_link('/etc/localtime') &&
	   preg_match('#zoneinfo/(.+)$#', (string)readlink('/etc/localtime'), $m)) {
		$fuseau = $m[1];
	}
	if($fuseau !== '') @date_default_timezone_set($fuseau);
}

/** Retourne les informations d'un fichier, même s'il s'agit d'un lien brisé. */
function lireEntree($nom, $chemin) {
	$infos = @stat($chemin);
	if($infos === false) $infos = @lstat($chemin);
	if($infos === false) return null;
	return array('nom' => $nom, 'mode' => $infos['mode'],
	             'taille' => $infos['size'], 'date' => $infos['mtime']);
}

/** Retourne les entrées d'un répertoire dont le nom correspond au motif. */
function lireRepertoire($repertoire, $motif = null) {
	$noms = @scandir($repertoire === '' ? '.' : $repertoire);
	if($noms === false) return array();
	$prefixe = $repertoire === '' ? '' : rtrim($repertoire, '/\\').'/';
	$entrees = array();
	foreach($noms as $nom) {
		if($nom == '.' || $nom == '..') continue;
		if($motif !== null && !fnmatch($motif, $nom)) continue;
		$entree = lireEntree($nom, $prefixe.$nom);
		if($entree) $entrees[] = $entree;
	}
	return $entrees;
}

/** Retourne les entrées désignées par un fichier ou un motif (* et ?). */
function chercher($chemin) {
	if(file_exists($chemin) || is_link($chemin)) {
		$nom = basename($chemin);
		if($nom == '.' || $nom == '..') return lireRepertoire($chemin);
		$entree = lireEntree($nom, $chemin);
		return $entree ? array($entree) : array();
	}
	if(strpbrk($chemin, '*?') === false) return array();
	$position = max((int)strrpos('/'.$chemin, '/'), (int)strrpos('\\'.$chemin, '\\'));
	$motif = substr($chemin, $position);
	// Comme sous DOS, « *.* » désigne tous les fichiers
	if($motif == '*.*') $motif = '*';
	return lireRepertoire(substr($chemin, 0, $position), $motif);
}

function afficherEntree(array $entree, array $options) {
	if(isset($options['-l'])) {
		echo ($entree['mode'] & 0170000) == 0040000 ? 'd' : '-';
		echo ($entree['mode'] & 0200) ? 'w' : 'r';
		echo '-';                                         // Système (DOS)
		echo substr($entree['nom'], 0, 1) == '.' ? 'h' : '-';
		echo '-';                                         // Archive (DOS)
		echo ' ';
	}
	if(isset($options['-s'])) {
		printf('%10d ', intdiv($entree['taille'] + 511, 512));
	}
	if(isset($options['-t'])) {
		$d = getdate($entree['date']);
		printf(' %4d-%02d-%02d %2d:%02d ', $d['year'], $d['mon'], $d['mday'],
		       $d['hours'], $d['minutes']);
	}
	echo $entree['nom']."\n";
}

$arguments = array_slice($argv, 1);

if($arguments && in_array($arguments[0], array('/?', '--help', '-h', '/h', '/H'), true)) {
	afficherAide();
	exit(0);
}

$options = array();
$chemins = array();
foreach($arguments as $argument) {
	if($argument === '-l' || $argument === '-s' || $argument === '-t') {
		$options[$argument] = true;
	} else {
		$chemins[] = $argument;
	}
}

// Un seul répertoire : on affiche son contenu. Plusieurs chemins (par exemple
// un joker développé par le shell) : on affiche chacune des entrées.
if(!$chemins) {
	$entrees = lireRepertoire('');
} elseif(count($chemins) == 1 && is_dir($chemins[0])) {
	$entrees = lireRepertoire($chemins[0]);
} else {
	$entrees = array();
	foreach($chemins as $chemin) $entrees = array_merge($entrees, chercher($chemin));
}

// Ordre alphabétique, ou du plus récent au plus ancien avec -t
usort($entrees, function($a, $b) use ($options) {
	if(isset($options['-t']) && $a['date'] != $b['date']) return $b['date'] <=> $a['date'];
	return strcmp($a['nom'], $b['nom']);
});

if(isset($options['-t'])) choisirFuseauHoraire();
foreach($entrees as $entree) afficherEntree($entree, $options);
?>

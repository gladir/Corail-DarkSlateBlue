<?php
 /*
  @name: acalc.php
  @author: Sylvain Maltais (support@gladir.com)
  @created: 2026
  @website(https://www.gladir.com/corail-darkslateblue)
  @abstract(Target: PHP)
 */

// Codes d'erreur
const ERREUR_EXPRESSION = 1;
const ERREUR_DIVISION = 2;
const ERREUR_FONCTION = 3;
const ERREUR_PARENTHESES = 4;

// Types de jetons
const NOMBRE = 'nombre';
const OPERATEUR = 'operateur';
const FONCTION = 'fonction';
const PARENTHESE_OUVRANTE = '(';
const PARENTHESE_FERMANTE = ')';
const SEPARATEUR = ';';
const FIN = 'fin';

/**
 * Découpe l'expression en une liste de jetons [type, valeur].
 * Les nombres sont décimaux, ou préfixés par B (binaire), O (octal)
 * ou X (hexadécimal).
 */
function analyserJetons($expression) {
	$motif = '/\G[ \t]*(?:([0-9]+)|([A-Za-z][A-Za-z0-9]*)|([-+*\/%&:^{}();]))/';
	$jetons = array();
	$position = 0;
	$longueur = strlen(rtrim($expression, " \t"));
	while($position < $longueur) {
		if(!preg_match($motif, $expression, $m, 0, $position)) {
			throw new Exception('', ERREUR_EXPRESSION);
		}
		$position += strlen($m[0]);
		if(isset($m[3])) {
			$symbole = $m[3];
			if($symbole == '(' || $symbole == ')' || $symbole == ';') {
				$jetons[] = array($symbole, $symbole);
			} else {
				$jetons[] = array(OPERATEUR, $symbole);
			}
		} elseif(isset($m[2]) && $m[2] !== '') {
			$mot = strtoupper($m[2]);
			if(preg_match('/^B([01]+)$/', $mot, $n)) {
				$jetons[] = array(NOMBRE, (float)bindec($n[1]));
			} elseif(preg_match('/^O([0-7]+)$/', $mot, $n)) {
				$jetons[] = array(NOMBRE, (float)octdec($n[1]));
			} elseif(preg_match('/^X([0-9A-F]+)$/', $mot, $n)) {
				$jetons[] = array(NOMBRE, (float)hexdec($n[1]));
			} else {
				$jetons[] = array(FONCTION, $mot);
			}
		} else {
			$jetons[] = array(NOMBRE, (float)$m[1]);
		}
	}
	$jetons[] = array(FIN, '');
	return $jetons;
}

function obtenirPriorite($operateur) {
	switch($operateur) {
		case '+': case '-': return 1;
		case '*': case '/': case '%': return 2;
		case '&': case ':': case '^': return 3;
		case '{': case '}': return 4;
		default: return 0;
	}
}

function calculerFonction($nom, $x) {
	switch($nom) {
		case 'ABS': return abs($x);
		case 'SQRT':
			if($x < 0) throw new Exception('', ERREUR_DIVISION);
			return sqrt($x);
		case 'SIN': return sin($x);
		case 'COS': return cos($x);
		case 'TAN': return tan($x);
		case 'MAX':
		case 'MIN': return $x;
		case 'PI': return 3.14159265359;
		default: throw new Exception('', ERREUR_FONCTION);
	}
}

/** Convertit un nombre réel en entier pour les opérateurs entiers. */
function tronquer($valeur) {
	if(!is_finite($valeur) || abs($valeur) >= 9.2e18) {
		throw new Exception('', ERREUR_EXPRESSION);
	}
	return (int)$valeur;
}

/** Retire un opérateur de la pile et l'applique aux deux dernières valeurs. */
function appliquerOperateur(array &$valeurs, array &$operateurs) {
	$operateur = array_pop($operateurs);
	if(count($valeurs) < 2) throw new Exception('', ERREUR_EXPRESSION);
	$b = array_pop($valeurs);
	$a = array_pop($valeurs);
	switch($operateur) {
		case '+': $resultat = $a + $b; break;
		case '-': $resultat = $a - $b; break;
		case '*': $resultat = $a * $b; break;
		case '/':
			if($b == 0) throw new Exception('', ERREUR_DIVISION);
			$resultat = $a / $b;
			break;
		case '%':
			$diviseur = tronquer($b);
			if($diviseur == 0) throw new Exception('', ERREUR_DIVISION);
			$resultat = tronquer($a) % $diviseur;
			break;
		case '&': $resultat = tronquer($a) & tronquer($b); break;
		case ':': $resultat = tronquer($a) | tronquer($b); break;
		case '^': $resultat = tronquer($a) ^ tronquer($b); break;
		case '{': $resultat = tronquer($a) << (tronquer($b) & 63); break;
		case '}':
			// Décalage logique, comme le shr du Pascal
			$decalage = tronquer($b) & 63;
			$resultat = tronquer($a);
			if($decalage > 0) $resultat = ($resultat >> $decalage) & (PHP_INT_MAX >> ($decalage - 1));
			break;
	}
	$valeurs[] = (float)$resultat;
}

function evaluer($expression) {
	$jetons = analyserJetons($expression);
	$valeurs = array();
	$operateurs = array();
	for($i = 0; $jetons[$i][0] != FIN; $i++) {
		list($type, $valeur) = $jetons[$i];
		switch($type) {
			case NOMBRE:
				$valeurs[] = $valeur;
				break;
			case OPERATEUR:
				while($operateurs && obtenirPriorite(end($operateurs)) >= obtenirPriorite($valeur)) {
					appliquerOperateur($valeurs, $operateurs);
				}
				$operateurs[] = $valeur;
				break;
			case FONCTION:
				// Une fonction n'accepte qu'un nombre : NOM(nombre)
				if($jetons[$i+1][0] != PARENTHESE_OUVRANTE ||
				   $jetons[$i+2][0] != NOMBRE) {
					throw new Exception('', ERREUR_EXPRESSION);
				}
				$valeurs[] = (float)calculerFonction($valeur, $jetons[$i+2][1]);
				if($jetons[$i+3][0] != PARENTHESE_FERMANTE) {
					throw new Exception('', ERREUR_EXPRESSION);
				}
				$i += 3;
				break;
			case PARENTHESE_OUVRANTE:
				$operateurs[] = $valeur;
				break;
			case PARENTHESE_FERMANTE:
				while($operateurs && end($operateurs) != '(') {
					appliquerOperateur($valeurs, $operateurs);
				}
				if(!$operateurs) throw new Exception('', ERREUR_PARENTHESES);
				array_pop($operateurs);
				break;
			// Le séparateur ';' est ignoré
		}
	}
	while($operateurs) {
		if(end($operateurs) == '(') throw new Exception('', ERREUR_PARENTHESES);
		appliquerOperateur($valeurs, $operateurs);
	}
	if(count($valeurs) != 1 || !is_finite($valeurs[0])) {
		throw new Exception('', ERREUR_EXPRESSION);
	}
	return $valeurs[0];
}

/** Formate le résultat, arrondi à l'entier, dans la base demandée. */
function formaterResultat($valeur, $base) {
	$entier = round($valeur);
	if($base == 10) return number_format($entier, 0, '.', '');
	$entier = tronquer($entier);
	$signe = $entier < 0 ? '-' : '';
	return $signe.strtoupper(base_convert((string)abs($entier), 10, $base));
}

function afficherResultat($valeur, $format) {
	$formats = array('D' => array(10, 'D'), 'B' => array(2, 'B'),
	                 'O' => array(8, 'O'), 'X' => array(16, 'H'));
	if($format == 'A') {
		foreach($formats as $f) echo formaterResultat($valeur, $f[0]).$f[1]."\n";
	} elseif($format != 'D' && isset($formats[$format])) {
		echo formaterResultat($valeur, $formats[$format][0]).$formats[$format][1]."\n";
	} else {
		echo formaterResultat($valeur, 10)."\n";
	}
}

function afficherAide() {
	echo "ACALC - Cette commande permet de lancer la calculatrice arithmetique\n";
	echo "\n";
	echo "Syntaxe: ACALC [/t[:format]]expression [/?]\n";
	echo "\n";
	echo "  /t[:format]  Format de sortie (D,B,O,X,A)\n";
	echo "  expression   Expression mathematique\n";
	echo "  /?           Affiche cette aide\n";
}

$arguments = array_slice($argv, 1);

if($arguments && in_array($arguments[0], array('/?', '--help', '-h', '/h', '/H'), true)) {
	afficherAide();
	exit(0);
}

$format = 'D';
$expression = '';
foreach($arguments as $argument) {
	if(strtoupper(substr($argument, 0, 2)) == '/T') {
		if(strlen($argument) >= 4) $format = strtoupper($argument[3]);
	} else {
		$expression .= $argument;
	}
}

try {
	afficherResultat(evaluer($expression), $format);
} catch(Exception $e) {
	$messages = array(
		ERREUR_EXPRESSION => 'Erreur: Expression invalide',
		ERREUR_DIVISION => 'Erreur: Division par zero',
		ERREUR_FONCTION => 'Erreur: Fonction non reconnue',
		ERREUR_PARENTHESES => 'Erreur: Parentheses non equilibrees'
	);
	echo $messages[$e->getCode()]."\n";
	exit(1);
}
?>

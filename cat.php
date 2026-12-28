<?php
 /*
  @name: cat.php
  @author: Sylvain Maltais (support@gladir.com)
  @created: 2026
  @website(https://www.gladir.com/corail-darkslateblue)
  @abstract(Target: PHP)
 */

function obtenirLangue() {
	$langue = strtoupper(ltrim((string)getenv('LANGUAGE'), '"'));
	return substr($langue, 0, 2) == 'EN' ? 'en' : 'fr';
}

function afficherAide($langue) {
	if($langue == 'en') {
		echo <<<'AIDE'
CAT : Concatenate FILE(s) to standard output.

Syntax: cat [OPTION]... [FILE]...

 -A, --show-all           Equivalent to -vET
 -b, --number-nonblank    Number nonempty output lines, overrides -n
 -e                       Equivalent to -vE
 -E, --show-ends          Display $ at end of each line
 -n, --number             Number all output lines
 -s, --squeeze-blank      Suppress repeated empty output lines
 -t                       Equivalent to -vT
 -T, --show-tabs          Display TAB characters as ^I
 -u                       (ignored)
 -v, --show-nonprinting   Use ^ and M- notation, except for LFD and TAB
 --basic                  Decode a tokenized BASIC file
 --c                      Display each line in C string
 --help                   Display this help and exit
 --hex                    Display each line in hexadecimal
 --html                   Display each line in HTML
 --lower                  Lower each line
 --pascal                 Display each line in Pascal string
 --trim                   Trim each line
 --uniq                   Displays once lines are duplicated
 --upper                  Upper each line
 --version                Output version information and exit

AIDE;
	} else {
		echo <<<'AIDE'
CAT : Cette commande permet d'afficher le contenu du fichier.

Syntaxe : CAT [option] [fichier]

 fichier            Indique le nom du fichier à afficher.
 -A                 Equivalent de -vET
 -b                 Affiche les numéros de ligne si la ligne n'est pas vide
 -E                 Affiche un caractère $ à la fin d'une ligne.
 -e                 Equivalent de -vE
 -n                 Affiche les numéros de ligne
 -s                 Enlève les duplications de ligne blanche
 -t                 Equivalent de -vT
 -T                 Affiche un ^I à la place d'une tabulation.
 -u                 (ignoré)
 -v                 Utilise des notations ^ et M- pour les caractères
                    non imprimable
 --basic            Permet de décompresser l'encodage BASIC
 --c                Affiche chacune des lignes en chaîne de caractères C
 --help             Affiche l'aide de cette commande
 --hex              Affiche chacune des lignes en hexadécimal
 --html             Affiche chacune des lignes en HTML
 --lower            Met en minuscule chacune des lignes
 --number           Affiche les numéros de ligne
 --number-nonblank  Affiche les numéros de ligne si la ligne n'est pas vide
 --pascal           Affiche chacune des lignes en chaîne de caractères Pascal
 --show-all         Equivalent de -vET
 --show-ends        Affiche un caractère $ à la fin d'une ligne.
 --show-nonprinting Utilise des notations ^ et M- pour les caractères
                    non imprimable
 --show-tabs        Affiche un ^I à la place d'une tabulation.
 --squeeze-blank    Enlève les duplications de ligne blanche
 --trim             Enlève les espaces au début à la fin de chacun des lignes
 --uniq             Affiche une fois les lignes dupliqué
 --upper            Met en majuscule chacune des lignes
 --version          Demande la version de la commande

AIDE;
	}
}

/** Convertit les octets d'une ligne selon le mode d'affichage demandé. */
function convertirLigne($ligne, array $modes) {
	if(isset($modes['hex'])) return strtoupper(bin2hex($ligne));
	if(isset($modes['html'])) {
		return strtr($ligne, array('&' => '&amp;', '<' => '&lt;', '>' => '&gt;', '"' => '&quot;')).'<br />';
	}
	$table = array();
	if(isset($modes['pascal'])) {
		$table[chr(0)] = "'+#0+'";
		for($c = 1; $c <= 26; $c++) $table[chr($c)] = "'+^".chr($c + 64)."+'";
		for($c = 27; $c <= 31; $c++) $table[chr($c)] = "'+#".$c."+'";
		$table["'"] = "''";
		return "'".strtr($ligne, $table)."'";
	}
	if(isset($modes['c'])) {
		for($c = 1; $c <= 31; $c++) $table[chr($c)] = sprintf('\x%02X', $c);
		$table = array_merge($table, array(
			"\x07" => '\a', "\x08" => '\b', "\t" => '\t', "\n" => '\n', "\x0B" => '\v',
			"\x0C" => '\f', "\r" => '\r', '\\' => '\\\\', "'" => "\\'", '"' => '\"', '?' => '\?'));
		$table[chr(0)] = '\0';
		return '"'.strtr($ligne, $table).'"';
	}
	if(isset($modes['nonimprimable'])) {
		for($c = 0; $c <= 31; $c++) $table[chr($c)] = '^'.chr($c + 64);
		$table["\t"] = isset($modes['tab']) ? '^I' : "\t";
		$table[chr(127)] = '^?';
		for($c = 128; $c <= 159; $c++) $table[chr($c)] = 'M-^'.chr($c - 64);
		for($c = 160; $c <= 254; $c++) $table[chr($c)] = 'M-'.chr($c - 128);
		$table[chr(255)] = 'M-^?';
		return strtr($ligne, $table);
	}
	if(isset($modes['tab'])) return str_replace("\t", '^I', $ligne);
	return $ligne;
}

/** Affiche une ligne. $etat conserve le numéro et la ligne précédente. */
function traiterLigne($ligne, array $modes, array &$etat) {
	$precedente = $etat['precedente'];
	$etat['precedente'] = $ligne;
	if($ligne === $precedente) {
		if(isset($modes['uniq'])) return;
		if(isset($modes['compresser']) && $ligne === '') return;
	}
	if(isset($modes['numeroNonVide'])) {
		if($ligne !== '') printf('%6d  ', ++$etat['numero']);
	} elseif(isset($modes['numero'])) {
		printf('%6d  ', ++$etat['numero']);
	}
	if(isset($modes['majuscule'])) $ligne = strtoupper($ligne);
	elseif(isset($modes['minuscule'])) $ligne = strtolower($ligne);
	// Comme l'original : les tabulations ne sont enlevées qu'à la fin
	if(isset($modes['rogner'])) $ligne = ltrim(rtrim($ligne, " \t"), ' ');
	echo convertirLigne($ligne, $modes);
	if(isset($modes['fin'])) echo '$';
	echo "\n";
}

/** Lit un flux ligne par ligne (fins de ligne LF, CR+LF ou CR). */
function traiterFlux($flux, array $modes, array &$etat) {
	while(($bloc = fgets($flux)) !== false) {
		$bloc = preg_replace('/\r?\n\z|\r\z/', '', $bloc);
		foreach(explode("\r", $bloc) as $ligne) traiterLigne($ligne, $modes, $etat);
	}
}

/** Jetons des différents dialectes BASIC : préfixe => (octet => mot-clé). */
function obtenirJetons($dialecte) {
	if($dialecte == 'gwbasic') return array(
		0 => array(
			0x81=>'END', 0x82=>'FOR', 0x83=>'NEXT', 0x84=>'DATA', 0x85=>'INPUT', 0x86=>'DIM',
			0x87=>'READ', 0x88=>'LET', 0x89=>'GOTO', 0x8A=>'RUN', 0x8B=>'IF', 0x8C=>'RESTORE',
			0x8D=>'GOSUB', 0x8E=>'RETURN', 0x8F=>'REM', 0x90=>'STOP', 0x91=>'PRINT', 0x92=>'CLEAR',
			0x93=>'LIST', 0x94=>'NEW', 0x95=>'ON', 0x96=>'WAIT', 0x97=>'DEF', 0x98=>'POKE',
			0x99=>'CONT', 0x9C=>'OUT', 0x9D=>'LPRINT', 0x9E=>'LLIST', 0xA0=>'WIDTH', 0xA1=>'ELSE',
			0xA2=>'TRON', 0xA3=>'TROFF', 0xA4=>'SWAP', 0xA5=>'ERASE', 0xA6=>'EDIT', 0xA7=>'ERROR',
			0xA8=>'RESUME', 0xA9=>'DELETE', 0xAA=>'AUTO', 0xAB=>'RENUM', 0xAC=>'DEFSTR',
			0xAD=>'DEFINT', 0xAE=>'DEFSNG', 0xAF=>'DEFDBL', 0xB0=>'LINE', 0xB1=>'WHILE',
			0xB2=>'WEND', 0xB3=>'CALL', 0xB7=>'WRITE', 0xB8=>'OPTION', 0xB9=>'RANDOMIZE',
			0xBA=>'OPEN', 0xBB=>'CLOSE', 0xBC=>'LOAD', 0xBD=>'MERGE', 0xBE=>'SAVE', 0xBF=>'COLOR',
			0xC0=>'CLS', 0xC1=>'MOTOR', 0xC2=>'BSAVE', 0xC3=>'BLOAD', 0xC4=>'SOUND', 0xC5=>'BEEP',
			0xC6=>'PSET', 0xC7=>'PRESET', 0xC8=>'SCREEN', 0xC9=>'KEY', 0xCA=>'LOCATE', 0xCC=>'TO',
			0xCD=>'THEN', 0xCE=>'TAB(', 0xCF=>'STEP', 0xD0=>'USR', 0xD1=>'FN', 0xD2=>'SPC(',
			0xD3=>'NOT', 0xD4=>'ERL', 0xD5=>'ERR', 0xD6=>'STRING$', 0xD7=>'USING', 0xD8=>'INSTR',
			0xD9=>'\'', 0xDA=>'VARPTR', 0xDB=>'CSRLIN', 0xDC=>'POINT', 0xDD=>'OFF', 0xDE=>'INKEY$',
			0xE6=>'>', 0xE7=>'=', 0xE8=>'<', 0xE9=>'+', 0xEA=>'-', 0xEB=>'*', 0xEC=>'/', 0xED=>'^',
			0xEE=>'AND', 0xEF=>'OR', 0xF0=>'XOR', 0xF1=>'EQV', 0xF2=>'IMP', 0xF3=>'MOD', 0xF4=>'\\'),
		0xFD => array(
			0x81=>'CVI', 0x82=>'CVS', 0x83=>'CVD', 0x84=>'MKI$', 0x85=>'MKS$', 0x86=>'MKD$',
			0x87=>'---', 0x88=>'---', 0x89=>'---', 0x8A=>'---', 0x8B=>'EXTERR'),
		0xFE => array(
			0x81=>'FILES', 0x82=>'FIELD', 0x83=>'SYSTEM', 0x84=>'NAME', 0x85=>'LSET', 0x86=>'RSET',
			0x87=>'KILL', 0x88=>'PUT', 0x89=>'GET', 0x8A=>'RESET', 0x8B=>'COMMON', 0x8C=>'CHAIN',
			0x8D=>'DATE$', 0x8E=>'TIME$', 0x8F=>'PAINT', 0x90=>'COM', 0x91=>'CIRCLE', 0x92=>'DRAW',
			0x93=>'PLAY', 0x94=>'TIMER', 0x95=>'ERDEV', 0x96=>'IOCTL', 0x97=>'CHDIR', 0x98=>'MKDIR',
			0x99=>'RMDIR', 0x9A=>'SHELL', 0x9B=>'ENVIRON', 0x9C=>'VIEW', 0x9D=>'WINDOW',
			0x9E=>'PMAP', 0x9F=>'PALETTE', 0xA0=>'LCOPY', 0xA1=>'CALLS', 0xA2=>'---', 0xA3=>'---',
			0xA4=>'---', 0xA5=>'PCOPY', 0xA6=>'---', 0xA7=>'LOCK', 0xA8=>'UNLOCK'),
		0xFF => array(
			0x81=>'LEFT$', 0x82=>'RIGHT$', 0x83=>'MID$', 0x84=>'SGN', 0x85=>'INT', 0x86=>'ABS',
			0x87=>'SQR', 0x88=>'RND', 0x89=>'SIN', 0x8A=>'LOG', 0x8B=>'EXP', 0x8C=>'COS',
			0x8D=>'TAN', 0x8E=>'ATN', 0x8F=>'FRE', 0x90=>'INP', 0x91=>'POS', 0x92=>'LEN',
			0x93=>'STR$', 0x94=>'VAL', 0x95=>'ASC', 0x96=>'CHR$', 0x97=>'PEEK', 0x98=>'SPACE$',
			0x99=>'OCT$', 0x9A=>'HEX$', 0x9B=>'LPOS', 0x9C=>'CINT', 0x9D=>'CSNG', 0x9E=>'CDBL',
			0x9F=>'FIX', 0xA0=>'PEN', 0xA1=>'STICK', 0xA2=>'STRIG', 0xA3=>'EOF', 0xA4=>'LOC',
			0xA5=>'LOF'));
	if($dialecte == 'coco1') return array(
		0 => array(
			0x80=>'FOR', 0x81=>'GO', 0x82=>'REM', 0x83=>'\'', 0x84=>'ELSE', 0x85=>'IF', 0x86=>'DATA',
			0x87=>'PRINT', 0x88=>'ON', 0x89=>'INPUT', 0x8A=>'END', 0x8B=>'NEXT', 0x8C=>'DIM',
			0x8D=>'READ', 0x8E=>'RUN', 0x8F=>'RESTORE', 0x90=>'RETURN', 0x91=>'STOP', 0x92=>'POKE',
			0x93=>'CONT', 0x94=>'LIST', 0x95=>'CLEAR', 0x96=>'NEW', 0x97=>'CLOAD', 0x98=>'CSAVE',
			0x99=>'OPEN', 0x9A=>'CLOSE', 0x9B=>'LLIST', 0x9C=>'SET', 0x9D=>'RESET', 0x9E=>'CLS',
			0x9F=>'MOTOR', 0xA0=>'SOUND', 0xA1=>'AUDIO', 0xA2=>'EXEC', 0xA3=>'SKIPF', 0xA4=>'TAB(',
			0xA5=>'TO', 0xA6=>'SUB', 0xA7=>'THEN', 0xA8=>'NOT', 0xA9=>'STEP', 0xAA=>'OFF',
			0xAB=>'+', 0xAC=>'-', 0xAD=>'*', 0xAE=>'/', 0xAF=>'^', 0xB0=>'AND', 0xB1=>'OR',
			0xB2=>'>', 0xB3=>'=', 0xB4=>'<', 0xB5=>'DEL', 0xB6=>'EDIT', 0xB7=>'TRON', 0xB8=>'TROFF',
			0xB9=>'DEF', 0xBA=>'LET', 0xBB=>'LINE', 0xBC=>'PCLS', 0xBD=>'PSET', 0xBE=>'PRESET',
			0xBF=>'SCREEN', 0xC0=>'PCLEAR', 0xC1=>'COLOR', 0xC2=>'CIRCLE', 0xC3=>'PAINT',
			0xC4=>'GET', 0xC5=>'PUT', 0xC6=>'DRAW', 0xC7=>'PCOPY', 0xC8=>'PMODE', 0xC9=>'PLAY',
			0xCA=>'DLOAD', 0xCB=>'RENUM', 0xCC=>'FN', 0xCD=>'USING', 0xCE=>'DIR', 0xCF=>'DRIVE',
			0xD0=>'FIELD', 0xD1=>'FILES', 0xD2=>'KILL', 0xD3=>'LOAD', 0xD4=>'LSET', 0xD5=>'MERGE',
			0xD6=>'RENAME', 0xD7=>'RSET', 0xD8=>'SAVE', 0xD9=>'WRITE', 0xDA=>'VERIFY',
			0xDB=>'UNLOAD', 0xDC=>'DSKINI', 0xDD=>'BACKUP', 0xDE=>'COPY', 0xDF=>'DSKI$',
			0xE0=>'DSKO$', 0xE3=>'PALETTE', 0xE4=>'HSCREEN', 0xE6=>'HCLS', 0xE7=>'HCOLOR',
			0xE9=>'HCIRCLE', 0xEA=>'HLINE', 0xEB=>'HGET', 0xEC=>'HPUT', 0xED=>'HBUFF',
			0xEE=>'HPRINT', 0xF0=>'BRK', 0xF1=>'LOCATE', 0xF7=>'RGB'),
		0xFF => array(
			0x80=>'SGN', 0x81=>'INT', 0x82=>'ABS', 0x83=>'USR', 0x84=>'RND', 0x85=>'SIN',
			0x86=>'PEEK', 0x87=>'LEN', 0x88=>'STR$', 0x89=>'VAL', 0x8A=>'ASC', 0x8B=>'CHR$',
			0x8C=>'EOF', 0x8D=>'JOYSTK', 0x8E=>'LEFT$', 0x8F=>'RIGHT$', 0x90=>'MID$', 0x91=>'POINT',
			0x92=>'INKEY$', 0x93=>'MEM', 0x94=>'ATN', 0x95=>'COS', 0x96=>'TAN', 0x97=>'EXP',
			0x98=>'FIX', 0x99=>'LOG', 0x9A=>'POS', 0x9B=>'SQR', 0x9C=>'HEX$', 0x9D=>'VARPTR',
			0x9E=>'INSTR', 0x9F=>'TIMER', 0xA0=>'PPOINT', 0xA1=>'STRING$', 0xA2=>'CVN',
			0xA3=>'FREE', 0xA4=>'LOC', 0xA5=>'LOF', 0xA6=>'MKN$'));
	$coco = array(
		0 => array(
			0x80=>'TO', 0x82=>'*', 0x83=>'AND', 0x84=>'=', 0x87=>'PSET', 0x8A=>'PLAY', 0x92=>'WIDTH',
			0x93=>'PALETTE', 0x94=>'HSCREEN', 0x95=>'BRK', 0x97=>'RGB', 0xA5=>'<', 0xA8=>'-',
			0xAA=>'LINE', 0xAF=>'ATTR', 0xB1=>'OR', 0xB4=>'+', 0xB6=>'SUB', 0xBE=>'>',
			0xBF=>'PCLEAR', 0xC1=>'HCOLOR', 0xC4=>'FOR', 0xC5=>'GO', 0xC7=>'REM', 0xC8=>'HCIRCLE',
			0xC9=>'\'', 0xCA=>'HCLS', 0xCB=>'HCIRCLE', 0xCC=>'HBUFF', 0xCD=>'HLINE', 0xCE=>'HGET',
			0xCF=>'HPUT', 0xD1=>'ELSE', 0xD2=>'LOCATE', 0xD3=>'HPRINT', 0xD6=>'IF', 0xDC=>'DATA',
			0xDD=>'SOUND', 0xDF=>'THEN', 0xE0=>'ON', 0xE1=>'PRINT', 0xE2=>'INPUT', 0xE3=>'NEXT',
			0xE5=>'DIM', 0xE6=>'PRESET', 0xE7=>'READ', 0xEA=>'RETURN', 0xED=>'POKE', 0xFB=>'CLS'),
		0x9D => array(
			0xB0=>'STRING$', 0xD1=>'RND', 0xE3=>'CHR$', 0xE4=>'ASC', 0xE9=>'LEFT$', 0xED=>'INKEY$'));
	// Les jetons sans mot-clé connu sont affichés sous la forme Xnn
	for($c = 0x81; $c <= 0xFF; $c++) {
		if($c != 0x9D && !isset($coco[0][$c])) $coco[0][$c] = sprintf('X%02X', $c);
	}
	return $coco;
}

/** Décode un nombre réel au format binaire Microsoft (MBF) de 4 ou 8 octets. */
function decoderReel($octets) {
	$n = strlen($octets);
	$exposant = ord($octets[$n-1]);
	if($exposant == 0) return 0.0;
	$mantisse = (float)(ord($octets[$n-2]) | 0x80);
	for($i = $n-3; $i >= 0; $i--) $mantisse = $mantisse * 256 + ord($octets[$i]);
	$valeur = $mantisse * pow(2, $exposant - 128 - 8 * ($n-1));
	return (ord($octets[$n-2]) & 0x80) ? -$valeur : $valeur;
}

/** Affiche le source d'un fichier BASIC encodé en jetons. */
function catBasic($contenu) {
	$position = 0;
	if($contenu !== '' && ord($contenu[0]) == 0x55) $position = 0x119;
	$signature = substr($contenu, $position, 2);
	if($signature !== '' && ord($signature[0]) == 0x9D) {
		$dialecte = 'coco';
	} elseif($signature !== '' && ord($signature[0]) == 0xFF) {
		$dialecte = (strlen($signature) > 1 && ord($signature[1]) == 0x7A) ? 'gwbasic' : 'coco1';
	} else {
		echo "Signature d'encodage non reconnu\n";
		return;
	}
	$position += 3;
	$gw = $dialecte == 'gwbasic';
	$jetons = obtenirJetons($dialecte);
	$longueur = strlen($contenu);

	// Lit $n octets, ou retourne null à la fin du fichier
	$lire = function($n = 1) use ($contenu, $longueur, &$position) {
		if($position + $n > $longueur) return null;
		$octets = substr($contenu, $position, $n);
		$position += $n;
		return $octets;
	};
	// GW-BASIC est petit-boutiste, le CoCo est gros-boutiste
	$lireMot = function() use ($lire, $gw) {
		$octets = $lire(2);
		return $octets === null ? null : unpack($gw ? 'v' : 'n', $octets)[1];
	};
	$lireOctet = function() use ($lire) {
		$octet = $lire();
		return $octet === null ? null : ord($octet);
	};

	// Le premier pointeur de ligne suit l'en-tête : « FF » en GW-BASIC,
	// trois octets sur CoCo
	if($gw) $position -= 2;
	if(!$lireMot()) return;
	$numero = $lireMot();
	if($numero === null) return;
	echo $numero.' ';

	$guillemets = false;    // À l'intérieur d'une chaîne
	$commentaire = false;   // Après REM ou '
	$precedent = 0;
	while(($b = $lireOctet()) !== null) {
		if($b == 0) {
			echo "\n";
			$guillemets = $commentaire = false;
			if(!$lireMot()) break;          // Pointeur nul : fin du programme
			$numero = $lireMot();
			if($numero === null) break;
			echo $numero.' ';
		} elseif($commentaire || ($guillemets && $b != 0x22)) {
			echo chr($b);
		} elseif($b == 0x22) {
			$guillemets = !$guillemets;
			echo '"';
		} elseif($b == 0x3A) {
			// Certains mots-clés sont précédés d'un ':' qui ne s'affiche pas
			$suivant = substr($contenu, $position, 2);
			$s = $suivant === '' ? 0 : ord($suivant[0]);
			if($gw && $s == 0xA1) {
				echo 'ELSE';
				$position++;
			} elseif($gw && $suivant === "\x8F\xD9") {
				echo "'";
				$position += 2;
				$commentaire = true;
			} elseif(($dialecte == 'coco1' && ($s == 0x83 || $s == 0x84)) ||
			         ($dialecte == 'coco' && ($s == 0xC9 || $s == 0xD1))) {
				$mot = $jetons[0][$s];
				echo $mot;
				$position++;
				$commentaire = $mot == "'";
			} else {
				echo ':';
			}
		} elseif($gw && $b >= 0x11 && $b <= 0x1A) {
			echo $b - 0x11;
		} elseif($gw && ($b == 0x0B || $b == 0x0C || $b == 0x0E || $b == 0x1C)) {
			$valeur = $lireMot();
			if($valeur === null) break;
			if($b == 0x0B) echo '&O'.decoct($valeur);
			elseif($b == 0x0C) echo '&H'.strtoupper(dechex($valeur));
			else echo $valeur;
		} elseif($gw && $b == 0x0F) {
			echo $lireOctet();
		} elseif($gw && ($b == 0x1D || $b == 0x1F)) {
			$octets = $lire($b == 0x1D ? 4 : 8);
			if($octets === null) break;
			printf($b == 0x1D ? '%.7G' : '%.16G', decoderReel($octets));
		} elseif($dialecte == 'coco' && ($b == 0x0E || $b == 0x1C)) {
			$valeur = $lireMot();
			if($valeur === null) break;
			echo $valeur.' ';
		} elseif($dialecte == 'coco' && $b == 0x0F) {
			echo $lireOctet();
		} elseif($dialecte == 'coco' && $b >= 0x11 && $b <= 0x1A) {
			echo $b - 0x11;
		} elseif(isset($jetons[$b])) {
			$s = $lireOctet();
			if($s === null) break;
			echo isset($jetons[$b][$s]) ? $jetons[$b][$s] : chr($s);
		} elseif(isset($jetons[0][$b])) {
			$mot = ($dialecte == 'coco' && $b == 0x84 && $precedent == 0x3A) ? 'FOR' : $jetons[0][$b];
			echo $mot;
			$commentaire = $mot == 'REM' || $mot == "'";
			// GW-BASIC ajoute un '+' caché après WHILE
			if($gw && $b == 0xB1 && substr($contenu, $position, 1) === "\xE9") $position++;
		} else {
			echo chr($b);
		}
		$precedent = $b;
	}
}

$arguments = array_slice($argv, 1);
$langue = obtenirLangue();

if($arguments && in_array($arguments[0], array('/?', '--help', '-h', '/h', '/H'), true)) {
	afficherAide($langue);
	exit(0);
}
if($arguments && $arguments[0] === '--version') {
	echo "CAT 2.1 - Clone PHP de coreutils, linux, unix ou corail\n";
	echo "Licence MIT\n\n";
	echo "Écrit par Sylvain Maltais\n";
	exit(0);
}

$options = array(
	'-A' => array('nonimprimable', 'fin', 'tab'), '--show-all' => array('nonimprimable', 'fin', 'tab'),
	'-e' => array('nonimprimable', 'fin'), '-t' => array('nonimprimable', 'tab'),
	'-E' => array('fin'), '--show-ends' => array('fin'),
	'-v' => array('nonimprimable'), '--show-nonprinting' => array('nonimprimable'),
	'-T' => array('tab'), '--show-tabs' => array('tab'),
	'-n' => array('numero'), '--number' => array('numero'),
	'-b' => array('numeroNonVide'), '--number-nonblank' => array('numeroNonVide'),
	'-s' => array('compresser'), '--squeeze-blank' => array('compresser'),
	'-u' => array(), '--basic' => array('basic'), '--c' => array('c'), '--hex' => array('hex'),
	'--html' => array('html'), '--lower' => array('minuscule'), '--pascal' => array('pascal'),
	'--trim' => array('rogner'), '--uniq' => array('uniq'), '--upper' => array('majuscule')
);

$modes = array();
$fichiers = array();
foreach($arguments as $argument) {
	if(isset($options[$argument])) {
		foreach($options[$argument] as $mode) $modes[$mode] = true;
	} else {
		$fichiers[] = $argument;
	}
}

$etat = array('numero' => 0, 'precedente' => null);

foreach($fichiers as $fichier) {
	// Le shell développe les jokers sous Unix, mais pas sous Windows
	if(file_exists($fichier)) $noms = array($fichier);
	elseif(strpbrk($fichier, '*?') !== false) $noms = glob($fichier);
	else $noms = array();
	if(!$noms) {
		echo 'cat: '.$fichier.($langue == 'en' ? ': No such file or directory' :
		     ': Aucune correspondance de fichier ou de répertoire.')."\n";
		exit(2);
	}
	foreach($noms as $nom) {
		$flux = is_dir($nom) ? false : @fopen($nom, 'rb');
		if($flux === false) {
			echo 'cat: '.$fichier.($langue == 'en' ? ': Unable to read file' :
			     ': Impossible de lire le fichier')."\n";
			exit(1);
		}
		if(isset($modes['basic'])) {
			catBasic((string)stream_get_contents($flux));
		} else {
			$etat['numero'] = 0;
			traiterFlux($flux, $modes, $etat);
		}
		fclose($flux);
	}
}

if(!$fichiers) traiterFlux(STDIN, $modes, $etat);
?>

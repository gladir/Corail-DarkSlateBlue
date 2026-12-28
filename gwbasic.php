<?php
 /*
  @name: gwbasic.php
  @author: Sylvain Maltais (support@gladir.com)
  @created: 2026
  @website(https://www.gladir.com/corail-darkslateblue)
  @abstract(Target: PHP)
 */

const VERSION = '0.83';
const MAX_LINE = 2000;
const MAX_FILE = 15;
const MAX_DIM = 8;
const MAX_FOR = 32;
const MAX_GOSUB = 100;
const MAX_WHILE = 32;
const MAX_PARM = 8;
const MAX_NUM = 1.701411834604692E+38;

// Table des mots réservés : les index 1 à 116 correspondent aux jetons $81 à
// $F4 du GW-BASIC, 128 à 164 aux jetons $FF81 à $FFA5, 165 à 204 aux jetons
// $FE81 à $FEA8 et 205 à 215 aux jetons $FD81 à $FD8B.
const KW = array(1 =>
 'END', 'FOR', 'NEXT', 'DATA', 'INPUT', 'DIM', 'READ', 'LET', 'GOTO', 'RUN', 'IF', 'RESTORE',
 'GOSUB', 'RETURN', 'REM', 'STOP', 'PRINT', 'CLEAR', 'LIST', 'NEW', 'ON', 'WAIT', 'DEF', 'POKE',
 'CONT', '', '', 'OUT', 'LPRINT', 'LLIST', '', 'WIDTH', 'ELSE', 'TRON', 'TROFF', 'SWAP',
 'ERASE', 'EDIT', 'ERROR', 'RESUME', 'DELETE', 'AUTO', 'RENUM', 'DEFSTR', 'DEFINT', 'DEFSNG',
 'DEFDBL', 'LINE', 'WHILE', 'WEND', 'CALL', '', '', '', 'WRITE', 'OPTION', 'RANDOMIZE', 'OPEN',
 'CLOSE', 'LOAD', 'MERGE', 'SAVE', 'COLOR', 'CLS', 'MOTOR', 'BSAVE', 'BLOAD', 'SOUND', 'BEEP',
 'PSET', 'PRESET', 'SCREEN', 'KEY', 'LOCATE', '', 'TO', 'THEN', 'TAB(', 'STEP', 'USR', 'FN',
 'SPC(', 'NOT', 'ERL', 'ERR', 'STRING$', 'USING', 'INSTR', '', 'VARPTR', 'CSRLIN', 'POINT',
 'OFF', 'INKEY$', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'AND', 'OR',
 'XOR', 'EQV', 'IMP', 'MOD', '', 'HELP', 'SLEEP', 'CAT', 'CLR', 'LTRIM$', 'RTRIM$', 'TRIM$', '',
 '', '', '', 'LEFT$', 'RIGHT$', 'MID$', 'SGN', 'INT', 'ABS', 'SQR', 'RND', 'SIN', 'LOG', 'EXP',
 'COS', 'TAN', 'ATN', 'FRE', 'INP', 'POS', 'LEN', 'STR$', 'VAL', 'ASC', 'CHR$', 'PEEK',
 'SPACE$', 'OCT$', 'HEX$', 'LPOS', 'CINT', 'CSNG', 'CDBL', 'FIX', 'PEN', 'STICK', 'STRIG',
 'EOF', 'LOC', 'LOF', 'FILES', 'FIELD', 'SYSTEM', 'NAME', 'LSET', 'RSET', 'KILL', 'PUT', 'GET',
 'RESET', 'COMMON', 'CHAIN', 'DATE$', 'TIME$', 'PAINT', 'COM', 'CIRCLE', 'DRAW', 'PLAY',
 'TIMER', 'ERDEV', 'IOCTL', 'CHDIR', 'MKDIR', 'RMDIR', 'SHELL', 'ENVIRON', 'VIEW', 'WINDOW',
 'PMAP', 'PALETTE', 'LCOPY', 'CALLS', '', '', '', 'PCOPY', '', 'LOCK', 'UNLOCK', 'CVI', 'CVS',
 'CVD', 'MKI$', 'MKS$', 'MKD$', '', '', '', '', 'EXTERR');

// Messages d'erreur (numéros identiques à ceux du GW-BASIC)
const ERRMSG = array(1 =>
 'NEXT sans FOR', 'Erreur de syntaxe', 'RETURN sans GOSUB', 'Plus de DATA',
 'Appel de fonction illégal', 'Dépassement de capacité', 'Mémoire insuffisante',
 'Numéro de ligne indéfini', 'Indice hors limites', 'Définition en double', 'Division par zéro',
 'Illégal en mode direct', 'Types incompatibles', 'Plus d\'espace pour les chaînes',
 'Chaîne trop longue', 'Formule de chaîne trop complexe', 'Impossible de continuer',
 'Fonction utilisateur non définie', 'Pas de RESUME', 'RESUME sans erreur', '',
 'Opérande manquant', 'Débordement du tampon de ligne', 'Délai du périphérique dépassé',
 'Défaillance du périphérique', 'FOR sans NEXT', 'Plus de papier', '', 'WHILE sans WEND',
 'WEND sans WHILE', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '',
 'Débordement de FIELD', 'Erreur interne', 'Mauvais numéro de fichier', 'Fichier introuvable',
 'Mauvais mode de fichier', 'Fichier déjà ouvert', '', 'Erreur d\'E/S du périphérique',
 'Le fichier existe déjà', '', '', 'Disque plein', 'Lecture au-delà de la fin',
 'Mauvais numéro d\'enregistrement', 'Mauvais nom de fichier', '',
 'Instruction directe dans le fichier', 'Trop de fichiers', 'Périphérique non disponible',
 'Débordement du tampon de communication', 'Permission refusée', 'Disque pas prêt',
 'Erreur de support du disque', 'Fonction avancée', 'Renommage entre disques',
 'Erreur d\'accès chemin/fichier', 'Chemin introuvable');

const kEND=1, kFOR=2, kNEXT=3, kDATA=4, kINPUT=5, kDIM=6, kREAD=7, kLET=8, kGOTO=9, kRUN=10,
 kIF=11, kRESTORE=12, kGOSUB=13, kRETURN=14, kREM=15, kSTOP=16, kPRINT=17, kCLEAR=18,
 kLIST=19, kNEW=20, kON=21, kWAIT=22, kDEF=23, kPOKE=24, kCONT=25, kOUT=28, kLPRINT=29,
 kLLIST=30, kWIDTH=32, kELSE=33, kTRON=34, kTROFF=35, kSWAP=36, kERASE=37, kEDIT=38,
 kERROR=39, kRESUME=40, kDELETE=41, kAUTO=42, kRENUM=43, kDEFSTR=44, kDEFDBL=47,
 kLINE=48, kWHILE=49, kWEND=50, kCALL=51, kWRITE=55, kOPTION=56, kRANDOMIZE=57, kOPEN=58,
 kCLOSE=59, kLOAD=60, kMERGE=61, kSAVE=62, kCOLOR=63, kCLS=64, kMOTOR=65, kBSAVE=66,
 kBLOAD=67, kSOUND=68, kBEEP=69, kPSET=70, kPRESET=71, kSCREEN=72, kKEY=73, kLOCATE=74,
 kTO=76, kTHEN=77, kTAB=78, kSTEP=79, kUSR=80, kFN=81, kSPC=82, kNOT=83, kERL=84, kERR=85,
 kSTRING=86, kUSING=87, kINSTR=88, kVARPTR=90, kCSRLIN=91, kPOINT=92, kOFF=93,
 kINKEY=94, kAND=110, kOR=111, kXOR=112, kEQV=113, kIMP=114, kMOD=115, kHELP=117,
 kSLEEP=118, kCAT=119, kCLR=120, kLTRIM=121, kTRIM=123, kLEFT=128, kRIGHT=129, kMID=130,
 kRND=135, kFRE=142, kLEN=145, kVAL=147, kPEN=159, kSTRIG=161, kHEX=153, kFILES=165,
 kFIELD=166, kSYSTEM=167, kNAME=168, kLSET=169, kRSET=170, kKILL=171, kPUT=172, kGET=173,
 kRESET=174, kCOMMON=175, kCHAIN=176, kDATE=177, kTIME=178, kPAINT=179, kCOM=180,
 kCIRCLE=181, kDRAW=182, kPLAY=183, kTIMER=184, kERDEV=185, kIOCTL=186, kCHDIR=187,
 kMKDIR=188, kRMDIR=189, kSHELL=190, kENVIRON=191, kVIEW=192, kWINDOW=193, kPMAP=194,
 kPALETTE=195, kLCOPY=196, kCALLS=197, kPCOPY=201, kLOCK=203, kUNLOCK=204, kCVI=205,
 kMKI=208, kEXTERR=215;

const MSG_BREAK = 'Interrompu';
const MSG_AT_LINE = ' à la ligne ';

/** Erreur BASIC : le code de l'exception est le numéro d'erreur. */
class GwError extends Exception {}

/** Fin de l'entrée clavier : on quitte l'interpréteur. */
class GwExit extends Exception {}

/** Ensemble de valeurs adressables (variables simples ou tableau). */
class Store {
	public $d = array();
	public $type = '!';        // Tableaux seulement
	public $dim = array();     // Tableaux seulement
	public $count = 0;         // Tableaux seulement
}

/** Référence à une variable ou à un élément de tableau. */
class Ref {
	public $s, $k, $t;

	function __construct(Store $s, $k, $t) {
		$this->s = $s;
		$this->k = $k;
		$this->t = $t;
	}

	function get() {
		if(isset($this->s->d[$this->k])) return $this->s->d[$this->k];
		return $this->t == '$' ? '' : 0;
	}

	function set($v) { $this->s->d[$this->k] = $v; }

	function id() { return spl_object_id($this->s).':'.$this->k; }
}

class GwBasic {
	// Programme : liste triée de array(numéro, texte en jetons)
	private $prog = array();
	private $currLine = '', $directLine = '', $editBuf = '';
	private $currPos = 0, $currLinePtr = 0, $stmtPtr = 0, $stmtPos = 0;
	private $forceLine = -1, $errNum = 0, $errLin = 0, $onErrLine = 0;
	private $inHandler = false, $resPtr = 0, $resPos = 0;
	private $jumped = false, $stopExec = false, $terminated = false, $tron = false;
	private $keyFunction = false, $breakFlag = false;
	private $contOk = false, $contJump = false, $contPtr = 0, $contPos = 0;
	// Accumulateur : type (%, !, #, $), valeur numérique et chaîne
	private $vt = '!', $vn = 0, $vs = '';
	private $vars, $arrays = array(), $fns = array(), $defT = array();
	private $optBase = 0, $fnDepth = 0, $evDepth = 0;
	private $forStk = array(), $gosubStk = array(), $whileStk = array();
	private $dataPtr = 1, $dataPos = 0, $dataLine = 0, $dataIn = false;
	private $rndX = 0;
	private $outF = 0, $lpCol = 0;
	private $files = array(), $fields = array();
	private $keyBuf = '';
	private $fileName = '';
	private $keyList = array();
	private $autoLine = 10, $autoStep = 10, $isAuto = false, $isEdit = false, $showOk = true;
	private $defSeg = 0, $mem = array();
	private $pollCnt = 0;
	private $pOct = 4, $pLen = 4, $pTempo = 120, $pStyle = 7;
	private $evLine = array(), $evSt = array(), $evPend = array();
	private $timerInt = 1, $timerRef = 0;
	private $commonStr = ',';
	private $env = array();
	private $usrDef = 0, $varPtrs = array(), $ptrKeys = array();
	// Écran texte
	private $scrW = 80, $vTop = 1, $vBot = 24, $row = 1, $col = 0;
	private $ttyIn, $ttyOut, $raw = false, $sttySaved = null, $eofCount = 0;
	// Écran graphique
	private $inGraph = false, $gMode = 0, $gw = 640, $gh = 200, $glx = 0, $gly = 0;
	private $gCol = 0, $gRow = 0, $gFore = 15, $gBack = 0;
	private $pix = array(), $gText = array(), $palette = array();
	private $gDirty = false, $gLast = 0;
	private $viewOn = false, $winOn = false, $winScr = false;
	private $vx1 = 0, $vy1 = 0, $vx2 = 0, $vy2 = 0, $vox = 0, $voy = 0;
	private $wx1 = 0, $wy1 = 0, $wx2 = 1, $wy2 = 1;

	function __construct() {
		$this->vars = new Store();
		$this->ttyIn = function_exists('stream_isatty') && @stream_isatty(STDIN);
		$this->ttyOut = function_exists('stream_isatty') && @stream_isatty(STDOUT);
		$this->keyList = array(1 => 'LIST ', "RUN\r", 'LOAD"', 'SAVE"', "CONT\r", ',"LPT1',
		                       "TRON\r", "TROFF\r", 'KEY ', 'SCREEN');
		$this->clearAll();
	}

	// ----- Utilitaires ---------------------------------------------------------

	private function err($n) { throw new GwError('', $n); }
	private function synErr() { $this->err(2); }

	private static function rep($c, $n) {
		return str_repeat($c, max(0, min(255, (int)$n)));
	}

	private static function lt($s) { return ltrim($s, " \t"); }
	private static function rt($s) { return rtrim($s, " \t"); }

	private static function copy($s, $start, $len = 255) {
		if($start < 1) $start = 1;
		return (string)substr($s, $start - 1, max(0, $len));
	}

	private static function roundI($x) {
		if($x > 9.0E18) return PHP_INT_MAX;
		if($x < -9.0E18) return PHP_INT_MIN;
		return $x >= 0 ? (int)($x + 0.5) : -(int)(0.5 - $x);
	}

	private static function sng($x) { return unpack('f', pack('f', $x))[1]; }

	private function cint($x) {
		if($x <= -32768.5 || $x >= 32767.5) $this->err(6);
		return self::roundI($x);
	}

	private static function word($x) { return self::roundI($x) & 0xFFFF; }

	// ----- Analyse du texte de la ligne courante --------------------------------

	private function cur() {
		return isset($this->currLine[$this->currPos]) ? $this->currLine[$this->currPos] : "\0";
	}

	private function skipSp() {
		while(isset($this->currLine[$this->currPos]) &&
		      ($this->currLine[$this->currPos] === ' ' || $this->currLine[$this->currPos] === "\t")) {
			$this->currPos++;
		}
	}

	private function nextCh() {
		$this->skipSp();
		return $this->cur();
	}

	private function tokAt($p) {
		if(!isset($this->currLine[$p])) return 0;
		$c = ord($this->currLine[$p]);
		if($c == 0xFF) return isset($this->currLine[$p+1]) ? ord($this->currLine[$p+1]) : 0;
		return $c >= 0x81 ? $c - 0x80 : 0;
	}

	private function peekTok() {
		$this->skipSp();
		return $this->tokAt($this->currPos);
	}

	private function skipTok() { $this->currPos += $this->cur() === "\xFF" ? 2 : 1; }

	private function acceptTok($t) {
		if($this->peekTok() != $t) return false;
		$this->skipTok();
		return true;
	}

	private function expectTok($t) { if(!$this->acceptTok($t)) $this->synErr(); }

	private function accept($c) {
		if($this->nextCh() !== $c) return false;
		$this->currPos++;
		return true;
	}

	private function expect($c) { if(!$this->accept($c)) $this->synErr(); }

	private function isDigit() { return ctype_digit($this->nextCh()); }
	private static function isAlpha($c) { return $c >= 'A' && $c <= 'Z'; }
	private static function isName($c) { return self::isAlpha($c) || ($c >= '0' && $c <= '9') || $c === '.'; }

	private function endOfStmt() {
		$c = $this->nextCh();
		return $c === "\0" || $c === ':' || $c === "'" || $this->tokAt($this->currPos) == kELSE;
	}

	private static function tokStr($k) {
		return $k <= 126 ? chr(0x80 + $k) : "\xFF".chr($k);
	}

	private function skipString() {
		do $this->currPos++;
		while(isset($this->currLine[$this->currPos]) && $this->currLine[$this->currPos] !== '"');
		$this->currPos++;
	}

	/** Avance jusqu'à la fin d'un DATA (':' hors guillemets). */
	private function skipData() {
		$q = false;
		while(isset($this->currLine[$this->currPos])) {
			$c = $this->currLine[$this->currPos];
			if($c === '"') $q = !$q;
			elseif($c === ':' && !$q) return;
			$this->currPos++;
		}
	}

	/** Avance jusqu'à la fin de l'instruction courante. */
	private function skipStmt() {
		while(isset($this->currLine[$this->currPos])) {
			$c = $this->currLine[$this->currPos];
			if($c === '"') $this->skipString();
			elseif($c === ':' || $c === "'" || $this->tokAt($this->currPos) == kELSE) return;
			else $this->currPos += $c === "\xFF" ? 2 : 1;
		}
	}

	/** Lecture d'un nom de variable, avec son suffixe de type. */
	private function readName() {
		$k = '';
		$this->skipSp();
		while(self::isName($c = $this->cur())) {
			if(strlen($k) < 40) $k .= $c;
			$this->currPos++;
		}
		$t = $this->cur();
		if($t === '%' || $t === '!' || $t === '#' || $t === '$') $this->currPos++;
		else $t = isset($this->defT[$k[0]]) ? $this->defT[$k[0]] : '!';
		return $k.$t;
	}

	private function parseLineNum() {
		if(!$this->isDigit()) $this->synErr();
		$l = 0;
		while(ctype_digit($c = $this->cur())) {
			if($l < 100000) $l = $l * 10 + (int)$c;
			$this->currPos++;
		}
		if($l > 65529) $this->synErr();
		return $l;
	}

	private function readWord() {
		$k = '';
		$this->skipSp();
		while(self::isAlpha($c = $this->cur())) {
			$k .= $c;
			$this->currPos++;
		}
		return $k;
	}

	// ----- Liste des lignes du programme ----------------------------------------

	/** Retourne array(trouvée, position à partir de 1). */
	private function findLine($n) {
		$l = 0;
		$h = count($this->prog) - 1;
		while($l <= $h) {
			$m = ($l + $h) >> 1;
			if($this->prog[$m][0] == $n) return array(true, $m + 1);
			if($this->prog[$m][0] < $n) $l = $m + 1;
			else $h = $m - 1;
		}
		return array(false, $l + 1);
	}

	private function storeLine($n, $text) {
		list($found, $i) = $this->findLine($n);
		if($found) array_splice($this->prog, $i - 1, 1);
		if($text === '') return;
		if(count($this->prog) >= MAX_LINE) $this->err(7);
		array_splice($this->prog, $i - 1, 0, array(array($n, $text)));
	}

	private function loadLine($p) {
		if($p == 0) $this->currLine = $this->directLine;
		else $this->currLine = isset($this->prog[$p-1]) ? $this->prog[$p-1][1] : '';
		$this->currLinePtr = $p;
	}

	// ----- Conversion en jetons (comme le « cruncher » du GW-BASIC) -------------

	private static function upAt($s, $i) { return isset($s[$i]) ? strtoupper($s[$i]) : "\0"; }

	/** Retourne array(jeton, longueur) du mot réservé à la position $i. */
	private static function matchKW($s, $i) {
		$len = strlen($s);
		if($i + 4 < $len && self::upAt($s, $i) == 'G' && self::upAt($s, $i+1) == 'O' && $s[$i+2] === ' ') {
			$j = $i + 2;
			while($j + 1 < $len && $s[$j] === ' ') $j++;
			$c = self::upAt($s, $j+1);
			if(self::upAt($s, $j) == 'T' && $c == 'O') return array(kGOTO, $j + 2 - $i);
			if(self::upAt($s, $j) == 'S' && $c == 'U' && self::upAt($s, $j+2) == 'B') {
				return array(kGOSUB, $j + 3 - $i);
			}
		}
		foreach(KW as $k => $word) {
			$n = strlen($word);
			if($n == 0 || $i + $n > $len || substr_compare($s, $word, $i, $n, true) != 0) continue;
			if($word[$n-1] == '(' || $k == kFN || $k == kUSR || $i + $n >= $len ||
			   !self::isName(self::upAt($s, $i + $n))) {
				return array($k, $n);
			}
		}
		return array(0, 0);
	}

	private static function crunch($s) {
		$r = '';
		$i = 0;
		$len = strlen($s);
		$inQ = $lit = $dataM = false;
		while($i < $len) {
			$c = $s[$i];
			$u = strtoupper($c);
			if($lit) $r .= $c;
			elseif($c === '"') { $inQ = !$inQ; $r .= $c; }
			elseif($inQ) $r .= $c;
			elseif($dataM) { $r .= $c; if($c === ':') $dataM = false; }
			elseif($c === "'") { $lit = true; $r .= $c; }
			elseif($c === '?') $r .= self::tokStr(kPRINT);
			elseif(self::isAlpha($u)) {
				list($k, $l) = self::matchKW($s, $i);
				if($k > 0) {
					$r .= self::tokStr($k);
					$i += $l;
					if($k == kREM) $lit = true;
					if($k == kDATA) $dataM = true;
					continue;
				}
				while($i < $len && self::isName(strtoupper($s[$i]))) $r .= strtoupper($s[$i++]);
				continue;
			} elseif(ctype_digit($c) || $c === '.') {
				while($i < $len && (ctype_digit($s[$i]) || $s[$i] === '.')) $r .= $s[$i++];
				$e = self::upAt($s, $i);
				if($i + 1 < $len && ($e == 'E' || $e == 'D') && strpos('0123456789+-', $s[$i+1]) !== false) {
					$r .= $e.$s[$i+1];
					$i += 2;
					while($i < $len && ctype_digit($s[$i])) $r .= $s[$i++];
				}
				continue;
			} elseif($c === '&') {
				$r .= $c;
				$i++;
				while($i < $len && strpos('0123456789ABCDEFHO', strtoupper($s[$i])) !== false) {
					$r .= strtoupper($s[$i++]);
				}
				continue;
			} elseif(ord($c) < 0x80) $r .= $c;
			$i++;
		}
		return substr($r, 0, 255);
	}

	/** Conversion inverse, pour LIST et SAVE. */
	private static function detok($s) {
		$r = '';
		$len = strlen($s);
		$inQ = $lit = $dataM = false;
		for($i = 0; $i < $len; $i++) {
			$c = $s[$i];
			if($lit) $r .= $c;
			elseif($c === '"') { $inQ = !$inQ; $r .= $c; }
			elseif($inQ) $r .= $c;
			elseif($dataM) { $r .= $c; if($c === ':') $dataM = false; }
			elseif($c === "'") { $lit = true; $r .= $c; }
			elseif(ord($c) >= 0x81) {
				if($c === "\xFF") $t = ++$i < $len ? ord($s[$i]) : 0;
				else $t = ord($c) - 0x80;
				if(isset(KW[$t])) $r .= KW[$t];
				if($t == kREM) $lit = true;
				if($t == kDATA) $dataM = true;
			} else $r .= $c;
		}
		return $r;
	}

	// ----- Écran ----------------------------------------------------------------

	/** Convertit les octets de la page de code 437 (programmes DOS) en UTF-8. */
	private static function toUtf8($s) {
		static $table = null;
		if(preg_match('//u', $s)) return $s;
		if($table === null) {
			preg_match_all('/./u', 'ÇüéâäàåçêëèïîìÄÅÉæÆôöòûùÿÖÜ¢£¥₧ƒáíóúñÑªº¿⌐¬½¼¡«»░▒▓│┤╡╢╖╕╣║╗╝╜╛┐'.
				'└┴┬├─┼╞╟╚╔╩╦╠═╬╧╨╤╥╙╘╒╓╫╪┘┌█▄▌▐▀αßΓπΣσµτΦΘΩδ∞φε∩≡±≥≤⌠⌡÷≈°∙·√ⁿ²■ ', $m);
			$table = array();
			foreach($m[0] as $i => $c) $table[chr(128 + $i)] = $c;
		}
		return strtr($s, $table);
	}

	private function ansi($code) { if($this->ttyOut) echo "\033[".$code; }

	/** Écrit du texte sur l'écran en suivant la position du curseur. */
	private function write($s) {
		if($s === '') return;
		echo self::toUtf8($s);
		$n = preg_match('//u', $s) ? preg_match_all('/[^\x00-\x1F]/u', $s) : strlen($s);
		$this->col += $n;
		while($this->col > $this->scrW) {
			$this->col -= $this->scrW;
			$this->row = min($this->row + 1, $this->vBot);
		}
	}

	private function newLine() {
		echo "\n";
		$this->col = 0;
		$this->row = min($this->row + 1, $this->vBot);
	}

	private function grNewLine() {
		$this->gCol = 0;
		if($this->gRow < 23) $this->gRow++;
	}

	private function grOut($s) {
		$n = strlen($s);
		for($i = 0; $i < $n; $i++) {
			if($s[$i] === "\r") $this->grNewLine();
			elseif($s[$i] >= ' ') {
				if($this->gCol >= $this->scrW) $this->grNewLine();
				$this->gText[$this->gRow][$this->gCol] = array($s[$i], $this->gFore);
				$this->gCol++;
			}
		}
		$this->gDirty = true;
	}

	/** En mode graphique sur un terminal, le texte fait partie de l'image. */
	private function graphText() { return $this->inGraph && $this->ttyOut; }

	private function outS($s) {
		if($this->outF == 0) {
			if($this->graphText()) $this->grOut($s);
			else $this->write($s);
		} elseif($this->outF == -1) {
			@file_put_contents('LPT1.TXT', $s, FILE_APPEND);
			$this->lpCol += strlen($s);
		} else {
			$f = &$this->files[$this->outF];
			if(@fwrite($f['h'], $s) === false) $this->err(57);
			$f['col'] += strlen($s);
			$f['cnt'] += strlen($s);
		}
	}

	private function outLn() {
		if($this->outF == 0) {
			if($this->graphText()) $this->grNewLine();
			else $this->newLine();
		} elseif($this->outF == -1) {
			@file_put_contents('LPT1.TXT', PHP_EOL, FILE_APPEND);
			$this->lpCol = 0;
		} else {
			if(@fwrite($this->files[$this->outF]['h'], PHP_EOL) === false) $this->err(57);
			$this->files[$this->outF]['col'] = 0;
		}
	}

	private function outCol() {
		if($this->outF == 0) return $this->graphText() ? $this->gCol : $this->col;
		if($this->outF == -1) return $this->lpCol;
		return $this->files[$this->outF]['col'];
	}

	private function outWidth() {
		if($this->outF == 0) return $this->scrW;
		return $this->outF == -1 ? 80 : 255;
	}

	private static function errText($n) {
		return isset(ERRMSG[$n]) && ERRMSG[$n] !== '' ? ERRMSG[$n] : 'Erreur non imprimable';
	}

	private function screenMsg($s) {
		$this->outF = 0;
		if($this->outCol() > 0) $this->outLn();
		$this->outS($s);
		$this->outLn();
	}

	/** Division par zéro et dépassement : un message, puis l'exécution continue. */
	private function softErr($n) {
		if($this->onErrLine != 0 && !$this->inHandler) $this->err($n);
		$f = $this->outF;
		$this->screenMsg(self::errText($n));
		$this->outF = $f;
	}

	private function showFunctionKey() {
		if($this->inGraph || !$this->ttyOut) return;
		echo "\0337\033[25;1H\033[2K";
		if($this->keyFunction) {
			$n = intdiv($this->scrW, 8);
			for($i = 1; $i <= $n; $i++) {
				$temp = substr(str_replace("\r", '', $this->keyList[$i]), 0, 6);
				echo "\033[0m".($i % 10)."\033[7m".$temp."\033[0m";
				if($i < $n) echo self::rep(' ', 7 - strlen($temp));
			}
		}
		echo "\0338";
	}

	private function clearScreen() {
		$this->ansi('2J');
		$this->ansi($this->vTop.';1H');
		if(!$this->ttyOut && $this->col > 0) echo "\n";
		$this->row = $this->vTop;
		$this->col = 0;
	}

	// ----- Image du mode graphique ----------------------------------------------

	private function viewRect() {
		if($this->viewOn) return array($this->vx1, $this->vy1, $this->vx2, $this->vy2);
		return array(0, 0, $this->gw - 1, $this->gh - 1);
	}

	// Les coordonnées des fonctions suivantes sont relatives à la fenêtre VIEW
	private function putPixel($x, $y, $c) {
		list($x1, $y1, $x2, $y2) = $this->viewRect();
		$x += $x1;
		$y += $y1;
		if($x < $x1 || $y < $y1 || $x > $x2 || $y > $y2) return;
		$this->pix[$y * $this->gw + $x] = $c;
		$this->gDirty = true;
	}

	private function getPixel($x, $y) {
		list($x1, $y1) = $this->viewRect();
		$x += $x1;
		$y += $y1;
		if($x < 0 || $y < 0 || $x >= $this->gw || $y >= $this->gh) return 0;
		return isset($this->pix[$y * $this->gw + $x]) ? $this->pix[$y * $this->gw + $x] : 0;
	}

	private function bar($x1, $y1, $x2, $y2, $c) {
		$x1 = max($x1, -$this->gw); $y1 = max($y1, -$this->gh);
		$x2 = min($x2, 2 * $this->gw); $y2 = min($y2, 2 * $this->gh);
		for($y = $y1; $y <= $y2; $y++) {
			for($x = $x1; $x <= $x2; $x++) $this->putPixel($x, $y, $c);
		}
	}

	private function line($x1, $y1, $x2, $y2, $c) {
		$dx = abs($x2 - $x1);
		$dy = -abs($y2 - $y1);
		$sx = $x1 < $x2 ? 1 : -1;
		$sy = $y1 < $y2 ? 1 : -1;
		$e = $dx + $dy;
		for($guard = 0; $guard < 200000; $guard++) {
			$this->putPixel($x1, $y1, $c);
			if($x1 == $x2 && $y1 == $y2) break;
			$e2 = 2 * $e;
			if($e2 >= $dy) { $e += $dy; $x1 += $sx; }
			if($e2 <= $dx) { $e += $dx; $y1 += $sy; }
		}
	}

	private function rectangle($x1, $y1, $x2, $y2, $c) {
		$this->line($x1, $y1, $x2, $y1, $c);
		$this->line($x2, $y1, $x2, $y2, $c);
		$this->line($x2, $y2, $x1, $y2, $c);
		$this->line($x1, $y2, $x1, $y1, $c);
	}

	private function ellipse($x, $y, $a1, $a2, $rx, $ry, $c) {
		if($a2 < $a1) $a2 += 360;
		$steps = max(8, min(4000, (int)(($rx + $ry) * ($a2 - $a1) / 45)));
		$px = null;
		$py = null;
		for($i = 0; $i <= $steps; $i++) {
			$t = deg2rad($a1 + ($a2 - $a1) * $i / $steps);
			$nx = self::roundI($x + $rx * cos($t));
			$ny = self::roundI($y - $ry * sin($t));
			if($px === null) $this->putPixel($nx, $ny, $c);
			else $this->line($px, $py, $nx, $ny, $c);
			$px = $nx;
			$py = $ny;
		}
	}

	/** Couleur RVB d'une des 64 couleurs EGA. */
	private static function egaColor($v) {
		$r = (($v >> 2) & 1) * 170 + (($v >> 5) & 1) * 85;
		$g = (($v >> 1) & 1) * 170 + (($v >> 4) & 1) * 85;
		$b = ($v & 1) * 170 + (($v >> 3) & 1) * 85;
		return "$r;$g;$b";
	}

	private function resetPalette() {
		$this->palette = array(0, 1, 2, 3, 4, 5, 20, 7, 56, 57, 58, 59, 60, 61, 62, 63);
	}

	/**
	 * Affiche l'écran graphique dans le terminal : 80 colonnes sur 25 lignes,
	 * deux points par caractère (demi-blocs, couleurs 24 bits).
	 */
	private function renderGraph() {
		if(!$this->inGraph || !$this->ttyOut || !$this->gDirty) return;
		$this->gDirty = false;
		$this->gLast = microtime(true);
		$bw = intdiv($this->gw, 80);
		$bh = $this->gh / 50;
		$sub = array();
		foreach($this->pix as $p => $c) {
			if($c == 0) continue;
			$sx = intdiv($p % $this->gw, $bw);
			$sy = (int)(intdiv($p, $this->gw) / $bh);
			$sub[$sy][$sx][$c] = isset($sub[$sy][$sx][$c]) ? $sub[$sy][$sx][$c] + 1 : 1;
		}
		// La couleur la plus fréquente du bloc, pour conserver les traits fins
		$color = function($x, $y) use ($sub) {
			if(!isset($sub[$y][$x])) return self::egaColor($this->palette[$this->gBack & 15]);
			$best = array_keys($sub[$y][$x], max($sub[$y][$x]));
			return self::egaColor($this->palette[$best[0]]);
		};
		$out = '';
		$textW = max(1, intdiv(80, $this->scrW));
		// Chaque rangée est positionnée : aucun saut de ligne, donc aucun défilement
		for($row = 0; $row < 25; $row++) {
			$out .= "\033[".($row + 1).";1H";
			for($x = 0; $x < 80; $x++) {
				$cell = intdiv($x, $textW);
				if(isset($this->gText[$row][$cell])) {
					if($x % $textW == 0) {
						$t = $this->gText[$row][$cell];
						$out .= "\033[48;2;".self::egaColor($this->palette[$this->gBack & 15]).
						        ";38;2;".self::egaColor($this->palette[$t[1] & 15])."m".
						        str_pad(self::toUtf8($t[0]), strlen(self::toUtf8($t[0])) + $textW - 1);
					}
					continue;
				}
				$out .= "\033[38;2;".$color($x, 2*$row).";48;2;".$color($x, 2*$row+1)."m▀";
			}
			$out .= "\033[0m";
		}
		// Le curseur est placé là où le texte suivant sera écrit
		echo $out."\033[".($this->gRow + 1).';'.($this->gCol * $textW + 1).'H';
	}

	// ----- Clavier ----------------------------------------------------------------

	/** Lecture touche par touche : disponible seulement avec « stty » (Unix). */
	private function rawMode($on) {
		if(!$this->ttyIn || DIRECTORY_SEPARATOR != '/' || $on == $this->raw) return;
		if(!function_exists('shell_exec')) return;
		if($this->sttySaved === null) $this->sttySaved = trim((string)@shell_exec('stty -g 2>/dev/null'));
		if($this->sttySaved === '') return;
		@shell_exec($on ? 'stty -icanon -echo min 1 2>/dev/null'
		                : 'stty '.escapeshellarg($this->sttySaved).' 2>/dev/null');
		$this->raw = $on;
	}

	function restoreTerminal() {
		$this->rawMode(false);
		if($this->ttyOut) echo "\033[0m";
	}

	function interrupt() { $this->breakFlag = true; }

	private static function inputReady($microseconds) {
		$r = array(STDIN);
		$w = $e = null;
		return @stream_select($r, $w, $e, 0, $microseconds) > 0;
	}

	/** Convertit les séquences d'un terminal en touches étendues du PC. */
	private static function mapKeys($s) {
		$keys = array("\033[A" => "\0H", "\033[B" => "\0P", "\033[C" => "\0M", "\033[D" => "\0K",
			"\033[H" => "\0G", "\033[F" => "\0O", "\033[2~" => "\0R", "\033[3~" => "\0S",
			"\033OP" => "\0;", "\033OQ" => "\0<", "\033OR" => "\0=", "\033OS" => "\0>",
			"\033[15~" => "\0?", "\033[17~" => "\0@", "\033[18~" => "\0A", "\033[19~" => "\0B",
			"\033[20~" => "\0C", "\033[21~" => "\0D", "\n" => "\r", "\x7F" => "\x08");
		return strtr($s, $keys);
	}

	private function pollKey() {
		if(!$this->raw || !self::inputReady(0)) return;
		$s = self::mapKeys((string)fread(STDIN, 64));
		$n = strlen($s);
		$fkeys = array(72 => 11, 75 => 12, 77 => 13, 80 => 14);
		for($i = 0; $i < $n; $i++) {
			$c = $s[$i];
			$e = '';
			$k = 0;
			if($c === "\0" && $i + 1 < $n) {
				$e = $s[++$i];
				$o = ord($e);
				if($o >= 59 && $o <= 68) $k = $o - 58;
				elseif(isset($fkeys[$o])) $k = $fkeys[$o];
			}
			if($k > 0 && !empty($this->evSt[$k])) $this->evPend[$k] = true;
			elseif($c === "\x03") $this->breakFlag = true;
			elseif(strlen($this->keyBuf) < 18) $this->keyBuf .= $c.$e;
		}
	}

	private function inkey() {
		if($this->ttyIn) {
			$this->rawMode(true);
			$this->pollKey();
			if($this->inGraph && microtime(true) - $this->gLast > 0.1) $this->renderGraph();
			if($this->keyBuf === '') usleep(1000);
		} elseif($this->keyBuf === '') {
			$c = fgetc(STDIN);
			if($c === false) {
				// Évite une boucle sans fin quand l'entrée redirigée est épuisée
				if(++$this->eofCount > 10000) throw new GwExit();
			} else $this->keyBuf = $c === "\n" ? "\r" : $c;
		}
		if($this->keyBuf === '') return '';
		$n = $this->keyBuf[0] === "\0" ? 2 : 1;
		$k = (string)substr($this->keyBuf, 0, $n);
		$this->keyBuf = (string)substr($this->keyBuf, $n);
		return $k;
	}

	private function getKey() {
		$this->renderGraph();
		while($this->keyBuf === '') {
			if($this->ttyIn) {
				$this->rawMode(true);
				if(!$this->raw) {
					$c = fgetc(STDIN);
					if($c === false) throw new GwExit();
					$this->keyBuf = $c === "\n" ? "\r" : $c;
				} elseif(self::inputReady(100000)) $this->pollKey();
			} else {
				$c = fgetc(STDIN);
				if($c === false) throw new GwExit();
				$this->keyBuf = $c === "\n" ? "\r" : $c;
			}
			if($this->breakFlag) return "\x03";
		}
		$c = $this->keyBuf[0];
		$this->keyBuf = (string)substr($this->keyBuf, 1);
		return $c;
	}

	/** Lit une ligne au clavier. Retourne null après Ctrl+C. */
	private function editLine() {
		$this->renderGraph();
		$this->rawMode(false);
		$this->keyBuf = '';
		fflush(STDOUT);
		if($this->ttyIn && DIRECTORY_SEPARATOR == '/') {
			while(!$this->breakFlag && !self::inputReady(200000));
		}
		if($this->breakFlag) {
			$this->breakFlag = false;
			return null;
		}
		$s = fgets(STDIN);
		if($s === false) throw new GwExit();
		$s = rtrim($s, "\r\n");
		if(!$this->ttyIn) echo $s."\n";
		if(!$this->graphText()) {
			$this->col = 0;
			$this->row = min($this->row + 1, $this->vBot);
		}
		return substr($s, 0, 254);
	}

	// ----- Valeurs numériques ----------------------------------------------------

	private static function maxT($a, $b) {
		if($a == '#' || $b == '#') return '#';
		return ($a == '!' || $b == '!') ? '!' : '%';
	}

	private function fix($x, $t) {
		if(abs($x) > MAX_NUM) {
			$this->softErr(6);
			$x = $x < 0 ? -MAX_NUM : MAX_NUM;
		}
		if($t == '%' && ($x < -32768 || $x > 32767)) $t = '!';
		if($t == '!') $x = self::sng($x);
		$this->vn = $x;
		$this->vt = $t;
	}

	private function fixI($i) { $this->fix($i, '%'); }
	private function needNum() { if($this->vt == '$') $this->err(13); }

	private function setStr($s) {
		$this->vs = $s;
		$this->vt = '$';
	}

	private function toInt() {
		$this->needNum();
		return $this->cint($this->vn);
	}

	private function toByte() {
		$i = $this->toInt();
		if($i < 0 || $i > 255) $this->err(5);
		return $i;
	}

	private static function numBase($l, $b) {
		return strtoupper(base_convert((string)$l, 10, $b));
	}

	/**
	 * Conversion d'un nombre en texte selon les règles du GW-BASIC : 7 chiffres
	 * en simple précision, 16 en double précision.
	 */
	private static function numToStr($x, $t) {
		$neg = $x < 0;
		if($neg) $x = -$x;
		if($t == '%') $s = (string)self::roundI($x);
		elseif($x == 0) $s = '0';
		else {
			$p = $t == '#' ? 16 : 7;
			// 18 chiffres significatifs : x = 0,D x 10^(e+1)
			list($mantisse, $e) = explode('e', sprintf('%.17e', $x));
			$d = str_replace('.', '', $mantisse);
			$e = (int)$e;
			if(strlen($d) > $p) {
				$up = $d[$p] >= '5';
				$d = substr($d, 0, $p);
				if($up) {
					$i = $p - 1;
					while($i >= 0 && $d[$i] == '9') $d[$i--] = '0';
					if($i < 0) {
						$d = substr('1'.$d, 0, $p);
						$e++;
					} else $d[$i] = (string)($d[$i] + 1);
				}
			}
			$d = rtrim($d, '0');
			if($d === '') $d = '0';
			$n = strlen($d);
			$k = $e + 1;
			if($k > $p || ($k <= 0 && $n - $k > $p)) {
				$s = $d[0];
				if($n > 1) $s .= '.'.substr($d, 1);
				$s .= ($t == '#' ? 'D' : 'E').($k < 1 ? '-' : '+').sprintf('%02d', abs($k - 1));
			} elseif($k <= 0) $s = '.'.str_repeat('0', -$k).$d;
			elseif($n <= $k) $s = $d.str_repeat('0', $k - $n);
			else $s = substr($d, 0, $k).'.'.substr($d, $k);
		}
		return ($neg ? '-' : ' ').$s;
	}

	/**
	 * Lecture d'un nombre (constante, VAL, INPUT, READ) à partir de la position
	 * $p. Retourne array(lu, valeur, type). En mode $lenient, les espaces sont
	 * ignorés et le signe est permis.
	 */
	private function scanNum($s, &$p, $lenient) {
		$ch = function() use ($s, &$p, $lenient) {
			if($lenient) while(isset($s[$p]) && ($s[$p] === ' ' || $s[$p] === "\t")) $p++;
			return isset($s[$p]) ? strtoupper($s[$p]) : "\0";
		};
		$x = 0;
		$t = '!';
		$neg = $any = false;
		$p0 = $p;
		$c = $ch();
		if($lenient && ($c === '+' || $c === '-')) {
			$neg = $c === '-';
			$p++;
			$c = $ch();
		}
		if($c === '&') {
			$p++;
			$c = $ch();
			$b = 8;
			if($c === 'H') { $b = 16; $p++; }
			elseif($c === 'O') $p++;
			$l = 0;
			while(true) {
				$i = strpos('0123456789ABCDEF', $ch());
				if($i === false || $i >= $b) break;
				$l = $l * $b + $i;
				$p++;
				$any = true;
				if($l > 65535) $this->err(6);
			}
			if($l > 32767) $l -= 65536;
			$x = $l;
			$t = '%';
		} else {
			$m = '';
			$dot = $expS = false;
			$dig = $frac = $expV = 0;
			while(true) {
				$c = $ch();
				if(ctype_digit($c)) {
					$any = true;
					if($m === '' && $c === '0') { if($dot) $frac++; }
					elseif(strlen($m) < 20) { $m .= $c; if($dot) $frac++; }
					elseif(!$dot) $frac--;
					if($m !== '') $dig++;
				} elseif($c === '.' && !$dot) $dot = true;
				else break;
				$p++;
			}
			if($any && ($c === 'E' || $c === 'D')) {
				$i = $p;
				$p++;
				$expNeg = false;
				$c = $ch();
				if($c === '+' || $c === '-') { $expNeg = $c === '-'; $p++; }
				if(ctype_digit($ch())) {
					$expS = true;
					if(strtoupper($s[$i]) === 'D') $t = '#';
					while(ctype_digit($d = $ch())) {
						if($expV < 1000) $expV = $expV * 10 + (int)$d;
						$p++;
					}
					if($expNeg) $expV = -$expV;
				} else $p = $i;
			}
			$c = $ch();
			if(!$lenient && ($c === '%' || $c === '!' || $c === '#')) {
				$t = $c;
				$p++;
			} elseif(!$expS) {
				if($dig > 7) $t = '#';
				elseif(!$dot) $t = '%';
			}
			if($m !== '') {
				$expV -= $frac;
				if(strlen($m) + $expV > 39) {
					$this->softErr(6);
					$x = MAX_NUM;
				} elseif(strlen($m) + $expV >= -38) $x = (float)($m.'E'.$expV);
				if($x > MAX_NUM) $x = MAX_NUM;
			}
			if($t == '%' && $x > 32767) {
				if($c === '%' && !$lenient) $this->err(6);
				$t = '!';
			}
		}
		if(!$any) $p = $p0;
		if($neg) $x = -$x;
		if($t == '%') $x = $this->cint($x);
		elseif($t == '!') $x = self::sng($x);
		return array($any, $x, $t);
	}

	// ----- Variables et tableaux --------------------------------------------------

	private function makeArr($name, array $dims) {
		$t = substr($name, -1);
		$size = array('%' => 2, '!' => 4, '#' => 8, '$' => 4)[$t];
		$count = 1;
		foreach($dims as $d) {
			if($d < $this->optBase) $this->err(9);
			$count *= $d - $this->optBase + 1;
			if($count * $size > 65520) $this->err(7);
		}
		$a = new Store();
		$a->type = $t;
		$a->dim = $dims;
		$a->count = $count;
		return $this->arrays[$name] = $a;
	}

	private function varRef($name) {
		if(!isset($this->vars->d[$name])) $this->vars->d[$name] = substr($name, -1) == '$' ? '' : 0;
		return new Ref($this->vars, $name, substr($name, -1));
	}

	/** Analyse d'une référence de variable (scalaire ou élément de tableau). */
	private function getVarRef() {
		if(!self::isAlpha($this->nextCh())) $this->synErr();
		$k = $this->readName();
		$c = $this->cur();
		if($c !== '(' && $c !== '[') return $this->varRef($k);
		$this->currPos++;
		$sub = array();
		do {
			if(count($sub) >= MAX_DIM) $this->err(9);
			$this->evaluate();
			$sub[] = $this->toInt();
		} while($this->accept(','));
		if(!($this->accept(')') || $this->accept(']'))) $this->synErr();
		$a = isset($this->arrays[$k]) ? $this->arrays[$k]
		     : $this->makeArr($k, array_fill(0, count($sub), 10));
		if(count($a->dim) != count($sub)) $this->err(9);
		$idx = 0;
		foreach($sub as $i => $n) {
			if($n < $this->optBase || $n > $a->dim[$i]) $this->err(9);
			$idx = $idx * ($a->dim[$i] - $this->optBase + 1) + $n - $this->optBase;
		}
		return new Ref($a, $idx, substr($k, -1));
	}

	private function loadRef(Ref $r) {
		$this->vt = $r->t;
		if($r->t == '$') $this->vs = $r->get();
		else $this->vn = $r->get();
	}

	private function storeNum(Ref $r, $x) {
		if($r->t == '%') $r->set($this->cint($x));
		elseif($r->t == '!') $r->set(self::sng($x));
		else $r->set($x);
	}

	/** Range l'accumulateur dans la variable. */
	private function storeVal(Ref $r) {
		if(($r->t == '$') != ($this->vt == '$')) $this->err(13);
		if($r->t == '$') $r->set($this->vs);
		else $this->storeNum($r, $this->vn);
	}

	// Accès aux octets d'un tableau numérique (GET, PUT et PALETTE USING)
	private static function packFormat($t) {
		return array('%' => array('v', 2), '!' => array('g', 4), '#' => array('e', 8))[$t];
	}

	private function getByte(Store $a, $o) {
		list($f, $size) = self::packFormat($a->type);
		$i = intdiv($o, $size);
		$v = isset($a->d[$i]) ? $a->d[$i] : 0;
		return ord(pack($f, $v)[$o % $size]);
	}

	private function setByte(Store $a, $o, $b) {
		list($f, $size) = self::packFormat($a->type);
		$i = intdiv($o, $size);
		$s = pack($f, isset($a->d[$i]) ? $a->d[$i] : 0);
		$s[$o % $size] = chr($b & 255);
		$v = unpack($f, $s)[1];
		if($a->type == '%' && $v > 32767) $v -= 65536;
		$a->d[$i] = $v;
	}

	private function getInt(Store $a, $o) {
		$v = $this->getByte($a, $o) | ($this->getByte($a, $o+1) << 8);
		return $v > 32767 ? $v - 65536 : $v;
	}

	// ----- Fichiers ----------------------------------------------------------------

	private function fPeek($n) {
		$f = &$this->files[$n];
		if($f['look'] === null) {
			$c = fgetc($f['h']);
			$f['look'] = $c === false ? "\x1A" : $c;
		}
		return $f['look'];
	}

	private function fGet($n) {
		$c = $this->fPeek($n);
		if($c !== "\x1A") {
			$this->files[$n]['look'] = null;
			$this->files[$n]['cnt']++;
		}
		return $c;
	}

	private function fEof($n) { return $this->fPeek($n) === "\x1A"; }

	private function checkFile($n, $m) {
		if($n < 1 || $n > MAX_FILE || !isset($this->files[$n])) $this->err(52);
		$mode = $this->files[$n]['mode'];
		if(($m == 'I' && $mode != 'I') || ($m == 'O' && $mode != 'O' && $mode != 'A') ||
		   ($m == 'R' && $mode != 'R')) {
			$this->err(54);
		}
		return $n;
	}

	private function fileLength($n) {
		$f = $this->files[$n];
		fflush($f['h']);
		$s = fstat($f['h']);
		return $s ? $s['size'] : 0;
	}

	private function closeFile($n) {
		if(!isset($this->files[$n])) return;
		@fclose($this->files[$n]['h']);
		if($this->files[$n]['mode'] == 'R') $this->dropFields($n, null);
		unset($this->files[$n]);
	}

	private function closeAll() {
		for($n = 1; $n <= MAX_FILE; $n++) $this->closeFile($n);
	}

	private function dropFields($n, $id) {
		foreach($this->fields as $i => $f) {
			if(($n == 0 || $f['f'] == $n) && ($id === null || $f['ref']->id() === $id)) {
				unset($this->fields[$i]);
			}
		}
	}

	/** Code d'erreur BASIC selon la cause d'un échec d'accès au système. */
	private static function ioError($path) {
		$dir = dirname($path);
		if(!is_dir($dir)) return 76;
		if(is_dir($path)) return 75;
		if(!file_exists($path)) return is_writable($dir) ? 53 : 70;
		return 70;
	}

	/** Sous DOS les noms ne tiennent pas compte de la casse. */
	private static function findFile($name) {
		if(file_exists($name)) return $name;
		$dir = dirname($name);
		foreach((array)@scandir($dir) as $n) {
			if(strcasecmp($n, basename($name)) == 0) return $dir.'/'.$n;
		}
		return $name;
	}

	// ----- Mémoire simulée et nombres au format Microsoft -----------------------

	private function peekB($a) { return isset($this->mem[$a & 0xFFFF]) ? $this->mem[$a & 0xFFFF] : 0; }
	private function pokeB($a, $b) { $this->mem[$a & 0xFFFF] = $b & 255; }

	private static function mbfToNum($s, $n) {
		$e = ord($s[$n]);
		if($e == 0) return 0;
		$m = 0;
		for($i = 0; $i < $n; $i++) {
			$m = ($m + ($i == $n-1 ? (ord($s[$i]) | 0x80) : ord($s[$i]))) / 256;
		}
		$m *= pow(2, $e - 128);
		return (ord($s[$n-1]) & 0x80) ? -$m : $m;
	}

	private static function numToMbf($x, $n) {
		$s = str_repeat("\0", $n + 1);
		if($x == 0) return $s;
		$neg = $x < 0;
		$x = abs($x);
		$e = 128;
		while($x >= 1) { $x /= 2; $e++; }
		while($x < 0.5) { $x *= 2; $e--; }
		if($e > 0 && $e < 256) {
			for($i = $n-1; $i >= 0; $i--) {
				$x *= 256;
				$b = (int)$x;
				$x -= $b;
				$s[$i] = chr($b);
			}
			$s[$n-1] = chr((ord($s[$n-1]) & 0x7F) | ($neg ? 0x80 : 0));
			$s[$n] = chr($e);
		}
		return $s;
	}

	/** Générateur aléatoire du GW-BASIC (congruentiel sur 24 bits). */
	private function doRnd($x) {
		if($x < 0) {
			$l = unpack('V', pack('g', $x))[1];
			$this->rndX = ($l & 0xFFFF) | (((($l >> 16) & 0x7F) | (($l >> 24) & 0x80)) << 16);
		}
		if($x != 0) $this->rndX = ($this->rndX * 214013 + 2531011) % 16777216;
		return $this->rndX / 16777216;
	}

	// ----- Coordonnées graphiques -------------------------------------------------

	private function sx($x) { return $x - $this->vox; }
	private function sy($y) { return $y - $this->voy; }

	private function gColor($c) {
		if($this->gMode == 1) return array(0, 3, 5, 15)[$c & 3];
		if($this->gMode == 2) return $c != 0 ? 15 : 0;
		return $c & 15;
	}

	private function logColor($p) {
		$i = 0;
		while($i < 15 && $this->gColor($i) != $p) $i++;
		return $i;
	}

	private function vWid() { return $this->viewOn ? $this->vx2 - $this->vx1 + 1 : $this->gw; }
	private function vHgt() { return $this->viewOn ? $this->vy2 - $this->vy1 + 1 : $this->gh; }
	private static function clip($x) { return self::roundI(max(-32000, min(32000, $x))); }

	private function mapX($x) {
		if($this->winOn) $x = ($x - $this->wx1) * ($this->vWid() - 1) / ($this->wx2 - $this->wx1) + $this->vox;
		return self::clip($x);
	}

	private function mapY($y) {
		if($this->winOn) {
			$d = $this->winScr ? $y - $this->wy1 : $this->wy2 - $y;
			$y = $d * ($this->vHgt() - 1) / ($this->wy2 - $this->wy1) + $this->voy;
		}
		return self::clip($y);
	}

	private function unX($l) {
		if(!$this->winOn) return $l;
		return ($l - $this->vox) * ($this->wx2 - $this->wx1) / max(1, $this->vWid() - 1) + $this->wx1;
	}

	private function unY($l) {
		if(!$this->winOn) return $l;
		$v = ($l - $this->voy) * ($this->wy2 - $this->wy1) / max(1, $this->vHgt() - 1);
		return $this->winScr ? $v + $this->wy1 : $this->wy2 - $v;
	}

	private static function secs() {
		$t = microtime(true);
		$d = getdate((int)$t);
		return $d['hours'] * 3600 + $d['minutes'] * 60 + $d['seconds'] + floor(($t - (int)$t) * 100) / 100;
	}

	/** VARPTR : clé de 16 bits identifiant l'adresse d'une variable. */
	private function ptrKey($id) {
		if(!isset($this->ptrKeys[$id])) $this->ptrKeys[$id] = (0x1000 + 8 * count($this->ptrKeys)) & 0xFFFF;
		return $this->ptrKeys[$id];
	}

	/** Variable désignée dans une chaîne DRAW ou PLAY par VARPTR$ ou par nom. */
	private function subRef($s, &$i) {
		$r = null;
		if($i + 2 < strlen($s) && strpos("\x02\x03\x04\x08", $s[$i]) !== false) {
			$key = $s[$i].$s[$i+1].$s[$i+2];
			if(isset($this->varPtrs[$key])) $r = $this->varPtrs[$key];
			$i += 3;
		} else {
			$k = '';
			while(isset($s[$i]) && (self::isName(strtoupper($s[$i])) || strpos('%!#$', $s[$i]) !== false)) {
				$k .= strtoupper($s[$i++]);
			}
			if($k !== '' && self::isAlpha($k[0])) {
				if(strpos('%!#$', substr($k, -1)) === false) {
					$k .= isset($this->defT[$k[0]]) ? $this->defT[$k[0]] : '!';
				}
				if(isset($this->vars->d[$k])) $r = $this->varRef($k);
			}
		}
		if(isset($s[$i]) && $s[$i] === ';') $i++;
		return $r;
	}

	private function subNum($s, &$i) {
		$r = $this->subRef($s, $i);
		return $r && $r->t != '$' ? $this->cint($r->get()) : 0;
	}

	private function envGet($n) {
		$n = strtoupper($n);
		if(isset($this->env[$n])) return $this->env[$n];
		return substr((string)getenv($n), 0, 255);
	}

	// ----- Évaluation des expressions ---------------------------------------------

	private function evaluate() {
		if(++$this->evDepth > 30) $this->err(7);
		$this->evalLog(0);
		$this->evDepth--;
	}

	private function evalS() {
		$this->evaluate();
		if($this->vt != '$') $this->err(13);
		return $this->vs;
	}

	private function evalN() {
		$this->evaluate();
		$this->needNum();
		return $this->vn;
	}

	private function evalI() {
		$this->evaluate();
		return $this->toInt();
	}

	private function evalB() {
		$this->evaluate();
		return $this->toByte();
	}

	/** AND, OR, XOR, EQV et IMP (NOT est traité comme opérande). */
	private function evalLog($lev) {
		static $ops = array(kIMP, kEQV, kXOR, kOR, kAND);
		if($lev == 4) $this->evalRel();
		else $this->evalLog($lev + 1);
		while($this->acceptTok($ops[$lev])) {
			$a = $this->toInt();
			if($lev == 4) $this->evalRel();
			else $this->evalLog($lev + 1);
			$b = $this->toInt();
			switch($lev) {
				case 0: $a = (~$a) | $b; break;
				case 1: $a = ~($a ^ $b); break;
				case 2: $a ^= $b; break;
				case 3: $a |= $b; break;
				default: $a &= $b;
			}
			$this->fixI($a);
		}
	}

	/** Opérateurs relationnels : = <> >< < > <= =< >= => */
	private function evalRel() {
		$this->evalAdd();
		while(true) {
			$op = 0;
			while(true) {
				$c = $this->nextCh();
				if($c === '<') $op |= 1;
				elseif($c === '=') $op |= 2;
				elseif($c === '>') $op |= 4;
				else break;
				$this->currPos++;
			}
			if($op == 0) return;
			if($this->vt == '$') {
				$l = $this->vs;
				$this->evalAdd();
				if($this->vt != '$') $this->err(13);
				$d = strcmp($l, $this->vs);
			} else {
				$l = $this->vn;
				$this->evalAdd();
				$this->needNum();
				$d = $l <=> $this->vn;
			}
			$cmp = $d < 0 ? 1 : ($d == 0 ? 2 : 4);
			$this->fixI(($op & $cmp) ? -1 : 0);
		}
	}

	private function evalAdd() {
		$this->evalMod();
		while(true) {
			$c = $this->nextCh();
			if($c !== '+' && $c !== '-') return;
			$this->currPos++;
			if($this->vt == '$') {
				if($c === '-') $this->err(13);
				$l = $this->vs;
				$this->evalMod();
				if($this->vt != '$') $this->err(13);
				if(strlen($l) + strlen($this->vs) > 255) $this->err(15);
				$this->vs = $l.$this->vs;
			} else {
				$l = $this->vn;
				$lt = $this->vt;
				$this->evalMod();
				$this->needNum();
				$this->fix($c === '+' ? $l + $this->vn : $l - $this->vn, self::maxT($lt, $this->vt));
			}
		}
	}

	private function evalMod() {
		$this->evalIntDiv();
		while($this->acceptTok(kMOD)) {
			$a = $this->toInt();
			$this->evalIntDiv();
			$this->intResult($a, $this->toInt(), true);
		}
	}

	private function evalIntDiv() {
		$this->evalMul();
		while($this->nextCh() === '\\') {
			$this->currPos++;
			$a = $this->toInt();
			$this->evalMul();
			$this->intResult($a, $this->toInt(), false);
		}
	}

	private function intResult($a, $b, $isMod) {
		if($b == 0) {
			$this->softErr(11);
			$this->fixI($a < 0 ? -32768 : 32767);
		} else $this->fixI($isMod ? $a % $b : intdiv($a, $b));
	}

	private function evalMul() {
		$this->evalNeg();
		while(true) {
			$c = $this->nextCh();
			if($c !== '*' && $c !== '/') return;
			$this->currPos++;
			$this->needNum();
			$l = $this->vn;
			$lt = $this->vt;
			$this->evalNeg();
			$this->needNum();
			if($c === '*') $this->fix($l * $this->vn, self::maxT($lt, $this->vt));
			else {
				$lt = self::maxT($lt, $this->vt) == '#' ? '#' : '!';
				if($this->vn == 0) {
					$this->softErr(11);
					$this->fix($l < 0 ? -MAX_NUM : MAX_NUM, $lt);
				} else $this->fix($l / $this->vn, $lt);
			}
		}
	}

	private function evalNeg() {
		$c = $this->nextCh();
		if($c === '-') {
			$this->currPos++;
			$this->evalNeg();
			$this->needNum();
			$this->fix(-$this->vn, $this->vt);
		} elseif($c === '+') {
			$this->currPos++;
			$this->evalNeg();
		} else $this->evalPow();
	}

	private function doPow($x, $y) {
		if($y == 0) return 1;
		if($x == 0) {
			if($y > 0) return 0;
			$this->softErr(11);
			return MAX_NUM;
		}
		$neg = false;
		if($x < 0) {
			if(floor($y) != $y) $this->err(5);
			$x = -$x;
			$neg = fmod(abs($y), 2) != 0;
		}
		$t = $y * log($x);
		if($t > 88.03) {
			$this->softErr(6);
			$r = MAX_NUM;
		} elseif($t < -104) $r = 0;
		elseif(floor($y) == $y && abs($y) <= 64) {
			$n = (int)abs($y);
			$r = 1;
			$b = $x;
			while($n > 0) {
				if($n & 1) $r *= $b;
				$b *= $b;
				$n >>= 1;
			}
			if($y < 0) $r = 1 / $r;
		} else $r = exp($t);
		return $neg ? -$r : $r;
	}

	private function evalPow() {
		$this->evalPrimary();
		while($this->nextCh() === '^') {
			$this->currPos++;
			$this->needNum();
			$l = $this->vn;
			$lt = $this->vt;
			$c = $this->nextCh();
			if($c === '-' || $c === '+') $this->evalNeg();
			else $this->evalPrimary();
			$this->needNum();
			$t = self::maxT($lt, $this->vt) == '#' ? '#' : '!';
			$this->fix($this->doPow($l, $this->vn), $t);
		}
	}

	private function evalPrimary() {
		$c = $this->nextCh();
		if(ctype_digit($c) || $c === '.' || $c === '&') {
			list($ok, $x, $t) = $this->scanNum($this->currLine, $this->currPos, false);
			if(!$ok) $this->synErr();
			$this->vn = $x;
			$this->vt = $t;
		} elseif($c === '"') {
			$this->setStr($this->quoted());
		} elseif($c === '(') {
			$this->currPos++;
			$this->evaluate();
			$this->expect(')');
		} elseif(self::isAlpha($c)) {
			$this->loadRef($this->getVarRef());
		} elseif(ord($c) >= 0x81) {
			$t = $this->tokAt($this->currPos);
			$this->skipTok();
			$this->evalFunc($t);
		} elseif($c === "\0" || $c === ':') $this->err(22);
		else $this->synErr();
	}

	/** Lit une constante chaîne à partir du guillemet courant. */
	private function quoted() {
		$this->currPos++;
		$p = $this->currPos;
		while(isset($this->currLine[$this->currPos]) && $this->currLine[$this->currPos] !== '"') {
			$this->currPos++;
		}
		$s = (string)substr($this->currLine, $p, $this->currPos - $p);
		if(isset($this->currLine[$this->currPos])) $this->currPos++;
		return $s;
	}

	/** Appel d'une fonction définie par DEF FN. */
	private function callFn() {
		if(!self::isAlpha($this->nextCh())) $this->synErr();
		$k = $this->readName();
		if(!isset($this->fns[$k])) $this->err(18);
		if($this->fnDepth >= 8) $this->err(7);
		$args = array();
		if($this->accept('(')) {
			do {
				if(count($args) >= MAX_PARM) $this->synErr();
				$this->evaluate();
				$args[] = array($this->vt, $this->vt == '$' ? $this->vs : $this->vn);
			} while($this->accept(','));
			$this->expect(')');
		}
		$save = array($this->currLine, $this->currLinePtr, $this->currPos);
		$old = array();
		$this->fnDepth++;
		try {
			$this->loadLine($this->fns[$k][0]);
			$this->currPos = $this->fns[$k][1];
			$n = 0;
			if($this->accept('(')) {
				do {
					if($n >= count($args)) $this->synErr();
					$r = $this->getVarRef();
					if(($r->t == '$') != ($args[$n][0] == '$')) $this->err(13);
					$old[] = array($r, $r->get());
					if($r->t == '$') $r->set($args[$n][1]);
					else $this->storeNum($r, $args[$n][1]);
					$n++;
				} while($this->accept(','));
				$this->expect(')');
			}
			if($n != count($args)) $this->synErr();
			$this->expect('=');
			$this->evaluate();
		} finally {
			foreach(array_reverse($old) as $o) $o[0]->set($o[1]);
			list($this->currLine, $this->currLinePtr, $this->currPos) = $save;
			$this->fnDepth--;
		}
		$t = substr($k, -1);
		if(($this->vt == '$') != ($t == '$')) $this->err(13);
		if($this->vt != '$') {
			if($t == '%') $this->fixI($this->cint($this->vn));
			else $this->fix($this->vn, $t);
		}
	}

	private function dollar() {
		if($this->cur() !== '$') $this->synErr();
		$this->currPos++;
	}

	/** Fonctions prédéfinies. */
	private function evalFunc($t) {
		switch($t) {
		case kFN: $this->callFn(); break;
		case kNOT:
			$this->evalRel();
			$this->fixI(~$this->toInt());
			break;
		case kERL: $this->fix($this->errLin, '!'); break;
		case kERR: $this->fixI($this->errNum); break;
		case kCSRLIN: $this->fixI($this->graphText() ? $this->gRow + 1 : $this->row); break;
		case kINKEY: $this->setStr($this->inkey()); break;
		case kTIMER: $this->fix(self::secs(), '!'); break;
		case kPMAP:
			$this->expect('(');
			$x = $this->evalN();
			$this->expect(',');
			$n = $this->evalI();
			$this->expect(')');
			if($n == 0) $this->fixI($this->mapX($x));
			elseif($n == 1) $this->fixI($this->mapY($x));
			elseif($n == 2) $this->fix($this->unX(self::clip($x)), '!');
			elseif($n == 3) $this->fix($this->unY(self::clip($x)), '!');
			else $this->err(5);
			break;
		case kDATE: $this->setStr(date('m-d-Y')); break;
		case kTIME: $this->setStr(date('H:i:s')); break;
		case kERDEV:
			if($this->cur() === '$') {
				$this->currPos++;
				$this->setStr('');
			} else $this->fixI(0);
			break;
		case kENVIRON:
			$this->dollar();
			$this->expect('(');
			$this->evaluate();
			$this->expect(')');
			if($this->vt == '$') $this->setStr($this->envGet($this->vs));
			else {
				$n = $this->toInt();
				$all = getenv();
				$keys = array_keys($all);
				$this->setStr(isset($keys[$n-1]) ? substr($keys[$n-1].'='.$all[$keys[$n-1]], 0, 255) : '');
			}
			break;
		case kINPUT: // INPUT$(n[,#f])
			$this->dollar();
			$this->expect('(');
			$n = $this->evalB();
			if($n == 0) $this->err(5);
			$k = 0;
			if($this->accept(',')) {
				$this->accept('#');
				$k = $this->checkFile($this->evalI(), 'I');
			}
			$this->expect(')');
			$s = '';
			for($i = 0; $i < $n; $i++) {
				if($k > 0) {
					if($this->fEof($k)) $this->err(62);
					$s .= $this->fGet($k);
				} else $s .= $this->getKey();
			}
			$this->setStr($s);
			break;
		case kSTRING:
			$this->expect('(');
			$n = $this->evalB();
			$this->expect(',');
			$this->evaluate();
			if($this->vt == '$') {
				if($this->vs === '') $this->err(5);
				$c = $this->vs[0];
			} else $c = chr($this->toByte());
			$this->expect(')');
			$this->setStr(self::rep($c, $n));
			break;
		case kINSTR:
			$this->expect('(');
			$this->evaluate();
			$n = 1;
			if($this->vt != '$') {
				$n = $this->toInt();
				if($n < 1 || $n > 255) $this->err(5);
				$this->expect(',');
				$this->evalS();
			}
			$s = $this->vs;
			$this->expect(',');
			$find = $this->evalS();
			$this->expect(')');
			$i = 0;
			if($n <= strlen($s)) {
				if($find === '') $i = $n;
				else {
					$p = strpos($s, $find, $n - 1);
					$i = $p === false ? 0 : $p + 1;
				}
			}
			$this->fixI($i);
			break;
		case kLEFT: case kRIGHT: case kMID:
			$this->expect('(');
			$s = $this->evalS();
			$this->expect(',');
			$n = $this->evalB();
			$i = 255;
			if($t == kMID) {
				if($n == 0) $this->err(5);
				if($this->accept(',')) $i = $this->evalB();
			}
			$this->expect(')');
			if($t == kLEFT) $this->setStr(self::copy($s, 1, $n));
			elseif($t == kRIGHT) {
				$this->setStr($n >= strlen($s) ? $s : self::copy($s, strlen($s) - $n + 1, $n));
			} else $this->setStr(self::copy($s, $n, $i));
			break;
		case kRND:
			$x = 1;
			if($this->accept('(')) {
				$x = $this->evalN();
				$this->expect(')');
			}
			$this->fix($this->doRnd($x), '!');
			break;
		case kPOINT:
			$this->expect('(');
			$x = $this->evalN();
			if($this->accept(',')) {
				$y = $this->evalN();
				$this->expect(')');
				if(!$this->inGraph) $this->err(5);
				$i = $this->sx($this->mapX($x));
				$n = $this->sy($this->mapY($y));
				if($i < 0 || $n < 0 || $i >= $this->gw || $n >= $this->gh) $this->fixI(-1);
				else $this->fixI($this->logColor($this->getPixel($i, $n)));
			} else {
				$this->expect(')');
				switch(self::roundI($x)) {
					case 0: $this->fixI($this->glx); break;
					case 1: $this->fixI($this->gly); break;
					case 2: $this->fix($this->unX($this->glx), '!'); break;
					case 3: $this->fix($this->unY($this->gly), '!'); break;
					default: $this->err(5);
				}
			}
			break;
		case kSCREEN: // SCREEN(ligne,colonne[,z])
			$this->expect('(');
			$n = $this->evalI();
			$this->expect(',');
			$k = $this->evalI();
			$i = 0;
			if($this->accept(',')) $i = $this->evalI();
			$this->expect(')');
			if($n < 1 || $n > 25 || $k < 1 || $k > $this->scrW) $this->err(5);
			$this->fixI($i != 0 ? 7 : 32);
			break;
		case kVARPTR:
			$str = $this->cur() === '$';
			if($str) $this->currPos++;
			$this->expect('(');
			if(!$str && $this->accept('#')) {
				$n = $this->checkFile($this->evalI(), ' ');
				$this->expect(')');
				$this->fix($this->ptrKey('#'.$n), '!');
				break;
			}
			$r = $this->getVarRef();
			$this->expect(')');
			$h = $this->ptrKey($r->id());
			if(!$str) $this->fix($h, '!');
			else {
				$codes = array('%' => "\x02", '$' => "\x03", '!' => "\x04", '#' => "\x08");
				$s = $codes[$r->t].chr($h & 255).chr($h >> 8);
				$this->varPtrs[$s] = $r;
				$this->setStr($s);
			}
			break;
		case kUSR:
			if(ctype_digit($this->cur())) $this->currPos++;
			$this->expect('(');
			$this->evaluate();
			$this->expect(')');
			$this->err(5); // Pas de langage machine
			break;
		case kIOCTL:
			if($this->cur() === '$') $this->currPos++;
			$this->expect('(');
			$this->accept('#');
			$this->checkFile($this->evalI(), ' ');
			$this->expect(')');
			$this->err(5);
			break;
		case kLTRIM: case kLTRIM+1: case kTRIM:
			$this->expect('(');
			$s = $this->evalS();
			$this->expect(')');
			if($t != kLTRIM+1) $s = self::lt($s);
			if($t != kLTRIM) $s = self::rt($s);
			$this->setStr($s);
			break;
		case kPLAY: case kPEN: case 160: case kSTRIG: case kEXTERR:
			$this->expect('(');
			$n = $this->evalI();
			$this->expect(')');
			if($n < 0 || ($t == 160 && $n > 3) || ($t == 161 && $n > 7) || ($t == kEXTERR && $n > 3)) {
				$this->err(5);
			}
			$this->fixI(0);
			break;
		default:
			if(($t >= 131 && $t <= 134) || ($t >= 136 && $t <= 158) || ($t >= 162 && $t <= 164) ||
			   ($t >= 205 && $t <= 210)) {
				$this->numericFunc($t);
			} else $this->synErr();
		}
	}

	/** Fonctions à un seul paramètre. */
	private function numericFunc($t) {
		$this->expect('(');
		if($t >= 162 && $t <= 164) $this->accept('#');
		$this->evaluate();
		$this->expect(')');
		if($t == kLEN || $t == kVAL || $t == 148 || ($t >= 205 && $t <= 207)) {
			if($this->vt != '$') $this->err(13);
		} elseif($t != kFRE && $this->vt == '$') $this->err(13);
		$x = $this->vt == '$' ? 0 : $this->vn;
		switch($t) {
		case 131: $this->fixI($x <=> 0); break;                 // SGN
		case 132: $this->fix(floor($x), $this->vt); break;      // INT
		case 133: $this->fix(abs($x), $this->vt); break;        // ABS
		case 134: if($x < 0) $this->err(5); $this->fix(sqrt($x), '!'); break;
		case 136: $this->fix(sin($x), '!'); break;
		case 137: if($x <= 0) $this->err(5); $this->fix(log($x), '!'); break;
		case 138:
			if($x > 88.02969) {
				$this->softErr(6);
				$this->fix(MAX_NUM, '!');
			} else $this->fix(exp($x), '!');
			break;
		case 139: $this->fix(cos($x), '!'); break;
		case 140: $this->fix(cos($x) == 0 ? MAX_NUM : sin($x) / cos($x), '!'); break;
		case 141: $this->fix(atan($x), '!'); break;
		case kFRE: $this->fix(60000, '!'); break;
		case 143: $this->fixI(255); break;                      // INP
		case 144: $this->fixI(($this->graphText() ? $this->gCol : $this->col) + 1); break;
		case kLEN: $this->fixI(strlen($this->vs)); break;
		case 146: $this->setStr(self::numToStr($x, $this->vt)); break;
		case kVAL:
			$i = 0;
			list($ok, $v, $c) = $this->scanNum($this->vs, $i, true);
			if($ok) $this->fix($v, $c);
			else $this->fix(0, '!');
			break;
		case 148: if($this->vs === '') $this->err(5); $this->fixI(ord($this->vs[0])); break;
		case 149: $this->setStr(chr($this->toByte())); break;   // CHR$
		case 150: $this->fixI($this->peekB(self::word($x))); break;
		case 151: $this->setStr(self::rep(' ', $this->toByte())); break;
		case 152: case kHEX:
			$l = self::roundI($x);
			if($l < -32768 || $l > 65535) $this->err(6);
			if($l < 0) $l += 65536;
			$this->setStr(self::numBase($l, $t == kHEX ? 16 : 8));
			break;
		case 154: $this->fixI($this->lpCol + 1); break;
		case 155: $this->fixI($this->cint($x)); break;
		case 156: $this->fix($x, '!'); break;
		case 157: $this->fix($x, '#'); break;
		case 158: $this->fix($x < 0 ? ceil($x) : floor($x), $this->vt); break;
		case 162: // EOF
			$n = $this->checkFile($this->toInt(), ' ');
			$mode = $this->files[$n]['mode'];
			if($mode == 'I') $this->fixI($this->fEof($n) ? -1 : 0);
			elseif($mode == 'R') $this->fixI($this->files[$n]['eof'] ? -1 : 0);
			else $this->fixI(0);
			break;
		case 163: case 164: // LOC et LOF
			$n = $this->checkFile($this->toInt(), ' ');
			if($t == 164) $this->fix($this->fileLength($n), '!');
			elseif($this->files[$n]['mode'] == 'R') $this->fix($this->files[$n]['rec'], '!');
			else $this->fix(intdiv($this->files[$n]['cnt'], 128), '!');
			break;
		case 205:
			if(strlen($this->vs) < 2) $this->err(5);
			$v = ord($this->vs[0]) + ord($this->vs[1]) * 256;
			$this->fixI($v > 32767 ? $v - 65536 : $v);
			break;
		case 206: if(strlen($this->vs) < 4) $this->err(5); $this->fix(self::mbfToNum($this->vs, 3), '!'); break;
		case 207: if(strlen($this->vs) < 8) $this->err(5); $this->fix(self::mbfToNum($this->vs, 7), '#'); break;
		case kMKI:
			$n = $this->toInt();
			$this->setStr(chr($n & 255).chr(($n >> 8) & 255));
			break;
		case 209: $this->setStr(self::numToMbf($x, 3)); break;
		case 210: $this->setStr(self::numToMbf($x, 7)); break;
		default: $this->synErr();
		}
	}

	// ----- Sauts --------------------------------------------------------------------

	private function gotoIdx($i) {
		if(!isset($this->prog[$i-1])) $this->err(8);
		$this->loadLine($i);
		$this->currPos = 0;
		$this->jumped = true;
		if($this->tron) $this->outS('['.$this->prog[$i-1][0].']');
	}

	private function jumpTo($n) {
		list($found, $i) = $this->findLine($n);
		if(!$found) $this->err(8);
		$this->gotoIdx($i);
	}

	private function doBreak($p) {
		if($this->currLinePtr > 0 && isset($this->prog[$this->currLinePtr-1])) {
			$this->screenMsg(MSG_BREAK.MSG_AT_LINE.$this->prog[$this->currLinePtr-1][0]);
			$this->contOk = true;
			$this->contPtr = $this->currLinePtr;
			$this->contPos = $p;
			$this->contJump = true;
		} else $this->screenMsg(MSG_BREAK);
		$this->stopExec = true;
	}

	// ----- PRINT, PRINT USING et WRITE ------------------------------------------

	private static function fmtNum($x, $b, $a, $fl) {
		$neg = $x < 0;
		$x = abs($x);
		$i = max(0, $a);
		$w = $b + $a + 1 + (($fl & 2) ? 1 : 0) + (($fl & 97) ? 1 : 0);
		$e = $dg = 0;
		if($fl & 16) {
			$w += 4;
			$dg = $b;
			if(!($fl & 97)) $dg--;
			if($x != 0) {
				$e = (int)(log($x) / log(10)) - $dg + 1;
				$m = $x / pow(10, $e);
				while($m >= pow(10, $dg)) { $m /= 10; $e++; }
				while($m < pow(10, $dg-1) && $dg > 0) { $m *= 10; $e--; }
				$m = floor($m * pow(10, $i) + 0.5) / pow(10, $i);
				if($m >= pow(10, $dg)) { $m /= 10; $e++; }
				$x = $m;
			}
		}
		$s = sprintf('%.'.min(50, $i).'F', $x);
		if($a < 0 && ($p = strpos($s, '.')) !== false) $s = substr($s, 0, $p);
		if(($b == 0 || (($fl & 16) && $dg == 0)) && substr($s, 0, 2) == '0.') $s = substr($s, 1);
		if($fl & 8) {
			$p = strpos($s, '.');
			$d = $p === false ? '' : substr($s, $p);
			$s = $p === false ? $s : substr($s, 0, $p);
			$s = preg_replace('/\B(?=(.{3})+$)/', ',', $s).$d;
		}
		if($fl & 16) $s .= 'E'.($e < 0 ? '-' : '+').sprintf('%02d', abs($e));
		if($fl & 2) $s = '$'.$s;
		$d = '';
		if($neg) $d = '-';
		elseif($fl & 33) $d = '+';
		elseif($fl & 64) $d = ' ';
		$s = ($fl & 96) ? $s.$d : $d.$s;
		if(strlen($s) > $w) $s = '%'.$s;
		else $s = self::rep(($fl & 4) ? '*' : ' ', $w - strlen($s)).$s;
		return $s;
	}

	private function doUsing() {
		$f = $this->evalS();
		if(!($this->accept(';') || $this->accept(','))) $this->synErr();
		$l = strlen($f);
		$at = function($j) use ($f, $l) { return $j < $l ? $f[$j] : "\0"; };
		$q = 0;
		// Indique si un champ de format commence à la position $j
		$fieldAt = function($j) use ($at, $l, &$q) {
			$c = $at($j);
			$n = $at($j+1);
			switch($c) {
				case '!': case '&': case '#': return true;
				case '\\':
					$q = $j + 1;
					while($at($q) === ' ') $q++;
					return $at($q) === '\\';
				case '.': return $n === '#';
				case '+': return $n !== "\0" && strpos('#.$*', $n) !== false;
				case '$': return $n === '$';
				case '*': return $n === '*';
				default: return false;
			}
		};
		$any = false;
		for($p = 0; $p < $l; $p++) if($fieldAt($p)) $any = true;
		if(!$any) $this->err(5);
		$p = 0;
		// Affiche le texte littéral jusqu'au champ suivant
		$literal = function($wrap) use (&$p, $at, $l, $fieldAt) {
			while(true) {
				if($p >= $l) {
					if(!$wrap) return;
					$p = 0;
				}
				if($fieldAt($p)) return;
				if($at($p) === '_' && $p < $l - 1) $p++;
				$this->outS($at($p));
				$p++;
			}
		};
		$noNL = false;
		while(true) {
			$literal(true);
			$this->evaluate();
			$c = $at($p);
			if($c === '!' || $c === '&' || $c === '\\') {
				if($this->vt != '$') $this->err(13);
				if($c === '!') {
					$this->outS(substr($this->vs.' ', 0, 1));
					$p++;
				} elseif($c === '&') {
					$this->outS($this->vs);
					$p++;
				} else {
					$fieldAt($p);
					$b = $q - $p + 1;
					$this->outS(substr($this->vs.self::rep(' ', $b), 0, $b));
					$p = $q + 1;
				}
			} else {
				if($this->vt == '$') $this->err(13);
				$fl = $b = 0;
				$a = -1;
				if($at($p) === '+') { $fl = 1; $p++; }
				if(substr($f, $p, 3) === '**$') { $fl |= 6; $b = 2; $p += 3; }
				elseif(substr($f, $p, 2) === '**') { $fl |= 4; $b = 2; $p += 2; }
				elseif(substr($f, $p, 2) === '$$') { $fl |= 2; $b = 1; $p += 2; }
				while($at($p) === '#' || $at($p) === ',') {
					if($at($p) === ',') $fl |= 8;
					$b++;
					$p++;
				}
				if($at($p) === '.') {
					$a = 0;
					$p++;
					while($at($p) === '#') { $a++; $p++; }
				}
				if(substr($f, $p, 4) === '^^^^') { $fl |= 16; $p += 4; }
				if(!($fl & 1)) {
					if($at($p) === '+') { $fl |= 32; $p++; }
					elseif($at($p) === '-') { $fl |= 64; $p++; }
				}
				$this->outS(self::fmtNum($this->vn, $b, $a, $fl));
			}
			if($this->accept(';') || $this->accept(',')) {
				if($this->endOfStmt()) { $noNL = true; break; }
			} else {
				if(!$this->endOfStmt()) $this->synErr();
				$literal(false);
				break;
			}
		}
		if(!$noNL) $this->outLn();
	}

	/** Traite le « #n, » facultatif de PRINT et WRITE. */
	private function fileTarget() {
		$this->outF = $this->checkFile($this->evalI(), 'O');
		if(!$this->accept(',') && !$this->endOfStmt()) $this->synErr();
	}

	private function doPrint($dev) {
		$this->outF = $dev;
		if($dev == 0 && $this->accept('#')) $this->fileTarget();
		if($this->acceptTok(kUSING)) {
			$this->doUsing();
			return;
		}
		$noNL = false;
		$w = $this->outWidth();
		while(!$this->endOfStmt()) {
			$c = $this->nextCh();
			$noNL = true;
			$n = $this->tokAt($this->currPos);
			if($c === ';') $this->currPos++;
			elseif($c === ',') {
				$this->currPos++;
				$p = $this->outCol();
				if($w < 255 && $p >= $w - $w % 14 - 14) $this->outLn();
				else $this->outS(self::rep(' ', 14 - $p % 14));
			} elseif($n == kTAB || $n == kSPC) {
				$this->skipTok();
				$p = $this->evalI();
				$this->expect(')');
				if($p < 0) $p = 0;
				if($n == kTAB && $p > 0) $p--;
				if($w < 255) $p %= $w;
				if($n == kSPC) $this->outS(self::rep(' ', $p));
				else {
					$col = $this->outCol();
					if($p > $col) $this->outS(self::rep(' ', $p - $col));
					elseif($p < $col) {
						$this->outLn();
						$this->outS(self::rep(' ', $p));
					}
				}
			} else {
				$noNL = false;
				$this->evaluate();
				if($this->vt == '$') $s = $this->vs;
				else {
					$s = self::numToStr($this->vn, $this->vt);
					$p = $this->outCol() + strlen($s);
					if($this->nextCh() !== ',' || ($w < 255 && $p >= $w - $w % 14 - 14) ||
					   ($p + 1) % 14 != 0) {
						$s .= ' ';
					}
				}
				$p = $this->outCol();
				if($w < 255 && $p > 0 && $p + strlen($s) > $w) $this->outLn();
				$this->outS($s);
			}
		}
		if(!$noNL) $this->outLn();
	}

	private function doWrite() {
		$this->outF = 0;
		if($this->accept('#')) $this->fileTarget();
		while(!$this->endOfStmt()) {
			$this->evaluate();
			if($this->vt == '$') $s = '"'.$this->vs.'"';
			else $s = ltrim(self::numToStr($this->vn, $this->vt), ' ');
			$this->outS($s);
			if($this->accept(',') || $this->accept(';')) $this->outS(',');
			else break;
		}
		$this->outLn();
	}

	// ----- INPUT, LINE INPUT, DATA, READ et RESTORE -----------------------------

	private function fileInput($isLine) {
		$n = $this->checkFile($this->evalI(), 'I');
		$this->expect(',');
		do {
			$r = $this->getVarRef();
			if($this->fEof($n)) $this->err(62);
			$s = '';
			$c = $this->fGet($n);
			if($isLine) {
				while($c !== "\r" && $c !== "\n" && $c !== "\x1A") {
					$s .= $c;
					$c = $this->fGet($n);
				}
			} else {
				while($c === ' ' || $c === "\r" || $c === "\n") $c = $this->fGet($n);
				if($c === "\x1A") $this->err(62);
				if($c === '"' && $r->t == '$') {
					$c = $this->fGet($n);
					while($c !== '"' && $c !== "\x1A") {
						$s .= $c;
						$c = $this->fGet($n);
					}
					$c = $this->fGet($n);
					while($c === ' ') $c = $this->fGet($n);
				} else {
					while($c !== ',' && $c !== "\r" && $c !== "\n" && $c !== "\x1A" &&
					      ($r->t == '$' || $c !== ' ')) {
						$s .= $c;
						$c = $this->fGet($n);
					}
					if($r->t == '$') $s = self::rt($s);
					else while($c === ' ') $c = $this->fGet($n);
				}
				// Le caractère lu en trop sera relu
				if($c !== ',' && $c !== "\r" && $c !== "\n" && $c !== "\x1A") $this->files[$n]['look'] = $c;
			}
			if($c === "\r" && $this->fPeek($n) === "\n") $this->fGet($n);
			$s = substr($s, 0, 255);
			if($r->t == '$') $this->setStr($s);
			else {
				$p = 0;
				list($ok, $v, $t) = $this->scanNum($s, $p, true);
				$this->fix($ok ? $v : 0, $ok ? $t : '!');
			}
			$this->storeVal($r);
		} while(!$isLine && $this->accept(','));
	}

	private function doInput($isLine) {
		if($this->accept('#')) {
			$this->fileInput($isLine);
			return;
		}
		$this->accept(';');
		$prompt = '';
		if($this->nextCh() === '"') {
			$prompt = $this->quoted();
			if($this->accept(';')) {
				if(!$isLine) $prompt .= '? ';
			} elseif(!$this->accept(',')) $this->synErr();
		} elseif(!$isLine) $prompt = '? ';
		$varPos = $this->currPos;
		while(true) {
			$this->outF = 0;
			$this->outS($prompt);
			$ln = $this->editLine();
			if($ln === null) {
				$this->outLn();
				$this->doBreak($this->stmtPos);
				return;
			}
			if($isLine) {
				$r = $this->getVarRef();
				$this->setStr($ln);
				$this->storeVal($r);
				return;
			}
			// Une première passe vérifie la saisie, la seconde range les valeurs
			$ok = true;
			for($pass = 0; $pass < 2 && $ok; $pass++) {
				$this->currPos = $varPos;
				$p = 0;
				$len = strlen($ln);
				do {
					$r = $this->getVarRef();
					while($p < $len && $ln[$p] === ' ') $p++;
					if($r->t == '$') {
						if($p < $len && $ln[$p] === '"') {
							$start = ++$p;
							while($p < $len && $ln[$p] !== '"') $p++;
							$v = (string)substr($ln, $start, $p - $start);
							$p++;
							while($p < $len && $ln[$p] === ' ') $p++;
						} else {
							$start = $p;
							while($p < $len && $ln[$p] !== ',') $p++;
							$v = self::rt((string)substr($ln, $start, $p - $start));
						}
						$this->setStr($v);
					} else {
						$this->vn = 0;
						$this->vt = '!';
						if($p < $len && $ln[$p] !== ',') {
							try {
								list($ok, $v, $t) = $this->scanNum($ln, $p, true);
								$this->vn = $v;
								$this->vt = $t;
							} catch(GwError $e) {
								$ok = false;
							}
						}
						while($p < $len && $ln[$p] === ' ') $p++;
						if($r->t == '%' && ($this->vn < -32768 || $this->vn > 32767)) $ok = false;
					}
					if(!$ok) break;
					if($pass == 1) $this->storeVal($r);
					if($this->accept(',')) {
						if($p < $len && $ln[$p] === ',') $p++;
						else $ok = false;
					} else {
						if($p < $len) $ok = false;
						break;
					}
				} while($ok);
			}
			if($ok) return;
			$this->outS('?Recommencez depuis le début');
			$this->outLn();
		}
	}

	/** Retourne la prochaine donnée d'un DATA, ou null. */
	private function nextData() {
		while($this->dataPtr <= count($this->prog)) {
			list($num, $text) = $this->prog[$this->dataPtr-1];
			$len = strlen($text);
			$p = $this->dataPos;
			if(!$this->dataIn) {
				while($p < $len) {
					$c = $text[$p];
					if($c === '"') {
						do $p++; while($p < $len && $text[$p] !== '"');
						$p++;
					} elseif($c === "'" || $c === chr(0x80 + kREM)) $p = $len;
					elseif($c === chr(0x80 + kDATA)) {
						$this->dataIn = true;
						$p++;
						break;
					} else $p += $c === "\xFF" ? 2 : 1;
				}
				if(!$this->dataIn) {
					$this->dataPtr++;
					$this->dataPos = 0;
					continue;
				}
			}
			while($p < $len && $text[$p] === ' ') $p++;
			if($p < $len && $text[$p] === '"') {
				$q = ++$p;
				while($p < $len && $text[$p] !== '"') $p++;
				$v = (string)substr($text, $q, $p - $q);
				while($p < $len && $text[$p] !== ',' && $text[$p] !== ':') $p++;
			} else {
				$q = $p;
				while($p < $len && $text[$p] !== ',' && $text[$p] !== ':') $p++;
				$v = self::rt((string)substr($text, $q, $p - $q));
			}
			if($p < $len && $text[$p] === ',') $p++;
			else $this->dataIn = false;
			$this->dataPos = $p;
			$this->dataLine = $num;
			return $v;
		}
		return null;
	}

	private function doRead() {
		do {
			$r = $this->getVarRef();
			$v = $this->nextData();
			if($v === null) $this->err(4);
			if($r->t == '$') $this->setStr($v);
			else {
				$this->vn = 0;
				$this->vt = '!';
				if($v !== '') {
					$p = 0;
					list($ok, $x, $t) = $this->scanNum($v, $p, true);
					if(!$ok || $p < strlen($v)) {
						$this->forceLine = $this->dataLine;
						$this->synErr();
					}
					$this->vn = $x;
					$this->vt = $t;
				}
			}
			$this->storeVal($r);
		} while($this->accept(','));
	}

	private function doRestore() {
		$this->dataPtr = 1;
		$this->dataPos = 0;
		$this->dataIn = false;
		if($this->isDigit()) {
			list($found, $i) = $this->findLine($this->parseLineNum());
			if(!$found) $this->err(8);
			$this->dataPtr = $i;
		}
	}

	// ----- OPEN, CLOSE, FIELD, GET, PUT, LSET et RSET ----------------------------

	private function doOpen() {
		$name = $this->evalS();
		$m = ' ';
		$rl = 128;
		if($this->acceptTok(kFOR)) {
			if($this->acceptTok(kINPUT)) $m = 'I';
			else {
				$modes = array('OUTPUT' => 'O', 'APPEND' => 'A', 'RANDOM' => 'R');
				$w = $this->readWord();
				if(!isset($modes[$w])) $this->synErr();
				$m = $modes[$w];
			}
			if($this->readWord() != 'AS') $this->synErr();
			$this->accept('#');
			$n = $this->evalI();
			if($this->acceptTok(kLEN)) {
				$this->expect('=');
				$rl = $this->evalI();
			}
		} else {
			if($name !== '') $m = strtoupper($name[0]);
			$this->expect(',');
			$this->accept('#');
			$n = $this->evalI();
			$this->expect(',');
			$name = $this->evalS();
			if($this->accept(',')) $rl = $this->evalI();
		}
		if($n < 1 || $n > MAX_FILE) $this->err(52);
		if(isset($this->files[$n])) $this->err(55);
		if($rl < 1 || $rl > 32767) $this->err(5);
		if(strpos('IOAR', $m) === false) $this->err(54);
		if($m == 'I' || $m == 'R') $name = self::findFile($name);
		$modes = array('I' => 'rb', 'O' => 'wb', 'A' => 'ab', 'R' => 'c+b');
		$h = ($name === '' || is_dir($name)) ? false : @fopen($name, $modes[$m]);
		if($h === false) $this->err(self::ioError($name));
		$this->files[$n] = array('h' => $h, 'mode' => $m, 'col' => 0, 'cnt' => 0, 'look' => null,
		                         'len' => $rl, 'buf' => str_repeat("\0", $rl), 'rec' => 0, 'eof' => false);
	}

	private function doClose() {
		if($this->endOfStmt()) {
			$this->closeAll();
			return;
		}
		do {
			$this->accept('#');
			$n = $this->evalI();
			if($n < 1 || $n > MAX_FILE) $this->err(52);
			$this->closeFile($n);
		} while($this->accept(','));
	}

	private function syncFields($n) {
		foreach($this->fields as $f) {
			if($f['f'] == $n) $f['ref']->set((string)substr($this->files[$n]['buf'], $f['ofs'], $f['len']));
		}
	}

	private function doField() {
		$this->accept('#');
		$n = $this->checkFile($this->evalI(), 'R');
		$o = 0;
		while($this->accept(',')) {
			$w = $this->evalB();
			if($this->readWord() != 'AS') $this->synErr();
			$r = $this->getVarRef();
			if($r->t != '$') $this->err(13);
			if($o + $w > $this->files[$n]['len']) $this->err(50);
			$this->dropFields(0, $r->id());
			$this->fields[] = array('f' => $n, 'ofs' => $o, 'len' => $w, 'ref' => $r);
			$o += $w;
		}
		$this->syncFields($n);
	}

	private function doFileGetPut($isPut) {
		$this->accept('#');
		$n = $this->checkFile($this->evalI(), 'R');
		$rec = $this->files[$n]['rec'] + 1;
		if($this->accept(',')) $rec = floor($this->evalN());
		if($rec < 1 || $rec > 16777215) $this->err(63);
		$f = &$this->files[$n];
		fseek($f['h'], ((int)$rec - 1) * $f['len']);
		if($isPut) {
			if(@fwrite($f['h'], $f['buf']) === false) $this->err(57);
			fflush($f['h']);
		} else {
			$s = (string)fread($f['h'], $f['len']);
			$f['eof'] = strlen($s) < $f['len'];
			$f['buf'] = str_pad($s, $f['len'], "\0");
			$this->syncFields($n);
		}
		$f['rec'] = (int)$rec;
	}

	private function doLRSet($isR) {
		$r = $this->getVarRef();
		if($r->t != '$') $this->err(13);
		$this->expect('=');
		$v = $this->evalS();
		$field = null;
		foreach($this->fields as $f) if($f['ref']->id() === $r->id()) $field = $f;
		$l = $field ? $field['len'] : strlen($r->get());
		$v = (string)substr($v, 0, $l);
		$s = str_pad($v, $l, ' ', $isR ? STR_PAD_LEFT : STR_PAD_RIGHT);
		if($field) {
			$this->files[$field['f']]['buf'] =
				substr_replace($this->files[$field['f']]['buf'], $s, $field['ofs'], $l);
		}
		$r->set($s);
	}

	// ----- BSAVE, BLOAD, CALL, PALETTE et WAIT ------------------------------------

	private function doBSaveLoad($isLoad) {
		$name = $this->evalS();
		$s = $this->defSeg;
		$o = $l = 0;
		$hasO = $this->accept(',');
		if($hasO) $o = self::word($this->evalN());
		if(!$isLoad) {
			$this->expect(',');
			$l = self::word($this->evalN());
		}
		if($isLoad) {
			$name = self::findFile($name);
			$data = is_file($name) ? @file_get_contents($name) : false;
			if($data === false) $this->err(self::ioError($name));
			if(strlen($data) < 7 || $data[0] !== "\xFD") $this->err(54);
			$h = unpack('vs/vo/vl', substr($data, 1, 6));
			if(!$hasO) $o = $h['o'];
			$n = min($h['l'], strlen($data) - 7);
			for($i = 0; $i < $n; $i++) $this->pokeB($o + $i, ord($data[7 + $i]));
		} else {
			$data = "\xFD".pack('vvv', $s, $o, $l);
			for($i = 0; $i < $l; $i++) $data .= chr($this->peekB($o + $i));
			if(@file_put_contents($name, $data) === false) $this->err(self::ioError($name));
		}
	}

	private function doCall() {
		if(!self::isAlpha($this->nextCh())) $this->synErr();
		$k = $this->readName();
		if(isset($this->vars->d[$k]) && substr($k, -1) == '$') $this->err(13);
		if($this->accept('(')) {
			do $this->getVarRef(); while($this->accept(','));
			$this->expect(')');
		}
		$this->err(5); // Pas de langage machine
	}

	/** Référence à un tableau (nom seul ou élément de départ). */
	private function arrRef() {
		$this->skipSp();
		$p = $this->currPos;
		if(!self::isAlpha($this->cur())) $this->synErr();
		$k = $this->readName();
		$o = 0;
		$c = $this->cur();
		if($c === '(' || $c === '[') {
			$this->currPos = $p;
			$r = $this->getVarRef();
			$o = $r->k * array('%' => 2, '!' => 4, '#' => 8, '$' => 4)[$r->t];
		}
		if(!isset($this->arrays[$k])) $this->err(5);
		return array($this->arrays[$k], $o);
	}

	private function setPal($a, $c) {
		if($this->inGraph) {
			$this->palette[$this->gColor($a) & 15] = $c;
			$this->gDirty = true;
		}
	}

	private function doPalette() {
		if($this->endOfStmt()) {
			$this->resetPalette();
			$this->gDirty = true;
			return;
		}
		if($this->acceptTok(kUSING)) {
			list($a, $o) = $this->arrRef();
			if($a->type != '%') $this->err(13);
			if($o + 32 > $a->count * 2) $this->err(5);
			for($i = 0; $i < 16; $i++) {
				$c = $this->getInt($a, $o + $i * 2);
				if($c >= 0 && $c <= 63) $this->setPal($i, $c);
			}
			return;
		}
		$a = $this->evalI();
		$this->expect(',');
		$c = $this->evalI();
		if($a < 0 || $a > 15 || $c < -1 || $c > 63) $this->err(5);
		if($c >= 0) $this->setPal($a, $c);
	}

	private function doWait() {
		$this->evalN();
		$this->expect(',');
		$this->evalB();
		if($this->accept(',')) $this->evalB();
	}

	// ----- Affectations et déclarations -------------------------------------------

	private function doLet() {
		$r = $this->getVarRef();
		$this->expect('=');
		$this->evaluate();
		$this->storeVal($r);
	}

	private function doMidStmt() {
		$this->expect('(');
		$r = $this->getVarRef();
		if($r->t != '$') $this->err(13);
		$this->expect(',');
		$n = $this->evalB();
		$m = 255;
		if($this->accept(',')) $m = $this->evalB();
		$this->expect(')');
		$this->expect('=');
		$s = $this->evalS();
		$v = $r->get();
		if($n == 0 || $n > strlen($v)) $this->err(5);
		$m = min($m, strlen($s), strlen($v) - $n + 1);
		$r->set(substr_replace($v, substr($s, 0, $m), $n - 1, $m));
	}

	private function doDim() {
		do {
			if(!self::isAlpha($this->nextCh())) $this->synErr();
			$k = $this->readName();
			if(!($this->accept('(') || $this->accept('['))) $this->synErr();
			$d = array();
			do {
				if(count($d) >= MAX_DIM) $this->err(9);
				$d[] = $this->evalI();
			} while($this->accept(','));
			if(!($this->accept(')') || $this->accept(']'))) $this->synErr();
			if(isset($this->arrays[$k])) $this->err(10);
			$this->makeArr($k, $d);
		} while($this->accept(','));
	}

	private function doErase() {
		do {
			if(!self::isAlpha($this->nextCh())) $this->synErr();
			$k = $this->readName();
			if($this->accept('(')) $this->expect(')');
			if(!isset($this->arrays[$k])) $this->err(5);
			unset($this->arrays[$k]);
		} while($this->accept(','));
	}

	private function doOption() {
		if($this->readWord() != 'BASE') $this->synErr();
		$n = $this->parseLineNum();
		if($n > 1) $this->synErr();
		if($this->arrays) $this->err(10);
		$this->optBase = $n;
	}

	private function doDef() {
		if($this->acceptTok(kFN)) {
			if($this->currLinePtr == 0) $this->err(12);
			if(!self::isAlpha($this->nextCh())) $this->synErr();
			$k = $this->readName();
			$this->fns[$k] = array($this->currLinePtr, $this->currPos);
			$this->skipStmt();
		} elseif($this->acceptTok(kUSR)) {
			$n = 0;
			if(ctype_digit($this->cur())) {
				$n = (int)$this->cur();
				$this->currPos++;
			}
			$this->expect('=');
			$this->evalN();
			$this->usrDef |= 1 << $n;
		} else {
			if($this->readWord() != 'SEG') $this->synErr();
			$this->defSeg = 0;
			if($this->accept('=')) $this->defSeg = self::word($this->evalN());
		}
	}

	private function doDefType($t) {
		$types = array(44 => '$', 45 => '%', 46 => '!', 47 => '#');
		do {
			$d = $this->nextCh();
			if(!self::isAlpha($d)) $this->synErr();
			$this->currPos++;
			$e = $d;
			if($this->accept('-')) {
				$e = $this->nextCh();
				if(!self::isAlpha($e)) $this->synErr();
				$this->currPos++;
			}
			for($c = ord($d); $c <= ord($e); $c++) $this->defT[chr($c)] = $types[$t];
		} while($this->accept(','));
	}

	private function doSwap() {
		$a = $this->getVarRef();
		$this->expect(',');
		$b = $this->getVarRef();
		if($a->t != $b->t) $this->err(13);
		$v = $a->get();
		$a->set($b->get());
		$b->set($v);
	}

	// ----- Boucles, sous-programmes et conditions ---------------------------------

	/** Recherche du NEXT (ou WEND) correspondant, en sautant les blocs imbriqués. */
	private function scanTo($open, $close) {
		$depth = 0;
		while(true) {
			if($this->currPos >= strlen($this->currLine)) {
				if($this->currLinePtr == 0 || $this->currLinePtr >= count($this->prog)) return false;
				$this->loadLine($this->currLinePtr + 1);
				$this->currPos = 0;
				continue;
			}
			$c = $this->currLine[$this->currPos];
			if($c === '"') { $this->skipString(); continue; }
			if($c === "'") { $this->currPos = strlen($this->currLine); continue; }
			$t = $this->tokAt($this->currPos);
			if($t > 0) $this->skipTok();
			else $this->currPos++;
			if($t == kREM) $this->currPos = strlen($this->currLine);
			elseif($t == kDATA) $this->skipData();
			elseif($t == $open) $depth++;
			elseif($t == $close) {
				if($close == kNEXT) {
					do {
						if(self::isAlpha($this->nextCh())) {
							while(self::isName($this->cur())) $this->currPos++;
							if(strpos('%!#$', $this->cur()) !== false) $this->currPos++;
						}
						if($depth == 0) return true;
						$depth--;
					} while($this->accept(','));
				} else {
					if($depth == 0) return true;
					$depth--;
				}
			}
		}
	}

	private function doNext() {
		do {
			$i = count($this->forStk);
			if($i == 0) $this->err(1);
			if(!$this->endOfStmt()) {
				$id = $this->getVarRef()->id();
				while($i > 0 && $this->forStk[$i-1]['id'] !== $id) $i--;
				if($i == 0) $this->err(1);
			}
			$this->forStk = array_slice($this->forStk, 0, $i);
			$f = $this->forStk[$i-1];
			$this->storeNum($f['ref'], $f['ref']->get() + $f['stp']);
			$v = $f['ref']->get();
			if(($f['stp'] >= 0 && $v <= $f['lim']) || ($f['stp'] < 0 && $v >= $f['lim'])) {
				$this->loadLine($f['lp']);
				$this->currPos = $f['pos'];
				return;
			}
			array_pop($this->forStk);
		} while($this->accept(','));
	}

	private function doFor() {
		$r = $this->getVarRef();
		if($r->t == '$') $this->err(13);
		$this->expect('=');
		$x = $this->evalN();
		$this->expectTok(kTO);
		$lim = $this->evalN();
		$stp = 1;
		if($this->acceptTok(kSTEP)) $stp = $this->evalN();
		if(!$this->endOfStmt()) $this->synErr();
		if($r->t == '%') {
			$lim = $this->cint($lim);
			$stp = $this->cint($stp);
		} elseif($r->t == '!') {
			$lim = self::sng($lim);
			$stp = self::sng($stp);
		}
		$this->storeNum($r, $x);
		$id = $r->id();
		for($i = count($this->forStk) - 1; $i >= 0; $i--) {
			if($this->forStk[$i]['id'] === $id) {
				$this->forStk = array_slice($this->forStk, 0, $i);
				break;
			}
		}
		if(count($this->forStk) >= MAX_FOR) $this->err(7);
		$this->forStk[] = array('ref' => $r, 'id' => $id, 'lim' => $lim, 'stp' => $stp,
		                        'lp' => $this->currLinePtr, 'pos' => $this->currPos);
		$v = $r->get();
		if(($stp >= 0 && $v > $lim) || ($stp < 0 && $v < $lim)) {
			array_pop($this->forStk);
			if(!$this->scanTo(kFOR, kNEXT)) $this->err(26);
			if($this->accept(',')) $this->doNext();
		}
	}

	private function doWhile() {
		$p = $this->stmtPos;
		$v = $this->evalN();
		$n = count($this->whileStk);
		$top = $n > 0 && $this->whileStk[$n-1][0] == $this->currLinePtr && $this->whileStk[$n-1][1] == $p;
		if($v != 0) {
			if(!$top) {
				if($n >= MAX_WHILE) $this->err(7);
				$this->whileStk[] = array($this->currLinePtr, $p);
			}
		} else {
			if($top) array_pop($this->whileStk);
			if(!$this->scanTo(kWHILE, kWEND)) $this->err(29);
		}
	}

	private function doWend() {
		if(!$this->whileStk) $this->err(30);
		$w = $this->whileStk[count($this->whileStk)-1];
		$this->loadLine($w[0]);
		$this->currPos = $w[1];
		$this->jumped = true;
	}

	private function gosubFrame($jmp, $ev) {
		return array('lp' => $this->currLinePtr, 'pos' => $this->currPos, 'for' => count($this->forStk),
		             'while' => count($this->whileStk), 'jmp' => $jmp, 'ev' => $ev);
	}

	private function pushGosub($n) {
		if(count($this->gosubStk) >= MAX_GOSUB) $this->err(7);
		$frame = $this->gosubFrame(false, 0);
		$this->jumpTo($n);
		$this->gosubStk[] = $frame;
	}

	private function doReturn() {
		if(!$this->gosubStk) $this->err(3);
		$g = array_pop($this->gosubStk);
		$this->forStk = array_slice($this->forStk, 0, $g['for']);
		$this->whileStk = array_slice($this->whileStk, 0, $g['while']);
		if($g['ev'] > 0 && !empty($this->evSt[$g['ev']]) && $this->evSt[$g['ev']] == 2) {
			$this->evSt[$g['ev']] = 1;
		}
		if($this->isDigit()) $this->jumpTo($this->parseLineNum());
		else {
			$this->loadLine($g['lp']);
			$this->currPos = $g['pos'];
			$this->jumped = $g['jmp'];
		}
	}

	// Interception des événements : KEY(n), TIMER, COM(n), PEN, PLAY, STRIG(n)
	private function evParse($t, $isOn) {
		$x = 0;
		if($t != kPEN && ($isOn || ($t != kTIMER && $t != kPLAY))) {
			$this->expect('(');
			$x = $this->evalN();
			$this->expect(')');
		}
		$n = self::roundI($x);
		switch($t) {
			case kKEY: if($n < 1 || $n > 20) $this->err(5); return $n;
			case kTIMER:
				if($isOn) {
					if($x <= 0 || $x > 86400) $this->err(5);
					$this->timerInt = $x;
				}
				return 21;
			case kCOM: if($n < 1 || $n > 2) $this->err(5); return 21 + $n;
			case kPEN: return 24;
			case kPLAY: return 25;
			default:
				if($n < 0 || $n > 6 || ($n & 1)) $this->err(5);
				return 26 + intdiv($n, 2);
		}
	}

	private function doEvSet($i) {
		if($this->acceptTok(kON)) {
			$this->evSt[$i] = 1;
			if($i == 21) $this->timerRef = self::secs();
			if($i <= 14) $this->rawMode(true);
		} elseif($this->acceptTok(kOFF)) {
			$this->evSt[$i] = 0;
			$this->evPend[$i] = false;
		} elseif($this->acceptTok(kSTOP)) $this->evSt[$i] = 2;
		else $this->synErr();
	}

	/** Déclenche un événement en attente : GOSUB implicite. */
	private function fireEvent() {
		if(!empty($this->evSt[21]) && $this->evSt[21] == 1) {
			$s = self::secs() - $this->timerRef;
			if($s < 0) $s += 86400;
			if($s >= $this->timerInt) {
				$this->evPend[21] = true;
				$this->timerRef = self::secs();
			}
		}
		for($i = 1; $i <= 29; $i++) {
			if(empty($this->evPend[$i]) || empty($this->evSt[$i]) || $this->evSt[$i] != 1 ||
			   empty($this->evLine[$i])) {
				continue;
			}
			$this->evPend[$i] = false;
			list($found, $j) = $this->findLine($this->evLine[$i]);
			if(count($this->gosubStk) < MAX_GOSUB && $found) {
				$this->gosubStk[] = $this->gosubFrame(true, $i);
				$this->evSt[$i] = 2;
				$this->gotoIdx($j);
			}
			return;
		}
	}

	private function doOn() {
		$t = $this->peekTok();
		if(in_array($t, array(kKEY, kTIMER, kCOM, kPEN, kPLAY, kSTRIG))) {
			$this->skipTok();
			$n = $this->evParse($t, true);
			$this->expectTok(kGOSUB);
			$l = $this->parseLineNum();
			if($l != 0 && !$this->findLine($l)[0]) $this->err(8);
			$this->evLine[$n] = $l;
			return;
		}
		if($this->acceptTok(kERROR)) {
			$this->expectTok(kGOTO);
			$l = $this->parseLineNum();
			if($l == 0) {
				$this->onErrLine = 0;
				if($this->inHandler) {
					$this->forceLine = $this->errLin;
					$this->err($this->errNum);
				}
			} else {
				if(!$this->findLine($l)[0]) $this->err(8);
				$this->onErrLine = $l;
			}
			return;
		}
		$n = $this->evalI();
		if($n < 0 || $n > 255) $this->err(5);
		$isSub = false;
		if($this->acceptTok(kGOSUB)) $isSub = true;
		elseif(!$this->acceptTok(kGOTO)) $this->synErr();
		$k = $target = 0;
		do {
			$k++;
			$l = $this->parseLineNum();
			if($k == $n) $target = $l;
		} while($this->accept(','));
		if($n == 0 || $n > $k) return;
		if($isSub) $this->pushGosub($target);
		else $this->jumpTo($target);
	}

	private function doIf() {
		$this->evaluate();
		if($this->vt == '$') $this->err(13);
		$cond = $this->vn != 0;
		$this->accept(',');
		$isGoto = $this->acceptTok(kGOTO);
		if(!$isGoto && !$this->acceptTok(kTHEN)) $this->synErr();
		if(!$cond) {
			// Recherche du ELSE correspondant en tenant compte des IF imbriqués
			$isGoto = false;
			$depth = 0;
			while(true) {
				if($this->currPos >= strlen($this->currLine)) return;
				$c = $this->currLine[$this->currPos];
				if($c === '"') $this->skipString();
				elseif($c === "'") $this->currPos = strlen($this->currLine);
				else {
					$t = $this->tokAt($this->currPos);
					if($t > 0) $this->skipTok();
					else $this->currPos++;
					if($t == kREM) $this->currPos = strlen($this->currLine);
					elseif($t == kDATA) $this->skipData();
					elseif($t == kIF) $depth++;
					elseif($t == kELSE) {
						if($depth == 0) break;
						$depth--;
					}
				}
			}
		}
		if($this->isDigit()) $this->jumpTo($this->parseLineNum());
		elseif($isGoto) $this->synErr();
		else $this->jumped = true;
	}

	// ----- Programme : effacement, chargement, sauvegarde -------------------------

	private function resetRun() {
		$this->forStk = $this->gosubStk = $this->whileStk = array();
		$this->dataPtr = 1;
		$this->dataPos = 0;
		$this->dataIn = false;
	}

	private function clearVars() {
		$this->fields = array();
		$this->vars = new Store();
		$this->arrays = $this->fns = $this->varPtrs = $this->ptrKeys = array();
	}

	private function clearAll() {
		$this->clearVars();
		$this->defT = array();
		$this->optBase = 0;
		$this->resetRun();
		$this->rndX = 0x4FC752;
		$this->onErrLine = 0;
		$this->inHandler = false;
		$this->contOk = false;
		$this->closeAll();
		$this->evSt = $this->evPend = $this->evLine = array();
		$this->commonStr = ',';
	}

	private static function addExt($s) {
		return preg_match('/\.[^.\\\\\/:]*$/', $s) ? $s : $s.'.BAS';
	}

	/** Charge un programme enregistré en format binaire (en jetons). */
	private function loadBinary($data) {
		$pos = 1; // Saute la signature FF
		$len = strlen($data);
		$pend = -1;
		$eof = false;
		$rb = function() use ($data, $len, &$pos, &$pend, &$eof) {
			if($pend >= 0) {
				$b = $pend;
				$pend = -1;
				return $b;
			}
			if($pos >= $len) {
				$eof = true;
				return 0;
			}
			return ord($data[$pos++]);
		};
		$rw = function() use ($rb) {
			$low = $rb();
			return $low + $rb() * 256;
		};
		$num = function($t, $k) use ($rb) {
			$buf = '';
			for($i = 0; $i < $k; $i++) $buf .= chr($rb());
			$x = self::mbfToNum($buf, $k - 1);
			$s = ltrim(self::numToStr($x, $t), ' ');
			if($t == '#' && strpos($s, 'D') === false && strlen($s) <= 8) $s .= '#';
			elseif($t == '!' && strpos($s, '.') === false && strpos($s, 'E') === false && abs($x) <= 32767) {
				$s .= '!';
			}
			return $s;
		};
		$signes = '>=<+-*/^';
		do {
			if($rw() == 0) break;
			$n = $rw();
			$s = '';
			$lit = $inQ = $dataM = false;
			while(true) {
				$b = $rb();
				if($b == 0 || $eof) break;
				if($lit || ($inQ && $b != 0x22)) $s .= chr($b);
				elseif($b == 0x22) { $inQ = !$inQ; $s .= '"'; }
				elseif($dataM) { $s .= chr($b); if($b == 0x3A) $dataM = false; }
				elseif($b == 0x0B) $s .= '&O'.self::numBase($rw(), 8);
				elseif($b == 0x0C) $s .= '&H'.self::numBase($rw(), 16);
				elseif($b == 0x0D || $b == 0x0E) $s .= $rw();
				elseif($b == 0x0F) $s .= $rb();
				elseif($b >= 0x11 && $b <= 0x1B) $s .= $b - 0x11;
				elseif($b == 0x1C) { $v = $rw(); $s .= $v > 32767 ? $v - 65536 : $v; }
				elseif($b == 0x1D) $s .= $num('!', 4);
				elseif($b == 0x1F) $s .= $num('#', 8);
				elseif($b == 0x3A) {
					$b2 = $rb();
					if($b2 == 0xA1) $s .= self::tokStr(kELSE);
					elseif($b2 == 0x8F) {
						// « :REM' » est la forme en jetons de l'apostrophe ; un « :REM »
						// ordinaire doit conserver son deux-points
						$b3 = $rb();
						$s .= $b3 == 0xD9 ? "'" : ':'.self::tokStr(kREM);
						if($b3 != 0xD9) $pend = $b3;
						$lit = true;
					} else { $s .= ':'; $pend = $b2; }
				} elseif($b == 0x8F) {
					$b2 = $rb();
					if($b2 == 0xD9) $s .= "'";
					else { $s .= self::tokStr(kREM); $pend = $b2; }
					$lit = true;
				} elseif($b == 0x84) { $s .= self::tokStr(kDATA); $dataM = true; }
				elseif($b >= 0xE6 && $b <= 0xED) $s .= $signes[$b - 0xE6];
				elseif($b == 0xF4) $s .= '\\';
				elseif($b == 0xD9) $s .= "'";
				elseif($b >= 0xFD) {
					$b2 = $rb() - 0x81 + array(0xFD => 205, 0xFE => 165, 0xFF => 128)[$b];
					if($b2 >= 128 && $b2 <= 215) $s .= self::tokStr($b2);
				} else $s .= chr($b);
			}
			$this->storeLine($n, substr($s, 0, 255));
		} while(!$eof);
	}

	private function loadProgram($name, $merge) {
		$name = self::addExt($name);
		$path = self::findFile($name);
		$data = is_file($path) ? @file_get_contents($path) : false;
		if($data === false) $this->err(self::ioError($path));
		$first = $data === '' ? '' : $data[0];
		if(!$merge) $this->prog = array();
		if($first === "\xFF") {
			if($merge) $this->err(54);
			$this->loadBinary($data);
		} else {
			if($first === "\xFE") $this->err(54); // Fichier protégé
			if(($p = strpos($data, "\x1A")) !== false) $data = substr($data, 0, $p);
			if(substr($data, 0, 3) === "\xEF\xBB\xBF") $data = substr($data, 3);
			foreach(preg_split('/\r\n|\r|\n/', $data) as $s) {
				$s = self::lt(substr($s, 0, 255));
				if($s === '') continue;
				if(!ctype_digit($s[0])) $this->err(66);
				$p = strspn($s, '0123456789');
				$n = (int)substr($s, 0, min($p, 7));
				if($n > 65529) $this->synErr();
				$this->storeLine($n, self::crunch(self::lt((string)substr($s, $p))));
			}
		}
		$this->fileName = $name;
	}

	private function doSave() {
		$name = $this->fileName;
		if(!$this->endOfStmt() && $this->nextCh() !== ',') $name = $this->evalS();
		if($this->accept(',')) $this->readWord();
		if($name === '') $this->err(64);
		$name = self::addExt($name);
		$out = '';
		foreach($this->prog as $l) $out .= $l[0].' '.self::detok($l[1]).PHP_EOL;
		if(is_dir($name) || @file_put_contents($name, $out) === false) $this->err(self::ioError($name));
		$this->fileName = $name;
	}

	private function parseRange() {
		$a = 0;
		$b = 65535;
		if($this->isDigit()) {
			$a = $b = $this->parseLineNum();
			if($this->accept('-')) {
				$b = 65535;
				if($this->isDigit()) $b = $this->parseLineNum();
			}
		} elseif($this->accept('-')) $b = $this->parseLineNum();
		return array($a, $b);
	}

	private function doList($dev) {
		list($a, $b) = $this->parseRange();
		$this->outF = $dev;
		foreach($this->prog as $l) {
			if($l[0] < $a || $l[0] > $b) continue;
			$this->outS($l[0].' ');
			$this->outS(self::detok($l[1]));
			$this->outLn();
			if($this->breakFlag) {
				$this->breakFlag = false;
				break;
			}
		}
		$this->outF = 0;
		$this->stopExec = true;
	}

	private function deleteRange($a, $b) {
		$n = count($this->prog);
		$this->prog = array_values(array_filter($this->prog, function($l) use ($a, $b) {
			return $l[0] < $a || $l[0] > $b;
		}));
		return $n - count($this->prog);
	}

	private function doDelete() {
		list($a, $b) = $this->parseRange();
		if($this->deleteRange($a, $b) == 0) $this->err(5);
		$this->clearAll();
		$this->stopExec = true;
	}

	private function doRenum() {
		$new = 10;
		$old = 0;
		$step = 10;
		if($this->isDigit()) $new = $this->parseLineNum();
		if($this->accept(',')) {
			if($this->isDigit()) $old = $this->parseLineNum();
			if($this->accept(',')) $step = $this->parseLineNum();
		}
		$count = count($this->prog);
		$i0 = $this->findLine($old)[1];
		if($step == 0 || ($i0 > 1 && $i0 <= $count && $this->prog[$i0-2][0] >= $new) ||
		   $new + ($count - $i0) * $step > 65529) {
			$this->err(5);
		}
		$refs = array(kGOTO, kGOSUB, kTHEN, kELSE, kRESTORE, kRESUME, kRUN);
		$texts = array();
		foreach($this->prog as $l) {
			$s = $l[1];
			$p = 0;
			while($p < strlen($s)) {
				$c = $s[$p];
				if($c === '"') {
					do $p++; while($p < strlen($s) && $s[$p] !== '"');
					$p++;
					continue;
				}
				if($c === "'" || $c === chr(0x80 + kREM) || $c === chr(0x80 + kDATA)) break;
				if($c === "\xFF") {
					$t = isset($s[$p+1]) ? ord($s[$p+1]) : 0;
					$p += 2;
				} else {
					$t = ord($c) - 0x80;
					$p++;
				}
				if(!in_array($t, $refs)) continue;
				while(true) {
					$p += strspn($s, ' ', min($p, strlen($s)));
					if($p >= strlen($s) || !ctype_digit($s[$p])) break;
					$q = $p;
					$p += strspn($s, '0123456789', $p);
					$n = (int)substr($s, $q, min(7, $p - $q));
					list($found, $j) = $this->findLine($n);
					if($n <= 65529 && $found) {
						if($j >= $i0) {
							$u = (string)($new + ($j - $i0) * $step);
							$s = substr_replace($s, $u, $q, $p - $q);
							$p = $q + strlen($u);
						}
					} else $this->screenMsg('Ligne '.$n.' indéfinie'.MSG_AT_LINE.$l[0]);
					$p += strspn($s, ' ', min($p, strlen($s)));
					if($p >= strlen($s) || $s[$p] !== ',') break;
					$p++;
				}
			}
			$texts[] = $s;
		}
		foreach($texts as $i => $s) $this->prog[$i][1] = $s;
		for($i = $i0; $i <= $count; $i++) $this->prog[$i-1][0] = $new + ($i - $i0) * $step;
		$this->clearAll();
		$this->stopExec = true;
	}

	// ----- Commandes du système de fichiers --------------------------------------

	/** Fichiers correspondant à un nom DOS avec jokers. */
	private static function matchFiles($pattern) {
		$pattern = str_replace('\\', '/', $pattern);
		if(is_dir($pattern)) $pattern = rtrim($pattern, '/').'/*';
		$p = strrpos($pattern, '/');
		$dir = $p === false ? '.' : ($p == 0 ? '/' : substr($pattern, 0, $p));
		$mask = $p === false ? $pattern : substr($pattern, $p + 1);
		if($mask == '*.*') $mask = '*';
		$re = '/^'.strtr(preg_quote($mask, '/'), array('\*' => '.*', '\?' => '.')).'$/i';
		$found = array();
		foreach((array)@scandir($dir) as $n) {
			if($n !== '' && $n != '.' && $n != '..' && preg_match($re, $n)) {
				$found[$n] = ($p === false ? '' : rtrim($dir, '/').'/').$n;
			}
		}
		return $found;
	}

	private function doFiles() {
		$pattern = '*.*';
		if(!$this->endOfStmt()) $pattern = $this->evalS();
		$found = self::matchFiles($pattern);
		if(!$found) $this->err(53);
		$this->outF = 0;
		$this->outS((string)getcwd());
		$this->outLn();
		foreach($found as $name => $path) {
			$n = (string)$name;
			$i = strpos($n, '.');
			if($i > 0 && $i <= 8 && strlen($n) - $i - 1 <= 3) {
				$n = str_pad(substr($n, 0, $i), 8).substr($n, $i);
			} elseif($i === false && strlen($n) <= 8) $n = str_pad($n, 8);
			$n = str_pad($n, 12);
			if(is_dir($path)) $n .= '<DIR>';
			$n = str_pad($n, 18).' ';
			if($this->outCol() + strlen($n) > $this->scrW) $this->outLn();
			$this->outS($n);
		}
		if($this->outCol() > 0) $this->outLn();
		$this->outS((int)@disk_free_space('.').' octets libres');
		$this->outLn();
	}

	private function doKill() {
		$found = self::matchFiles($this->evalS());
		$found = array_filter($found, function($f) { return !is_dir($f); });
		if(!$found) $this->err(53);
		foreach($found as $f) if(!@unlink($f)) $this->err(70);
	}

	private function doName() {
		$old = $this->evalS();
		if($this->readWord() != 'AS') $this->synErr();
		$new = $this->evalS();
		$old = self::findFile($old);
		if(!file_exists($old)) $this->err(53);
		if(file_exists($new)) $this->err(58);
		if(!@rename($old, $new)) $this->err(self::ioError($new));
	}

	private function doDir($t) {
		$d = $this->evalS();
		if($t == kCHDIR) $ok = is_dir($d) && @chdir($d);
		elseif($t == kMKDIR) $ok = @mkdir($d);
		else $ok = @rmdir($d);
		if(!$ok) $this->err($t == kCHDIR ? 76 : 75);
	}

	private function doShell() {
		$c = '';
		if(!$this->endOfStmt()) $c = $this->evalS();
		if(!function_exists('passthru')) $this->err(5);
		$this->rawMode(false);
		if($c === '') $c = DIRECTORY_SEPARATOR == '/' ? '/bin/sh' : (string)getenv('COMSPEC');
		passthru($c);
	}

	/** PHP ne peut pas régler l'horloge : la valeur est seulement vérifiée. */
	private function doSetDateTime($t) {
		$this->expect('=');
		$s = $this->evalS();
		preg_match('/^(\d*)[-\/:]?(\d*)[-\/:]?(\d*)/', $s, $m);
		$n = array((int)$m[1], (int)$m[2], (int)$m[3]);
		if($t == kDATE) {
			if($n[0] < 1 || $n[0] > 12 || $n[1] < 1 || $n[1] > 31) $this->err(5);
		} elseif($n[0] > 23 || $n[1] > 59 || $n[2] > 59) $this->err(5);
	}

	private function doRandomize() {
		if($this->endOfStmt()) {
			do {
				$this->outF = 0;
				$this->outS('Germe du générateur aléatoire (-32768 à 32767)? ');
				$s = $this->editLine();
				if($s === null) {
					$this->outLn();
					$this->doBreak($this->stmtPos);
					return;
				}
				$p = 0;
				list($ok, $x) = $this->scanNum($s, $p, true);
				$ok = $ok && trim(substr($s, $p)) === '';
			} while(!$ok || $x < -32768 || $x > 32767);
		} else $x = $this->evalN();
		$this->rndX = ($this->rndX & 0xFF) | ((self::roundI($x) & 0xFFFF) << 8);
		$this->doRnd(1);
	}

	// ----- Écran et clavier -------------------------------------------------------

	private function doCls() {
		if(!$this->endOfStmt()) $this->evalI();
		if($this->inGraph) {
			if($this->viewOn) {
				list($x1, $y1, $x2, $y2) = $this->viewRect();
				$this->bar(0, 0, $x2 - $x1, $y2 - $y1, 0);
			} else $this->pix = array();
			$this->gText = array();
			$this->gCol = $this->gRow = 0;
			$this->gDirty = true;
			if($this->ttyOut) echo "\033[2J";
			return;
		}
		$this->clearScreen();
		if($this->keyFunction) $this->showFunctionKey();
	}

	/** Séquence ANSI d'une couleur DOS. */
	private static function ansiColor($c, $base) {
		$map = array(0, 4, 2, 6, 1, 5, 3, 7);
		return $base + $map[$c & 7] + (($c & 8) ? 60 : 0);
	}

	private function doColor() {
		$f = $b = -1;
		if(!$this->endOfStmt() && $this->nextCh() !== ',') $f = $this->evalI();
		if($this->accept(',')) {
			if(!$this->endOfStmt() && $this->nextCh() !== ',') $b = $this->evalI();
			if($this->accept(',')) $this->evalI();
		}
		if($f > 31 || $b > 15) $this->err(5);
		if($this->inGraph) {
			if($this->gMode == 1) {
				if($f >= 0) $this->gBack = $f & 15;
			} else {
				if($f >= 0) $this->gFore = $this->gColor($f);
				if($b >= 0) $this->gBack = $b;
			}
			$this->gDirty = true;
			return;
		}
		if($f >= 0) {
			$this->ansi(($f > 15 ? '5' : '25').';'.self::ansiColor($f & 15, 30).'m');
		}
		if($b >= 0) $this->ansi(self::ansiColor($b & 7, 40).'m');
	}

	private function doLocate() {
		$graph = $this->graphText();
		$r = $graph ? $this->gRow + 1 : $this->row;
		$c = ($graph ? $this->gCol : $this->col) + 1;
		if(!$this->endOfStmt() && $this->nextCh() !== ',') $r = $this->evalI();
		if($this->accept(',')) {
			if(!$this->endOfStmt() && $this->nextCh() !== ',') $c = $this->evalI();
			while($this->accept(',')) if(!$this->endOfStmt() && $this->nextCh() !== ',') $this->evalI();
		}
		if($graph) {
			if($r < 1 || $r > 24 || $c < 1 || $c > $this->scrW) $this->err(5);
			$this->gRow = $r - 1;
			$this->gCol = $c - 1;
			return;
		}
		if($r < $this->vTop || $r > $this->vBot || $c < 1 || $c > $this->scrW) $this->err(5);
		if($this->ttyOut) echo "\033[{$r};{$c}H";
		else {
			// Sortie redirigée : on approche la position avec des espaces
			if($r != $this->row || $c - 1 < $this->col) {
				echo "\n";
				$this->col = 0;
			}
			echo str_repeat(' ', $c - 1 - $this->col);
		}
		$this->row = $r;
		$this->col = $c - 1;
	}

	private function doKey() {
		if($this->nextCh() === '(') $this->doEvSet($this->evParse(kKEY, false));
		elseif($this->acceptTok(kON)) {
			$this->keyFunction = true;
			$this->showFunctionKey();
		} elseif($this->acceptTok(kOFF)) {
			$this->keyFunction = false;
			$this->showFunctionKey();
		} elseif($this->acceptTok(kLIST)) {
			for($n = 1; $n <= 10; $n++) {
				$this->outS('F'.$n.' '.str_replace("\r", '', $this->keyList[$n]));
				$this->outLn();
			}
		} else {
			$n = $this->evalI();
			$this->expect(',');
			$s = $this->evalS();
			if($n < 1 || $n > 10) $this->err(5);
			$this->keyList[$n] = substr($s, 0, 15);
			if($this->keyFunction) $this->showFunctionKey();
		}
	}

	private function doWidth() {
		if($this->nextCh() === '"' || $this->nextCh() === '#') {
			$this->skipStmt();
			return;
		}
		$n = $this->evalI();
		if($this->accept(',')) $this->evalI();
		if($n != 40 && $n != 80) $this->err(5);
		$this->scrW = $n;
		$this->vTop = 1;
		$this->vBot = 24;
		$this->clearScreen();
	}

	// ----- Son (sans carte son : seules les durées sont respectées) -------------

	private function delay($ms) {
		if($this->ttyOut && $ms > 0) usleep((int)min($ms, 3600000) * 1000);
	}

	private function doSound() {
		$f = $this->evalN();
		$this->expect(',');
		$d = $this->evalN();
		if(($f < 37 && $f != 0) || $f > 32767 || $d < 0 || $d > 65535) $this->err(5);
		$this->delay($d * 1000 / 18.2);
	}

	private function playStr($s, $depth) {
		if($depth > 8) $this->err(7);
		$ofs = array('A' => 9, 'B' => 11, 'C' => 0, 'D' => 2, 'E' => 4, 'F' => 5, 'G' => 7);
		$i = 0;
		$len = strlen($s);
		$num = function($def) use ($s, $len, &$i) {
			while($i < $len && $s[$i] === ' ') $i++;
			if($i < $len && $s[$i] === '=') {
				$i++;
				return $this->subNum($s, $i);
			}
			if($i >= $len || !ctype_digit($s[$i])) return $def;
			$v = 0;
			while($i < $len && ctype_digit($s[$i])) {
				if($v < 1000) $v = $v * 10 + (int)$s[$i];
				$i++;
			}
			return $v;
		};
		while($i < $len) {
			$c = strtoupper($s[$i++]);
			$n = -2;
			$l = 0;
			if(isset($ofs[$c])) {
				$n = $this->pOct * 12 + $ofs[$c];
				if($i < $len && strpos('#+-', $s[$i]) !== false) $n += $s[$i++] === '-' ? -1 : 1;
				$l = $num($this->pLen);
			} else switch($c) {
				case 'N': $n = $num(0) - 1; $l = $this->pLen; break;
				case 'P': case 'R': $n = -1; $l = $num($this->pLen); break;
				case 'O': $this->pOct = $num(4) % 7; break;
				case '>': if($this->pOct < 6) $this->pOct++; break;
				case '<': if($this->pOct > 0) $this->pOct--; break;
				case 'L': $this->pLen = $num(4); break;
				case 'T': $this->pTempo = $num(120); break;
				case 'X':
					$r = $this->subRef($s, $i);
					if($r && $r->t == '$') $this->playStr($r->get(), $depth + 1);
					break;
				case 'M':
					if($i < $len) {
						$styles = array('N' => 7, 'L' => 8, 'S' => 6);
						$m = strtoupper($s[$i++]);
						if(isset($styles[$m])) $this->pStyle = $styles[$m];
					}
					break;
			}
			if($this->pLen < 1 || $this->pLen > 64 || $this->pTempo < 32 || $this->pTempo > 255) {
				$this->pLen = 4;
				$this->pTempo = 120;
				$this->err(5);
			}
			if($n > -2) {
				if($l < 1 || $l > 64) $l = $this->pLen;
				$d = 240000.0 / ($this->pTempo * $l);
				while($i < $len && $s[$i] === '.') {
					$d *= 1.5;
					$i++;
				}
				$this->delay($d);
			}
		}
	}

	// ----- Graphiques ----------------------------------------------------------------

	private function needGraph() { if(!$this->inGraph) $this->err(5); }

	private function pair() {
		$this->expect('(');
		$a = $this->evalN();
		$this->expect(',');
		$b = $this->evalN();
		$this->expect(')');
		return array($a, $b);
	}

	private function parseXY() {
		$rel = $this->acceptTok(kSTEP);
		list($a, $b) = $this->pair();
		if($rel) {
			$a += $this->unX($this->glx);
			$b += $this->unY($this->gly);
		}
		return array($this->mapX($a), $this->mapY($b));
	}

	private function optColor() {
		if(!$this->endOfStmt() && $this->nextCh() !== ',') return $this->gColor($this->evalI());
		return $this->gFore;
	}

	private function doScreen() {
		$m = 0;
		if($this->nextCh() !== ',') $m = $this->evalI();
		while($this->accept(',')) if(!$this->endOfStmt() && $this->nextCh() !== ',') $this->evalI();
		if($m == 0) {
			if($this->inGraph) {
				$this->renderGraph();
				$this->inGraph = false;
				$this->scrW = 80;
				$this->vTop = 1;
				$this->vBot = 24;
				$this->clearScreen();
				if($this->keyFunction) $this->showFunctionKey();
			}
			return;
		}
		if(!in_array($m, array(1, 2, 7, 8, 9))) $this->err(5);
		if(!$this->inGraph && $this->ttyOut) echo "\033[2J";
		$this->inGraph = true;
		$this->viewOn = $this->winOn = false;
		$this->vox = $this->voy = 0;
		$this->gMode = $m;
		$this->gw = ($m == 1 || $m == 7) ? 320 : 640;
		$this->gh = $m == 9 ? 350 : 200;
		$this->gFore = 15;
		if($m == 1) $this->gFore = $this->gColor(3);
		$this->gBack = 0;
		$this->scrW = intdiv($this->gw, 8);
		$this->glx = intdiv($this->gw, 2);
		$this->gly = intdiv($this->gh, 2);
		$this->gCol = $this->gRow = 0;
		$this->pix = $this->gText = array();
		$this->resetPalette();
		$this->gDirty = true;
	}

	private function doPset($isSet) {
		$this->needGraph();
		list($x, $y) = $this->parseXY();
		$c = $isSet ? $this->gFore : 0;
		if($this->accept(',')) $c = $this->gColor($this->evalI());
		$this->putPixel($this->sx($x), $this->sy($y), $c);
		$this->glx = $x;
		$this->gly = $y;
	}

	private function doLine() {
		$this->needGraph();
		$x1 = $this->glx;
		$y1 = $this->gly;
		if($this->nextCh() !== '-') list($x1, $y1) = $this->parseXY();
		$this->expect('-');
		$this->glx = $x1;
		$this->gly = $y1;
		list($x2, $y2) = $this->parseXY();
		$c = $this->gFore;
		$b = '';
		if($this->accept(',')) {
			$c = $this->optColor();
			if($this->accept(',')) $b = $this->readWord();
		}
		$ax = $this->sx($x1); $ay = $this->sy($y1);
		$bx = $this->sx($x2); $by = $this->sy($y2);
		if($b == 'B') $this->rectangle($ax, $ay, $bx, $by, $c);
		elseif($b == 'BF') $this->bar(min($ax, $bx), min($ay, $by), max($ax, $bx), max($ay, $by), $c);
		else $this->line($ax, $ay, $bx, $by, $c);
		$this->glx = $x2;
		$this->gly = $y2;
	}

	private function doCircle() {
		$this->needGraph();
		list($x, $y) = $this->parseXY();
		$this->expect(',');
		$r = $this->evalN();
		$c = $this->gFore;
		$a1 = 0;
		$a2 = 2 * M_PI;
		$asp = 4 / 3 * $this->gh / $this->gw;
		if($this->accept(',')) {
			$c = $this->optColor();
			if($this->accept(',')) {
				if($this->nextCh() !== ',') $a1 = abs($this->evalN());
				if($this->accept(',')) {
					if($this->nextCh() !== ',') $a2 = abs($this->evalN());
					if($this->accept(',')) $asp = $this->evalN();
				}
			}
		}
		if($this->winOn) $r = $r * ($this->vWid() - 1) / abs($this->wx2 - $this->wx1);
		if($asp <= 0) $asp = 1;
		$rx = $r;
		$ry = $r * $asp;
		if($asp > 1) {
			$rx = $r / $asp;
			$ry = $r;
		}
		$rx = min(abs($rx), 4000);
		$ry = min(abs($ry), 4000);
		$this->ellipse($this->sx($x), $this->sy($y), (int)(fmod($a1, 7) * 180 / M_PI + 0.5),
		               (int)(fmod($a2, 7) * 180 / M_PI + 0.5), (int)$rx, (int)$ry, $c);
		$this->glx = $x;
		$this->gly = $y;
	}

	private function doPaint() {
		$this->needGraph();
		list($x, $y) = $this->parseXY();
		$c = $this->gFore;
		$b = -1;
		if($this->accept(',')) {
			$c = $this->optColor();
			if($this->accept(',')) $b = $this->gColor($this->evalI());
		}
		if($b < 0) $b = $c;
		list($vx1, $vy1, $vx2, $vy2) = $this->viewRect();
		$maxX = $vx2 - $vx1;
		$maxY = $vy2 - $vy1;
		$x = $this->sx($x);
		$y = $this->sy($y);
		if($x < 0 || $y < 0 || $x > $maxX || $y > $maxY) return;
		$free = function($px, $py) use ($b, $c) {
			$p = $this->getPixel($px, $py);
			return $p != $b && $p != $c;
		};
		$stack = array(array($x, $y));
		while($stack) {
			list($x, $y) = array_pop($stack);
			if(!$free($x, $y)) continue;
			$xl = $xr = $x;
			while($xl > 0 && $free($xl-1, $y)) $xl--;
			while($xr < $maxX && $free($xr+1, $y)) $xr++;
			$this->line($xl, $y, $xr, $y, $c);
			foreach(array(-1, 1) as $dy) {
				if($y + $dy < 0 || $y + $dy > $maxY) continue;
				$run = false;
				for($i = $xl; $i <= $xr; $i++) {
					$f = $free($i, $y + $dy);
					if($f && !$run) $stack[] = array($i, $y + $dy);
					$run = $f;
				}
			}
		}
	}

	private $drawScale = 4;

	private function drawStr($s, $depth) {
		if($depth > 8) $this->err(7);
		$dirs = array('U' => array(0, -1), 'D' => array(0, 1), 'L' => array(-1, 0), 'R' => array(1, 0),
		              'E' => array(1, -1), 'F' => array(1, 1), 'G' => array(-1, 1), 'H' => array(-1, -1));
		$i = 0;
		$len = strlen($s);
		$noDraw = $noMove = false;
		$num = function($def) use ($s, $len, &$i) {
			while($i < $len && $s[$i] === ' ') $i++;
			$neg = false;
			if($i < $len && ($s[$i] === '+' || $s[$i] === '-')) $neg = $s[$i++] === '-';
			if($i < $len && $s[$i] === '=') {
				$i++;
				$v = $this->subNum($s, $i);
			} elseif($i < $len && ctype_digit($s[$i])) {
				$v = 0;
				while($i < $len && ctype_digit($s[$i])) {
					if($v < 10000) $v = $v * 10 + (int)$s[$i];
					$i++;
				}
			} else $v = $def;
			return $neg ? -$v : $v;
		};
		$scaled = function($v) { return intdiv($v * $this->drawScale, 4); };
		while($i < $len) {
			$c = strtoupper($s[$i++]);
			switch($c) {
				case 'B': $noDraw = true; break;
				case 'N': $noMove = true; break;
				case 'C': $this->gFore = $this->gColor($num(15)); break;
				case 'S': $this->drawScale = $num(4); break;
				case 'A': $num(0); break;
				case 'X':
					$r = $this->subRef($s, $i);
					if($r && $r->t == '$') $this->drawStr($r->get(), $depth + 1);
					break;
			}
			if(!isset($dirs[$c]) && $c != 'M') continue;
			if($c == 'M') {
				while($i < $len && $s[$i] === ' ') $i++;
				$rel = $i < $len && ($s[$i] === '+' || $s[$i] === '-');
				$x = $num($rel ? 0 : $this->glx);
				if($rel) $x = $this->glx + $scaled($x);
				if($i < $len && $s[$i] === ',') $i++;
				$y = $num($rel ? 0 : $this->gly);
				if($rel) $y = $this->gly + $scaled($y);
			} else {
				$n = $scaled($num(1));
				$x = $this->glx + $dirs[$c][0] * $n;
				$y = $this->gly + $dirs[$c][1] * $n;
			}
			$x = self::clip($x);
			$y = self::clip($y);
			if(!$noDraw) {
				$this->line($this->sx($this->glx), $this->sy($this->gly), $this->sx($x), $this->sy($y), $this->gFore);
			}
			if(!$noMove) {
				$this->glx = $x;
				$this->gly = $y;
			}
			$noDraw = $noMove = false;
		}
	}

	/** GET et PUT graphiques, au format du GW-BASIC. */
	private function doGraphGetPut($isPut) {
		$this->needGraph();
		list($x1, $y1) = $this->parseXY();
		if(!$isPut) {
			$this->expect('-');
			list($x2, $y2) = $this->parseXY();
		}
		$this->expect(',');
		list($a, $o) = $this->arrRef();
		$act = kXOR;
		if($isPut && $this->accept(',')) {
			$act = $this->peekTok();
			if(in_array($act, array(kPSET, kPRESET, kAND, kOR, kXOR))) $this->skipTok();
			else $this->synErr();
		}
		if($a->type == '$') $this->err(13);
		$b = $this->gMode == 1 ? 2 : ($this->gMode == 2 ? 1 : 4);
		$size = $a->count * self::packFormat($a->type)[1];
		if($isPut) {
			if($o + 4 > $size) $this->err(5);
			$w = intdiv($this->getInt($a, $o), $b);
			$h = $this->getInt($a, $o + 2);
			$x2 = $x1 + $w - 1;
			$y2 = $y1 + $h - 1;
		} else {
			if($x1 > $x2) list($x1, $x2) = array($x2, $x1);
			if($y1 > $y2) list($y1, $y2) = array($y2, $y1);
			$w = $x2 - $x1 + 1;
			$h = $y2 - $y1 + 1;
		}
		$rb = intdiv($w * $b + 7, 8);
		if($w < 1 || $h < 1 || 4 + $rb * $h > $size - $o || $x1 < 0 || $y1 < 0 ||
		   $x2 >= $this->gw || $y2 >= $this->gh) {
			$this->err(5);
		}
		if(!$isPut) {
			foreach(array($w * $b, $h) as $i => $v) {
				$this->setByte($a, $o + 2*$i, $v & 255);
				$this->setByte($a, $o + 2*$i + 1, $v >> 8);
			}
			for($i = 0; $i < $rb * $h; $i++) $this->setByte($a, $o + 4 + $i, 0);
		}
		$mask = (1 << $b) - 1;
		for($y = 0; $y < $h; $y++) {
			for($x = 0; $x < $w; $x++) {
				$q = $o + 4 + $y * $rb + intdiv($x * $b, 8);
				$e = 8 - $b - ($x * $b) % 8;
				$c = $this->logColor($this->getPixel($this->sx($x1 + $x), $this->sy($y1 + $y)));
				if($isPut) {
					$v = ($this->getByte($a, $q) >> $e) & $mask;
					if($act == kPSET) $c = $v;
					elseif($act == kPRESET) $c = ~$v & $mask;
					elseif($act == kAND) $c &= $v;
					elseif($act == kOR) $c |= $v;
					else $c ^= $v;
					$this->putPixel($this->sx($x1 + $x), $this->sy($y1 + $y), $this->gColor($c));
				} else $this->setByte($a, $q, $this->getByte($a, $q) | (($c & $mask) << $e));
			}
		}
	}

	/** VIEW [[SCREEN](x1,y1)-(x2,y2)[,[couleur][,bordure]]] et VIEW PRINT. */
	private function doView() {
		if($this->acceptTok(kPRINT)) {
			$t = 1;
			$b = 24;
			if(!$this->endOfStmt()) {
				$t = $this->evalI();
				$this->expectTok(kTO);
				$b = $this->evalI();
			}
			if($t < 1 || $b > 24 || $t > $b) $this->err(5);
			$this->vTop = $t;
			$this->vBot = $b;
			if(!$this->inGraph) {
				$this->ansi($t.';'.$b.'r');
				$this->ansi($t.';1H');
				$this->row = $t;
				$this->col = 0;
			}
			return;
		}
		$this->needGraph();
		$this->viewOn = false;
		$this->vox = $this->voy = 0;
		if($this->endOfStmt()) return;
		$screen = $this->acceptTok(kSCREEN);
		list($x1, $y1) = array_map(array($this, 'cint'), $this->pair());
		$this->expect('-');
		list($x2, $y2) = array_map(array($this, 'cint'), $this->pair());
		$f = $b = -1;
		if($this->accept(',')) {
			if(!$this->endOfStmt() && $this->nextCh() !== ',') $f = $this->evalI();
			if($this->accept(',')) $b = $this->evalI();
		}
		if($x1 > $x2) list($x1, $x2) = array($x2, $x1);
		if($y1 > $y2) list($y1, $y2) = array($y2, $y1);
		if($x1 < 0 || $y1 < 0 || $x2 >= $this->gw || $y2 >= $this->gh) $this->err(5);
		if($b >= 0) $this->rectangle($x1-1, $y1-1, $x2+1, $y2+1, $this->gColor($b));
		$this->viewOn = true;
		$this->vx1 = $x1;
		$this->vy1 = $y1;
		$this->vx2 = $x2;
		$this->vy2 = $y2;
		if($f >= 0) $this->bar(0, 0, $x2 - $x1, $y2 - $y1, $this->gColor($f));
		if($screen) {
			$this->vox = $x1;
			$this->voy = $y1;
		}
		$this->glx = $this->vox + intdiv($x2 - $x1, 2);
		$this->gly = $this->voy + intdiv($y2 - $y1, 2);
	}

	/** WINDOW [[SCREEN](x1,y1)-(x2,y2)] */
	private function doWindow() {
		$this->needGraph();
		$this->winOn = false;
		if($this->endOfStmt()) return;
		$this->winScr = $this->acceptTok(kSCREEN);
		list($x1, $y1) = $this->pair();
		$this->expect('-');
		list($x2, $y2) = $this->pair();
		if($x1 == $x2 || $y1 == $y2) $this->err(5);
		$this->wx1 = min($x1, $x2);
		$this->wx2 = max($x1, $x2);
		$this->wy1 = min($y1, $y2);
		$this->wy2 = max($y1, $y2);
		$this->winOn = true;
	}

	// ----- COMMON et CHAIN -----------------------------------------------------

	private function doCommon() {
		do {
			if(!self::isAlpha($this->nextCh())) $this->synErr();
			$k = $this->readName();
			if($this->accept('(')) {
				$this->expect(')');
				$k .= '()';
			}
			if(strlen($this->commonStr) + strlen($k) < 254) $this->commonStr .= $k.',';
		} while($this->accept(','));
	}

	private function keepCommon() {
		$this->fields = array();
		foreach(array_keys($this->vars->d) as $k) {
			if(strpos($this->commonStr, ','.$k.',') === false) unset($this->vars->d[$k]);
		}
		foreach(array_keys($this->arrays) as $k) {
			if(strpos($this->commonStr, ','.$k.'(),') === false) unset($this->arrays[$k]);
		}
	}

	private function doChain() {
		$merge = $this->acceptTok(kMERGE);
		$name = $this->evalS();
		$l = 0;
		$i = -1;
		$all = $del = false;
		$a = $b = 0;
		if($this->accept(',')) {
			if($this->isDigit()) {
				$l = $this->parseLineNum();
				$i = 0;
			}
			if($this->accept(',')) {
				if($this->peekTok() != kDELETE && $this->nextCh() !== ',') $all = $this->readWord() == 'ALL';
				if($this->accept(',') || $this->peekTok() == kDELETE) {
					$this->expectTok(kDELETE);
					list($a, $b) = $this->parseRange();
					$del = true;
				}
			}
		}
		if($del) {
			$this->deleteRange($a, $b);
			$i = $l != 0 ? 0 : -1;
		}
		if(!($all || $merge)) $this->keepCommon();
		$this->commonStr = ',';
		$this->loadProgram($name, $merge);
		$this->fns = array();
		$this->resetRun();
		if(!$this->prog) $this->stopExec = true;
		elseif($i >= 0) $this->jumpTo($l);
		else $this->gotoIdx(1);
	}

	private function helpCommand() {
		foreach(KW as $w) {
			if($w === '') continue;
			if($this->outCol() + 10 > $this->scrW) $this->outLn();
			$this->outS(str_pad($w, 10));
		}
		$this->outLn();
	}

	// ----- Exécution d'une instruction -----------------------------------------

	private function execStatement() {
		$c = $this->nextCh();
		if($c === "\0" || $c === ':') return;
		if($c === "'") {
			$this->currPos = strlen($this->currLine);
			return;
		}
		if(self::isAlpha($c)) {
			$this->doLet();
			return;
		}
		$t = $this->tokAt($this->currPos);
		if($t == 0) $this->synErr();
		$this->skipTok();
		switch($t) {
		case kEND:
			$this->closeAll();
			$this->inHandler = false;
			if($this->currLinePtr > 0) {
				$this->contOk = true;
				$this->contPtr = $this->currLinePtr;
				$this->contPos = $this->currPos;
				$this->contJump = false;
			}
			$this->stopExec = true;
			break;
		case kFOR: $this->doFor(); break;
		case kNEXT: $this->doNext(); break;
		case kDATA: $this->skipData(); break;
		case kINPUT: $this->doInput(false); break;
		case kDIM: $this->doDim(); break;
		case kREAD: $this->doRead(); break;
		case kLET: $this->doLet(); break;
		case kGOTO: $this->jumpTo($this->parseLineNum()); break;
		case kRUN:
			$i = -1;
			if($this->nextCh() === '"') {
				$name = $this->evalS();
				if($this->accept(',')) $this->readWord();
				$this->loadProgram($name, false);
			} elseif($this->isDigit()) $i = $this->parseLineNum();
			$this->clearAll();
			if(!$this->prog) $this->stopExec = true;
			elseif($i >= 0) $this->jumpTo($i);
			else $this->gotoIdx(1);
			break;
		case kIF: $this->doIf(); break;
		case kRESTORE: $this->doRestore(); break;
		case kGOSUB: $this->pushGosub($this->parseLineNum()); break;
		case kRETURN: $this->doReturn(); break;
		case kREM: case kELSE: $this->currPos = strlen($this->currLine); break;
		case kSTOP:
			$this->doBreak($this->currPos);
			$this->contJump = false;
			break;
		case kPRINT: $this->doPrint(0); break;
		case kLIST: $this->doList(0); break;
		case kNEW:
			$this->prog = array();
			$this->clearAll();
			$this->stopExec = true;
			break;
		case kON: $this->doOn(); break;
		case kMOTOR: case kLOCK: case kUNLOCK: case kLCOPY: case kPCOPY: $this->skipStmt(); break;
		case kDEF: $this->doDef(); break;
		case kPOKE: case kOUT:
			$x = $this->evalN();
			$this->expect(',');
			$i = $this->evalB();
			if($t == kPOKE) $this->pokeB(self::word($x), $i);
			break;
		case kCONT:
			if(!$this->contOk) $this->err(17);
			$this->loadLine($this->contPtr);
			$this->currPos = $this->contPos;
			$this->jumped = $this->contJump;
			$this->contOk = false;
			break;
		case kLPRINT: $this->doPrint(-1); break;
		case kLLIST: $this->doList(-1); break;
		case kWIDTH: $this->doWidth(); break;
		case kTRON: $this->tron = true; break;
		case kTROFF: $this->tron = false; break;
		case kSWAP: $this->doSwap(); break;
		case kERASE: $this->doErase(); break;
		case kEDIT:
			$n = $this->parseLineNum();
			list($found, $i) = $this->findLine($n);
			if(!$found) $this->err(8);
			$this->editBuf = $n.' '.self::detok($this->prog[$i-1][1]);
			$this->isEdit = true;
			$this->stopExec = true;
			break;
		case kERROR:
			$i = $this->evalI();
			if($i < 1 || $i > 255) $this->err(5);
			$this->err($i);
			break;
		case kRESUME:
			if(!$this->inHandler) $this->err(20);
			$this->inHandler = false;
			if($this->acceptTok(kNEXT)) {
				$this->loadLine($this->resPtr);
				$this->currPos = $this->resPos;
				$this->skipStmt();
			} else {
				$i = 0;
				if($this->isDigit()) $i = $this->parseLineNum();
				if($i != 0) $this->jumpTo($i);
				else {
					$this->loadLine($this->resPtr);
					$this->currPos = $this->resPos;
					$this->jumped = true;
				}
			}
			break;
		case kDELETE: $this->doDelete(); break;
		case kAUTO:
			$this->autoLine = $this->autoStep = 10;
			if($this->isDigit()) $this->autoLine = $this->parseLineNum();
			if($this->accept(',') && $this->isDigit()) $this->autoStep = $this->parseLineNum();
			$this->isAuto = true;
			$this->stopExec = true;
			break;
		case kRENUM: $this->doRenum(); break;
		case 44: case 45: case 46: case 47: $this->doDefType($t); break;
		case kLINE:
			if($this->acceptTok(kINPUT)) $this->doInput(true);
			else $this->doLine();
			break;
		case kWHILE: $this->doWhile(); break;
		case kWEND: $this->doWend(); break;
		case kWRITE: $this->doWrite(); break;
		case kOPTION: $this->doOption(); break;
		case kRANDOMIZE: $this->doRandomize(); break;
		case kOPEN: $this->doOpen(); break;
		case kCLOSE: $this->doClose(); break;
		case kLOAD:
			$name = $this->evalS();
			$run = $this->accept(',') && $this->readWord() == 'R';
			if(!$run) $this->closeAll();
			$this->loadProgram($name, false);
			$this->clearVars();
			$this->resetRun();
			$this->onErrLine = 0;
			$this->contOk = false;
			if($run && $this->prog) $this->gotoIdx(1);
			else $this->stopExec = true;
			break;
		case kMERGE:
			$this->loadProgram($this->evalS(), true);
			$this->stopExec = true;
			break;
		case kSAVE: $this->doSave(); break;
		case kCOLOR: $this->doColor(); break;
		case kCLS: $this->doCls(); break;
		case kSOUND: $this->doSound(); break;
		case kBEEP:
			if($this->ttyOut) echo "\x07";
			$this->delay(250);
			break;
		case kPSET: case kPRESET: $this->doPset($t == kPSET); break;
		case kSCREEN: $this->doScreen(); break;
		case kKEY: $this->doKey(); break;
		case kLOCATE: $this->doLocate(); break;
		case kHELP: $this->helpCommand(); break;
		case kSLEEP:
			$x = 1;
			if(!$this->endOfStmt()) $x = $this->evalN();
			$this->renderGraph();
			if($x > 0) usleep((int)(min($x, 3600) * 1000000));
			break;
		case kMID: $this->doMidStmt(); break;
		case kFILES: case kCAT: $this->doFiles(); break;
		case kSYSTEM:
			$this->terminated = true;
			$this->stopExec = true;
			break;
		case kNAME: $this->doName(); break;
		case kKILL: $this->doKill(); break;
		case kRESET: $this->closeAll(); break;
		case kCHAIN: $this->doChain(); break;
		case kCOMMON: $this->doCommon(); break;
		case kCLEAR: case kCLR:
			$this->skipStmt();
			$this->clearAll();
			break;
		case kFIELD: $this->doField(); break;
		case kGET: case kPUT:
			if($this->nextCh() === '(' || $this->peekTok() == kSTEP) $this->doGraphGetPut($t == kPUT);
			else $this->doFileGetPut($t == kPUT);
			break;
		case kLSET: case kRSET: $this->doLRSet($t == kRSET); break;
		case kBLOAD: case kBSAVE: $this->doBSaveLoad($t == kBLOAD); break;
		case kCALL: case kCALLS: $this->doCall(); break;
		case kPALETTE: $this->doPalette(); break;
		case kWAIT: $this->doWait(); break;
		case kVIEW: $this->doView(); break;
		case kWINDOW: $this->doWindow(); break;
		case kTIMER: case kCOM: case kPEN: case kSTRIG:
			if($t == kSTRIG && $this->nextCh() !== '(') {
				if(!($this->acceptTok(kON) || $this->acceptTok(kOFF))) $this->synErr();
			} else $this->doEvSet($this->evParse($t, false));
			break;
		case kENVIRON:
			$s = $this->evalS();
			$i = strpos($s, '=');
			if($i === false || $i < 1 || count($this->env) >= 64) $this->err(5);
			$this->env[strtoupper(substr($s, 0, $i))] = (string)substr($s, $i + 1);
			break;
		case kIOCTL:
			$this->accept('#');
			$this->checkFile($this->evalI(), ' ');
			$this->expect(',');
			$this->evalS();
			$this->err(5);
			break;
		case kDATE: case kTIME: $this->doSetDateTime($t); break;
		case kPAINT: $this->doPaint(); break;
		case kCIRCLE: $this->doCircle(); break;
		case kDRAW:
			$this->needGraph();
			$this->drawStr($this->evalS(), 0);
			break;
		case kPLAY:
			if(in_array($this->peekTok(), array(kON, kOFF, kSTOP))) $this->doEvSet(25);
			else $this->playStr($this->evalS(), 0);
			break;
		case kCHDIR: case kMKDIR: case kRMDIR: $this->doDir($t); break;
		case kSHELL: $this->doShell(); break;
		default:
			// Mot réservé connu mais mal placé, ou instruction non disponible
			$this->err(isset(KW[$t]) && KW[$t] !== '' ? 2 : 73);
		}
	}

	/** Interception par ON ERROR, sinon affichage. Retourne vrai pour continuer. */
	private function handleError($e) {
		if($this->forceLine >= 0) $l = $this->forceLine;
		elseif($this->stmtPtr > 0 && isset($this->prog[$this->stmtPtr-1])) $l = $this->prog[$this->stmtPtr-1][0];
		else $l = 65535;
		$this->forceLine = -1;
		$this->errNum = $e;
		$this->errLin = $l;
		$this->evDepth = 0;
		if($this->onErrLine != 0 && !$this->inHandler) {
			$this->inHandler = true;
			$this->resPtr = $this->stmtPtr;
			$this->resPos = $this->stmtPos;
			try {
				$this->jumpTo($this->onErrLine);
				return true;
			} catch(GwError $x) {
				$e = $x->getCode();
			}
		}
		$this->inHandler = false;
		$this->screenMsg(self::errText($e).($l != 65535 ? MSG_AT_LINE.$l : ''));
		if($e == 2 && $l != 65535) {
			list($found, $i) = $this->findLine($l);
			if($found) {
				$this->editBuf = $l.' '.self::detok($this->prog[$i-1][1]);
				$this->isEdit = true;
			}
		}
		$this->contOk = false;
		return false;
	}

	// ----- Boucle d'exécution ----------------------------------------------------

	private function execute() {
		$this->stopExec = false;
		while(true) {
			try {
				if((++$this->pollCnt & 15) == 0) {
					$this->pollKey();
					if($this->currLinePtr > 0) $this->fireEvent();
					if($this->inGraph && $this->gDirty && microtime(true) - $this->gLast > 0.25) {
						$this->renderGraph();
					}
				}
				if($this->breakFlag) {
					$this->breakFlag = false;
					$this->doBreak($this->currPos);
					return;
				}
				$this->stmtPtr = $this->currLinePtr;
				$this->stmtPos = $this->currPos;
				$this->evDepth = 0;
				$this->outF = 0;
				$this->jumped = false;
				$this->execStatement();
				if($this->stopExec) return;
				if(!$this->jumped) {
					$c = $this->nextCh();
					if($c === ':') $this->currPos++;
					elseif($c === "'" || $this->tokAt($this->currPos) == kELSE) {
						$this->currPos = strlen($this->currLine);
					} elseif($c !== "\0") $this->synErr();
				}
				if($this->nextCh() === "\0") {
					if($this->currLinePtr == 0) return;
					if($this->currLinePtr >= count($this->prog)) {
						if($this->inHandler) $this->err(19);
						$this->closeAll();
						return;
					}
					$this->gotoIdx($this->currLinePtr + 1);
				}
			} catch(GwError $e) {
				if($this->handleError($e->getCode())) continue;
				return;
			}
		}
	}

	/** Traitement d'une ligne tapée au clavier. */
	private function processLine($s) {
		$s = self::lt($s);
		if($s === '') {
			$this->showOk = false;
			return;
		}
		if(ctype_digit($s[0])) {
			$this->showOk = false;
			$p = strspn($s, '0123456789');
			$n = (int)substr($s, 0, min($p, 7));
			if($n > 65529) {
				$this->screenMsg(self::errText(2));
				$this->showOk = true;
				return;
			}
			if($this->isAuto) {
				if(isset($s[$p]) && $s[$p] === '*') $s = substr_replace($s, '', $p, 1);
				$this->autoLine = $n + $this->autoStep;
			}
			$s = self::lt((string)substr($s, $p));
			if($s === '' && !$this->findLine($n)[0]) {
				$this->screenMsg(self::errText(8));
				$this->showOk = true;
				return;
			}
			try {
				$this->storeLine($n, self::crunch($s));
			} catch(GwError $e) {
				$this->screenMsg(self::errText($e->getCode()));
			}
			$this->clearAll();
		} else {
			$this->directLine = self::crunch($s);
			$this->loadLine(0);
			$this->currPos = 0;
			$this->execute();
			$this->renderGraph();
			if($this->graphText() && $this->gCol > 0) $this->grNewLine();
		}
	}

	function run($file) {
		// Comme sous DOS : 24 lignes de travail et les touches de fonction sur la 25e
		if($this->ttyOut) {
			echo "\033[2J\033[1;24r";
			$this->keyFunction = true;
			$this->showFunctionKey();
			echo "\033[1;1H";
		}
		$this->write('GW-BASIC Clone '.VERSION);
		$this->newLine();
		$this->write('Licence libre et open source MIT 2021, 2022, 2024, 2026');
		$this->newLine();
		try {
			if($file !== '') {
				$this->fileName = $file;
				$this->processLine('RUN "'.$file.'"');
			}
			while(!$this->terminated) {
				if($this->showOk) {
					$this->rawMode(false);
					$this->renderGraph();
					if(!$this->graphText() && $this->col > 0) $this->newLine();
					$this->outF = 0;
					$this->outS('Ok');
					$this->outLn();
				}
				$this->showOk = true;
				$prefix = '';
				if($this->isEdit) {
					// Sans éditeur plein écran : la ligne est affichée, puis retapée
					$this->write($this->editBuf);
					$this->newLine();
					$this->isEdit = false;
				} elseif($this->isAuto) {
					$prefix = $this->autoLine.($this->findLine($this->autoLine)[0] ? '*' : ' ');
					$this->write($prefix);
				}
				$line = $this->editLine();
				if($line === null) {
					$this->newLine();
					$this->isAuto = false;
					$this->showOk = false;
					continue;
				}
				if($this->isAuto && $prefix !== '') {
					// Une ligne vide termine la numérotation automatique
					if($line === '') {
						$this->isAuto = false;
						continue;
					}
					$line = $prefix.$line;
				}
				$this->processLine($line);
			}
		} catch(GwExit $e) {
			// Fin de l'entrée
		}
		$this->closeAll();
		$this->renderGraph();
		if($this->ttyOut) echo "\033[0m\033[r\033[2J\033[H";
		$this->restoreTerminal();
	}
}

/** Comme une commande Unix, on utilise le fuseau horaire du système. */
function choisirFuseauHoraire() {
	$fuseau = ltrim((string)getenv('TZ'), ':');
	if($fuseau === '' && is_link('/etc/localtime') &&
	   preg_match('#zoneinfo/(.+)$#', (string)readlink('/etc/localtime'), $m)) {
		$fuseau = $m[1];
	}
	if($fuseau !== '') @date_default_timezone_set($fuseau);
}

$premier = isset($argv[1]) ? $argv[1] : '';
if($premier === '/?' || $premier === '--help' || $premier === '-h') {
	echo "GWBASIC : Cette commande permet de lancer l'interpréteur de GWBASIC.\n\n";
	echo "Syntaxe : GWBASIC [fichier]\n\n";
	echo " fichier   Ce paramètre permet d'indiquer le nom du fichier BASIC.\n";
	exit(0);
}
if($premier === '--version') {
	echo 'GWBASIC '.VERSION." - Clone PHP de corail, MS-DOS-0, GWBASIC-0\n";
	echo "Licence MIT\n\n";
	echo "Écrit par Sylvain Maltais\n";
	exit(0);
}

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE & ~E_DEPRECATED);
choisirFuseauHoraire();
if(function_exists('sapi_windows_vt100_support')) @sapi_windows_vt100_support(STDOUT, true);

$basic = new GwBasic();
register_shutdown_function(array($basic, 'restoreTerminal'));
// Ctrl+C interrompt le programme BASIC si l'extension pcntl est présente
if(function_exists('pcntl_signal')) {
	pcntl_async_signals(true);
	pcntl_signal(SIGINT, function() use ($basic) { $basic->interrupt(); }, false);
}
$basic->run($argc > 1 ? $argv[$argc-1] : '');
?>

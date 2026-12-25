<?php
/** Schaubild der Linie: was gezeigt und bedient wird. Zeichnen, Pruefen und Senden macht schaubild.php. */
if (!function_exists('spot_config')) {
    $spot_sb = basename(dirname(__DIR__)) === 'plugins' ? dirname(__DIR__, 3) . '/html/plugins/' . basename(__DIR__) : dirname(__DIR__) . '/html';
    require_once $spot_sb . '/spot_lib.php';
}
if (PHP_SAPI !== 'cli' && realpath((string) $_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) { http_response_code(403); exit; }

if (!function_exists('spot_schaubild')) {

function spot_schaubild()
{
    $vorher = array(spot_nur_lesen(), spot_nur_zwischenspeicher());
    spot_nur_lesen(true);
    spot_nur_zwischenspeicher(true);
    try { return spot_schaubild_bauen(); } finally { spot_nur_lesen($vorher[0]); spot_nur_zwischenspeicher($vorher[1]); }
}

function spot_schaubild_bauen()
{
    $c = spot_config(false);
    $L = spot_schaubild_linie();
    $st = spot_state();
    $preise = isset($st['haus_preise']) && is_array($st['haus_preise']) ? $st['haus_preise'] : array();
    $boerse = (array) spot_day(strtotime('today 00:00')) + (array) spot_day(strtotime('tomorrow 00:00'));
    $ust = 1 + (float) $c['vat'] / 100;
    $jetzt = (int) $st['hstart'];
    $b = array();
    foreach ($preise as $ts => $ct) {
        if ($ts < $jetzt - 7200 || count($b) >= 48) { continue; }
        $x = array('name' => date('G', $ts) === '0' ? schaubild_wochentag($ts, $L) : date('G', $ts), 'text' => schaubild_wochentag($ts, $L) . ' ' . date('H:i', $ts), 'wert' => $ct, 'jetzt' => $ts === $jetzt);
        $n = isset($boerse[$ts]) ? $boerse[$ts] * 100 * $ust : 0;
        if ($n > 0 && $n < $ct) { $x['teile'] = array(array(spot_t('BILD.BOERSE'), $n), array(spot_t('BILD.ABGABEN'), $ct - $n)); }
        $b[] = $x;
    }
    $geteilt = $b && count(array_filter($b, function ($x) { return isset($x['teile']); })) === count($b);
    if (!$geteilt) { foreach ($b as $i => $x) { unset($b[$i]['teile']); } }
    $teile = array(array('art' => 'balken', 'id' => 'preise', 'titel' => spot_t('BILD.T_PREISE'), 'text' => spot_t('BILD.X_PREISE'), 'einheit' => 'ct/kWh', 'stellen' => 1, 'balken' => $b,
        'legende' => $geteilt ? array(spot_t('BILD.BOERSE'), spot_t('BILD.ABGABEN')) : array(), 'leer' => spot_t('BILD.LEER_PREISE'),
        'linien' => array(array('name' => spot_t('BILD.R_CHEAP'), 'wert' => (float) $c['cheap'], 'art' => 'gut', 'regler' => 'cheap', 'zaehlen' => 'unter'),
                          array('name' => spot_t('BILD.R_EXPENSIVE'), 'wert' => (float) $c['expensive'], 'art' => 'schlecht', 'regler' => 'expensive')),
        'fenster' => array('regler' => 'window', 'wert' => (int) $c['window'], 'je' => 1)));
    $spuren = array();
    $aktiv = array_filter((array) $c['regeln'], function ($r) { return !empty($r['aktiv']); });
    foreach ($aktiv ? spot_fahrplan($st, $preise)['plan'] : array() as $i => $r) {
        $s = array();
        foreach (isset($r['slots']) ? $r['slots'] : array() as $ts) {
            $k = count($s) - 1;
            if ($k >= 0 && $s[$k]['bis'] === (int) $ts) { $s[$k]['bis'] += 3600; } else { $s[] = array('von' => (int) $ts, 'bis' => (int) $ts + 3600, 'art' => 'gut'); }
        }
        if ($s || !empty($c['regeln'][$i]['aktiv'])) {
            $spuren[] = array('name' => isset($c['regeln'][$i]['name']) && $c['regeln'][$i]['name'] !== '' ? $c['regeln'][$i]['name'] : sprintf(spot_t('BILD.REGEL'), $i + 1), 'unter' => !empty($r['aktiv']) ? spot_t('BILD.LAEUFT') : '', 'strecken' => $s);
        }
    }
    if ($spuren) {
        $teile[] = array('art' => 'zeitleiste', 'id' => 'plan', 'titel' => spot_t('BILD.T_PLAN'), 'text' => spot_t('BILD.X_PLAN'), 'von' => $jetzt, 'bis' => $jetzt + 86400, 'jetzt' => time(), 'spuren' => $spuren);
    }
    $p = array();
    foreach (spot_history_read(60) as $z) { if (preg_match('/^[0-9]{8}\z/', $z[0]) === 1) { $p[] = array((int) strtotime($z[0] . ' 12:00'), $z[1]); } }
    if (count($p) > 1) {
        $teile[] = array('art' => 'verlauf', 'id' => 'tage', 'titel' => spot_t('BILD.T_TAGE'), 'einheit' => 'ct/kWh', 'stellen' => 1, 'luecke' => 130000, 'reihen' => array(array('name' => spot_t('BILD.MITTEL'), 'punkte' => $p)),
            'linien' => $c['fixed_price'] > 0 ? array(array('name' => spot_t('BILD.FEST'), 'wert' => (float) $c['fixed_price'])) : array());
    }
    $regler = array(
        array('id' => 'cheap', 'name' => spot_t('BILD.R_CHEAP'), 'einstellung' => true, 'art' => 'zahl', 'min' => 0, 'max' => max(60, (int) ceil($c['cheap'])), 'schritt' => 0.5, 'stellen' => 1, 'einheit' => 'ct/kWh', 'wert' => (float) $c['cheap'], 'hilfe' => spot_t('BILD.H_CHEAP')),
        array('id' => 'expensive', 'name' => spot_t('BILD.R_EXPENSIVE'), 'einstellung' => true, 'art' => 'zahl', 'min' => 0, 'max' => max(100, (int) ceil($c['expensive'])), 'schritt' => 0.5, 'stellen' => 1, 'einheit' => 'ct/kWh', 'wert' => (float) $c['expensive']),
        array('id' => 'window', 'name' => spot_t('BILD.R_WINDOW'), 'einstellung' => true, 'art' => 'ganz', 'min' => 1, 'max' => 12, 'einheit' => 'h', 'wert' => (int) $c['window'], 'hilfe' => spot_t('BILD.H_WINDOW')));
    foreach (spot_schaubild_befehle() as $n => $h) {
        $regler[] = array('id' => $n, 'name' => spot_t('BILD.B_' . strtoupper($n)), 'befehl' => $n, 'rueckmeldung' => false, 'http' => spot_schaubild_adresse($h, $c));
    }
    return array('stand' => !empty($st['ok']) ? (int) $st['ts'] : null, 'alt_ab' => 3600, 'teile' => $teile, 'regler' => $regler);
}

function spot_schaubild_befehle() { return array('ansage' => 'say', 'ansage_morgen' => 'saytomorrow', 'abruf' => 'refresh', 'testpush' => 'ptest'); }

function spot_schaubild_adresse($was, array $c)
{
    if (!is_string($c['token']) || $c['token'] === '' || empty($_SERVER['HTTP_HOST'])) { return ''; }
    return 'http://' . $_SERVER['HTTP_HOST'] . '/plugins/' . spot_paths()['plugin'] . '/spot.php?token=' . rawurlencode($c['token']) . '&' . $was . '=1';
}

function spot_schaubild_speichern($block)
{
    $c = spot_config(false);
    $c['schaubild'] = $block;
    return spot_config_save($c) ? true : spot_t('BILD.F_SPEICHERN');
}

function spot_schaubild_einstellen($id, $wert)
{
    if (!in_array($id, array('cheap', 'expensive', 'window'), true)) { return spot_t('BILD.F_SPEICHERN'); }
    $c = spot_config(false);
    $c[$id] = $id === 'window' ? (int) $wert : (float) $wert;
    $m = spot_wert_gegen($c[$id], spot_schranken()[$id]);
    if ($m !== null) { return spot_wert_text($m); }
    return spot_config_save($c) ? true : spot_t('BILD.F_SPEICHERN');
}

function spot_schaubild_linie()
{
    static $L = null;
    if ($L !== null) { return $L; }
    $L = array(
        't' => 'spot_t',
        'titel' => 'Spotpreis aWATTar',
        'bild' => 'spot_schaubild',
        'cfg' => function () { return spot_config(false); },
        'speichern' => 'spot_schaubild_speichern',
        'einstellen' => 'spot_schaubild_einstellen',
        'befehle' => function () {
            $f = spot_bruecke_datei();
            if ($f === '') { return array(); }
            $z = require dirname($f) . '/befehle_zuordnung.php';
            foreach (spot_schaubild_befehle() as $b => $h) { $z['befehle'][$b]['tun'] = function ($w, $t) use ($h) { return spot_befehl_bruecke(spot_befehl_ausfuehren($h, 'web')); }; }
            return $z;
        },
        'sperre' => function ($befehl, $wert) {
            return in_array($befehl, array('ansage', 'ansage_morgen'), true) && spot_tts(spot_config(false))['mode'] === 'aus' ? spot_t('BILD.G_ANSAGE_AUS') : '';
        },
    );
    return $L;
}

}
return spot_schaubild_linie();

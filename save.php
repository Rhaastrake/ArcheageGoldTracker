<?php
header('Content-Type: application/json');
include 'config.php';

$azione = filter_input(INPUT_POST, 'azione', FILTER_SANITIZE_STRING) ?? '';
$password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING) ?? '';
$nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING) ?? '';
$gold = filter_input(INPUT_POST, 'gold', FILTER_VALIDATE_INT) ?? 0;
$descrizione = filter_input(INPUT_POST, 'descrizione', FILTER_SANITIZE_STRING) ?? '';
$dataOggi = date('Y-m-d');
$settimana = date('o-\WW');
$filename = 'gold.json';

// --- Verifica password ---
if ($azione === 'verifica') {
    echo json_encode(['status' => $password === $adminPassword ? 'ok' : 'error']);
    exit;
}

// --- Carica dati ---
$data = file_exists($filename) ? json_decode(file_get_contents($filename), true) : [];
if (!isset($data[$settimana])) $data[$settimana] = ['totale_settimanale' => 0];
if (!isset($data['spese'])) $data['spese'] = [];
if (!isset($data['totale_generale'])) $data['totale_generale'] = 0;
if (!isset($data['totale_cassa'])) $data['totale_cassa'] = 0;
if (!isset($data['log'])) $data['log'] = [];

// --- Aggiungi ---
if ($azione === 'aggiungi') {
    if (!$nome || $gold <= 0) exit(json_encode(['status' => 'error', 'message' => 'Dati mancanti']));
    $data[$settimana][$dataOggi][$nome] = ($data[$settimana][$dataOggi][$nome] ?? 0) + $gold;

    // ricalcola totale settimanale
    $totSett = 0;
    foreach ($data[$settimana] as $k => $v) {
        if ($k === 'totale_settimanale') continue;
        foreach ($v as $g) $totSett += $g;
    }
    $data[$settimana]['totale_settimanale'] = $totSett;
}

// --- Rimuovi ---
if ($azione === 'rimuovi') {
    if ($gold <= 0) exit(json_encode(['status' => 'error', 'message' => 'Importo non valido']));
    $data['spese'][] = [
        'settimana' => $settimana,
        'data' => $dataOggi,
        'descrizione' => $descrizione ?: 'Uscita senza descrizione',
        'importo' => $gold
    ];
}

// --- Ricalcola totali ---
$totGenerale = 0;
foreach ($data as $key => $sett)
    if (!in_array($key, ['spese','totale_generale','totale_cassa','log']))
        $totGenerale += $sett['totale_settimanale'] ?? 0;

$data['totale_generale'] = $totGenerale;
$totSpese = array_sum(array_column($data['spese'], 'importo'));
$data['totale_cassa'] = $totGenerale - $totSpese;

// --- Log ---
$data['log'][] = [
    'data' => date('Y-m-d H:i:s'),
    'settimana' => $settimana,
    'azione' => $azione,
    'utente' => $nome ?: 'ADMIN',
    'importo' => $gold,
    'descrizione' => $descrizione ?: '-'
];
if (count($data['log']) > 50) $data['log'] = array_slice($data['log'], -50);

// --- Salva ---
file_put_contents($filename, json_encode($data, JSON_PRETTY_PRINT));
echo json_encode(['status' => 'success', 'data' => $data]);
?>

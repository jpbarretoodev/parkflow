<?php

//Esse array irá guardar a fila de carros
$waitingQueue = [];

//Essa matriz irá guardar no estacionamento, com 12 vagas
$parkingMatrix = [
    [null, null, null, null],
    [null, null, null, null],
    [null, null, null, null]
];

//Esse array será responsável pro histórico de saída
$exitHistory = [];

//Esse array irá guardar estado do Sistema, juntando todos os arrays anteriores
$systemState = [
    'waitingQueue' => $waitingQueue,
    'parkingMatrix' => $parkingMatrix,
    'exitHistory' => $exitHistory
];

/*
O objetivo dessa função é pegar o array associativo $systemState
e salvar ele em json, ou seja, vai pegar o estado do sistema e
guardar em json
*/
function saveState(array $systemState): bool
{
    $jsonData = json_encode($systemState, JSON_PRETTY_PRINT);

    if ($jsonData === false) {
        return false;
    }

    $saveSystem = file_put_contents(__DIR__ . '/../data/state.json', $jsonData);

    if ($saveSystem === false) {
        return false;
    }

    return true;
}

/**
 * Essa função será responsável por pegar os dados que foram salvos em json
 * e carrega-los novamente pro array associativo $systemState
 */
function loadState(): array | false
{
    $filePath = __DIR__ . '/../data/state.json';

    if (!file_exists($filePath)) {
        return false;
    }

    $jsonState = file_get_contents($filePath);

    if ($jsonState === false) {
        return false;
    }

    $systemState = json_decode($jsonState, true);
    if (!is_array($systemState)) {
        return false;
    }


    return $systemState;
}

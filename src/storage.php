<?php

$waitingQueue = [];

$parkingMatrix = [
    [null, null, null, null],
    [null, null, null, null],
    [null, null, null, null]
];

$exitHistory = [];

$systemState = [
    'waitingQueue' => $waitingQueue,
    'parkingMatrix' => $parkingMatrix,
    'exitHistory' => $exitHistory
];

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
var_dump(loadState());

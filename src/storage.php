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

    $saveSystem = file_put_contents(__DIR__. '/../data/state.json', $jsonData);

    if ($saveSystem === false) {
        return false;
    }

    return true;
}

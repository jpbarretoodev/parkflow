<?php

//Essa funcao sera responsavel por registrar um veiculo
function registerVehicle(array $vehicle): array|false
{
    if (!isset($vehicle['plate'], $vehicle['model'], $vehicle['type'])) {
        return false;
    }
    //Essa linha serve pra tirar os espacamentos desnecessarios do inicio e do fim do texto
    foreach ($vehicle as $key => $value) {
        if (!is_string($value)) {
            return false;
        }
        $vehicle[$key] = trim($value);
    }

    //Nessa linha aqui, se uma pessoa colocar alguma informacao do resgistro em branco, vai retornar false
    if ($vehicle['plate'] === '' || $vehicle['model'] === '' || $vehicle['type'] === '') {
        return false;
    }


    //Essa linha serve pra deixar todos os caracteres da placa em maiusculo
    $vehicle['plate'] = strtoupper($vehicle['plate']);

    //Essa linha serve para aceitar apenas carro e moto nos tipos
    if ($vehicle['type'] !== 'car' && $vehicle['type'] !== 'motorcycle') {
        return false;
    }

    if (!validatePlate($vehicle['plate'])) {
        return false;
    }

    $vehicle['plate'] = str_replace(['-', ' '], '', $vehicle['plate']);

    return $vehicle;
}

function validatePlate(string $plate): bool
{
    $standard = '/^[A-Z]{3}[-]?[0-9][A-Z0-9][0-9]{2}$/';

    return preg_match($standard, $plate) === 1;
}

<?php
require_once __DIR__ . "/_common.php";
echo json_encode([
    'data' => [
        [
            'gameType' => 105,
            'gameTypeName' => 'MotoRace',
            'sort' => 2,
            'gameList' => [
                [
                    'gameCode' => 'MotoRace_1M',
                    'gameName' => 'Moto Racing',
                    'sort' => 0,
                    'state' => 1,
                    'intervalMinute' => 1.00,
                ],
            ],
        ],
    ],
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'serviceTime' => lotteryServiceTimeMs(),
]);

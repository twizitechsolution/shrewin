<?php
require_once __DIR__ . "/_common.php";
echo json_encode([
    'data' => [
        'state' => 1,
        'betScopes' => [1, 10, 50, 100],
        'betMultiples' => [1, 5, 10, 20, 50, 100],
        'webSocketUrl' => '',
        'rates' => [
            ['playTypeId' => 130, 'playType' => 'FirstNum',       'playBet' => '1-10',  'state' => 1, 'playRate' => 9.80],
            ['playTypeId' => 131, 'playType' => 'FirstOddEven',   'playBet' => 'Odd',   'state' => 1, 'playRate' => 2.00],
            ['playTypeId' => 132, 'playType' => 'FirstOddEven',   'playBet' => 'Even',  'state' => 1, 'playRate' => 2.00],
            ['playTypeId' => 133, 'playType' => 'FirstBigSmall',  'playBet' => 'Big',   'state' => 1, 'playRate' => 2.00],
            ['playTypeId' => 134, 'playType' => 'FirstBigSmall',  'playBet' => 'Small', 'state' => 1, 'playRate' => 2.00],
            ['playTypeId' => 135, 'playType' => 'SecondNum',      'playBet' => '1-10',  'state' => 1, 'playRate' => 9.80],
            ['playTypeId' => 136, 'playType' => 'SecondOddEven',  'playBet' => 'Odd',   'state' => 1, 'playRate' => 2.00],
            ['playTypeId' => 137, 'playType' => 'SecondOddEven',  'playBet' => 'Even',  'state' => 1, 'playRate' => 2.00],
            ['playTypeId' => 138, 'playType' => 'SecondBigSmall', 'playBet' => 'Big',   'state' => 1, 'playRate' => 2.00],
            ['playTypeId' => 139, 'playType' => 'SecondBigSmall', 'playBet' => 'Small', 'state' => 1, 'playRate' => 2.00],
            ['playTypeId' => 140, 'playType' => 'ThirdNum',       'playBet' => '1-10',  'state' => 1, 'playRate' => 9.80],
            ['playTypeId' => 141, 'playType' => 'ThirdOddEven',   'playBet' => 'Odd',   'state' => 1, 'playRate' => 2.00],
            ['playTypeId' => 142, 'playType' => 'ThirdOddEven',   'playBet' => 'Even',  'state' => 1, 'playRate' => 2.00],
            ['playTypeId' => 143, 'playType' => 'ThirdBigSmall',  'playBet' => 'Big',   'state' => 1, 'playRate' => 2.00],
            ['playTypeId' => 144, 'playType' => 'ThirdBigSmall',  'playBet' => 'Small', 'state' => 1, 'playRate' => 2.00],
        ],
        'isOpenEnergy' => false,
    ],
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'serviceTime' => lotteryServiceTimeMs(),
]);

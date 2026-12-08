<?php

// --- Include DB connection ---
include("serive/samparka.php");

// --- Set Headers (No domain check) ---
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization");
header("Strict-Transport-Security: max-age=31536000");
header("Content-Type: application/json; charset=utf-8");

// --- Result Generation Logic ---
function getWinningNumber($conn, $match_id) {
    // ✅ Manual result override
    $checkQuery = "SELECT sankhye FROM hastacalita_phalitansa_zehn WHERE sthiti = '1' LIMIT 1";
    $checkResult = mysqli_query($conn, $checkQuery);
    if ($checkRow = mysqli_fetch_assoc($checkResult)) {
        return $checkRow['sankhye'];
    }

    // ✅ Trend switch check
    $checkQuery = "SELECT trend FROM sametrend LIMIT 1";
    $checkResult = mysqli_query($conn, $checkQuery);
    $useAPI = false;
    if ($checkRow = mysqli_fetch_assoc($checkResult)) {
        $useAPI = ($checkRow['trend'] === '1' || $checkRow['trend'] === 1);
    }

    // ✅ If trend is on, use yaksh.site API
    if ($useAPI) {
        $apiKey = "33ada7d2e3f17b6e8c8d1415721074e70fff3f44d007849793580bda426688e6";
        $url = "https://api.yaksh.site/30api?api_key=" . $apiKey;

        $headers = [
            'Origin: https://66club.sbs',
            'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/114.0 Safari/537.36'
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        $response = curl_exec($ch);
        curl_close($ch);

        $responseData = json_decode($response, true);
        if (isset($responseData['result']) && is_numeric($responseData['result'])) {
            return (int)$responseData['result'];
        } else {
            return rand(0, 9); // fallback
        }
    }

    // ✅ Fallback to risk-based local logic
    $bet_totals = array_fill(0, 15, 0);
    $query = "SELECT ojana, SUM(ketebida) AS total_bet 
              FROM bajikattuttate_zehn 
              WHERE kalaparichaya = $match_id 
              GROUP BY ojana";
    $result = $conn->query($query);
    $hasBets = false;
    while ($row = mysqli_fetch_assoc($result)) {
        $bet_totals[$row['ojana']] = $row['total_bet'];
        if ($row['total_bet'] > 0) {
            $hasBets = true;
        }
    }

    if (!$hasBets) {
        return rand(0, 9);
    }

    $multipliers = [
        0 => 9, 1 => 9, 2 => 9, 3 => 9, 4 => 9,
        5 => 9, 6 => 9, 7 => 9, 8 => 9, 9 => 9,
        10 => 2, 11 => 2, 12 => 4.5, 13 => 2, 14 => 2
    ];

    $risk = array_fill(0, 10, 0);
    foreach (range(0, 9) as $n) {
        $risk[$n] += $bet_totals[$n] * $multipliers[$n];
        $risk[$n] += ($n % 2 == 0 ? $bet_totals[10] : $bet_totals[11]) * $multipliers[$n % 2 == 0 ? 10 : 11];
        if ($n == 0 || $n == 5) $risk[$n] += $bet_totals[12] * 4.5;
        if ($n >= 5) $risk[$n] += $bet_totals[13] * 2;
        else $risk[$n] += $bet_totals[14] * 2;
    }

    $min = min($risk);
    $candidates = array_keys($risk, $min);

    if (count(array_unique($risk)) == 1) {
        return rand(0, 1) ? 0 : 5;
    }

    $filtered = array_diff($candidates, [0, 5]);
    if (!empty($filtered)) return $filtered[array_rand($filtered)];

    return $candidates[array_rand($candidates)];
}

// --- Get latest match ID ---
$samasye = "SELECT atadaaidi FROM gelluonduhogu_zehn ORDER BY kramasankhye DESC LIMIT 1";
$samasyephalitansa = $conn->query($samasye);
$samasyesreni = mysqli_fetch_array($samasyephalitansa);

if ($samasyesreni['atadaaidi'] != null) {
    $kadimesucyanka = getWinningNumber($conn, $samasyesreni['atadaaidi']);

    if ($kadimesucyanka == 0) {
        $banna = 'red,violet';
    } elseif ($kadimesucyanka == 5) {
        $banna = 'green,violet';
    } elseif (in_array($kadimesucyanka, [1, 3, 7, 9])) {
        $banna = 'green';
    } elseif (in_array($kadimesucyanka, [2, 4, 6, 8])) {
        $banna = 'red';
    }

    $dinanka = date('Y-m-d H:i:s');
    $yadrcchikasanke = array();
    for ($i = 0; $i < 4; $i++) {
        $yadrcchikasanke[] = rand(1, 9);
    }
    $yadrcchikasanke[] = $kadimesucyanka;
    $yadrcchikasankhye = (int)implode('', $yadrcchikasanke);

    mysqli_query($conn, "INSERT INTO `gellaluhogiondu_phalitansa_zehn` (`kalaparichaya`,`bele`,`phalitansa`,`banna`,`phalitansadaprakara`,`dinankavannuracisi`) VALUES ('{$samasyesreni['atadaaidi']}','$yadrcchikasankhye','$kadimesucyanka','$banna','uncensored','$dinanka')");

    $multipliers_update = [
        0 => 9, 1 => 9, 2 => 9, 3 => 9, 4 => 9,
        5 => 9, 6 => 9, 7 => 9, 8 => 9, 9 => 9,
        10 => 2, 11 => 2, 12 => 4.5, 13 => 2, 14 => 2
    ];

    foreach ([0, 1, 2, 3, 4, 5, 6, 7, 8, 9] as $n) {
        if ($kadimesucyanka == $n) {
            $updateOjana = [$n];
            if ($n % 2 == 0) $updateOjana[] = 10; else $updateOjana[] = 11;
            if ($n == 0 || $n == 5) $updateOjana[] = 12;
            if ($n >= 5) $updateOjana[] = 13; else $updateOjana[] = 14;

            foreach ($updateOjana as $ojana) {
                $multiplier = $multipliers_update[$ojana];
                $conn->query("UPDATE bajikattuttate_zehn SET phalaphala = 'gagner', sesabida = ROUND(sesabida * $multiplier, 2), ergebnis = '$kadimesucyanka', zufallig = '$yadrcchikasankhye', tiarikala = '$dinanka' WHERE kalaparichaya = '{$samasyesreni['atadaaidi']}' AND ojana = '$ojana'");

                $conn->query("UPDATE shonu_kaichila 
                    INNER JOIN (
                        SELECT byabaharkarta, SUM(sesabida) AS total_paid
                        FROM bajikattuttate_zehn
                        WHERE kalaparichaya = '{$samasyesreni['atadaaidi']}' AND ojana = '$ojana' AND phalaphala = 'gagner'
                        GROUP BY byabaharkarta
                    ) AS subquery ON shonu_kaichila.balakedara = subquery.byabaharkarta
                    SET shonu_kaichila.motta = TRUNCATE(shonu_kaichila.motta + subquery.total_paid, 2)");
            }
        }
    }

    $conn->query("UPDATE bajikattuttate_zehn SET ergebnis = '$kadimesucyanka', zufallig = '$yadrcchikasankhye', tiarikala = '$dinanka' WHERE kalaparichaya = '{$samasyesreni['atadaaidi']}'");
}
?>

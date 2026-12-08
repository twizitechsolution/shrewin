<?php
header('Content-Type: application/json; charset=utf-8');
$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '*';
header('Access-Control-Allow-Origin: ' . $origin);
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
header('Access-Control-Allow-Credentials: true');
date_default_timezone_set('Asia/Kolkata');
$guideHtml = '<h3>1. How to Register &amp; Login</h3><p>Register using your valid 10-digit mobile number and set a secure password. Keep your login credentials private.</p>'
    . '<h3>2. How to Deposit</h3><p>Open Wallet &rarr; Deposit, select your preferred payment channel (UPI / Paytm / USDT), choose an amount, and complete the payment.</p>'
    . '<h3>3. How to Play Lottery Games (WinGo, K3, 5D, TRX)</h3><p>Select a game and time interval (30s, 1Min, 3Min, 5Min). Choose your prediction (Color, Number, or Big/Small), enter bet amount, and confirm before the countdown closes.</p>'
    . '<h3>4. How to Withdraw</h3><p>Bind your Bank Card or USDT address under Wallet &rarr; Withdraw, enter the withdrawal amount within allowed limits, and confirm with your login password.</p>';
echo json_encode([
    'data' => [
        'playingGuide' => $guideHtml,
    ],
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'serviceNowTime' => date('Y-m-d H:i:s'),
], JSON_UNESCAPED_SLASHES);

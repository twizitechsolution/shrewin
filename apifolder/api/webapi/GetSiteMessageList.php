<?php
include "../../conn.php";
header('Content-Type: application/json; charset=utf-8');
$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '*';
header('Access-Control-Allow-Origin: ' . $origin);
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
header('Access-Control-Allow-Credentials: true');
date_default_timezone_set('Asia/Kolkata');
$shnunc = date('Y-m-d H:i:s');
$dataJson = <<<'JSON'
{"list":[{"title":"Deposit Service Upgrade Announcement","siteMessage":"Dear Valued Member,  To make depositing easier and faster, we’ve upgraded our deposit options. Simply tap Deposit, select your preferred payment method, enter the deposit amount, and click Submit to proceed.  Thank you for your continued support!","sort":null,"addtime":"2026-10-31 12:10:35"},{"title":"Important Security Notice","siteMessage":"🔔 Our Shree.Win Customer Service will never send links directly to members.  If you receive any link from someone claiming to be Shree.Win Customer Service, please do not click it, as it may lead to account hacking or loss of personal information.  For your safety, always verify information and access Shree.Win only through our official website and official channels.","sort":null,"addtime":"2026-08-31 00:37:52"},{"title":"Welcome To The Shree.Win Platform","siteMessage":"🎊 Welcome to the Shree.Win Platform! 🎊  Enjoy an exciting gaming experience with a wide selection of popular games. 🎮🔥 💥 New players are welcome to register, explore the platform, and join the fun.  Thank you for choosing Shree.Win  We wish you a great gaming experience! ⭐","sort":null,"addtime":"2026-09-08 18:55:49"}],"pageNo":1,"totalPage":1,"totalCount":3}
JSON;
$data = json_decode($dataJson, true);
echo json_encode([
    'data' => $data,
    'code' => 0,
    'msg' => 'Succeed',
    'msgCode' => 0,
    'traceId' => '',
    'serviceNowTime' => $shnunc,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
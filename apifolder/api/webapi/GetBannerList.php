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
[{"url":"","bannerUrl":"/ossimg/shreewin/banner/Banner_20261124155212arcu.png","categoryType":2,"jumpLinkType":1,"vendorCode":"ARBET","gameCode":"fantasy","gameNameEn":"Fantasy","accessAuthType":0},{"url":"/#/activity/DailyTasks","bannerUrl":"/ossimg/shreewin/banner/Banner_20261126000419bww4.jpg","categoryType":0,"jumpLinkType":0,"vendorCode":"","gameCode":"","gameNameEn":"","accessAuthType":0},{"url":"/#/activity/DailyTasks","bannerUrl":"/ossimg/shreewin/banner/Banner_20261116225831hc82.png","categoryType":0,"jumpLinkType":0,"vendorCode":"","gameCode":"","gameNameEn":"","accessAuthType":0},{"url":"/#/wallet/Recharge","bannerUrl":"/ossimg/shreewin/banner/Banner_20261110154045yrld.png","categoryType":0,"jumpLinkType":0,"vendorCode":"","gameCode":"","gameNameEn":"","accessAuthType":0},{"url":"/#/activity/DailySignIn","bannerUrl":"/ossimg/shreewin/banner/Banner_202608281325501bgp.png","categoryType":0,"jumpLinkType":0,"vendorCode":"","gameCode":"","gameNameEn":"","accessAuthType":0},{"url":"/#/activity/DailyTasks","bannerUrl":"/ossimg/shreewin/banner/Banner_202610102251194ti7.jpg","categoryType":0,"jumpLinkType":0,"vendorCode":"","gameCode":"","gameNameEn":"","accessAuthType":0},{"url":"/#/activity/FirstRecharge","bannerUrl":"/ossimg/shreewin/banner/Banner_20260828132503ryvl.png","categoryType":0,"jumpLinkType":0,"vendorCode":"","gameCode":"","gameNameEn":"","accessAuthType":0},{"url":"/#/main/InvitationBonus","bannerUrl":"/ossimg/shreewin/banner/Banner_20261014212221xu6e.png","categoryType":0,"jumpLinkType":0,"vendorCode":"","gameCode":"","gameNameEn":"","accessAuthType":0},{"url":"https://one.one.one.one/","bannerUrl":"/ossimg/shreewin/banner/Banner_20261108004642t8mf.png","categoryType":0,"jumpLinkType":0,"vendorCode":"","gameCode":"","gameNameEn":"","accessAuthType":0},{"url":"https://arwwallet.com/","bannerUrl":"/ossimg/shreewin/banner/Banner_20261024145936m9e6.png","categoryType":0,"jumpLinkType":0,"vendorCode":"","gameCode":"","gameNameEn":"","accessAuthType":0},{"url":"/#/activity/MemberPackage","bannerUrl":"/ossimg/shreewin/banner/Banner_20261014160555sv68.jpeg","categoryType":0,"jumpLinkType":0,"vendorCode":"","gameCode":"","gameNameEn":"","accessAuthType":0},{"url":"","bannerUrl":"/ossimg/shreewin/banner/Banner_20261027180119dm82.png","categoryType":2,"jumpLinkType":1,"vendorCode":"ARBET","gameCode":"","gameNameEn":"","accessAuthType":0},{"url":"/#/main/SuperJackpot","bannerUrl":"/ossimg/shreewin/banner/Banner_20260828132542mg9k.png","categoryType":0,"jumpLinkType":0,"vendorCode":"","gameCode":"","gameNameEn":"","accessAuthType":0},{"url":"/#/main/InvitationBonus","bannerUrl":"/ossimg/shreewin/banner/Banner_20261014214839p4b5.png","categoryType":0,"jumpLinkType":0,"vendorCode":"","gameCode":"","gameNameEn":"","accessAuthType":0}]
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
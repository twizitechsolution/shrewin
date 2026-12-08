<?php
// Local development router for PHP built-in server (handles extensionless .php URLs like Apache MultiViews)
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$docRoot = __DIR__;
$fullPath = $docRoot . str_replace('/', DIRECTORY_SEPARATOR, $uri);

// 0. Serve /web/config for Shree.Win frontend runtime domain config
if ($uri === '/web/config') {
    header('Content-Type: application/javascript; charset=utf-8');
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
    $apiUrl = $scheme . '://' . $host . '/apifolder';
    echo 'window._domain={"checkApiDomain":false,"checkApk":true,"VITE_SAAS_API_URL":"","VITE_SAAS_JSON_URL":"","VITE_API_URL":"' . $apiUrl . '","pwaDomain":""};';
    return true;
}

// 0b. Route MotoRace /api/Lottery/* and /MotoRace/*.json locally
if (preg_match('#^/api/Lottery/([A-Za-z0-9_]+)$#', $uri, $m)) {
    $target = $docRoot . DIRECTORY_SEPARATOR . 'apifolder' . DIRECTORY_SEPARATOR . 'api' . DIRECTORY_SEPARATOR . 'Lottery' . DIRECTORY_SEPARATOR . $m[1] . '.php';
    if (is_file($target)) {
        chdir(dirname($target));
        require $target;
        return true;
    }
}
if ($uri === '/MotoRace/MotoRace_1M.json') {
    $target = $docRoot . DIRECTORY_SEPARATOR . 'apifolder' . DIRECTORY_SEPARATOR . 'api' . DIRECTORY_SEPARATOR . 'Lottery' . DIRECTORY_SEPARATOR . 'MotoRaceIssue.php';
    chdir(dirname($target));
    require $target;
    return true;
}
if ($uri === '/MotoRace/MotoRace_1M/GetHistoryIssuePage.json') {
    $target = $docRoot . DIRECTORY_SEPARATOR . 'apifolder' . DIRECTORY_SEPARATOR . 'api' . DIRECTORY_SEPARATOR . 'Lottery' . DIRECTORY_SEPARATOR . 'MotoRaceHistory.php';
    chdir(dirname($target));
    require $target;
    return true;
}

// 1. If it's an existing file (not directory), let built-in server handle it
if ($uri !== '/' && is_file($fullPath)) {
    return false;
}

// 2. If it's a directory, check for index.php or index.html
if (is_dir($fullPath)) {
    if (is_file($fullPath . DIRECTORY_SEPARATOR . 'index.php')) {
        chdir($fullPath);
        require $fullPath . DIRECTORY_SEPARATOR . 'index.php';
        return true;
    }
    if (is_file($fullPath . DIRECTORY_SEPARATOR . 'index.html')) {
        return false;
    }
}

// 3. Extensionless PHP file resolution (e.g. /apifolder/api/webapi/GetHomeSettings -> .php)
if (is_file($fullPath . '.php')) {
    $phpFile = $fullPath . '.php';
    $_SERVER['SCRIPT_FILENAME'] = $phpFile;
    $_SERVER['SCRIPT_NAME'] = $uri . '.php';
    $_SERVER['PHP_SELF'] = $uri . '.php';
    chdir(dirname($phpFile));
    require $phpFile;
    return true;
}

return false;

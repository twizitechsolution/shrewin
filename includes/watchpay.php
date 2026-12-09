<?php
/**
 * WatchPay (Payin) Gateway Helper Library
 * Shared across deposit initiation, webhook notify, return URL, admin, and expiry worker.
 */

if (!function_exists('watchpay_ensure_tables')) {
    function watchpay_ensure_tables(mysqli $conn): void
    {
        $conn->query("
            CREATE TABLE IF NOT EXISTS `settings` (
                `setting_key` VARCHAR(100) NOT NULL,
                `setting_value` TEXT NULL,
                `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`setting_key`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $defaults = [
            'watchpay_enabled'   => '0',
            'watchpay_base_url'  => 'https://api.wataiglobal.com',
            'watchpay_mch_id'    => '',
            'watchpay_payin_key' => '',
            'watchpay_pay_type'  => '101',
            'site_base_url'      => '',
        ];
        $stmt = $conn->prepare("INSERT IGNORE INTO `settings` (`setting_key`, `setting_value`) VALUES (?, ?)");
        if ($stmt) {
            foreach ($defaults as $k => $v) {
                $stmt->bind_param('ss', $k, $v);
                $stmt->execute();
            }
            $stmt->close();
        }

        $conn->query("
            CREATE TABLE IF NOT EXISTS `deposits` (
                `id` INT NOT NULL AUTO_INCREMENT,
                `user_id` BIGINT NOT NULL,
                `amount` DECIMAL(14,2) NOT NULL,
                `gateway` VARCHAR(50) NOT NULL DEFAULT 'watchpay',
                `mch_order_no` VARCHAR(64) NOT NULL,
                `gateway_order_no` VARCHAR(128) NULL,
                `utr_ref` VARCHAR(128) NULL,
                `status` ENUM('pending', 'approved', 'failed', 'rejected') NOT NULL DEFAULT 'pending',
                `admin_note` VARCHAR(255) NULL,
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `processed_at` DATETIME NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_mch_order_no` (`mch_order_no`),
                KEY `idx_user_status_created` (`user_id`, `status`, `created_at`),
                KEY `idx_status_created` (`status`, `created_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }
}

if (!function_exists('watchpay_get_settings')) {
    function watchpay_get_settings(mysqli $conn): array
    {
        $settings = [
            'watchpay_enabled'   => '0',
            'watchpay_base_url'  => 'https://api.wataiglobal.com',
            'watchpay_mch_id'    => '',
            'watchpay_payin_key' => '',
            'watchpay_pay_type'  => '101',
            'site_base_url'      => '',
        ];

        $res = @$conn->query("SELECT `setting_key`, `setting_value` FROM `settings` WHERE `setting_key` IN ('watchpay_enabled','watchpay_base_url','watchpay_mch_id','watchpay_payin_key','watchpay_pay_type','site_base_url')");
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $settings[$row['setting_key']] = (string)($row['setting_value'] ?? '');
            }
            $res->free();
        }

        $settings['watchpay_enabled'] = ($settings['watchpay_enabled'] === '1') ? '1' : '0';
        $settings['watchpay_base_url'] = rtrim(trim($settings['watchpay_base_url']), '/');
        $settings['watchpay_mch_id'] = trim($settings['watchpay_mch_id']);
        $settings['watchpay_payin_key'] = trim($settings['watchpay_payin_key']);
        $settings['watchpay_pay_type'] = trim($settings['watchpay_pay_type']) !== '' ? trim($settings['watchpay_pay_type']) : '101';
        $settings['site_base_url'] = rtrim(trim($settings['site_base_url']), '/');

        return $settings;
    }
}

if (!function_exists('watchpay_site_origin')) {
    function watchpay_site_origin(array $settings): string
    {
        if (!empty($settings['site_base_url'])) {
            return rtrim($settings['site_base_url'], '/');
        }
        $isHttps = (
            (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
            (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443) ||
            (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')
        );
        $scheme = $isHttps ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return $scheme . '://' . $host;
    }
}

if (!function_exists('watchpay_format_amount')) {
    function watchpay_format_amount($amount): string
    {
        $num = round((float)$amount, 2);
        $formatted = number_format($num, 2, '.', '');
        // Strip trailing .00 or trailing 0 after decimal point
        if (strpos($formatted, '.') !== false) {
            $formatted = rtrim($formatted, '0');
            $formatted = rtrim($formatted, '.');
        }
        return $formatted === '' ? '0' : $formatted;
    }
}

if (!function_exists('watchpay_sign')) {
    /**
     * WatchPay MD5 Signature:
     * 1. Filter out sign, sign_type, signType, null, and '' values
     * 2. Sort remaining keys in ASCII ascending order (SORT_STRING)
     * 3. Build raw query string without URL-encoding values + &key=<merchantKey>
     * 4. Return strtolower(md5($signSource))
     */
    function watchpay_sign(array $params, string $merchantKey): string
    {
        $filtered = [];
        foreach ($params as $k => $v) {
            if ($k === 'sign' || $k === 'sign_type' || $k === 'signType') {
                continue;
            }
            if ($v === null || $v === '') {
                continue;
            }
            if (is_array($v) || is_object($v)) {
                continue;
            }
            $filtered[(string)$k] = (string)$v;
        }

        ksort($filtered, SORT_STRING);

        $parts = [];
        foreach ($filtered as $k => $v) {
            $parts[] = $k . '=' . $v;
        }
        $signSource = implode('&', $parts) . '&key=' . $merchantKey;
        return strtolower(md5($signSource));
    }
}

if (!function_exists('watchpay_verify')) {
    function watchpay_verify(array $params, string $merchantKey): bool
    {
        $received = strtolower(trim((string)($params['sign'] ?? '')));
        if ($received === '' || $merchantKey === '') {
            return false;
        }
        $expected = watchpay_sign($params, $merchantKey);
        return hash_equals($expected, $received);
    }
}

if (!function_exists('watchpay_http_post')) {
    function watchpay_http_post(string $url, array $payload, float $timeoutSec = 10.0): array
    {
        if (!function_exists('curl_init')) {
            return ['ok' => false, 'http_code' => 0, 'body' => '', 'json' => null, 'error' => 'cURL extension not available'];
        }

        $ch = curl_init($url);
        $timeoutMs = max(500, (int)round($timeoutSec * 1000));
        $hasCaBundle = !empty(ini_get('curl.cainfo')) || !empty(ini_get('openssl.cafile'));
        $verifySsl = (PHP_OS_FAMILY !== 'Windows' || $hasCaBundle);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_TIMEOUT_MS     => $timeoutMs,
            CURLOPT_CONNECTTIMEOUT_MS => min($timeoutMs, 3000),
            CURLOPT_SSL_VERIFYPEER => $verifySsl,
            CURLOPT_SSL_VERIFYHOST => $verifySsl ? 2 : 0,
        ]);

        $body = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($body === false) {
            return ['ok' => false, 'http_code' => $httpCode, 'body' => '', 'json' => null, 'error' => $curlErr ?: 'HTTP request failed'];
        }

        $json = json_decode($body, true);
        return [
            'ok'        => ($httpCode >= 200 && $httpCode < 300 && is_array($json)),
            'http_code' => $httpCode,
            'body'      => $body,
            'json'      => is_array($json) ? $json : null,
            'error'     => null,
        ];
    }
}

if (!function_exists('watchpay_query_order')) {
    function watchpay_query_order(array $settings, string $mchOrderNo, float $timeoutSec = 2.5): array
    {
        $baseUrl = rtrim((string)($settings['watchpay_base_url'] ?? ''), '/');
        $mchId = trim((string)($settings['watchpay_mch_id'] ?? ''));
        $key = trim((string)($settings['watchpay_payin_key'] ?? ''));

        if ($baseUrl === '' || $mchId === '' || $key === '' || $mchOrderNo === '') {
            return ['ok' => false, 'paid' => false, 'failed' => false, 'error' => 'Missing WatchPay config'];
        }

        $payload = [
            'mch_id'       => $mchId,
            'mch_order_no' => $mchOrderNo,
            'sign_type'    => 'MD5',
        ];
        $payload['sign'] = watchpay_sign($payload, $key);

        $resp = watchpay_http_post($baseUrl . '/query/pay', $payload, $timeoutSec);
        if (!$resp['ok'] && $resp['http_code'] === 404) {
            $resp = watchpay_http_post($baseUrl . '/pay/query', $payload, $timeoutSec);
        }

        if (!$resp['ok'] || !is_array($resp['json'])) {
            return ['ok' => false, 'paid' => false, 'failed' => false, 'error' => $resp['error'] ?? ('HTTP ' . $resp['http_code']), 'raw' => $resp['body']];
        }

        $data = $resp['json'];
        if (!empty($data['sign']) && !watchpay_verify($data, $key)) {
            return ['ok' => false, 'paid' => false, 'failed' => false, 'error' => 'Invalid response sign', 'data' => $data];
        }

        $tradeResult = (string)($data['tradeResult'] ?? '');
        $respCode = (string)($data['respCode'] ?? '');

        $isPaid = ($respCode === 'SUCCESS' && $tradeResult === '1');
        // WatchPay tradeResult: 1=success, 2=failed, 3=closed/expired
        $isFailed = ($respCode === 'SUCCESS' && in_array($tradeResult, ['2', '3'], true));

        return [
            'ok'               => true,
            'paid'             => $isPaid,
            'failed'           => $isFailed,
            'tradeResult'      => $tradeResult,
            'gateway_order_no' => (string)($data['orderNo'] ?? ''),
            'utr_ref'          => (string)($data['utr'] ?? $data['merTransferId'] ?? $data['orderNo'] ?? ''),
            'data'             => $data,
        ];
    }
}

if (!function_exists('watchpay_approve_deposit_atomic')) {
    /**
     * Atomically approve a pending WatchPay deposit, credit user wallet, log transaction,
     * sync legacy `thevani` history, and credit Level-1 upline if applicable.
     */
    function watchpay_approve_deposit_atomic(
        mysqli $conn,
        string $mchOrderNo,
        string $gatewayOrderNo = '',
        string $utrRef = '',
        string $adminNote = 'Auto-approved via WatchPay'
    ): array {
        date_default_timezone_set('Asia/Kolkata');
        $now = date('Y-m-d H:i:s');

        $conn->begin_transaction();
        try {
            $stmtFetch = $conn->prepare("SELECT id, user_id, amount, gateway_order_no, utr_ref, status FROM `deposits` WHERE `mch_order_no` = ? FOR UPDATE");
            if (!$stmtFetch) {
                throw new Exception('Prepare fetch failed: ' . $conn->error);
            }
            $stmtFetch->bind_param('s', $mchOrderNo);
            $stmtFetch->execute();
            $depRes = $stmtFetch->get_result();
            $dep = $depRes ? $depRes->fetch_assoc() : null;
            $stmtFetch->close();

            if (!$dep) {
                $conn->rollback();
                return ['ok' => false, 'error' => 'Order not found'];
            }

            if ($dep['status'] !== 'pending') {
                $conn->commit();
                return [
                    'ok'                => true,
                    'already_processed' => true,
                    'status'            => $dep['status'],
                    'user_id'           => (int)$dep['user_id'],
                    'amount'            => (float)$dep['amount'],
                ];
            }

            $depId = (int)$dep['id'];
            $userId = (int)$dep['user_id'];
            $amount = round((float)$dep['amount'], 2);
            $finalGatewayOrderNo = $gatewayOrderNo !== '' ? $gatewayOrderNo : (string)($dep['gateway_order_no'] ?? '');
            $finalUtr = $utrRef !== '' ? $utrRef : (string)($dep['utr_ref'] ?? $finalGatewayOrderNo);

            // Atomic conditional update to guarantee single-credit even under concurrent requests
            $stmtUpd = $conn->prepare("
                UPDATE `deposits`
                SET `status` = 'approved',
                    `utr_ref` = ?,
                    `gateway_order_no` = ?,
                    `admin_note` = ?,
                    `processed_at` = NOW()
                WHERE `id` = ? AND `status` = 'pending'
            ");
            if (!$stmtUpd) {
                throw new Exception('Prepare update deposit failed: ' . $conn->error);
            }
            $stmtUpd->bind_param('sssi', $finalUtr, $finalGatewayOrderNo, $adminNote, $depId);
            $stmtUpd->execute();
            $affected = $stmtUpd->affected_rows;
            $stmtUpd->close();

            if ($affected !== 1) {
                $conn->rollback();
                return ['ok' => true, 'already_processed' => true, 'user_id' => $userId, 'amount' => $amount];
            }

            // Lock and credit user's wallet (`shonu_kaichila`)
            $stmtWal = $conn->prepare("SELECT `motta` FROM `shonu_kaichila` WHERE `balakedara` = ? FOR UPDATE");
            if (!$stmtWal) {
                throw new Exception('Prepare wallet lock failed: ' . $conn->error);
            }
            $stmtWal->bind_param('i', $userId);
            $stmtWal->execute();
            $walRes = $stmtWal->get_result();
            $walRow = $walRes ? $walRes->fetch_assoc() : null;
            $stmtWal->close();

            $beforeBal = round((float)($walRow['motta'] ?? 0), 2);
            $afterBal = round($beforeBal + $amount, 2);

            if ($walRow) {
                $stmtCredit = $conn->prepare("UPDATE `shonu_kaichila` SET `motta` = ? WHERE `balakedara` = ?");
                $stmtCredit->bind_param('di', $afterBal, $userId);
                $stmtCredit->execute();
                $stmtCredit->close();
            } else {
                $stmtInsertWal = $conn->prepare("INSERT INTO `shonu_kaichila` (`balakedara`, `motta`, `rebet`, `spin`, `bonus`) VALUES (?, ?, '0', 0, '0')");
                $stmtInsertWal->bind_param('id', $userId, $afterBal);
                $stmtInsertWal->execute();
                $stmtInsertWal->close();
            }

            // Sync `thevani` so the user's Recharge History reflects Completed
            $refForThevani = $finalUtr !== '' ? $finalUtr : $finalGatewayOrderNo;
            $stmtThevani = $conn->prepare("UPDATE `thevani` SET `sthiti` = '1', `ullekha` = ?, `dinankavannuracisi` = ? WHERE `dharavahi` = ?");
            if ($stmtThevani) {
                $stmtThevani->bind_param('sss', $refForThevani, $now, $mchOrderNo);
                $stmtThevani->execute();
                $stmtThevani->close();
            }

            // Insert transaction ledger entry in `vyavahara`
            $stmtTx = $conn->prepare("INSERT INTO `vyavahara` (`balakedara`, `ketebida`, `prakara`, `purba`, `bartaman`, `ayoga`, `koduvavanu`, `tiarikala`) VALUES (?, ?, 'RECHARGE', ?, ?, '0', ?, ?)");
            if ($stmtTx) {
                $amtStr = (string)$amount;
                $beforeStr = (string)$beforeBal;
                $afterStr = (string)$afterBal;
                $stmtTx->bind_param('isssss', $userId, $amtStr, $beforeStr, $afterStr, $mchOrderNo, $now);
                $stmtTx->execute();
                $stmtTx->close();
            }

            // Level-1 upline referral commission check (first approved deposit only, if rate > 0)
            $stmtUpline = $conn->prepare("
                SELECT u2.id AS upline_id
                FROM `shonu_subjects` u1
                INNER JOIN `shonu_subjects` u2 ON u2.owncode = u1.code
                WHERE u1.id = ? AND u1.code <> '' AND u2.id <> u1.id
                LIMIT 1
            ");
            if ($stmtUpline) {
                $stmtUpline->bind_param('i', $userId);
                $stmtUpline->execute();
                $upRes = $stmtUpline->get_result();
                $upRow = $upRes ? $upRes->fetch_assoc() : null;
                $stmtUpline->close();

                if ($upRow && !empty($upRow['upline_id'])) {
                    $uplineId = (int)$upRow['upline_id'];
                    // Check if a positive first-deposit referral rate exists in settings
                    $rateRes = @$conn->query("SELECT `setting_value` FROM `settings` WHERE `setting_key` = 'referral_deposit_percent' LIMIT 1");
                    $rateRow = $rateRes ? $rateRes->fetch_assoc() : null;
                    $refPct = (float)($rateRow['setting_value'] ?? 0);
                    if ($refPct > 0) {
                        $stmtFirst = $conn->prepare("SELECT COUNT(*) AS cnt FROM `deposits` WHERE `user_id` = ? AND `status` = 'approved'");
                        $stmtFirst->bind_param('i', $userId);
                        $stmtFirst->execute();
                        $firstCnt = (int)($stmtFirst->get_result()->fetch_assoc()['cnt'] ?? 0);
                        $stmtFirst->close();

                        if ($firstCnt === 1) {
                            $refBonus = round($amount * ($refPct / 100), 2);
                            if ($refBonus > 0) {
                                $stmtUpWal = $conn->prepare("SELECT `motta` FROM `shonu_kaichila` WHERE `balakedara` = ? FOR UPDATE");
                                $stmtUpWal->bind_param('i', $uplineId);
                                $stmtUpWal->execute();
                                $upWalRow = $stmtUpWal->get_result()->fetch_assoc();
                                $stmtUpWal->close();

                                $upBefore = round((float)($upWalRow['motta'] ?? 0), 2);
                                $upAfter = round($upBefore + $refBonus, 2);

                                $stmtCreditUp = $conn->prepare("UPDATE `shonu_kaichila` SET `motta` = ? WHERE `balakedara` = ?");
                                $stmtCreditUp->bind_param('di', $upAfter, $uplineId);
                                $stmtCreditUp->execute();
                                $stmtCreditUp->close();

                                $stmtUpTx = $conn->prepare("INSERT INTO `vyavahara` (`balakedara`, `ketebida`, `prakara`, `purba`, `bartaman`, `ayoga`, `koduvavanu`, `tiarikala`) VALUES (?, ?, 'LVLCOMM1', ?, ?, ?, ?, ?)");
                                if ($stmtUpTx) {
                                    $bonusStr = (string)$refBonus;
                                    $upBeforeStr = (string)$upBefore;
                                    $upAfterStr = (string)$upAfter;
                                    $srcUserStr = (string)$userId;
                                    $stmtUpTx->bind_param('issssss', $uplineId, $bonusStr, $upBeforeStr, $upAfterStr, $bonusStr, $srcUserStr, $now);
                                    $stmtUpTx->execute();
                                    $stmtUpTx->close();
                                }
                            }
                        }
                    }
                }
            }

            $conn->commit();
            return [
                'ok'                => true,
                'already_processed' => false,
                'status'            => 'approved',
                'user_id'           => $userId,
                'amount'            => $amount,
            ];
        } catch (\Throwable $e) {
            $conn->rollback();
            error_log('watchpay_approve_deposit_atomic error: ' . $e->getMessage());
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }
}

if (!function_exists('watchpay_create_order')) {
    /**
     * Create a WatchPay Payin order with anti-spam limits (5 pending / 8 unpaid per 60m).
     */
    function watchpay_create_order(mysqli $conn, int $userId, float $amount, int $tyid = 101): array
    {
        date_default_timezone_set('Asia/Kolkata');
        watchpay_ensure_tables($conn);
        $settings = watchpay_get_settings($conn);

        if (
            $settings['watchpay_enabled'] !== '1' ||
            $settings['watchpay_base_url'] === '' ||
            $settings['watchpay_mch_id'] === '' ||
            $settings['watchpay_payin_key'] === ''
        ) {
            return ['ok' => false, 'http_code' => 503, 'title' => 'Gateway Unavailable', 'error' => 'WatchPay payment gateway is currently disabled or not configured. Please contact support.'];
        }

        $amount = round($amount, 2);
        if ($userId <= 0 || $amount <= 0) {
            return ['ok' => false, 'http_code' => 400, 'title' => 'Invalid Request', 'error' => 'Invalid user ID or recharge amount.'];
        }

        // Verify active user exists
        $stmtUser = $conn->prepare("SELECT id, mobile, email, status FROM `shonu_subjects` WHERE `id` = ? LIMIT 1");
        $stmtUser->bind_param('i', $userId);
        $stmtUser->execute();
        $userRow = $stmtUser->get_result()->fetch_assoc();
        $stmtUser->close();

        if (!$userRow || (int)($userRow['status'] ?? 0) !== 1) {
            return ['ok' => false, 'http_code' => 403, 'title' => 'Account Error', 'error' => 'User account not found or inactive.'];
        }

        $cutoff = date('Y-m-d H:i:s', time() - 3600);

        // Anti-spam limit 1: Max 5 pending orders per user in the last 60 minutes
        $stmtPending = $conn->prepare("SELECT COUNT(*) AS cnt FROM `deposits` WHERE `user_id` = ? AND `status` = 'pending' AND `created_at` >= ?");
        $stmtPending->bind_param('is', $userId, $cutoff);
        $stmtPending->execute();
        $pendingCnt = (int)($stmtPending->get_result()->fetch_assoc()['cnt'] ?? 0);
        $stmtPending->close();

        if ($pendingCnt >= 5) {
            return ['ok' => false, 'http_code' => 429, 'title' => 'Too Many Pending Orders', 'error' => 'You have reached the maximum limit of 5 pending deposit orders in the last 60 minutes. Please complete an existing order or wait before creating a new one.'];
        }

        // Anti-spam limit 2: Max 8 non-approved orders per user in the last 60 minutes
        $stmtUnpaid = $conn->prepare("SELECT COUNT(*) AS cnt FROM `deposits` WHERE `user_id` = ? AND `status` <> 'approved' AND `created_at` >= ?");
        $stmtUnpaid->bind_param('is', $userId, $cutoff);
        $stmtUnpaid->execute();
        $unpaidCnt = (int)($stmtUnpaid->get_result()->fetch_assoc()['cnt'] ?? 0);
        $stmtUnpaid->close();

        if ($unpaidCnt >= 8) {
            return ['ok' => false, 'http_code' => 429, 'title' => 'Rate Limit Exceeded', 'error' => 'You have reached the maximum limit of 8 unpaid deposit attempts in the last 60 minutes. Please try again later.'];
        }

        // Create unique order in `deposits` (`ORD<id>_<8-char-hex>`)
        $tmpOrderNo = 'TMP_' . bin2hex(random_bytes(8));
        $gatewayName = 'watchpay';
        $now = date('Y-m-d H:i:s');

        $stmtIns = $conn->prepare("INSERT INTO `deposits` (`user_id`, `amount`, `gateway`, `mch_order_no`, `status`, `created_at`) VALUES (?, ?, ?, ?, 'pending', ?)");
        $stmtIns->bind_param('idsss', $userId, $amount, $gatewayName, $tmpOrderNo, $now);
        if (!$stmtIns->execute()) {
            $stmtIns->close();
            return ['ok' => false, 'http_code' => 500, 'title' => 'Order Creation Failed', 'error' => 'Could not initialize deposit order.'];
        }
        $depositId = (int)$stmtIns->insert_id;
        $stmtIns->close();

        $mchOrderNo = 'ORD' . $depositId . '_' . bin2hex(random_bytes(4));
        $stmtUpdOrd = $conn->prepare("UPDATE `deposits` SET `mch_order_no` = ? WHERE `id` = ?");
        $stmtUpdOrd->bind_param('si', $mchOrderNo, $depositId);
        $stmtUpdOrd->execute();
        $stmtUpdOrd->close();

        // Also record in `thevani` so Recharge History displays the order immediately
        $userMobile = (string)($userRow['mobile'] ?? '');
        $userEmail  = !empty($userRow['email']) ? (string)$userRow['email'] : 'user@domain.com';
        $amountStr  = number_format($amount, 2, '.', '');
        $methodName = 'WatchPay';
        $stmtThev = $conn->prepare("
            INSERT INTO `thevani` (`balakedara`, `motta`, `dharavahi`, `mula`, `payid`, `ullekha`, `duravani`, `ekikrtapavati`, `dinankavannuracisi`, `madari`, `pavatiaidi`, `sthiti`)
            VALUES (?, ?, ?, ?, ?, '', ?, ?, ?, 1004, 2, 0)
        ");
        if ($stmtThev) {
            $stmtThev->bind_param('ississss', $userId, $amountStr, $mchOrderNo, $methodName, $tyid, $userMobile, $userEmail, $now);
            $stmtThev->execute();
            $stmtThev->close();
        }

        // Build WatchPay Payin Order request
        $origin = watchpay_site_origin($settings);
        $payload = [
            'version'      => '1.0',
            'mch_id'       => $settings['watchpay_mch_id'],
            'notify_url'   => $origin . '/api/watchpay_notify.php',
            'page_url'     => $origin . '/pay_return.php?order=' . urlencode($mchOrderNo),
            'mch_order_no' => $mchOrderNo,
            'pay_type'     => $settings['watchpay_pay_type'],
            'trade_amount' => watchpay_format_amount($amount),
            'order_date'   => $now,
            'goods_name'   => 'Wallet Recharge',
        ];
        $payload['sign'] = watchpay_sign($payload, $settings['watchpay_payin_key']);
        $payload['sign_type'] = 'MD5';

        $endpoint = $settings['watchpay_base_url'] . '/pay/web';
        $resp = watchpay_http_post($endpoint, $payload, 12.0);

        $data = $resp['json'] ?? null;
        if (
            !$resp['ok'] ||
            !is_array($data) ||
            ($data['respCode'] ?? '') !== 'SUCCESS' ||
            (string)($data['tradeResult'] ?? '') !== '1' ||
            empty($data['payInfo'])
        ) {
            $errMsg = is_array($data) ? ($data['tradeMsg'] ?? $data['errorMsg'] ?? 'Gateway rejected order') : ($resp['error'] ?? 'Gateway connection error');
            $note = 'Create failed: ' . substr((string)$errMsg, 0, 180);
            $stmtFail = $conn->prepare("UPDATE `deposits` SET `status` = 'failed', `admin_note` = ?, `processed_at` = NOW() WHERE `id` = ?");
            $stmtFail->bind_param('si', $note, $depositId);
            $stmtFail->execute();
            $stmtFail->close();

            $stmtFailThev = $conn->prepare("UPDATE `thevani` SET `sthiti` = '2' WHERE `dharavahi` = ?");
            if ($stmtFailThev) {
                $stmtFailThev->bind_param('s', $mchOrderNo);
                $stmtFailThev->execute();
                $stmtFailThev->close();
            }

            return ['ok' => false, 'http_code' => 502, 'title' => 'Payment Gateway Error', 'error' => 'Unable to create payment order: ' . $errMsg];
        }

        if (!empty($data['sign']) && !watchpay_verify($data, $settings['watchpay_payin_key'])) {
            $note = 'Invalid gateway response signature';
            $stmtFail = $conn->prepare("UPDATE `deposits` SET `status` = 'failed', `admin_note` = ?, `processed_at` = NOW() WHERE `id` = ?");
            $stmtFail->bind_param('si', $note, $depositId);
            $stmtFail->execute();
            $stmtFail->close();
            return ['ok' => false, 'http_code' => 502, 'title' => 'Security Verification Failed', 'error' => 'Invalid signature from payment gateway.'];
        }

        $gatewayOrderNo = (string)($data['orderNo'] ?? '');
        if ($gatewayOrderNo !== '') {
            $stmtGw = $conn->prepare("UPDATE `deposits` SET `gateway_order_no` = ? WHERE `id` = ?");
            $stmtGw->bind_param('si', $gatewayOrderNo, $depositId);
            $stmtGw->execute();
            $stmtGw->close();
        }

        return [
            'ok'               => true,
            'http_code'        => 200,
            'pay_info'         => (string)$data['payInfo'],
            'mch_order_no'     => $mchOrderNo,
            'gateway_order_no' => $gatewayOrderNo,
        ];
    }
}

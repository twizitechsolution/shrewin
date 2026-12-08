<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}

// Fetch active period ID
try {
    $stmt_active = $pdo->query("SELECT atadaaidi FROM `$table_current_period` ORDER BY kramasankhye DESC LIMIT 1");
    $active_period = $stmt_active->fetch()['atadaaidi'] ?? 'N/A';

    $stmt_manual = $pdo->query("SELECT sankhye FROM `$table_manual_result` WHERE `sthiti` = '1'");
    $manual_pred = $stmt_manual->fetch()['sankhye'] ?? 'NOT SET';
} catch (\Exception $e) {
    error_log("Error in pages/game-wingo.php queries: " . $e->getMessage());
    $active_period = 'Error';
    $manual_pred = 'Error';
}
?>
<div class="row g-4 mb-4">
    <!-- Active Period & Timer Info -->
    <div class="col-lg-6">
        <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <span class="text-muted small fw-semibold text-uppercase tracking-wider"><?php echo $interval_title; ?> Status</span>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">Active Period ID</small>
                        <h4 class="font-outfit fw-bold mt-1 text-indigo" id="activeperiodid"><?php echo $active_period; ?></h4>
                        <input type="hidden" id="periodid" value="<?php echo $active_period; ?>">
                    </div>
                    <div class="text-end">
                        <small class="text-muted">Countdown Clock</small>
                        <h3 class="font-outfit fw-bold mt-1 text-warning" id="demo">00:00</h3>
                    </div>
                </div>
            </div>
            
            <div class="pt-3 border-top border-secondary border-opacity-10 d-flex justify-content-between align-items-center">
                <span class="text-muted">Total Placed Bets</span>
                <span class="fs-5 fw-bold text-success">₹<span id="tobet">0.00</span></span>
            </div>
        </div>
    </div>
    
    <!-- Manual Controls Form -->
    <div class="col-lg-6">
        <div class="glass-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="font-outfit m-0">Manual Control prediction</h5>
                <span class="badge <?php echo ($manual_pred === 'NOT SET') ? 'bg-secondary' : 'bg-success'; ?> py-2 px-3">
                    Next: <?php echo $manual_pred; ?>
                </span>
            </div>
            
            <form action="<?php echo $url_submit_prediction; ?>" id="pre" method="POST" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <div class="mb-3">
                    <label for="next" class="form-label text-muted small fw-semibold">FORCE NEXT WINNING NUMBER (0-9)</label>
                    <input type="number" name="username" id="next" min="0" max="9" class="form-control form-glass" placeholder="Enter number from 0 to 9" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" onclick="sub()" class="btn btn-indigo flex-grow-1 py-2">Confirm Result Control</button>
                    <button type="button" onclick="unsetman()" class="btn btn-outline-secondary py-2">Unset Control</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Risk Analysis Tables -->
<div class="row g-4 mb-4">
    <!-- Exposure Analysis Table -->
    <div class="col-lg-7">
        <div class="glass-card p-4 h-100">
            <h5 class="font-outfit mb-3">Exposure & Expected Payouts</h5>
            <div class="table-responsive">
                <table id="example1" class="table custom-table text-light align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>Result Choice</th>
                            <th>Target Number</th>
                            <th>Total Bets (₹)</th>
                            <th>Users Placed</th>
                            <th>Expected Payout (₹)</th>
                        </tr>
                    </thead>
                    <tbody id="betdetail">
                        <?php 
                        try {
                            $stmt_choices = $pdo->query("SELECT * FROM `$table_manual_result`");
                            while ($dhadi = $stmt_choices->fetch()) {
                                ?>
                                <tr>
                                    <td><span class="badge bg-secondary"><?php echo xss_escape($dhadi["banna"]); ?></span></td>
                                    <td><strong><?php echo $dhadi["sankhye"]; ?></strong></td>
                                    <td class="text-warning">Calculando...</td>
                                    <td class="text-warning">Calculando...</td>
                                    <td class="text-warning">Calculando...</td>
                                </tr>
                                <?php
                            }
                        } catch (\Exception $e) {
                            error_log("Error loading choices: " . $e->getMessage());
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Live Bets Stream -->
    <div class="col-lg-5">
        <div class="glass-card p-4 h-100">
            <h5 class="font-outfit mb-3">Live Bets Stream</h5>
            <div class="table-responsive" style="max-height: 380px; overflow-y: auto;">
                <table id="example2" class="table custom-table text-light align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Value</th>
                            <th>Bet (₹)</th>
                            <th>Mobile</th>
                            <th>Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Streamed in dynamically via AJAX -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- AJAX and Timer Scripts -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Initialize Exposure Table Data
        getbettingdata('getdata');
        wingoonetotal();

        // 2-second AJAX polling
        setInterval(function() { 
            wingoonetotal();
            getbettingdata('getdata');
        }, 2000);

        // Fetch Live Bets via DataTables AJAX
        setInterval(function() {
            $('#example2').DataTable({
                "processing": false,
                "serverSide": true,
                "ajax": "<?php echo $url_live_bets; ?>",
                "paging": true,
                "lengthChange": false,
                "searching": false,
                "ordering": false,
                "info": false,
                "pageLength": 10,
                "dom": 'rtip',
                "bDestroy": true
            });
        }, 3000);

        // Fetch Server Clock & Start Timer
        fetchServerTime()
            .then(serverTime => {
                startTimer(serverTime);
            })
            .catch(error => {
                console.error('Timer error:', error);
            });
    });

    function wingoonetotal() {
        $.ajax({
            type: "POST",
            url: "<?php echo $url_total_bet; ?>",
            success: function (html) {
                document.getElementById("tobet").innerHTML = html;
            }
        });
    }

    function getbettingdata(actiontype) {
        var periodid = $("#periodid").val();
        $.ajax({
            type: "POST",
            data: { periodid: periodid, actiontype: actiontype },
            url: "<?php echo $url_betting_data; ?>",
            success: function (html) {
                document.getElementById("betdetail").innerHTML = html;
            }
        });
    }

    function fetchServerTime() {
        return fetch('servertime.php')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Server clock offline');
                }
                return response.json().then(data => data.serverTime);
            });
    }

    function sub() {
        var p = document.getElementById("next").value;
        if (p === '') {
            Swal.fire('Error', 'Please enter a number between 0 and 9', 'error');
        } else if (p >= 0 && p <= 9) {
            Swal.fire({
                title: 'Confirm Result Control?',
                text: "Are you sure you want to force the next winner to be " + p + "?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6366f1',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Force Result'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById("pre").submit();
                }
            });
        } else {
            Swal.fire('Error', 'Number must be between 0 and 9', 'error');
        }
    }

    function resetman() {
        $.ajax({
            type: "POST",
            data: { stat: "1" },
            url: "<?php echo $url_reset_prediction; ?>",
            success: function (html) {
                Swal.fire('Success', 'Manual prediction reset. System returns to auto mode.', 'success').then(() => {
                    location.reload();
                });
            }
        });
    }

    function unsetman() {
        resetman();
    }

    function startTimer(serverTime) {
        const interval_seconds = <?php echo $interval_seconds; ?>;
        var distance = interval_seconds - serverTime % interval_seconds;
        var interval = setInterval(function () {
            var minutes = Math.floor(distance / 60);
            var seconds = ('0' + Math.floor(distance % 60)).slice(-2);
            document.getElementById("demo").innerHTML = "0" + minutes + ":" + seconds;
            
            // Auto reload prediction cache when round changes
            if (distance == (interval_seconds - 3)) {
                resetman();
            }
            if (distance == (interval_seconds - 8)) {
                location.reload();
            }
            
            distance--;
            if (distance < 0) {
                clearInterval(interval);
                fetchServerTime()
                    .then(serverTime => {
                        startTimer(serverTime);
                    })
                    .catch(err => console.error(err));
            }
        }, 1000);
    }
</script>

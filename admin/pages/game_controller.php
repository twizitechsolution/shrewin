<?php
if (!defined('SECURE_ACCESS')) {
    exit('Direct access not permitted.');
}
?>

<div class="row g-4 mb-4">
    <!-- Game Navigation Selector -->
    <div class="col-12">
        <div class="glass-card p-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="stat-icon bg-indigo text-light fs-5">
                        <i class="bi bi-controller"></i>
                    </div>
                    <div>
                        <h5 class="font-outfit fw-bold m-0 text-light">Unified Game Outcome Controller</h5>
                        <small class="text-muted">Real-time House Liability Matrix & 1-Click Settlement Override</small>
                    </div>
                </div>
                
                <!-- Game Tabs -->
                <div class="nav nav-pills custom-game-pills" id="gamePills" role="tablist">
                    <button class="nav-link active" onclick="switchGame('wingo_1m')"><i class="bi bi-lightning-charge-fill me-1 text-warning"></i>WinGo 1M</button>
                    <button class="nav-link" onclick="switchGame('wingo_3m')">WinGo 3M</button>
                    <button class="nav-link" onclick="switchGame('wingo_5m')">WinGo 5M</button>
                    <button class="nav-link" onclick="switchGame('wingo_10m')">WinGo 10M</button>
                    <button class="nav-link" onclick="switchGame('trx_1m')"><i class="bi bi-currency-bitcoin me-1 text-info"></i>TRX 1M</button>
                    <button class="nav-link" onclick="switchGame('trx_3m')">TRX 3M</button>
                    <button class="nav-link" onclick="switchGame('k3_1m')"><i class="bi bi-dice-5 me-1 text-danger"></i>K3 1M</button>
                    <button class="nav-link" onclick="switchGame('5d_1m')"><i class="bi bi-grid-3x3-gap me-1 text-success"></i>5D 1M</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Telemetry & Live Clock Banner -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="glass-card p-4 h-100 position-relative overflow-hidden">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge bg-indigo px-3 py-1 font-outfit" id="activeGameTitle">WinGo 1 Min</span>
                        <span class="badge" id="statusBadge"><i class="bi bi-robot me-1"></i>AUTO MODE</span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mt-2">
                        <span class="text-muted small">Period ID:</span>
                        <h4 class="font-outfit fw-bold text-light m-0 font-monospace" id="activePeriodId">Loading...</h4>
                        <button class="btn btn-sm btn-link text-muted p-0" onclick="copyPeriodId()" title="Copy Period ID"><i class="bi bi-clipboard"></i></button>
                    </div>
                </div>

                <!-- Digital Clock Display -->
                <div class="text-center text-md-end">
                    <small class="text-muted text-uppercase tracking-wider d-block mb-1">Round Countdown</small>
                    <div class="digital-clock" id="digitalClock">
                        <span id="clockMinutes">00</span>:<span id="clockSeconds">00</span>
                    </div>
                </div>
            </div>

            <hr class="border-secondary border-opacity-25 my-3">

            <!-- Pool Summary Metrics -->
            <div class="row g-3">
                <div class="col-sm-4">
                    <div class="p-2 rounded bg-dark bg-opacity-40 border border-secondary border-opacity-10">
                        <small class="text-muted d-block">Round Betting Pool</small>
                        <span class="fs-5 fw-bold text-warning font-outfit">₹<span id="totalBetsVal">0.00</span></span>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="p-2 rounded bg-dark bg-opacity-40 border border-secondary border-opacity-10">
                        <small class="text-muted d-block">Participating Players</small>
                        <span class="fs-5 fw-bold text-light font-outfit"><span id="totalPlayersVal">0</span> Players</span>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="p-2 rounded bg-dark bg-opacity-40 border border-secondary border-opacity-10">
                        <small class="text-muted d-block">Optimal House Pick</small>
                        <span class="fs-5 fw-bold text-success font-outfit">Number <span id="optimalPickVal">-</span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 1-Click Fast Override Controller -->
    <div class="col-lg-4">
        <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="font-outfit fw-bold m-0 text-light"><i class="bi bi-lightning-charge me-1 text-warning"></i>1-Click Outcome Override</h6>
                    <button class="btn btn-xs btn-outline-danger" onclick="resetToAuto()" title="Reset to Auto Profit"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset Auto</button>
                </div>
                <p class="text-muted small mb-3">Click any number below to instantly lock it as the winning outcome for this active round.</p>
                
                <!-- Quick Keypad 0-9 -->
                <div class="outcome-keypad">
                    <button type="button" class="keypad-btn key-0" onclick="confirmOutcome(0)">0<small class="key-sub">R+V</small></button>
                    <button type="button" class="keypad-btn key-green" onclick="confirmOutcome(1)">1<small class="key-sub">GRN</small></button>
                    <button type="button" class="keypad-btn key-red" onclick="confirmOutcome(2)">2<small class="key-sub">RED</small></button>
                    <button type="button" class="keypad-btn key-green" onclick="confirmOutcome(3)">3<small class="key-sub">GRN</small></button>
                    <button type="button" class="keypad-btn key-red" onclick="confirmOutcome(4)">4<small class="key-sub">RED</small></button>
                    <button type="button" class="keypad-btn key-5" onclick="confirmOutcome(5)">5<small class="key-sub">G+V</small></button>
                    <button type="button" class="keypad-btn key-red" onclick="confirmOutcome(6)">6<small class="key-sub">RED</small></button>
                    <button type="button" class="keypad-btn key-green" onclick="confirmOutcome(7)">7<small class="key-sub">GRN</small></button>
                    <button type="button" class="keypad-btn key-red" onclick="confirmOutcome(8)">8<small class="key-sub">RED</small></button>
                    <button type="button" class="keypad-btn key-green" onclick="confirmOutcome(9)">9<small class="key-sub">GRN</small></button>
                </div>
            </div>

            <div class="mt-3 pt-2 border-top border-secondary border-opacity-10 text-center">
                <span class="text-muted small" id="controllerStatusHint">Mode: Algorithm Auto Profit</span>
            </div>
        </div>
    </div>
</div>

<!-- Liability Risk Matrix & Live Feeds -->
<div class="row g-4 mb-4">
    <!-- House Liability Matrix Table -->
    <div class="col-lg-8">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="font-outfit fw-bold m-0 text-light"><i class="bi bi-shield-check me-2 text-indigo"></i>Real-Time Liability & Risk Matrix</h5>
                    <small class="text-muted">Calculates exact payout liabilities across numbers, colors, and Big/Small sizes</small>
                </div>
                <button class="btn btn-sm btn-outline-secondary" onclick="fetchState(true)"><i class="bi bi-arrow-repeat me-1"></i>Refresh</button>
            </div>

            <div class="table-responsive">
                <table class="table custom-table align-middle text-light mb-0" id="matrixTable">
                    <thead>
                        <tr>
                            <th>Number</th>
                            <th>Color/Attributes</th>
                            <th>Direct Bets</th>
                            <th>Projected Payout</th>
                            <th>House Net P&L</th>
                            <th>House Risk Rating</th>
                            <th class="text-end">Quick Action</th>
                        </tr>
                    </thead>
                    <tbody id="matrixTbody">
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Loading liability matrix...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Side Feeds: Color Pool & Live Bets Stream -->
    <div class="col-lg-4">
        <!-- Color Pool Summary -->
        <div class="glass-card p-4 mb-4">
            <h6 class="font-outfit fw-bold mb-3 text-light"><i class="bi bi-pie-chart me-2 text-warning"></i>Attributes Pool Breakdown</h6>
            <div class="d-flex flex-column gap-2">
                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-dark bg-opacity-40 border border-secondary border-opacity-10">
                    <span class="text-danger fw-semibold"><i class="bi bi-circle-fill me-1"></i>Red Bets</span>
                    <span class="fw-bold font-monospace" id="poolRed">₹0.00</span>
                </div>
                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-dark bg-opacity-40 border border-secondary border-opacity-10">
                    <span class="text-success fw-semibold"><i class="bi bi-circle-fill me-1"></i>Green Bets</span>
                    <span class="fw-bold font-monospace" id="poolGreen">₹0.00</span>
                </div>
                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-dark bg-opacity-40 border border-secondary border-opacity-10">
                    <span class="text-purple fw-semibold" style="color: #c084fc;"><i class="bi bi-circle-fill me-1"></i>Violet Bets</span>
                    <span class="fw-bold font-monospace" id="poolViolet">₹0.00</span>
                </div>
                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-dark bg-opacity-40 border border-secondary border-opacity-10">
                    <span class="text-info fw-semibold"><i class="bi bi-arrow-up-circle-fill me-1"></i>Big Bets (5-9)</span>
                    <span class="fw-bold font-monospace" id="poolBig">₹0.00</span>
                </div>
                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-dark bg-opacity-40 border border-secondary border-opacity-10">
                    <span class="text-warning fw-semibold"><i class="bi bi-arrow-down-circle-fill me-1"></i>Small Bets (0-4)</span>
                    <span class="fw-bold font-monospace" id="poolSmall">₹0.00</span>
                </div>
            </div>
        </div>

        <!-- Live Bets Stream -->
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="font-outfit fw-bold m-0 text-light"><i class="bi bi-activity me-2 text-info"></i>Live Bets Stream</h6>
                <span class="badge bg-dark text-muted font-monospace" id="recentBetsCount">0 bets</span>
            </div>
            
            <div class="live-bets-stream" id="recentBetsContainer" style="max-height: 280px; overflow-y: auto;">
                <div class="text-center text-muted py-4 small">Waiting for bets in this round...</div>
            </div>
        </div>
    </div>
</div>

<!-- CSRF Token -->
<input type="hidden" id="csrfToken" value="<?php echo generate_csrf_token(); ?>">

<!-- Controller JavaScript -->
<script>
let currentGame = 'wingo_1m';
let timerInterval = null;
let currentRemaining = 0;
let syncCounter = 0;

document.addEventListener('DOMContentLoaded', () => {
    fetchState();
    // 2-second background sync
    setInterval(() => {
        syncCounter++;
        if (syncCounter >= 2) {
            syncCounter = 0;
            fetchState();
        }
    }, 1000);
});

function switchGame(gameKey) {
    currentGame = gameKey;
    
    // Update active tab UI
    const buttons = document.querySelectorAll('#gamePills .nav-link');
    buttons.forEach(btn => btn.classList.remove('active'));
    event.currentTarget.classList.add('active');

    fetchState(true);
}

function fetchState(showLoader = false) {
    $.ajax({
        url: 'api/game-controller.php',
        type: 'POST',
        data: {
            action: 'get_state',
            game: currentGame
        },
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                renderController(res);
            } else {
                console.warn('Game controller state error:', res.error);
            }
        },
        error: function(err) {
            console.error('API connection failed:', err);
        }
    });
}

function renderController(data) {
    document.getElementById('activeGameTitle').innerText = data.title;
    document.getElementById('activePeriodId').innerText = data.period_id;
    document.getElementById('totalBetsVal').innerText = parseFloat(data.total_bets).toLocaleString('en-IN', {minimumFractionDigits: 2});
    document.getElementById('totalPlayersVal').innerText = data.total_players;
    document.getElementById('optimalPickVal').innerText = data.best_number;

    // Clock update
    currentRemaining = data.remaining_seconds;
    updateClockDisplay(currentRemaining);

    // Status Badge
    const statusBadge = document.getElementById('statusBadge');
    const controllerHint = document.getElementById('controllerStatusHint');
    
    // Clear lock classes on keypad
    document.querySelectorAll('.keypad-btn').forEach(btn => btn.classList.remove('is-locked'));

    if (data.manual_active && data.manual_number !== null) {
        statusBadge.className = 'badge bg-danger py-1 px-3';
        statusBadge.innerHTML = `<i class="bi bi-lock-fill me-1"></i>LOCKED: Number ${data.manual_number}`;
        controllerHint.innerHTML = `<strong class="text-danger">Manual Lock Active:</strong> Number ${data.manual_number} forced to win!`;
        
        // Highlight active locked button
        const lockedBtn = document.querySelectorAll('.keypad-btn')[data.manual_number];
        if (lockedBtn) lockedBtn.classList.add('is-locked');
    } else {
        statusBadge.className = 'badge bg-success py-1 px-3';
        statusBadge.innerHTML = `<i class="bi bi-robot me-1"></i>AUTO PROFIT MODE`;
        controllerHint.innerHTML = `Mode: <strong class="text-success">Algorithm Optimal House Profit</strong>`;
    }

    // Color Pools
    document.getElementById('poolRed').innerText = '₹' + parseFloat(data.color_bets.red).toLocaleString('en-IN', {minimumFractionDigits: 2});
    document.getElementById('poolGreen').innerText = '₹' + parseFloat(data.color_bets.green).toLocaleString('en-IN', {minimumFractionDigits: 2});
    document.getElementById('poolViolet').innerText = '₹' + parseFloat(data.color_bets.violet).toLocaleString('en-IN', {minimumFractionDigits: 2});
    document.getElementById('poolBig').innerText = '₹' + parseFloat(data.color_bets.big).toLocaleString('en-IN', {minimumFractionDigits: 2});
    document.getElementById('poolSmall').innerText = '₹' + parseFloat(data.color_bets.small).toLocaleString('en-IN', {minimumFractionDigits: 2});

    // Render Liability Table
    const tbody = document.getElementById('matrixTbody');
    let html = '';

    data.matrix.forEach(row => {
        const isBest = (row.number === data.best_number);
        const profitClass = row.house_profit >= 0 ? 'text-success' : 'text-danger';
        const profitSign = row.house_profit >= 0 ? '+' : '';
        const rowClass = row.is_locked ? 'table-danger-glow' : (isBest ? 'table-success-glow' : '');

        html += `
        <tr class="${rowClass}">
            <td>
                <span class="outcome-pill pill-${row.number}">${row.number}</span>
            </td>
            <td>
                <span class="badge ${row.badge_color} me-1">${row.color_text}</span>
                <span class="badge bg-secondary">${row.size}</span>
            </td>
            <td class="font-monospace">₹${parseFloat(row.direct_bet).toFixed(2)}</td>
            <td class="font-monospace text-warning">₹${parseFloat(row.total_payout).toFixed(2)}</td>
            <td class="font-monospace fw-bold ${profitClass}">${profitSign}₹${parseFloat(row.house_profit).toFixed(2)}</td>
            <td>
                <span class="badge ${row.risk_badge}">
                    ${isBest ? '<i class="bi bi-star-fill me-1"></i>' : ''}${row.risk_label}
                </span>
            </td>
            <td class="text-end">
                ${row.is_locked ? 
                    `<button class="btn btn-xs btn-danger" onclick="resetToAuto()"><i class="bi bi-unlock me-1"></i>Unlock</button>` :
                    `<button class="btn btn-xs btn-outline-indigo" onclick="confirmOutcome(${row.number})"><i class="bi bi-check2-circle me-1"></i>Force</button>`
                }
            </td>
        </tr>
        `;
    });
    tbody.innerHTML = html;

    // Render Recent Bets Feed
    const feedContainer = document.getElementById('recentBetsContainer');
    document.getElementById('recentBetsCount').innerText = `${data.recent_bets.length} placed`;

    if (data.recent_bets.length === 0) {
        feedContainer.innerHTML = `<div class="text-center text-muted py-4 small">Waiting for bets in this round...</div>`;
    } else {
        let feedHtml = '';
        data.recent_bets.forEach(b => {
            feedHtml += `
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom border-secondary border-opacity-10">
                <div>
                    <div class="fw-semibold text-light small">User #${b.user_id} <span class="text-muted fw-normal">(${b.mobile})</span></div>
                    <small class="badge bg-secondary py-0 px-2" style="font-size: 10px;">${b.selection}</small>
                </div>
                <div class="text-end">
                    <span class="fw-bold font-monospace text-warning small">₹${b.amount.toFixed(2)}</span>
                    <small class="text-muted d-block" style="font-size: 10px;">${b.time}</small>
                </div>
            </div>
            `;
        });
        feedContainer.innerHTML = feedHtml;
    }
}

function updateClockDisplay(sec) {
    const mins = Math.floor(sec / 60);
    const secs = sec % 60;
    
    const minStr = ('0' + mins).slice(-2);
    const secStr = ('0' + secs).slice(-2);
    
    document.getElementById('clockMinutes').innerText = minStr;
    document.getElementById('clockSeconds').innerText = secStr;

    const clockElem = document.getElementById('digitalClock');
    if (sec <= 10) {
        clockElem.className = 'digital-clock clock-critical';
    } else if (sec <= 20) {
        clockElem.className = 'digital-clock clock-warning';
    } else {
        clockElem.className = 'digital-clock';
    }
}

function confirmOutcome(num) {
    Swal.fire({
        title: `Force Winner: Number ${num}?`,
        html: `This will immediately override the algorithm and force <b>Number ${num}</b> as the winning result for the current active round.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#6366f1',
        cancelButtonColor: '#4b5563',
        confirmButtonText: `<i class="bi bi-lock-fill me-1"></i>Yes, Force Result`,
        background: '#111827',
        color: '#f9fafb'
    }).then((result) => {
        if (result.isConfirmed) {
            setOutcome(num);
        }
    });
}

function setOutcome(num) {
    const token = document.getElementById('csrfToken').value;
    $.ajax({
        url: 'api/game-controller.php',
        type: 'POST',
        data: {
            action: 'set_outcome',
            game: currentGame,
            outcome: num,
            csrf_token: token
        },
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: res.message,
                    showConfirmButton: false,
                    timer: 2500,
                    background: '#111827',
                    color: '#f9fafb'
                });
                fetchState(true);
            } else {
                Swal.fire('Error', res.error, 'error');
            }
        }
    });
}

function resetToAuto() {
    const token = document.getElementById('csrfToken').value;
    $.ajax({
        url: 'api/game-controller.php',
        type: 'POST',
        data: {
            action: 'reset_outcome',
            game: currentGame,
            csrf_token: token
        },
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'info',
                    title: res.message,
                    showConfirmButton: false,
                    timer: 2500,
                    background: '#111827',
                    color: '#f9fafb'
                });
                fetchState(true);
            } else {
                Swal.fire('Error', res.error, 'error');
            }
        }
    });
}

function copyPeriodId() {
    const pid = document.getElementById('activePeriodId').innerText;
    navigator.clipboard.writeText(pid).then(() => {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'Period ID copied: ' + pid,
            showConfirmButton: false,
            timer: 1500,
            background: '#111827',
            color: '#f9fafb'
        });
    });
}
</script>

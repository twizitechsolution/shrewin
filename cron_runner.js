// PM2 Lottery Cron Scheduler for Shree.Win
const { execFile } = require('child_process');
const path = require('path');

const phpBin = process.env.PHP_BIN || 'php';
const rootDir = __dirname;

function runPhp(script) {
  execFile(phpBin, [path.join(rootDir, script)], { cwd: rootDir, timeout: 25000 }, (err, stdout, stderr) => {
    if (err) {
      console.error(`[${new Date().toISOString()}] ${script} error:`, err.message);
    }
  });
}

// 30-second WinGo cron
setInterval(() => {
  runPhp('niyamitakelasa30sec.php');
}, 30000);

// 1m, 3m, 5m, 10m & MotoRace crons
let lastMin = -1;
setInterval(() => {
  const now = new Date();
  const min = now.getMinutes();
  const hour = now.getHours();
  if (min === lastMin) return;
  lastMin = min;

  // Every 1 minute
  ['niyamitakelasa.php', 'niyamitakelasa_kemuru.php', 'niyamitakelasa_aidudi.php', 'ktrx.php', 'niyamitakelasa_moto.php'].forEach(runPhp);

  // Every 3 minutes
  if (min % 3 === 0) {
    ['niyamitakelasa_drei.php', 'niyamitakelasa_kemuru_drei.php', 'niyamitakelasa_aidudi_drei.php', 'ktrx3.php'].forEach(runPhp);
  }

  // Every 5 minutes
  if (min % 5 === 0) {
    ['niyamitakelasa_funf.php', 'niyamitakelasa_kemuru_funf.php', 'niyamitakelasa_aidudi_funf.php', 'ktrx5.php', 'watchpay_expire.php'].forEach(runPhp);
  }

  // Every 10 minutes
  if (min % 10 === 0) {
    ['niyamitakelasa_zehn.php', 'niyamitakelasa_kemuru_zehn.php', 'niyamitakelasa_aidudi_zehn.php', 'ktrx10.php'].forEach(runPhp);
  }

  // Daily at 00:00
  if (hour === 0 && min === 0) {
    runPhp('atcron.php');
  }
}, 5000);

console.log('Shree.Win PM2 Lottery Cron Scheduler started.');

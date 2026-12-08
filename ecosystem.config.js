module.exports = {
  apps: [
    {
      name: 'shreewin-crons',
      script: 'cron_runner.js',
      instances: 1,
      autorestart: true,
      watch: false,
      env: {
        NODE_ENV: 'production',
        PHP_BIN: 'php'
      }
    }
  ]
};

#!/bin/bash

# Laravel Queue Worker Setup Script
# This script sets up the queue worker for SSL verification jobs

echo "Setting up Laravel Queue Worker for SSL verification..."

# Create supervisor configuration for queue worker
sudo tee /etc/supervisor/conf.d/laravel-worker.conf > /dev/null <<EOF
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php $(pwd)/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=$(pwd)/storage/logs/worker.log
stopwaitsecs=3600
EOF

# Reload supervisor
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start laravel-worker:*

echo "✅ Queue worker configured and started!"
echo "📝 Monitor with: sudo supervisorctl status"
echo "📋 View logs at: $(pwd)/storage/logs/worker.log"
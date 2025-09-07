#!/bin/bash

# Simple Laravel Queue Worker Script
# Run this in the background to process SSL verification jobs

echo "Starting Laravel Queue Worker..."
echo "Press Ctrl+C to stop"

# Start queue worker with restart on failure
while true; do
    echo "$(date): Starting queue worker..."
    php artisan queue:work --sleep=3 --tries=3 --timeout=300 --memory=128
    echo "$(date): Queue worker stopped. Restarting in 5 seconds..."
    sleep 5
done
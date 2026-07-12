#!/bin/bash

log=$(date -I)
datetime=$(date '+%Y-%m-%d %H:%M:%S');
echo "MESSAGE $datetime: Starting cleanup" >> /home/pi/log/spv/$log.log

# Delete old log files
find /home/pi/log/spv -mtime +30 -type f -delete

# Delete old stage plots
find /var/www/html/spv/files -mtime +60 -type f -delete

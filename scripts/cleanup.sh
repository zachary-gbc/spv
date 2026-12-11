#!/bin/bash

. /var/www/conf/csdb.conf

log=$(date -I)
datetime=$(date '+%Y-%m-%d %H:%M:%S');
echo "MESSAGE $datetime: Starting cleanup" >> /home/pi/log/spv/$log.log

# Delete old log files
find /home/pi/log/spv -mtime +30 -type f -delete

# Delete old stage plots
find /var/www/html/spv/files -mtime +30 -type f -delete

# Delete old plots
sudo mysql --user="$database_username" --password="$database_password" --database="$database_name" -e "DELETE spv_StagePlots, spv_CustomPlots FROM spv_StagePlots LEFT JOIN spv_CustomPlots ON spv_StagePlots.Plot_ID=spv_CustomPlots.CP_PlotID WHERE (Plot_EventDate <= (DATE_SUB(CURDATE(), INTERVAL 15 DAY))";

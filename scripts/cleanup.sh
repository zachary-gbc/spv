#!/bin/bash

. /var/www/conf/csdb.conf

log=$(date -I)
datetime=$(date '+%Y-%m-%d %H:%M:%S');
echo "MESSAGE $datetime: Starting cleanup" >> /home/pi/log/spv/$log.log

# Delete old log files
find /home/pi/log/spv -mtime +30 -type f -delete
sleep 2

# Delete old stage plots
find /var/www/html/spv/files -mtime +30 -type f -delete
sleep 2

# Delete old plots
sudo mysql --user="$database_username" --password="$database_password" --database="$database_name" -e "DELETE FROM spv_StagePlots WHERE (Plot_EventDate <= (DATE_SUB(CURDATE(), INTERVAL 15 DAY))";
sleep 2

# Delete old Custom Plots
sudo mysql --user="$database_username" --password="$database_password" --database="$database_name" -e "DELETE FROM spv_CustomPlots WHERE (CP_PlotID NOT IN (SELECT Plot_ID FROM spv_StagePlots)";

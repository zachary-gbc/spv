#!/bin/bash

sleep 72

. /var/www/conf/csdb.conf
lastupdate=$(</home/pi/spv_lastupdatecommit)
mac=$(cat /sys/class/net/wlan0/address | sed 's/://g')
log=$(date -I)
datetime=$(date '+%Y-%m-%d %H:%M:%S');
echo "MESSAGE $datetime: Starting ghupdate" >> /home/pi/log/spv/$log.log

sudo rm -r -f /home/pi/spv
git clone --depth=1 -b move-to-csdb https://github.com/zachary-gbc/spv /home/pi/spv
cd /home/pi/spv
lastcommit=$(git log --pretty=format:"%H")

if [[ $lastcommit != $lastupdate ]]
then
    find . -name '*DS_Store*' -delete
    mv /home/pi/spv/scripts/ghupdate.sh /home/pi/spv-ghupdate.sh
    ( sleep 60; mv /home/pi/spv-ghupdate.sh /home/pi/scripts/spv/ghupdate.sh ) & 

# Scripts
sudo mv -f /home/pi/spv/scripts/* /home/pi/scripts/spv/

# Crons
sudo mv -f /home/pi/spv/spv.cron /etc/cron.d/spv
sudo chown root:root /etc/cron.d/spv

# Website
sudo rsync -avu "/home/pi/spv/website/" "/var/www/html/spv"

echo $lastcommit > /home/pi/spv_lastupdatecommit
fi

sudo rm -r -f /home/pi/spv

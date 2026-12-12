#!/bin/bash

if [[ ! -f "/var/www/conf/csdb.conf" ]]
then
    git clone --depth=1 https://github.com/zachary-gbc/csdb /home/pi/csdb
    bash /home/pi/csdb/install.sh subinstall
    sleep 5
else
    sudo apt-get update
    sudo apt-get upgrade -y
fi

sudo apt install php-gd -y

. /var/www/conf/csdb.conf
lanip=$(hostname -I | tr -d ' ')

mkdir -p /home/pi/log/spv
install_log="/home/pi/log/spv/install.log"
echo "Initiating Install" > $install_log

mkdir -p /home/pi/scripts/spv
cp /home/pi/spv/scripts/ghupdate.sh /home/pi/scripts/spv/ghupdate.sh
sudo mkdir -p /var/www/html/spv
sudo chown pi:pi /var/www/html/spv
sudo mkdir -p /var/www/html/spv/files
sudo chown www-data:www-data /var/www/html/spv/files

if [ "$database_ip" == "$lanip" ]
then
    sudo mysql --user="$database_username" --password="$database_password" --database="$database_name" < /home/pi/spv/db.txt
fi

echo "never" > /home/pi/spv_lastupdatecommit

echo ""
echo "----------------------"
echo "-- Main Pi IP: $database_ip --"
echo "-- Check Conf if IP Incorrect --"
echo "----------------------"

echo ""
echo "----------------------"
echo "-- Install Complete --"
echo "----------------------"
echo "-- Plase Reboot Now --"
echo "----------------------"

sudo rm -r -f /home/pi/spv

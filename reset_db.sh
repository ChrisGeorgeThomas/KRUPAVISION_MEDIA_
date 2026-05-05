#!/bin/bash
sudo systemctl stop mariadb
sudo systemctl set-environment MYSQLD_OPTS="--skip-grant-tables --skip-networking"
sudo systemctl start mariadb
sleep 3
sudo mariadb -u root -e "FLUSH PRIVILEGES; ALTER USER 'root'@'localhost' IDENTIFIED VIA unix_socket; SET PASSWORD FOR 'root'@'localhost' = PASSWORD(''); FLUSH PRIVILEGES;"
sudo systemctl unset-environment MYSQLD_OPTS
sudo systemctl restart mariadb
sudo mysql < /home/azureuser/setup_db.sql
sudo mysql wordpress < /home/azureuser/wordpress.sql

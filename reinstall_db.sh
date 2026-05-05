#!/bin/bash
sudo systemctl stop mariadb
sudo DEBIAN_FRONTEND=noninteractive apt-get purge -y mariadb-server mariadb-client mariadb-common mysql-common
sudo rm -rf /etc/mysql /var/lib/mysql
sudo apt-get autoremove -y
sudo DEBIAN_FRONTEND=noninteractive apt-get install -y mariadb-server
sudo systemctl start mariadb
sudo mysql < /home/azureuser/setup_db.sql
sudo mysql wordpress < /home/azureuser/wordpress.sql

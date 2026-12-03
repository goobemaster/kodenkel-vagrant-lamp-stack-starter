Vagrant.configure("2") do |config|
    config.vm.box = "xn-debian/trixie64"
    config.vm.box_version = "13.6.0"

    config.vm.network "private_network", type: "dhcp"
    config.vm.network "forwarded_port", guest: 8000, host: 8000 # Apache
    config.vm.network "forwarded_port", guest: 3306, host: 3306 # MariaDB
    config.vm.synced_folder "./shared_source", "/vagrant/shared_source", type: "virtualbox"
    config.vm.synced_folder "./shared_source/writable", "/vagrant/shared_source/writable", :mount_options => ["dmode=777", "fmode=666"]

    config.vbguest.auto_update = true
    config.vbguest.allow_downgrade = true

    # Provisioning script
    config.vm.provision "shell", inline: <<-SHELL
        # Install system packages
        export DEBIAN_FRONTEND=noninteractive
        apt-get autoremove -y
        apt-get autoclean -y
        apt-get update
        apt-get install -y apache2 mariadb-server php php-xml composer

        # Paths and variables
        export VAGRANT_DIR=/vagrant
        export SOURCE_DIR=$VAGRANT_DIR/shared_source
        export PUBLIC_DIR=$SOURCE_DIR/public
        export WRITABLE_DIR=$SOURCE_DIR/writable
        export MARIADB_DEV_USER=developer
        export MARIADB_DEV_PASSWORD=RFZY7wNxraEGvkxuGMjUnkqXwM

        # Update Composer packages
        cd $SOURCE_DIR
        composer update --with-all-dependencies

        # Configure Apache
        echo 'ServerName base' >> /etc/apache2/apache2.conf
        cp $VAGRANT_DIR/base.local.conf /etc/apache2/sites-available/base.local.conf
        a2ensite base.local.conf
        a2enmod rewrite
        systemctl reload apache2

        # Configure MariaDB
        cp $VAGRANT_DIR/base.mariadb.cnf /etc/mysql/my.cnf
        systemctl restart mariadb
        mysql -u root -e "CREATE DATABASE project CHARACTER SET = 'utf8' COLLATE = 'utf8_general_ci';"
        mysql -u root -e "CREATE USER '$MARIADB_DEV_USER'@'%' IDENTIFIED BY '$MARIADB_DEV_PASSWORD';"
        mysql -u root -e "GRANT ALL PRIVILEGES ON *.* TO '$MARIADB_DEV_USER'@'%' WITH GRANT OPTION;"
        mysql -u root -e "FLUSH PRIVILEGES;"
    SHELL
end
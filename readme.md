# Vagrant LAMP Stack Starter

Ready to use classic stack, created mainly for a series of articles on [kodenkel.com](https://www.kodenkel.com/).

If you would like use this as a boilerplate, please modify it to your exact needs, and do not leave ambigious references or attributions to "kodenkel" or the original author!

**<u>Important</u>: Strictly for local development purposes!**

## Pre-requisites

You'll need the following on your host machine:

- [VirtualBox](https://www.virtualbox.org)
- [Vagrant](https://developer.hashicorp.com/vagrant)

Please read the following article for more information:

[https://www.kodenkel.com/blog/tutorial/web-development-with-virtualbox-and-vagrant](https://www.kodenkel.com/blog/tutorial/web-development-with-virtualbox-and-vagrant)

### VM

- **Base Memory**: 1024 Mb
- **Disk**: 8 Gb
- **Networking**:
  - **Adapter 1**: NAT
  - **Adapter 2**: Host-only
  - **Port forwards**:
    - 22 (SSH)
    - 8000 (Apache)
    - 3306 (MariaDB)

## Stack

The following stack is going to be residing on the Vagrant/VirtualBox backed VM:

- [**L**inux (Debian)](https://www.debian.org/releases/trixie/)
- [**A**pache Web Server](https://httpd.apache.org)
- [**M**ariaDB](https://mariadb.org)
- [**P**HP](https://www.php.net)
- [Composer](https://getcomposer.org)
- [FlightPHP Micro Framework](https://docs.flightphp.com/en/v3/)

## Server Management

The following commands must be run in the path where the Vagrantfile is located:

Start the server with ````vagrant up````

Stop the server with ````vagrant halt````

Destroy the server with ````vagrant destroy````

Re-provision the server with ````vagrant provision````

You can connect to the server with ````vagrant ssh```` to end the connection run ````exit````

## Project Structure

| Location             | Role                                                                |
|----------------------|---------------------------------------------------------------------|
| Vagrantfile          | VM configuration, provisioning script                               |
| .gitignore           | File and folder patterns to be ignored by Git for commits           |
| readme.md            | Top level project readme in markdown format                         |
| shared_source        | Project root. Shared with the VM, mounted to /vagrant/shared_source |
| shared_source/app    | Entrypoint of the application; FlightPHP routes                     |
| shared_source/public | Public/Root folder of the server. Files are served from here. index.php creates an Application instance |

The following will be created after first ````vagrant up````:

| Location             | Role                                                                |
|----------------------|---------------------------------------------------------------------|
| .vagrant             | Vagrant specific folder for VMs.                                    |
| shared_source/vendor | Composer specific folder for dependencies, etc                      |

## Composer

PSR-4 autoloading is configured for "./shared_source/app" with namespace "kodenkel".

## Apache

The "url_rewrite" mod is enabled, which makes it possible to use ````.htaccess```` files.

````shared_source/public/.htaccess```` redirects all requests to index.php

### Server Url

Host access to Apache server: http://base.localhost:8000/ or http://localhost:8000

Try http://base.localhost:8000/json for a json response.

### Restart

Connect to the Vagrant box via ````vagrant ssh```` then run ````sudo systemctl restart apache2````

## MariaDB

Remote connection is possible via TCP/IP over SSH.

- **SSH**
  - **Host**: 127.0.0.1:2222
  - **Username**: vagrant
  - **Password**: vagrant
  - **Key File**: .vagrant/machines/default/virtualbox/private_key
- **MySQL**
  - **Host**: 127.0.0.1
  - **Port**: 3306
  - **User/Pass**: see the environmental variables ````MARIADB_DEV_USER```` and ````MARIADB_DEV_PASSWORD```` in Vagrantfile
  - **Database**: project
  
To manage the database connect to the Vagrant box via ````vagrant ssh```` and use the ````sudo mysql -u root```` cli tool, or install a GUI application to your host, for example:

- [MySQL Workbench ](https://dev.mysql.com/downloads/workbench/)
- [HeidiSQL](https://www.heidisql.com/)

Alternatively, if you prefer a classic, web based solution integrate [phpMyAdmin](https://www.phpmyadmin.net/) to the Vagrant provisioning script.

### Restart

Connect to the Vagrant box via ````vagrant ssh```` then run ````sudo systemctl restart mariadb````

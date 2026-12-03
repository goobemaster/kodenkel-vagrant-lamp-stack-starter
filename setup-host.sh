#!/bin/bash

if [ "$(dpkg -l | awk '/virtualbox/ {print }'|wc -l)" -ge 1 ]; then
    echo VirtualBox is already installed.
else
    sudo apt install virtualbox
fi

if [ "$(dpkg -l | awk '/vagrant/ {print }'|wc -l)" -ge 1 ]; then
  echo Vagrant is already installed.
else
    sudo apt install vagrant
    vagrant plugin install vagrant-vbguest
fi

chmod 777 shared_source
mkdir -p shared_source/writable/logs
chmod -R 777 shared_source/writable

virtualbox --help
vagrant --version

echo Done! Run "vagrant up" to start the VM.
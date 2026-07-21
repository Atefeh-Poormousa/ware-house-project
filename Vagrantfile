Vagrant.configure("2") do |config|
  config.vm.boot_timeout = 10000
  config.vm.define "ware-house-vm" do |vm1|
    vm1.vm.box = "ubuntu/jammy64"
    vm1.vm.hostname = "vm1"
    vm1.vm.network "private_network", ip: "192.168.52.30"

    vm1.vm.provider "virtualbox" do |vb|
      vb.memory = "1024"
      vb.cpus = 2
    end

    vm1.vm.synced_folder ".", "/vagrant"
    vm1.vm.synced_folder "./project", "/var/www/backend"

    vm1.vm.provision "ansible_local" do |ansible|
      ansible.playbook = "provision/playbook.yml"
    end
  end

end

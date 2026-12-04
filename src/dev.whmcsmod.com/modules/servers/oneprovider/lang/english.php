<?php
$_LANG = [];

// Main template

$_LANG['dashboard']['processor'] = 'Processor';
$_LANG['dashboard']['memory'] = 'Memory';
$_LANG['dashboard']['harddisk'] = 'Hard disk';
$_LANG['dashboard']['hardwareraid'] = 'Hardware raid';
$_LANG['dashboard']['credentials'] = 'Credentials';
$_LANG['dashboard']['reboot'] = 'Reboot';
$_LANG['dashboard']['network'] = 'Network';
$_LANG['dashboard']['reversedns'] = 'Reverse DNS';
$_LANG['dashboard']['rescue'] = 'Rescue mode';
$_LANG['dashboard']['reinstall'] = 'Reinstall';
$_LANG['dashboard']['ipmi'] = 'IPMI';
$_LANG['dashboard']['pending_job'] = 'There is a pending job running';
$_LANG['dashboard']['yes'] = 'Yes';
$_LANG['dashboard']['no'] = 'No';
$_LANG['dashboard']['power'] = 'Power';
$_LANG['dashboard']['boot_mode'] = 'Boot mode';
$_LANG['dashboard']['operating_system'] = 'Operating system';


// Credentials template

$_LANG['credentials']['description'] = 'Our automation system will automatically update credentials after a server has successfully been reinstalled or launched in rescue mode.';
$_LANG['credentials']['type'] = 'Type';
$_LANG['credentials']['username'] = 'Username';
$_LANG['credentials']['password'] = 'Password';

// Network graphs template

$_LANG['network']['current_bandwidth_usage'] = 'Current bandwidth usage';
$_LANG['network']['last_month_bandwidth_usage'] = 'Last month bandwidth usage';

// Reverse DNS template


$_LANG['rdns']['ip'] = 'Ip';
$_LANG['rdns']['gateway'] = 'Gateway';
$_LANG['rdns']['nulled'] = 'Nulled';
$_LANG['rdns']['rdns'] = 'Reverse DNS';
$_LANG['rdns']['update'] = 'Update';

// Rescue template

$_LANG['rescue']['description'] = 'Performing rescue mode on your server will boot your server in this environment, recovering (if possible) from any problems. Once the rescue mode is launched, wait a few minutes and check rescue page again for credentials.';
$_LANG['rescue']['rescue_username'] = 'Rescue username';
$_LANG['rescue']['rescue_password'] = 'Rescue password';
$_LANG['rescue']['rescue_image'] = 'Rescue image';
$_LANG['rescue']['ssh_keys'] = 'SSH keys';
$_LANG['rescue']['launch'] = 'Launch';
$_LANG['rescue']['protocol'] = 'Protocol';
$_LANG['rescue']['ip'] = 'Ip';
$_LANG['rescue']['cancel_rescue'] = 'Cancel rescue mode';

// Reinstall template

$_LANG['reinstall']['description'] = "Warning!, all your data will be erased and your server's operating system will be reinstalled.";
$_LANG['reinstall']['hostname'] = 'Hostname';
$_LANG['reinstall']['timezone'] = 'Timezone';
$_LANG['reinstall']['ssh_keys'] = 'SSH keys';
$_LANG['reinstall']['ssh_keys_description'] = "You may add your public <code>ssh</code> keys here, each one starting on a new line. These keys will be added to the <code>authorized_keys</code> of the root user after the new installation. Note!, this is not available for Windows installations.";
$_LANG['reinstall']['install_scripts'] = 'Post-installation Script';
$_LANG['reinstall']['install_scripts_description'] = 'You may add post installation shell scripts here.Note!, this is not available for Windows installations.';
$_LANG['reinstall']['operating_system'] = 'Operating system';
$_LANG['reinstall']['software_raid'] = 'Software raid level';
$_LANG['reinstall']['partition_mode'] = 'Partition mode';
$_LANG['reinstall']['install'] = 'INSTALL';
$_LANG['reinstall']['partition_default'] = 'Use defautl disk partitioning';
$_LANG['reinstall']['partition_customize'] = 'Customize partitioning';
$_LANG['reinstall']['mount_point'] = 'Mount point';
$_LANG['reinstall']['type'] = 'Type';
$_LANG['reinstall']['size'] = 'Size';
$_LANG['reinstall']['bootable'] = 'Bootable';
$_LANG['reinstall']['remove'] = 'remove';
$_LANG['reinstall']['add_partition'] = 'Add partition';
$_LANG['reinstall']['username'] = 'Username';
$_LANG['reinstall']['password'] = 'Password';

// IMPI template

$_LANG['ipmi']['description'] = 'Setup the IPMI remote management interface.';
$_LANG['ipmi']['ip'] = 'IP';
$_LANG['ipmi']['gateway'] = 'GATEWAY';
$_LANG['ipmi']['status'] = 'Status';
$_LANG['ipmi']['url'] = 'Url';
$_LANG['ipmi']['login'] = 'Username';
$_LANG['ipmi']['password'] = 'Password';
$_LANG['ipmi']['expiration'] = 'Expiration';

// Breadcrumb

$_LANG['breadcrumb']['home'] = 'Home';
$_LANG['breadcrumb']['ipmi'] = 'IPMI';
$_LANG['breadcrumb']['reinstall'] = 'Reinstall';
$_LANG['breadcrumb']['rescue_mode'] = 'Rescue mode';
$_LANG['breadcrumb']['rdns'] = 'Reverse DNS';
$_LANG['breadcrumb']['network'] = 'Network';
$_LANG['breadcrumb']['credentials'] = 'Credentials';

// Sidebar menu

$_LANG['sidebar']['credentials'] = 'Credentials';
$_LANG['sidebar']['reboot'] = 'Reboot';
$_LANG['sidebar']['network'] = 'Network graphs';
$_LANG['sidebar']['rdns'] = 'Reverse DNS';
$_LANG['sidebar']['rescue_mode'] = 'Rescue mode';
$_LANG['sidebar']['reinstall'] = 'Reinstall';
$_LANG['sidebar']['ipmi'] = 'IPMI';
$_LANG['task_pending'] = 'There is a pending task running in the background, please wait until finished before trying any server action';
$_LANG['pending_install'] = 'Your server has an install task running, please wait until completed.';
$_LANG['rescue_enabled'] = 'Rescue mode is enabled, it may take a few minutes until it is active';

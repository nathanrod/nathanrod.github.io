<?php
$_LANG = [];

// Main template

$_LANG['dashboard']['processor'] = 'Processor';
$_LANG['dashboard']['memory'] = 'Memory';
$_LANG['dashboard']['harddisk'] = 'Hard disk';
$_LANG['dashboard']['hardwareraid'] = 'Hardware raid';
$_LANG['dashboard']['credentials'] = 'Credentials';
$_LANG['dashboard']['reboot'] = 'Reboot';
$_LANG['dashboard']['stop'] = 'Stop';
$_LANG['dashboard']['start'] = 'Start';
$_LANG['dashboard']['network'] = 'Network';
$_LANG['dashboard']['reversedns'] = 'Reverse DNS';
$_LANG['dashboard']['rescue'] = 'Remote access';
$_LANG['dashboard']['reinstall'] = 'Reinstall';
$_LANG['dashboard']['snapshots'] = 'Snapshots';
$_LANG['dashboard']['ipmi'] = 'IPMI';
$_LANG['dashboard']['pending_job'] = 'There is a pending job running';
$_LANG['dashboard']['yes'] = 'Yes';
$_LANG['dashboard']['no'] = 'No';
$_LANG['dashboard']['state'] = 'State';
$_LANG['dashboard']['region'] = 'Region';
$_LANG['dashboard']['instance_type'] = 'Instance Type';
$_LANG['dashboard']['modalrestart'] = 'Are you sure you want to restart the instance?';
$_LANG['dashboard']['ips'] = 'IPs';
$_LANG['dashboard']['os'] = 'Operating System';
$_LANG['dashboard']['success'] = 'Action completed successfully';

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

$_LANG['rescue']['description'] = 'Please use the following link to access your server in the event of any issues.';
$_LANG['rescue']['rescue_username'] = 'Rescue username';
$_LANG['rescue']['rescue_password'] = 'Rescue password';
$_LANG['rescue']['rescue_image'] = 'Rescue image';
$_LANG['rescue']['ssh_keys'] = 'SSH keys';
$_LANG['rescue']['launch'] = 'Launch';
$_LANG['rescue']['title'] = "Rescue URL";

// Reinstall template

$_LANG['reinstall']['description'] = "Warning! All your data will be erased and the operating system will be completely reinstalled. This action cannot be undone.";
$_LANG['reinstall']['confirm']     = 'Are you sure? All data will be permanently erased and the OS will be reinstalled.';
$_LANG['reinstall']['success']     = 'Reinstall initiated successfully. This may take several minutes to complete.';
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


//Credentials template
$_LANG['credentials']["reset"] = "Reset credentials";

// IMPI template

$_LANG['ipmi']['description'] = 'You are only able to access the IPMI interface of your server if you are connected to our remote management network using OpenVPN. For more information on setting up an OpenVPN connection contact us.';
$_LANG['ipmi']['ip'] = 'IP';
$_LANG['ipmi']['gateway'] = 'GATEWAY';

// Breadcrumb

$_LANG['breadcrumb']['home'] = 'Home';
$_LANG['breadcrumb']['ipmi'] = 'IPMI';
$_LANG['breadcrumb']['reinstall'] = 'Reinstall';
$_LANG['breadcrumb']['rescue_mode'] = 'Rescue mode';
$_LANG['breadcrumb']['rdns'] = 'Reverse DNS';
$_LANG['breadcrumb']['network'] = 'Network';
$_LANG['breadcrumb']['credentials'] = 'Credentials';

// Sidebar menu

$_LANG['sidebar']['credentials']    = 'Credentials';
$_LANG['sidebar']['reboot']          = 'Reboot';
$_LANG['sidebar']['start']           = 'Start';
$_LANG['sidebar']['stop']            = 'Stop';
$_LANG['sidebar']['network']         = 'Network graphs';
$_LANG['sidebar']['rdns']            = 'Reverse DNS';
$_LANG['sidebar']['rescue_mode']     = 'Rescue mode';
$_LANG['sidebar']['reinstall']       = 'Reinstall';
$_LANG['sidebar']['console_access']  = 'Remote access';
$_LANG['sidebar']['snapshots']       = 'Snapshots';

// Snapshots template

$_LANG['snapshots']['title']          = 'Snapshot Management';
$_LANG['snapshots']['description']    = 'Snapshots let you save the current state of your instance. Only one snapshot is allowed per instance. The instance must be RUNNING to create a snapshot.';
$_LANG['snapshots']['name']           = 'Name';
$_LANG['snapshots']['created']        = 'Created';
$_LANG['snapshots']['state']          = 'State';
$_LANG['snapshots']['actions']        = 'Actions';
$_LANG['snapshots']['create']         = 'Create Snapshot';
$_LANG['snapshots']['restore']        = 'Restore';
$_LANG['snapshots']['delete']         = 'Delete';
$_LANG['snapshots']['snapshot_name']  = 'Snapshot name (optional)';
$_LANG['snapshots']['no_snapshots']   = 'No snapshots found for this instance.';
$_LANG['snapshots']['confirm_restore']= 'Are you sure you want to restore this snapshot? Current data will be overwritten.';
$_LANG['snapshots']['confirm_delete'] = 'Are you sure you want to delete this snapshot?';

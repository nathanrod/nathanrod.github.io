<?php
$_LANG = [];

// Main template

$_LANG['dashboard']['processor'] = 'Procesador';
$_LANG['dashboard']['memory'] = 'Memoria';
$_LANG['dashboard']['harddisk'] = 'Disco duro';
$_LANG['dashboard']['hardwareraid'] = 'Hardware raid';
$_LANG['dashboard']['credentials'] = 'Credenciales';
$_LANG['dashboard']['reboot'] = 'Reiniciar';
$_LANG['dashboard']['network'] = 'Red';
$_LANG['dashboard']['reversedns'] = 'Reverse DNS';
$_LANG['dashboard']['rescue'] = 'Modo rescate';
$_LANG['dashboard']['reinstall'] = 'Reinstalar';
$_LANG['dashboard']['ipmi'] = 'IPMI';
$_LANG['dashboard']['pending_job'] = 'Hay una tarea pendiente ejecut&aacute;ndose';
$_LANG['dashboard']['yes'] = 'Si';
$_LANG['dashboard']['no'] = 'No';
$_LANG['dashboard']['power'] = 'Encendido';
$_LANG['dashboard']['boot_mode'] = 'Modo arranque';
$_LANG['dashboard']['operating_system'] = 'Sistema operativo';


// Credentials template

$_LANG['credentials']['description'] = 'Nuestro sistema autom&aacute;tico actualizar&aacute; las credenciales despu&eacute;s de que el servidor sea reinstalado o lanzado el modo rescate.';
$_LANG['credentials']['type'] = 'Tipo';
$_LANG['credentials']['username'] = 'Usuario';
$_LANG['credentials']['password'] = 'Contraseña';

// Network graphs template

$_LANG['network']['current_bandwidth_usage'] = 'Ancho de banda usado actualmente';
$_LANG['network']['last_month_bandwidth_usage'] = 'Ancho de banda usado el &uacute;ltimo mes';

// Reverse DNS template


$_LANG['rdns']['ip'] = 'Ip';
$_LANG['rdns']['gateway'] = 'Pasarela';
$_LANG['rdns']['nulled'] = 'Nulled';
$_LANG['rdns']['rdns'] = 'Reverse DNS';
$_LANG['rdns']['update'] = 'Actualizar';

// Rescue template

$_LANG['rescue']['description'] = 'Lanzando el modo rescate arrancará el servidor en modo rescate, recuperandose ( si fuera posible) de algún problema. Una vez el modo rescate es lanzado, espere unos minutos y acceda al &aacute;rea "rescate" para tener acceso a las credenciales de acceso.';
$_LANG['rescue']['rescue_username'] = 'Usuario rescate';
$_LANG['rescue']['rescue_password'] = 'Contraseña rescate';
$_LANG['rescue']['rescue_image'] = 'Imagen rescate';
$_LANG['rescue']['ssh_keys'] = 'Llaves SSH';
$_LANG['rescue']['launch'] = 'Lanzar';
$_LANG['rescue']['protocol'] = 'Protocolo';
$_LANG['rescue']['ip'] = 'Ip';
$_LANG['rescue']['cancel_rescue'] = 'Cancelar modo rescate';


// Reinstall template

$_LANG['reinstall']['description'] = "Aviso!, todos sus datos ser&aacute;n borrados y el sistema operativo reinstalado.";
$_LANG['reinstall']['hostname'] = 'Hostname';
$_LANG['reinstall']['timezone'] = 'Zona horaria';
$_LANG['reinstall']['ssh_keys'] = 'Llaves SSH';
$_LANG['reinstall']['ssh_keys_description'] = "Puede indicar sus llaves p&uacute;blicas en esta &aacute;rea, cada una un una nueva l&iacute;nea. Las llaves ser&aacute; añadidos al  <code>authorized_keys</code> del usuario root despu&eacute;s de la instalaci&eacute;n . Nota!, la opci&oacute; no est&aacute; disponible en instalaciones de Windows.";
$_LANG['reinstall']['install_scripts'] = 'Scripts post instalaci&oacute;n';
$_LANG['reinstall']['install_scripts_description'] = 'Puede indicar los scripts post instalaci&oacute;n aqu&iacute;n.  Nota!, la opci&oacute; no est&aacute; disponible en instalaciones de Windows.';
$_LANG['reinstall']['operating_system'] = 'Sistema operativo';
$_LANG['reinstall']['software_raid'] = 'NIvel de raid por software';
$_LANG['reinstall']['partition_mode'] = 'Modo de partici&oacute;n';
$_LANG['reinstall']['install'] = 'INSTALAR';
$_LANG['reinstall']['partition_default'] = 'Usar particiones por defecto';
$_LANG['reinstall']['partition_customize'] = 'Personalizar particiones';
$_LANG['reinstall']['mount_point'] = 'Punto de montaje';
$_LANG['reinstall']['type'] = 'Tipo';
$_LANG['reinstall']['size'] = 'Tamaño';
$_LANG['reinstall']['bootable'] = 'Arrancable';
$_LANG['reinstall']['remove'] = 'eliminar';
$_LANG['reinstall']['add_partition'] = 'Añadir partici&acute;n';
$_LANG['reinstall']['username'] = 'Usuario';
$_LANG['reinstall']['password'] = 'Contraseña';


// IMPI template

$_LANG['ipmi']['description'] = 'Configure el acceso remoto IPMI.';
$_LANG['ipmi']['ip'] = 'IP';
$_LANG['ipmi']['gateway'] = 'Pasarela';
$_LANG['ipmi']['status'] = 'Estado';
$_LANG['ipmi']['url'] = 'Url';
$_LANG['ipmi']['login'] = 'Usuario';
$_LANG['ipmi']['password'] = 'Contraseña';
$_LANG['ipmi']['expiration'] = 'Caducidad';

// Breadcrumb

$_LANG['breadcrumb']['home'] = 'Inicio';
$_LANG['breadcrumb']['ipmi'] = 'IPMI';
$_LANG['breadcrumb']['reinstall'] = 'Reinstalar';
$_LANG['breadcrumb']['rescue_mode'] = 'Modo rescate';
$_LANG['breadcrumb']['rdns'] = 'Reverse DNS';
$_LANG['breadcrumb']['network'] = 'Red';
$_LANG['breadcrumb']['credentials'] = 'Credenciales';

// Sidebar menu

$_LANG['sidebar']['credentials'] = 'Credenciales';
$_LANG['sidebar']['reboot'] = 'Reiniciar';
$_LANG['sidebar']['network'] = 'Red';
$_LANG['sidebar']['rdns'] = 'Reverse DNS';
$_LANG['sidebar']['rescue_mode'] = 'Modo rescate';
$_LANG['sidebar']['reinstall'] = 'Reiniciar';
$_LANG['sidebar']['ipmi'] = 'IPMI';
$_LANG['task_pending'] = 'Hay una tarea ejecut&aacute;ndose , por favor espere a que termine antes de ejecutar un nuevo comando';
$_LANG['pending_install'] = 'Su servidor est&aacute; siendo instalado, por favor espere hasta que se complete.';
$_LANG['rescue_enabled'] = 'El modo rescate est&aacute; activado, puede tardar unso minutos hasta que el acceso est&eacute; activo';

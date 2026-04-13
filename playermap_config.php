<?php
// Config templated from environment variables via docker-compose

$db_host  = getenv('DB_HOST')     ?: '127.0.0.1';
$db_port  = getenv('DB_PORT')     ?: '3306';
$db_user  = getenv('DB_USER')     ?: 'root';
$db_pass  = getenv('DB_PASSWORD') ?: 'password';
$db_auth  = getenv('DB_AUTH')     ?: 'acore_auth';
$db_world = getenv('DB_WORLD')    ?: 'acore_world';
$db_char  = getenv('DB_CHAR')     ?: 'acore_characters';

$srv_lan  = getenv('SERVER_LAN')  ?: '127.0.0.1';
$srv_wan  = getenv('SERVER_WAN')  ?: '127.0.0.1';
$srv_port = intval(getenv('SERVER_PORT') ?: 8085);

$addr = $db_host . ':' . $db_port;

$language      = "en";
$site_encoding = "utf8";
$db_type       = 'MySQL';

$realm_db['addr']     = $addr;
$realm_db['user']     = $db_user;
$realm_db['pass']     = $db_pass;
$realm_db['name']     = $db_auth;
$realm_db['encoding'] = 'utf8';

$world_db[1]['addr']     = $addr;
$world_db[1]['user']     = $db_user;
$world_db[1]['pass']     = $db_pass;
$world_db[1]['name']     = $db_world;
$world_db[1]['encoding'] = 'utf8';

$characters_db[1]['addr']     = $addr;
$characters_db[1]['user']     = $db_user;
$characters_db[1]['pass']     = $db_pass;
$characters_db[1]['name']     = $db_char;
$characters_db[1]['encoding'] = 'utf8';

$server_type                = 1;
$server[1]['addr']          = $srv_lan;
$server[1]['addr_wan']      = $srv_wan;
$server[1]['game_port']     = $srv_port;
$server[1]['rev']           = '';
$server[1]['both_factions'] = true;

$gm_online                         = true;
$gm_online_count                   = 100;
$map_gm_show_online_only_gmoff     = 1;
$map_gm_show_online_only_gmvisible = 1;
$map_gm_add_suffix                 = 1;
$map_status_gm_include_all         = 0;

$map_show_status = 1;
$map_show_time   = 1;
$map_time        = 5;

$map_time_to_show_uptime    = 3000;
$map_time_to_show_maxonline = 3000;
$map_time_to_show_gmonline  = 3000;

$developer_test_mode = false;
$multi_realm_mode    = true;

<?php
$config = array();
$config['secure'] = true;
$config['password'] = "user1, user2, user3, user4";
$config['admin'] = "admin";
$config['homepage'] = "github.com/ltt2801/new-vinaget-script";
$config['download_prefix'] = "vinaget_";
$config['download_suffix'] = "";
$config['limitMBIP'] = 100 * 1024;
$config['ttl'] = 6 * 60;
$config['limitPERIP'] = 10;
$config['ttl_ip'] = 1;
$config['max_jobs_per_ip'] = 100;
$config['max_jobs'] = 500;
$config['max_load'] = 50;
$config['max_size_default'] = 2048;
$config['file_size_limit'] = 2048;
$config['bbcode'] = true;
$config['title'] = "[color=blue] download [/color]";
$config['colorfilename'] = "green";
$config['colorfilesize'] = "red";
$config['listfile'] = true;
$config['checkacc'] = true;
$config['showlinkdown'] = true;
$config['showdirect'] = true;
$config['redirectdl'] = false;
$config['longurl'] = true;
$config['privatefile'] = false;
$config['privateip'] = false;
$config['checklinksex'] = false;
$config['badword'] = "porn, sex, hentai, xxx, jav";
$config['rename'] = true;
$config['delete'] = true;
$config['display_error'] = false;
$config['adslink'] = false;
$config['api_ads'] = "";
$config['tinyurl'] = false;
$config['language'] = "english";
$config['skin'] = "default";
$config['display_error'] = false;
$config['hide_plugins_col'] = false;
$config['hide_preacc_col'] = false;
$config['hide_number_acc'] = false;
$config['del_checked_acc'] = true;
$config['recaptcha_login'] = false;
$config['show_func_cbox'] = false;

// To merge youtube HD video with sound: "ffmpeg" if it is in PATH, or full path "C:/ffmpeg/bin/ffmpeg.exe"
// How to install: see README.md
// It is a command on the server, so it can only be changed here, not in the admin page
$ffmpeg = "ffmpeg";

$cbox_config = array();
$cbox_config['cbox_url'] = "";
$cbox_config['default_cbox_username'] = "";
$cbox_config['default_cbox_userkey'] = "";

$recaptcha_config = array();
$recaptcha_config['recaptcha_site_key'] = "";
$recaptcha_config['recaptcha_secret_key'] = "";
<?php
$host = array();

// general hosts
$folderhost = opendir("hosts/");

while ($hostname = readdir($folderhost)) {
    if ($hostname == "." || $hostname == ".." || strpos($hostname, "bak")) {
        continue;
    }

    if (stripos($hostname, "php")) {
        $site = str_replace("_", ".", substr($hostname, 0, -4));
        $class = "dl_" . str_replace(array(".", "-"), "_", $site);

        // a plugin lists its other domains in: public static function domains()
        if (stripos(file_get_contents("hosts/" . $hostname), "function domains(") !== false) {
            require_once 'hosts/' . $hostname;
            foreach ($class::domains() as $alias_host) {
                $host[$alias_host] = array(
                    'alias' => true,
                    'site' => $site,
                    'file' => $hostname,
                    'class' => $class,
                );
            }
        }

        $host[$site] = array(
            'alias' => false,
            'site' => $site,
            'file' => $hostname,
            'class' => $class,
        );
    }
}

closedir($folderhost);

/*
 * Open Source Project
 * New Vinaget by LTT
 * Version: 3.3 LTS
 * Alias Hosts
 * Date: 31.12.2026
 */

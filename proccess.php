<?php
ob_start();
ob_implicit_flush(true);
ignore_user_abort(0);
if (!ini_get('safe_mode')) {
    set_time_limit(30);
}

define('vinaget', 'yes');
date_default_timezone_set('Asia/Jakarta');

require_once 'class.php';
$obj = new stream_get();

$page = !empty($_GET['page']) ? $_GET['page'] : '';

if ($obj->Deny || !$obj->isAdmin() || empty($page)) {
    setcookie('msg', 'proccess.php :: Access Violation');
    header('Location: index.php');
    ob_end_flush();
    exit;
}

$msg = '';
switch ($page) {
    case 'config':
        if (!empty($_POST['config']) && is_array($_POST['config'])) {
            $cfg = array();

            foreach ($_POST['config'] as $ckey => $cval) {
                if ($cval == 'on' || $cval == 'off') {
                    $cval = $cval == 'on' ? true : false;
                } elseif (is_numeric($cval)) {
                    $cval = intval($cval);
                } else {
                    $cval = $cval;
                }

                $obj->config[$ckey] = $cval;
            }

            $cfg['config'] = $obj->config;

            if (!empty($_POST['cbox_config'])  && is_array($_POST['cbox_config'])) {
                foreach ($_POST['cbox_config'] as $ckey => $cval) {
                    if ($cval == 'on' || $cval == 'off') {
                        $cval = $cval == 'on' ? true : false;
                    } elseif (is_numeric($cval)) {
                        $cval = intval($cval);
                    } else {
                        $cval = $cval;
                    }

                    $obj->cbox_config[$ckey] = $cval;
                }

                $cfg['cbox_config'] = $obj->cbox_config;
            }

            if (!empty($_POST['recaptcha_config'])  && is_array($_POST['recaptcha_config'])) {
                foreach ($_POST['recaptcha_config'] as $ckey => $cval) {
                    if ($cval == 'on' || $cval == 'off') {
                        $cval = $cval == 'on' ? true : false;
                    } elseif (is_numeric($cval)) {
                        $cval = intval($cval);
                    } else {
                        $cval = $cval;
                    }

                    $obj->recaptcha_config[$ckey] = $cval;
                }

                $cfg['recaptcha_config'] = $obj->recaptcha_config;
            }

            $obj->save_json($obj->fileconfig, $cfg);
            $msg = 'Config Saved!';
        }
        break;

    case 'cookie':
        if (!empty($_POST['type']) && !empty($_POST['cookie'])) {
            $obj->save_cookies($_POST['type'], $_POST['cookie']);
            $msg = $_POST['type'] . ' Cookie Added!';
        } elseif (!empty($_GET['del'])) {
            $obj->save_cookies($_GET['del'], '');
            $msg = $_GET['del'] . ' Cookie Deleted!';
        }
        break;

    case 'account':
        if (!empty($_POST['type']) && !empty($_POST['account'])) {
            if (empty($obj->acc[$_POST['type']])) {
                $obj->acc[$_POST['type']]['max_size'] = $obj->max_size_default;
                $obj->acc[$_POST['type']]['proxy'] = '';
                $obj->acc[$_POST['type']]['direct'] = false;
            }
            $account = explode("\n", $_POST['account']);

            $maxacc = count($account);
            for ($i = 0; $i < $maxacc; $i++) {
                $account[$i] = str_replace(array("\r", "\n", "\t", "\s", " "), "", trim($account[$i]));
                if (empty($account[$i])) {
                    unset($account[$i]);
                }

            }

            $account = array_unique($account);
            $account = array_values($account);
            //$account = array_filter(explode("\n", preg_replace("/(^[\r\n]*|[\r\n]+)[\s\t]*[\r\n]+/", "\n", $_POST['account'])));

            $maxacc = count($account);
            for ($i = 0; $i < $maxacc; $i++) {
                $_POST['account'] = $account[$i];
                $obj->save_account($_POST['type'], $_POST['account']);
            }
            $msg = count($account) . ' Account ' . $_POST['type'] . ' Added!';
        } elseif (isset($_GET['del']) && !empty($_GET['host'])) {
            $acc = $obj->acc[$_GET['host']]['accounts'];
            unset($obj->acc[$_GET['host']]['accounts']);
            foreach ($acc as $key => $val) {
                if ($key == $_GET['del']) {
                    continue;
                }

                $obj->acc[$_GET['host']]['accounts'][] = $val;
            }
            $obj->save_json($obj->fileaccount, $obj->acc);
            $msg = $_GET['host'] . ' Account Deleted!';
        }
        break;

    case 'host':
        if (!empty($_POST['host'])) {
            foreach ($_POST['host'] as $key => $val) {
                $obj->acc[$key]['max_size'] = $val['max_size'];
                $obj->acc[$key]['proxy'] = !empty($val['proxy']) ? $val['proxy'] : '';
                $obj->acc[$key]['direct'] = (isset($val['direct']) && $val['direct'] == 'ON' ? true : false);
            }
            ksort($obj->acc);
            $obj->save_json($obj->fileaccount, $obj->acc);
            $msg = 'Host Setting Changed!';
        }
        break;

    case 'update':
        if (!ini_get('safe_mode')) {
            set_time_limit(300);
        }

        $force       = !empty($_POST['force']);
        $current_ver = intval(@file_get_contents('version.txt'));
        $latest_ver  = isset($_POST['version']) ? intval($_POST['version']) : 0;

        if ($latest_ver <= 0) {
            $msg = 'Update failed: Invalid version number.';
            break;
        }

        if (!$force && $latest_ver <= $current_ver) {
            $msg = 'Already up to date (v' . $current_ver . ').';
            break;
        }

        // Download zip from GitHub
        $zip_url = "https://github.com/ltt2801/new-vinaget-script/archive/v{$latest_ver}.zip";
        $ch = curl_init($zip_url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT        => 300,
            CURLOPT_USERAGENT      => 'VNGUpdate/1.0',
        ]);
        $zip_data  = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if (!$zip_data || $http_code !== 200) {
            $msg = 'Update failed: Download error (HTTP ' . $http_code . ').';
            break;
        }

        // Write zip to temp file
        $tmp_zip = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'vng_update.zip';
        if (file_put_contents($tmp_zip, $zip_data) === false) {
            $msg = 'Update failed: Cannot write temp file.';
            break;
        }
        unset($zip_data);

        if (!class_exists('ZipArchive')) {
            @unlink($tmp_zip);
            $msg = 'Update failed: ZipArchive PHP extension is not available on this server.';
            break;
        }

        $zip = new ZipArchive();
        if ($zip->open($tmp_zip) !== true) {
            @unlink($tmp_zip);
            $msg = 'Update failed: Cannot open downloaded zip file.';
            break;
        }

        $tmp_dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'vng_update_extract';
        // Remove old temp dir if exists
        if (is_dir($tmp_dir)) {
            $old = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($tmp_dir, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($old as $f) { $f->isDir() ? @rmdir($f) : @unlink($f); }
            @rmdir($tmp_dir);
        }

        $zip->extractTo($tmp_dir);
        $zip->close();
        @unlink($tmp_zip);

        // Find the extracted subfolder (e.g. new-vinaget-script-33/)
        $extracted_dir = null;
        if ($dh = opendir($tmp_dir)) {
            while (($entry = readdir($dh)) !== false) {
                if ($entry !== '.' && $entry !== '..' && is_dir($tmp_dir . DIRECTORY_SEPARATOR . $entry)) {
                    $extracted_dir = $tmp_dir . DIRECTORY_SEPARATOR . $entry . DIRECTORY_SEPARATOR;
                    break;
                }
            }
            closedir($dh);
        }

        if (!$extracted_dir || !is_dir($extracted_dir)) {
            $msg = 'Update failed: Could not find extracted directory.';
            break;
        }

        // Recursively copy files, protecting the data/ folder
        $protect  = ['data'];
        $base_dir = __DIR__ . DIRECTORY_SEPARATOR;

        $iter = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($extracted_dir, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );
        $update_errors = 0;
        foreach ($iter as $item) {
            $relative = substr($item->getPathname(), strlen($extracted_dir));
            $parts    = explode(DIRECTORY_SEPARATOR, ltrim($relative, DIRECTORY_SEPARATOR));
            if (in_array($parts[0], $protect)) continue;
            $target = $base_dir . $relative;
            if ($item->isDir()) {
                if (!is_dir($target)) @mkdir($target, 0755, true);
            } else {
                if (!@copy($item->getPathname(), $target)) $update_errors++;
            }
        }

        // Update local version.txt
        file_put_contents($base_dir . 'version.txt', $latest_ver);

        // Clean up temp dir
        $cleanup = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($tmp_dir, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($cleanup as $f) { $f->isDir() ? @rmdir($f) : @unlink($f); }
        @rmdir($tmp_dir);

        if ($update_errors > 0) {
            $msg = 'Updated to v' . $latest_ver . ' with ' . $update_errors . ' file write error(s). Check folder permissions.';
        } else {
            $msg = 'Updated to v' . $latest_ver . ' successfully!';
        }
        break;

    default:
        setcookie('msg', 'proccess.php :: Unknown Page Type');
        header('Location: index.php');
        ob_end_flush();
        exit;
}

setcookie('msg', empty($msg) ? '' : $msg);
header('Location: index.php?id=admin&page=' . urlencode($page));
ob_end_flush();

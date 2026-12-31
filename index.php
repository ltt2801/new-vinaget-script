<?php
/*
* New Vinaget by LTT
* Version: 3.3 LTS
* Based on Vinaget 2.7.0 Final Revision 94
* Description:
	- Vinaget is script generator premium link that allows you to download files instantly and at the best of your Internet speed.
	- Vinaget is your personal proxy host protecting your real IP to download files hosted on hosters like RapidShare, megaupload, hotfile...
	- You can now download files with full resume support from filehosts using download managers like IDM etc
	- Vinaget is a Free Open Source, supported by a growing community.
* Code LeechViet by VinhNhaTrang
* Developed by - ..:: [H] ::..
			   - [FZ]
			   - LTT
*/
$using = isset($_COOKIE['using']) ? $_COOKIE['using'] : 'default';
$using = isset($_REQUEST['using']) ? $_REQUEST['using'] : $using;
setcookie('using', $using);
ob_start();
ob_implicit_flush(true);
ignore_user_abort(0);
if (!ini_get('safe_mode')) {
    set_time_limit(30);
}

define('vinaget', 'yes');
require_once 'class.php';
$obj = new stream_get();
$obj->using = $using;
$obj->current_version = 94;
$obj->ltt_version = file_get_contents("version.txt");
$obj->msg = false;
if (!empty($_COOKIE['msg'])) {
    $obj->msg = htmlspecialchars($_COOKIE['msg']);
}

setcookie('msg', '');
$host = $obj->list_host;
$skin = "skin/{$obj->skin}";
error_reporting($obj->display_error ? E_ALL : 0);
if ($obj->Deny == false) {
    require_once "{$skin}/function.php";
    if (isset($_POST['urllist'])) {
        $obj->main();
    } elseif (isset($_GET['checkversion'])) {
        header('Content-Type: application/json');
        if (!$obj->isAdmin()) { echo json_encode(['error' => 'noaccess']); exit; }
        $current = intval(@file_get_contents('version.txt'));
        $latest  = $obj->getversion();
        echo json_encode(['current' => $current, 'latest' => $latest]);
        exit;
    } elseif (isset($_GET['infosv'])) {
        showStat();
    } elseif (isset($_POST['checkjson'])) {
        // JSON endpoint for neo skin check account
        header('Content-Type: application/json');
        $host_key = $_POST['checkjson'];
        $acc_idx  = isset($_POST['acc_idx']) ? (int)$_POST['acc_idx'] : -1; // -1 = check all
        $result   = [];
        if (!($obj->checkacc || $obj->isAdmin())) {
            echo json_encode(['error' => 'noaccess']);
            exit;
        }
        $acc = $obj->acc[$host_key] ?? null;
        if (!$acc || count($acc['accounts']) === 0) {
            echo json_encode(['error' => 'noaccounts']);
            exit;
        }
        require_once 'hosts/' . $obj->list_host[$host_key]['file'];
        $download = new $obj->list_host[$host_key]['class']($obj, $host_key);
        if ($download->lib->acc[$download->site]['proxy'] != "") {
            $download->lib->proxy = $download->lib->acc[$download->site]['proxy'];
        }
        $indices = ($acc_idx === -1) ? array_keys($acc['accounts']) : [$acc_idx];
        $del = [];
        foreach ($indices as $i) {
            $account = $acc['accounts'][$i] ?? null;
            if ($account === null) continue;
            $type = stristr($account, ':') ? 'account' : 'cookie';
            if (method_exists($download, 'CheckAcc')) {
                if ($type === 'account') {
                    list($user, $pass_) = explode(':', $account, 2);
                    $obj->checkingAcc = true;
                    list($f, $cookie) = $download->Login($user, $pass_);
                    $obj->checkingAcc = false;
                } else {
                    $cookie = $account;
                }
                $status = $download->CheckAcc($cookie);
            } else {
                $status = [false, 'noplugin'];
            }
            $msg = isset($obj->lang[$status[1]]) && $obj->lang[$status[1]] != ''
                ? sprintf($obj->lang[$status[1]], $host_key)
                : $status[1];
            if ($status[0]) {
                $download->save($cookie);
            } elseif ($status[1] !== 'noplugin' && $obj->del_checked_acc === true) {
                $del[] = $i;
            }
            $display = $obj->isAdmin() ? $account : (substr($account, 0, 5) . '****');
            $result[] = [
                'idx'     => $i,
                'account' => $display,
                'type'    => $type,
                'ok'      => $status[0],
                'msg'     => $msg,
                'code'    => $status[1],
            ];
        }
        // delete invalid accounts if configured
        if (!empty($del)) {
            $tmp = $obj->acc[$host_key]['accounts'];
            $obj->acc[$host_key]['accounts'] = [];
            foreach ($tmp as $k => $v) {
                if (!in_array($k, $del)) $obj->acc[$host_key]['accounts'][] = $v;
            }
            $obj->save_json($obj->fileaccount, $obj->acc);
        }
        echo json_encode(['host' => $host_key, 'results' => $result]);
        exit;
    } elseif (!isset($_POST['urllist'])) {
        include "{$skin}/index.php";
    }
} else {
    include "{$skin}/login.php";
}

ob_end_flush();

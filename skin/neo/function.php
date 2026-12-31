<?php
function showStat()
{
    global $obj;
    echo "<div id='server_stats' class='text-xs text-base-content/60 space-y-0.5'>";
    echo "<div class='text-warning font-semibold'>{$obj->notice("notice")}</div>";
    echo "<div>{$obj->notice("yourip")} <span class='text-info'>{$obj->client_ip()}</span>. {$obj->notice("yourjob")} <span class='text-info'>{$obj->notice("userjobs")}</span>. {$obj->notice("youused")} <span class='text-info'>{$obj->notice("used")}</span>.</div>";
    echo "<div>{$obj->notice("sizelimit")} <span class='text-info'>{$obj->notice("maxsize")}</span>. {$obj->notice("totjob")} <span class='text-info'>{$obj->notice("totjobs")}</span>. {$obj->notice("serverload")} <span class='text-info'>{$obj->notice("maxload")}</span>. {$obj->notice("uonline")} <span class='text-info'>{$obj->notice("useronline")}</span>.</div>";
    echo "</div>";
}

function showPlugin()
{
    global $obj;
    foreach ($obj->acc as $host => $value) {
        $xout = array('');
        $xout = $obj->acc[$host]['accounts'];
        $max_size = $obj->acc[$host]['max_size'];
        if (empty($xout[0]) == false && empty($host) == false) {
            if ($obj->hide_number_acc) {
                $hosts[] = '<span class="badge badge-ghost badge-sm">' . $host . '</span>';
            } else {
                $hosts[] = '<span class="badge badge-ghost badge-sm">' . $host . ' <span class="badge badge-primary badge-xs ml-1">' . count($xout) . '</span></span>';
            }
        }
    }
    if (isset($hosts)) {
        if (count($hosts) > 4) {
            for ($i = 0; $i < 5; $i++) {
                echo "$hosts[$i] ";
            }
            echo "<div id='showacc' style='display:none;' class='inline'>";
            for ($i = 5; $i < count($hosts); $i++) {
                echo "$hosts[$i] ";
            }
            echo "</div>";
        } else {
            for ($i = 0; $i < count($hosts); $i++) {
                echo "$hosts[$i] ";
            }
        }

        if (count($hosts) > 4) {
            echo "<br><a onclick=\"showOrHide();\" href=\"javascript:void(0)\" class='link link-primary text-xs'><span id='moreacc'>" . $obj->lang['moreacc'] . "</span></a>";
        }
    }
    return false;
}

function neo_fulllist()
{
    global $obj;

    $act = "";
    if ($obj->act['delete'] == true) {
        $act .= '<option value="del">' . $obj->lang['del'] . '</option>';
    }
    if ($obj->act['rename'] == true) {
        $act .= '<option value="ren">' . $obj->lang['rname'] . '</option>';
    }

    if ($act != "") {
        if ((isset($_POST['checkbox'][0]) && $_POST['checkbox'][0] != null) || isset($_POST['renn']) || isset($_POST['remove'])) {
            echo '<div class="card bg-base-100 mb-4"><div class="card-body">';
            switch (isset($_POST['option']) ? $_POST['option'] : '') {
                case 'del':
                    neo_deljob();
                    break;
                case 'ren':
                    neo_renamejob();
                    break;
            }
            if (isset($_POST['renn'])) {
                neo_renamejob();
            }
            if (isset($_POST['remove'])) {
                neo_deljob();
            }
            echo '</div></div>';
        }
    }

    $files = array();
    foreach ($obj->jobs as $job) {
        if (!$obj->admin && $job['owner'] != $obj->owner && $obj->privatef == true) {
            continue;
        }
        $files[] = array(
            urldecode($job['url']),
            $job['mtime'],
            $job['hash'],
            urldecode($job['filename']),
            $job['size'],
            $job['ip'],
            $job['msize'],
            urldecode($job['directlink']['url']),
            $job['proxy'],
        );
    }

    if (count($files) == 0) {
        echo '<div class="alert alert-warning"><span>' . $obj->lang['notfile'] . '</span></div>';
        echo '<div class="mt-3"><a href="./" class="btn btn-sm btn-ghost">' . $obj->lang['main'] . '</a></div>';
        return;
    }

    echo '<script type="text/javascript">function setCheckboxes(act){elts=document.getElementsByName("checkbox[]");var elts_cnt=(typeof(elts.length)!="undefined")?elts.length:0;if(elts_cnt){for(var i=0;i<elts_cnt;i++){elts[i].checked=(act==1||act==0)?act:(elts[i].checked?0:1);}}}</script>';

    echo '<div class="card bg-base-100 shadow-xl">';
    echo '<div class="card-body p-0">';
    echo '<form action="' . htmlspecialchars($obj->self) . '" method="post" name="flist">';
    echo '<div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 border-b border-base-200">';
    echo '<div class="flex flex-wrap gap-2 text-xs">';
    echo '<a href="javascript:setCheckboxes(1)" class="link link-primary">' . $obj->lang['checkall'] . '</a>';
    echo '<span class="text-base-content/30">|</span>';
    echo '<a href="javascript:setCheckboxes(0)" class="link link-primary">' . $obj->lang['uncheckall'] . '</a>';
    echo '<span class="text-base-content/30">|</span>';
    echo '<a href="javascript:setCheckboxes(2)" class="link link-primary">' . $obj->lang['invert'] . '</a>';
    echo '</div>';
    echo '<select onchange="void(document.flist.submit());" name="option" class="select select-bordered select-xs">';
    if ($act == "") {
        echo '<option value="dis">' . $obj->lang['acdis'] . '</option>';
    } else {
        echo '<option selected="selected">' . $obj->lang['ac'] . '</option>' . $act;
    }
    echo '</select></div>';

    echo '<div class="neo-filelist-wrap neo-scroll">';
    echo '<table class="neo-filelist table table-sm">';
    echo '<thead><tr>';
    echo '<th></th>';
    echo '<th>' . $obj->lang['name'] . '</th>';
    if ($obj->directdl || $obj->admin) {
        echo '<th>' . $obj->lang['direct'] . '</th>';
    }
    echo '<th>' . $obj->lang['original'] . '</th>';
    echo '<th>' . $obj->lang['size'] . '</th>';
    echo '<th>' . $obj->lang['date'] . '</th>';
    echo '<th>IP</th>';
    echo '</tr></thead><tbody>';

    usort($files, array($obj, 'datecmp'));
    foreach ($files as $file) {
        $timeago = $obj->convert_time(time() - $file[1]) . ' ' . $obj->lang['ago'];
        $filename = $file[3];
        if (strlen($filename) > 80) {
            $filename = substr($filename, 0, 70);
        }
        $hosting = substr($obj->site_hash($file[0]), 0, 15);
        $rewrite = function_exists('apache_get_modules') && in_array('mod_rewrite', @apache_get_modules());
        if ($obj->longurl) {
            if ($rewrite) {
                $linkdown = $obj->site_hash($file[0]) . "/{$file[2]}/{$file[3]}";
            } else {
                $linkdown = 'index.php/' . $obj->site_hash($file[0]) . "/{$file[2]}/{$file[3]}";
            }
        } else {
            $linkdown = '?file=' . $file[2];
        }

        echo '<tr>';
        echo '<td><input name="checkbox[]" value="' . htmlspecialchars($file[2] . '+++' . $file[3]) . '" type="checkbox" class="checkbox checkbox-xs checkbox-primary"></td>';
        if ($obj->showlinkdown) {
            echo '<td><a class="filename" href="' . htmlspecialchars($linkdown) . '">' . htmlspecialchars($filename) . ($file[8] != 0 ? '<div class="text-xs text-base-content/50">' . htmlspecialchars($file[8]) . '</div>' : '') . '</a></td>';
        } else {
            echo '<td>' . htmlspecialchars($filename) . '</td>';
        }
        if ($obj->directdl || $obj->admin) {
            echo '<td><a href="' . htmlspecialchars($file[7]) . '" target="_blank">' . htmlspecialchars($hosting) . '</a></td>';
        }
        echo '<td><a href="' . htmlspecialchars($file[0]) . '" target="_blank">' . htmlspecialchars($hosting) . '</a></td>';
        echo '<td class="whitespace-nowrap">' . htmlspecialchars($file[6]) . '</td>';
        echo '<td class="whitespace-nowrap"><a target="_blank" href="https://www.google.com/search?q=' . urlencode($file[0]) . '" title="' . htmlspecialchars($obj->lang['clickcheck']) . '">' . htmlspecialchars($timeago) . '</a></td>';
        echo '<td class="whitespace-nowrap"><a target="_blank" href="http://whatismyipaddress.com/ip/' . htmlspecialchars($file[5]) . '">' . htmlspecialchars($file[5]) . '</a></td>';
        echo '</tr>';
    }

    $obj->CheckMBIP();
    $totalall = $obj->convertmb($obj->totalMB * 1024 * 1024);
    $MB1IP = $obj->convertmb($obj->countMBIP * 1024 * 1024);
    $thislimitMBIP = $obj->convertmb($obj->limitMBIP * 1024 * 1024);
    $timereset = $obj->convert_time($obj->ttl * 60);

    echo '</tbody><tfoot><tr>';
    echo '<td></td><td class="font-semibold">' . $obj->lang['total'] . '</td>';
    if ($obj->directdl || $obj->admin) {
        echo '<td></td>';
    }
    echo '<td></td><td class="font-semibold">' . htmlspecialchars($totalall) . '</td><td></td><td></td>';
    echo '</tr></tfoot></table></div>';

    echo '<div class="px-4 py-3 text-xs text-base-content/60 border-t border-base-200">';
    echo $obj->lang['used'] . ' <span class="text-info">' . htmlspecialchars($MB1IP) . '/' . htmlspecialchars($thislimitMBIP) . '</span> — ' . $obj->lang['reset'] . ' ' . htmlspecialchars($timereset);
    echo '</div></form></div></div>';
}

function neo_deljob()
{
    global $obj;
    if ($obj->act['delete'] == false) {
        return;
    }

    if (isset($_POST['checkbox'])) {
        echo '<form action="' . htmlspecialchars($obj->self) . '" method="post" class="space-y-2">';
        echo '<h3 class="font-semibold text-error">' . $obj->lang['del'] . '</h3>';
        for ($i = 0; $i < count($_POST['checkbox']); $i++) {
            $temp = explode('+++', $_POST['checkbox'][$i]);
            $ftd = $temp[0];
            $name = isset($temp[1]) ? $temp[1] : '';
            echo '<div class="text-sm font-mono break-all">' . htmlspecialchars($name) . '</div>';
            echo '<input type="hidden" name="ftd[]" value="' . htmlspecialchars($ftd) . '" />';
            echo '<input type="hidden" name="name[]" value="' . htmlspecialchars($name) . '" />';
        }
        echo '<div class="flex gap-2 pt-2">';
        echo '<button type="submit" name="remove" class="btn btn-error btn-sm">' . $obj->lang['del'] . '</button>';
        echo '<button type="submit" name="Cancel" class="btn btn-ghost btn-sm">' . $obj->lang['canl'] . '</button>';
        echo '</div></form>';
    }

    if (isset($_POST['remove'])) {
        for ($i = 0; $i < count($_POST['ftd']); $i++) {
            $ftd = $_POST['ftd'][$i];
            $name = $_POST['name'][$i];
            $key = "";
            foreach ($obj->jobs as $url => $job) {
                if ($job['hash'] == $ftd) {
                    $key = $url;
                    break;
                }
            }
            if ($key) {
                unset($obj->jobs[$key]);
                echo '<div class="text-sm">File: <b>' . htmlspecialchars($name) . '</b> ' . $obj->lang['deld'] . '</div>';
            } else {
                echo '<div class="text-sm">File: <b>' . htmlspecialchars($name) . '</b> ' . $obj->lang['notfound'] . '</div>';
            }
        }
        $obj->save_jobs();
    }

    if (isset($_POST['Cancel'])) {
        neo_fulllist();
    }
}

function neo_renamejob()
{
    global $obj;
    if ($obj->act['rename'] == false) {
        return;
    }

    if (isset($_POST['checkbox'])) {
        echo '<form action="' . htmlspecialchars($obj->self) . '" method="post" class="space-y-3">';
        echo '<h3 class="font-semibold text-warning">' . $obj->lang['rname'] . '</h3>';
        for ($i = 0; $i < count($_POST['checkbox']); $i++) {
            $temp = explode('+++', $_POST['checkbox'][$i]);
            $name = isset($temp[1]) ? $temp[1] : '';
            echo '<div class="text-sm font-mono break-all">' . htmlspecialchars($name) . '</div>';
            echo '<input type="hidden" name="hash[]" value="' . htmlspecialchars($temp[0]) . '" />';
            echo '<input type="hidden" name="name[]" value="' . htmlspecialchars($name) . '" />';
            echo '<label class="form-control"><span class="label-text text-xs">' . $obj->lang['nname'] . '</span>';
            echo '<input type="text" name="nname[]" value="' . htmlspecialchars($name) . '" class="input input-bordered input-sm w-full max-w-xl" /></label>';
        }
        echo '<div class="flex gap-2">';
        echo '<button type="submit" name="renn" class="btn btn-warning btn-sm">' . $obj->lang['rname'] . '</button>';
        echo '<button type="submit" name="Cancel" class="btn btn-ghost btn-sm">' . $obj->lang['canl'] . '</button>';
        echo '</div></form>';
    }

    if (isset($_POST['renn'])) {
        for ($i = 0; $i < count($_POST['name']); $i++) {
            $orname = $_POST['name'][$i];
            $hash = $_POST['hash'][$i];
            $nname = $_POST['nname'][$i];
            $nname = $obj->convert_name($nname);
            $nname = str_replace($obj->banned, '', $nname);
            if ($nname == "") {
                echo '<div class="text-sm text-error">' . $obj->lang['bname'] . '</div>';
                return;
            }
            $key = "";
            $jobn = null;
            foreach ($obj->jobs as $url => $job) {
                if ($job['hash'] == $hash) {
                    $key = $url;
                    $jobn = array(
                        'hash' => $job['hash'],
                        'path' => $job['path'],
                        'filename' => urlencode($nname),
                        'size' => $job['size'],
                        'msize' => $job['msize'],
                        'mtime' => $job['mtime'],
                        'speed' => 0,
                        'url' => $job['url'],
                        'owner' => $job['owner'],
                        'ip' => $job['ip'],
                        'type' => 'direct',
                        'directlink' => array(
                            'url' => $job['directlink']['url'],
                            'cookies' => $job['directlink']['cookies'],
                        ),
                    );
                }
            }
            if ($key && $jobn) {
                $obj->jobs[$key] = $jobn;
                $obj->save_jobs();
                echo '<div class="text-sm">File <b>' . htmlspecialchars($orname) . '</b> ' . $obj->lang['rnameto'] . ' <b>' . htmlspecialchars($nname) . '</b></div>';
            } else {
                echo '<div class="text-sm">File <b>' . htmlspecialchars($orname) . '</b> ' . $obj->lang['notfound'] . '</div>';
            }
        }
    }

    if (isset($_POST['Cancel'])) {
        neo_fulllist();
    }
}

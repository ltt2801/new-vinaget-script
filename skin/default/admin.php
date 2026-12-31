<?php
echo '<h3><a href="?id=admin&page=config">Config</a> |
	  <a href="?id=admin&page=host">Host</a> |
	  <a href="?id=admin&page=account">Account</a> |
	  <a href="?id=admin&page=cookie">Cookie</a> |
	  <a href="?id=admin&page=debug">Debug</a> |
	  <a href="?id=admin&page=update">Update</a></h3>';

$page = isset($_GET['page']) ? $_GET['page'] : 'config';

if ($page == "debug") {
    echo "<form method='POST' action='debug.php' target='debug' autocomplete='off'>";
} elseif ($page !== 'update') {
    echo "<form method='POST' action='proccess.php?page={$page}' autocomplete='off'>";
}

if ($obj->msg) {
    echo "<b>{$obj->msg}</b>";
}

// config
if ($page == 'config') {
    include "config.php";
    /**** START CONFIG ****/
    echo '<table id="tableCONFIG" class="tableconfig filelist" cellpadding="3" cellspacing="1" width="100%">
			<tr class="flisttblhdr" valign="bottom">
				<td align="center" colspan="2"><B>CONFIG</B></td>
			</tr>
		';
    if ($handle = opendir('lang/')) {
        $blacklist = array('.', '..', '', ' ');
        $lang = "<select name='config[language]'>";
        while (false !== ($file = readdir($handle))) {
            if (!in_array($file, $blacklist)) {
                $lang .= "<option value='" . substr($file, 0, -4) . "' " . (substr($file, 0, -4) == $obj->config['language'] ? "selected" : "") . ">" . substr($file, 0, -4) . "</option>";
            }
        }
        $lang .= "</select>";
        closedir($handle);
    }
    if ($handle = opendir('skin/')) {
        $blacklist = array('.', '..', '', ' ', 'index.php');
        $skin = "<select name='config[skin]'>";
        while (false !== ($file = readdir($handle))) {
            if (!in_array($file, $blacklist)) {
                $skin .= "<option value='" . $file . "' " . ($file == $obj->config['skin'] ? "selected" : "") . ">" . $file . "</option>";
            }
        }
        $skin .= "</select>";
        closedir($handle);
    }
    unset($obj->config['skin']);
    unset($obj->config['language']);
    foreach ($obj->config as $ckey => $cval) {
        echo '<tr class="flistmouseoff"><td' . (isset($obj->lang['cfgdes_' . $ckey]) ? ' title="' . $obj->lang['cfgdes_' . $ckey] . '"' : "" ) . '><i><b>' . (isset($obj->lang['cfg_' . $ckey]) ? $obj->lang['cfg_' . $ckey] : $ckey) . '</b></i></td><td>';
        if (gettype($cval) == 'string' || gettype($cval) == 'integer') {
            if ($ckey == "api_ads") {
                echo '<input type="text" name="config[' . $ckey . ']" value="' . $cval . '" placeholder="use quick link to shorten" spellcheck="false" autocomplete="off">';
            } else {
                echo '<input type="text" name="config[' . $ckey . ']" value="' . $cval . '" spellcheck="false" autocomplete="off">';
            }
        } elseif (gettype($cval) == 'boolean') {
            echo '<label for="config[' . $ckey . '][\'on\']"><input type="radio" id="config[' . $ckey . '][\'on\']" value="on" name="config[' . $ckey . ']"' . ($cval ? ' checked="checked"' : '') . '/> ' . $obj->lang['on'] . '</label> <label for="config[' . $ckey . '][\'off\']"><input type="radio" id="config[' . $ckey . '][\'off\']" value="off" name="config[' . $ckey . ']"' . (!$cval ? ' checked="checked"' : '') . '/> ' . $obj->lang['off'] . '</label>';
        }

        echo '</td></tr>';
    }

    echo '<tr class="flistmouseoff"><td><i><b>Languages</b></i></td><td>' . $lang . '</td></tr>';
    echo '<tr class="flistmouseoff"><td><i><b>Skin</b></i></td><td>' . $skin . '</td></tr>';
    echo "</table>";
    /**** END CONFIG ****/

    /**** START CBOX CONFIG ****/
    echo '<table id="tableCBOXCONFIG" class="tableconfig filelist" cellpadding="3" cellspacing="1" width="100%" style="' . ($obj->config['show_func_cbox'] ? "" : "display:none") . '">
    <tr class="flisttblhdr" valign="bottom">
        <td align="center" colspan="2"><B>CBOX CONFIG</B></td>
    </tr>';
    foreach ($obj->cbox_config as $ckey => $cval) {
        echo '<tr class="flistmouseoff"><td' . (isset($obj->lang['cfgdes_' . $ckey]) ? ' title="' . $obj->lang['cfgdes_' . $ckey] . '"' : "" ) . '><i><b>' . (isset($obj->lang['cfg_' . $ckey]) ? $obj->lang['cfg_' . $ckey] : $ckey) . '</b></i></td><td>';
        if (gettype($cval) == 'string' || gettype($cval) == 'integer') {
            echo '<input type="text" name="cbox_config[' . $ckey . ']" value="' . $cval . '" spellcheck="false" autocomplete="off">';
        } elseif (gettype($cval) == 'boolean') {
            echo '<label for="cbox_config[' . $ckey . '][\'on\']"><input type="radio" id="cbox_config[' . $ckey . '][\'on\']" value="on" name="cbox_config[' . $ckey . ']"' . ($cval ? ' checked="checked"' : '') . '/> ' . $obj->lang['on'] . '</label> <label for="cbox_config[' . $ckey . '][\'off\']"><input type="radio" id="cbox_config[' . $ckey . '][\'off\']" value="off" name="cbox_config[' . $ckey . ']"' . (!$cval ? ' checked="checked"' : '') . '/> ' . $obj->lang['off'] . '</label>';
        }

        echo '</td></tr>';
    }
    echo "</table>";
    /**** END CBOX CONFIG ****/

    /**** START RECAPTCHA CONFIG ****/
    echo '<table id="tableRECAPTCHACONFIG" class="tableconfig filelist" cellpadding="3" cellspacing="1" width="100%" style="' . ($obj->config['recaptcha_login'] ? "" : "display:none") . '">
    <tr class="flisttblhdr" valign="bottom">
        <td align="center" colspan="2"><B>RECAPTCHA CONFIG</B></td>
    </tr>';
    foreach ($obj->recaptcha_config as $ckey => $cval) {
        echo '<tr class="flistmouseoff"><td' . (isset($obj->lang['cfgdes_' . $ckey]) ? ' title="' . $obj->lang['cfgdes_' . $ckey] . '"' : "" ) . '><i><b>' . (isset($obj->lang['cfg_' . $ckey]) ? $obj->lang['cfg_' . $ckey] : $ckey) . '</b></i></td><td>';
        if (gettype($cval) == 'string' || gettype($cval) == 'integer') {
            echo '<input type="text" name="recaptcha_config[' . $ckey . ']" value="' . $cval . '" spellcheck="false" autocomplete="off">';
        } elseif (gettype($cval) == 'boolean') {
            echo '<label for="recaptcha_config[' . $ckey . '][\'on\']"><input type="radio" id="recaptcha_config[' . $ckey . '][\'on\']" value="on" name="recaptcha_config[' . $ckey . ']"' . ($cval ? ' checked="checked"' : '') . '/> ' . $obj->lang['on'] . '</label> <label for="recaptcha_config[' . $ckey . '][\'off\']"><input type="radio" id="cbox_config[' . $ckey . '][\'off\']" value="off" name="recaptcha_config[' . $ckey . ']"' . (!$cval ? ' checked="checked"' : '') . '/> ' . $obj->lang['off'] . '</label>';
        }

        echo '</td></tr>';
    }
    echo "</table>";
    /**** END RECAPTCHA CONFIG ****/
    ?> <br />&nbsp;
<div style="text-align:center">
    <input id='submit' type='submit' name="submit" value='<?php echo $obj->lang['saveconfig'] ?>' />
</div>
<br />
<script>
    $('input[name="config[show_func_cbox]"]').click(function () {
        if ($(this).val() === 'on') {
            $("#tableCBOXCONFIG").show();
        } else {
            $("#tableCBOXCONFIG").hide();
        }
    });

    $('input[name="config[recaptcha_login]"]').click(function () {
        if ($(this).val() === 'on') {
            $("#tableRECAPTCHACONFIG").show();
            $("#tableRECAPTCHACONFIG input").attr("required", "true");
        } else {
            $("#tableRECAPTCHACONFIG input").removeAttr("required");
            $("#tableRECAPTCHACONFIG").hide();
        }
    });
</script>
<?php
}

// cookie
elseif ($page == 'cookie') {
    ?>
<table>
    <tr>
        <td>
            <div style="display:flex;align-items:center">
                <?php printf($obj->lang['acctype']); ?>&nbsp; &nbsp;
                <select class="selectize-now" name="type" id="type">
                    <?php
                        foreach ($host as $key => $val) {
                            if (!$val['alias']) {
                                require_once 'hosts/' . $val['file'];
                                if (method_exists($val['class'], "CheckAcc")) {
                                    echo "<option value='{$key}'>{$key}</option>";
                                }
                            }
                        }
                        ?>
                </select>
            </div>
        </td>
        <td>
            &nbsp; &nbsp; &nbsp; <textarea type="text" name="cookie" id="cookie" value="" rows="5" cols="50" placeholder="put cookie here (abc=xyz;)"></textarea><br />
        </td>
        <td>
            &nbsp; &nbsp; &nbsp; <input type=submit value="Submit">
        </td>
    </tr>
</table>
<?php
    echo '<table id="tableCOOKIE" class="filelist" align="left" cellpadding="3" cellspacing="1" width="713px">
			<tr class="flisttblhdr" valign="bottom">
				<td align="center" colspan="3"><B>COOKIE</B></td>
			</tr>
        ';
    ksort($obj->cookies);
    foreach ($obj->cookies as $ckey => $cookies) {
        if ($cookies['cookie'] != "") {
            echo '<tr class="flistmouseoff"><td><B>' . $ckey . '</B></td><td style="word-break:break-all">' . $cookies['cookie'] . '</td><td width="1"><B><a style="color: black;" href="proccess.php?page=cookie&del=' . $ckey . '">[DELETE]</a></B></td></tr>';
        }
    }
    echo "</table>";
}

// account
elseif ($page == 'account') {
    ?>
<table>
    <tr>
        <td>
            <div style="display:flex;align-items:center">
                <?php printf($obj->lang['acctype']); ?>&nbsp; &nbsp;
                <select class="selectize-now" name="type" id="type">
                    <?php
                        foreach ($host as $key => $val) {
                            if (!$val['alias']) {
                                echo "<option value='{$key}'>{$key}</option>";
                            }
                        }
                        ?>
                </select>
            </div>
        </td>
        <td>
            &nbsp; &nbsp; &nbsp; <textarea type="text" name="account" id="accounts" value="" rows="5" cols="50" placeholder="one account per line (user:pass)"></textarea><br />
        </td>
        <td>
            &nbsp; &nbsp; &nbsp; <input type=submit value="Submit">
        </td>
    </tr>
</table>
<?php
    echo '<table id="tableAccount" class="filelist" align="left" cellpadding="3" cellspacing="1" width="713px">
			<tr class="flisttblhdr" valign="bottom">
				<td align="center" colspan="3"><B>Account</B></td>
			</tr>
        ';
    ksort($obj->acc);
    foreach ($obj->acc as $ckey => $val) {
        $max = count($val['accounts']);
        if ($max != 0) {
            for ($i = 0; $i < $max; $i++) {
                echo '<tr class="flistmouseoff"><td><B>' . $ckey . '</B></td><td style="word-break:break-all">' . $val['accounts'][$i] . '</td><td width="1"><B><a style="color: black;" href="proccess.php?page=account&del=' . $i . '&host=' . $ckey . '">[DELETE]</a></B></td></tr>';
            }
        }
    }
    echo "</table>";
}

// host
elseif ($page == 'host') {
    echo '<table id="tableHOST" class="filelist" align="left" cellpadding="3" cellspacing="1" width="100%">
			<tr class="flisttblhdr" valign="bottom">
				<td align="center"><B>Host</B></td>
				<td align="center"><B>Max Size</B></td>
				<td align="center"><B>Proxy</B></td>
				<td align="center"><B>Direct</B></td>
			</tr>
        ';
    ksort($obj->acc);
    foreach ($obj->acc as $ckey => $val) {
        echo '<tr class="flistmouseoff">
				<td><B>' . $ckey . '</B></td>
				<td><input type="text" name="host[' . $ckey . '][max_size]" value="' . $val['max_size'] . '"/></td>
				<td><input type="text" name="host[' . $ckey . '][proxy]" value="' . $val['proxy'] . '"/></td>
				<td style="text-align:center"><input type="checkbox" name="host[' . $ckey . '][direct]" value="ON" ' . ($val['direct'] ? 'checked' : '') . '/></td>
			</tr>';
    }
    echo "</table>";
    echo "&nbsp;<br/><input id='submit' type='submit' name='submit' value='Save Changes'/><br/>&nbsp;";
}

// debug
elseif ($page == 'debug') {
    ?>
<table style="width:70%;">
    <tr>
        <td>URL </td>
        <td> : </td>
        <td><input type="text" id="link" name="link" style="width:100%;"></td>
    </tr>
    <tr>
        <td>POST</td>
        <td> : </td>
        <td><input type="text" id="post" name="post" style="width:100%;"></td>
    </tr>
    <tr>
        <td>COOKIE</td>
        <td> : </td>
        <td><input type="text" id="cookie" name="cookie" style="width:100%;"></td>
    </tr>
    <tr>
        <td>PROXY</td>
        <td> : </td>
        <td><input type="text" id="proxy" name="proxy" style="width:100%;"></td>
    </tr>
</table>
<input type='submit' value='Debug'>
<input type='button' onClick="form.reset()" value='Reset'>
</form>
<br />
<iframe name="debug" width="700" height="400" style="background:white" src="debug.php"></iframe>
<?php
}
// update
elseif ($page == 'update') {
    $current_ver   = intval(@file_get_contents('version.txt'));
    $latest_ver    = $obj->getversion();
    $has_update    = $latest_ver > $current_ver && $latest_ver > 0;
    $zip_url       = "https://github.com/ltt2801/new-vinaget-script/archive/v{$latest_ver}.zip";
    $releases      = "https://github.com/ltt2801/new-vinaget-script/releases";
    $changelog_txt = $obj->curl('https://raw.githubusercontent.com/ltt2801/new-vinaget-script/master/changelog.txt', '', '', 0);
    ?>
<p>
    <a href="?id=admin&page=update" style="color:#3b82f6;text-decoration:underline">Check for Update</a>
    &nbsp;&nbsp;
    <a href="<?php echo $releases; ?>" target="_blank" style="color:#3b82f6;text-decoration:underline">View all releases ↗</a>
</p>

<table class="filelist" cellpadding="3" cellspacing="1" style="width:auto;min-width:280px">
    <tr class="flisttblhdr">
        <td colspan="2" align="center"><b>UPDATE</b></td>
    </tr>
    <tr class="flistmouseoff">
        <td width="80"><b>Current</b></td>
        <td><?php echo $current_ver > 0 ? 'v' . $current_ver : 'Unknown'; ?></td>
    </tr>
    <tr class="flistmouseoff">
        <td><b>Latest</b></td>
        <td><?php echo $latest_ver > 0 ? 'v' . $latest_ver : 'N/A'; ?></td>
    </tr>
    <tr class="flistmouseoff">
        <td><b>Status</b></td>
        <td>
            <?php if ($latest_ver <= 0): ?>
            <font color="red"><b>No connection</b></font>
            <?php elseif ($has_update): ?>
            <span style="background:#e07b00;color:#fff;padding:1px 6px;border-radius:3px;font-size:11px"><b>New update available</b></span>
            <?php else: ?>
            <font color="green"><b>Up to date</b></font>
            <?php endif; ?>
        </td>
    </tr>
</table>
<br />
<?php if ($has_update): ?>
<small>! Folder <strong>data</strong> will be preserved.</small><br /><br />
<form method="POST" action="proccess.php?page=update" onsubmit="return confirm('Update system to v<?php echo $latest_ver; ?>? All files except data/ will be overwritten.');">
    <input type="hidden" name="version" value="<?php echo $latest_ver; ?>">
    <input type="submit" value="Update system to v<?php echo $latest_ver; ?>">
</form>
<br />
<span>or </span><a href="<?php echo $zip_url; ?>" style="color:#3b82f6;text-decoration:underline">download v<?php echo $latest_ver; ?></a><span> for manual update</span>
<br /><br />
<?php endif; ?>

<table class="filelist" cellpadding="5" cellspacing="1" width="100%">
    <tr class="flisttblhdr">
        <td align="center"><b>Changelog</b></td>
    </tr>
    <tr class="flistmouseoff">
        <td>
            <?php if ($changelog_txt): ?>
            <pre style="font-size:11px;height:300px;overflow-y:auto;white-space:pre-wrap;word-break:break-word;margin:0"><?php echo htmlspecialchars($changelog_txt); ?></pre>
            <?php else: ?>
            <i>changelog.txt not found</i>
            <?php endif; ?>
        </td>
    </tr>
</table>
<?php
} else {
    echo "<b>Page not available</b>";
}
if ($page !== 'debug' && $page !== 'update') echo "</form>";
?>
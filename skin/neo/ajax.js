/*
 * Neo Skin — ajax.js
 * Based on Vinaget ajax.js, UI rewritten for daisyUI/Tailwind
 */

var tong = 0;
var errorlogin = false;
var neoLinkSeq = 0;
var neoRawHtml = {};
var auto_refresh = setInterval(refreshServerStats, 60000);

function refreshServerStats() {
    $.get('index.php?infosv=' + Math.random(), function (html) {
        var inner = $('<div>').html(html).find('#server_stats').html();
        $('#server_stats').html(inner || html);
    });
}

function escapeHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function isLoginPage(html) {
    return /name=["']secure["']/.test(html) && /type=["']password["']/.test(html);
}

function extractHref(html) {
    var m = /href=["']([^"']+)["']/i.exec(html);
    return m ? m[1] : "";
}

function restyleDownloadHtml(html) {
    var href = extractHref(html);
    var nameMatch = /<font color=['"]?#00CC00['"]?>(.*?)<\/font>/i.exec(html);
    var sizeMatch = /<font color=['"]?#FF66FF['"]?>\((.*?)\)<\/font>/i.exec(html);
    var name = nameMatch ? nameMatch[1] : "";
    var size = sizeMatch ? sizeMatch[1] : "";
    var extra = "";
    if (/Direct/i.test(html)) {
        var dm = /<a href=['"]([^'"]+)['"]>Direct/i.exec(html);
        if (dm) extra += " <a href='" + dm[1] + "' target='_blank' class='link link-secondary text-xs'>Direct</a>";
    }
    var proxyMatch = /<font id=['"]proxy['"]>\((.*?)\)<\/font>/i.exec(html);
    if (proxyMatch) extra += " <span class='text-xs text-base-content/50'>(" + proxyMatch[1] + ")</span>";
    if (/You must add proxy/i.test(html)) {
        extra += "<div class='text-xs text-success mt-1'>You must add proxy or you can not download this link</div>";
    }
    if (!href) return html;
    return "<div class='flex flex-wrap items-center gap-2'>"
        + "<a title='click here to download' href='" + href + "' class='neo-dl-name break-all' target='_blank'>" + (name || href) + "</a>"
        + (size ? "<span class='badge badge-secondary badge-sm'>" + size + "</span>" : "")
        + extra
        + "<a href='" + href + "' class='btn btn-xs btn-primary ml-auto'>Download</a>"
        + "</div>";
}

function showOrHide() {
    if ($('#showacc').css('display') === "none") {
        $('#showacc').slideDown(800);
        $("#moreacc").html(lang["lessacc"]);
    } else {
        $('#showacc').slideUp(800);
        $("#moreacc").html(lang["moreacc"]);
    }
}

function in_array(array, listarray) {
    for (var i = 0; i < listarray.length; i++) {
        if (array === listarray[i]) return true;
    }
    return false;
}

function loadingInner(url) {
    return "<div class='result-item flex items-center gap-3 p-3 rounded-lg bg-base-200 border border-base-300'>"
        + "<span class='loading loading-spinner loading-sm text-primary'></span>"
        + "<span class='text-sm text-base-content/60 truncate flex-1'>" + escapeHtml(url) + "</span>"
        + "</div>";
}

function resultSlot(id, inner) {
    return "<div id='link" + id + "'>" + inner + "</div>";
}

function get(obj) {
    $('#submit').attr('disabled', 'disabled');
    setTimeout(function () { $('#submit').removeAttr('disabled'); }, 2000);
    $("#bbcode").html("");

    var urllist  = $("#links").val() || "";
    var links    = urllist.split("\n");
    var showlink = "";
    var linkdown = [];
    var tonglink = 0;

    for (var i = 0; i < links.length; i++) {
        if (links[i].length > 20 && (/http/i.test(links[i]) || /www/.test(links[i]))) {
            links[i] += " ";
            var patt   = /((http|www.).+?) /gi;
            var urlget = links[i].match(patt);
            if (!urlget) continue;
            for (var j = 0; j < urlget.length; j++) {
                urlget[j] = urlget[j].replace(" ", "");
                if (urlget[j].substr(0, 4) === "www.") urlget[j] = "http://" + urlget[j];
                if (!in_array(urlget[j], linkdown)) {
                    linkdown[tonglink] = urlget[j];
                    tonglink++;
                }
            }
        }
    }

    if (linkdown.length === 0) {
        $('#submit').removeAttr('disabled');
        return;
    }

    var autoreset = document.getElementById("autoreset") && document.getElementById("autoreset").checked;
    if (autoreset) {
        neoLinkSeq = 0;
        neoRawHtml = {};
    }

    var batch = [];
    for (i = 0; i < linkdown.length; i++) {
        if (i === 10) break;
        var id = neoLinkSeq++;
        batch.push({ id: id, url: linkdown[i] });
        showlink += resultSlot(id, loadingInner(linkdown[i]));
    }

    $('#dlhere').show(400);
    $("#showresults").show(400);
    $('#bbcode').hide();

    if (autoreset) {
        $('#links').val("");
        $("#showresults").html(showlink);
    } else {
        $('#links').val("");
        $("#showresults").html(showlink + $('#showresults').html());
    }

    for (i = 0; i < batch.length; i++) {
        ajaxget(batch[i].id, batch[i].url, 'get');
    }

    if (linkdown.length > 10) {
        var lefturl = "";
        for (i = 10; i < linkdown.length; i++) lefturl += linkdown[i] + "\n";
        $('#links').val(lefturl);
    }
}

function ajaxget(id, url, type) {
    var autopcbox      = (document.getElementById("autopcbox")      && document.getElementById("autopcbox").checked)      ? 1 : 0;
    var autosearchuser = (document.getElementById("autosearchuser") && document.getElementById("autosearchuser").checked) ? 1 : 0;
    var nick    = $("#nick").val()  || "";
    var pass    = $("#pass").val()  || "";
    var param   = $("#link" + id + " form[name=formlink]").serialize();
    var proxy   = $("#proxy").val() || "";
    var captcha = 'none';

    if (type === 'reget') {
        $("#link" + id).html(loadingInner(url));
    } else if (type !== 'get') {
        $("#link" + id).html(
            "<div class='result-item flex items-center gap-3 p-3 rounded-lg bg-base-200 border border-base-300'>"
            + "<span class='loading loading-spinner loading-sm text-warning'></span>"
            + "<span class='text-sm text-warning'>Reloading captcha...</span>"
            + "</div>"
        );
        captcha = 'reload';
    }

    var time = (id > 4 && type === 'get') ? (Math.round(id / 5) * 3000) : 0;

    setTimeout(function () {
        $.ajax({
            type: "POST",
            url:  "index.php?rand=" + Math.random(),
            data: "urllist=" + encodeURIComponent(url)
                + "&autopcbox=" + autopcbox
                + "&autosearchuser=" + autosearchuser
                + "&nick=" + encodeURIComponent(nick)
                + "&pass=" + encodeURIComponent(pass)
                + "&captcha=" + captcha
                + "&proxy=" + encodeURIComponent(proxy)
                + (param ? "&" + param : ""),
            success: function (html) {
                if (errorlogin === true) return;

                if (/errorlogin/.test(html)) {
                    errorlogin = true;
                    alert(unescape("%50%68%E1%74%20%68%69%u1EC7%6E%20%63%F3%20%73%u1EF1%20%74%68%61%79%20%u0111%u1ED5%69%20%49%50.%20%56%75%69%20%6C%F2%6E%67%20%u0111%u0103%6E%67%20%6E%68%u1EAD%70%20%6C%u1EA1%69%20%21"));
                    location.href = './login.php?go=logout';
                    return;
                }
                if (isLoginPage(html)) {
                    alert('Expired Cookies! Please login again.');
                    location.href = './login.php?go=logout';
                    return;
                }

                neoRawHtml[id] = html;

                if (/password protected|mật khẩu|Link have password|Liên kết có mật khẩu/i.test(html)) {
                    $("#link" + id).html(
                        "<div class='result-item p-3 rounded-lg bg-warning/10 border border-warning/30'>"
                        + "<form action=\"javascript:ajaxget('" + id + "','" + url.replace(/'/g, "\\'") + "','reget');\" name='formlink' class='flex flex-wrap items-center gap-2'>"
                        + "<span class='badge badge-warning badge-sm'>Password</span>"
                        + "<span class='text-sm flex-1'>" + html + "</span>"
                        + "<input type='text' name='password' class='input input-bordered input-xs w-36' placeholder='password' maxlength='150' />"
                        + "<button type='submit' class='btn btn-warning btn-xs'>Go</button>"
                        + "</form></div>"
                    );

                } else if (/captcha code/.test(html)) {
                    var m = /captcha code ['"]([^'"]+)['"]/i.exec(html);
                    if (!m) {
                        renderError(id, url, html);
                    } else if (!/Authentication/i.test($('#showresults').html())) {
                        $("#link" + id).html(
                            "<div class='result-item p-3 rounded-lg bg-warning/10 border border-warning/30'>"
                            + "<form action=\"javascript:ajaxget('" + id + "','" + url.replace(/'/g, "\\'") + "','reget');\" name='formlink' class='flex flex-wrap items-center gap-2'>"
                            + "<img src='https://www.google.com/recaptcha/api/image?c=" + m[1] + "' class='rounded'/>"
                            + "<input type='text' name='recaptcha_response_field' class='input input-bordered input-xs w-32' placeholder='captcha' autocomplete='off' maxlength='50' />"
                            + "<input type='hidden' name='recaptcha_challenge_field' value='" + m[1] + "' />"
                            + "<button type='submit' class='btn btn-warning btn-xs'>Go</button>"
                            + "<a onclick=\"ajaxget('" + id + "','" + url.replace(/'/g, "\\'") + "','refresh');\" href='javascript:void(0)' class='btn btn-ghost btn-xs'>Refresh</a>"
                            + "</form></div>"
                        );
                    } else {
                        $('#links').val(url + "\n" + $('#links').val());
                        $("#link" + id).html('');
                    }

                } else if (/captcha url/.test(html)) {
                    var m = /code ['"]([^'"]+)['"] url ['"]([^'"]+)['"]/i.exec(html);
                    if (!m) {
                        renderError(id, url, html);
                    } else if (!/Authentication/i.test($('#showresults').html())) {
                        $("#link" + id).html(
                            "<div class='result-item p-3 rounded-lg bg-warning/10 border border-warning/30'>"
                            + "<form action=\"javascript:ajaxget('" + id + "','" + url.replace(/'/g, "\\'") + "','reget');\" name='formlink' class='flex flex-wrap items-center gap-2'>"
                            + "<span class='text-sm'>Click <a href='" + m[2] + "' target='_blank' class='link link-warning'>this URL</a> then paste the response code:</span>"
                            + "<input type='text' name='recaptcha_response_field' class='input input-bordered input-xs w-36' placeholder='response code' autocomplete='off' />"
                            + "<input type='hidden' name='recaptcha_challenge_field' value='" + m[1] + "' />"
                            + "<button type='submit' class='btn btn-warning btn-xs'>Go</button>"
                            + "<a onclick=\"ajaxget('" + id + "','" + url.replace(/'/g, "\\'") + "','refresh');\" href='javascript:void(0)' class='btn btn-ghost btn-xs'>Refresh</a>"
                            + "</form></div>"
                        );
                    } else {
                        $('#links').val(url + "\n" + $('#links').val());
                        $("#link" + id).html('');
                    }

                } else if (/captcha image/.test(html)) {
                    var m = /code ['"]([^'"]+)['"] url ['"]([^'"]+)['"]/i.exec(html);
                    if (!m) {
                        renderError(id, url, html);
                    } else if (!/Authentication/i.test($('#showresults').html())) {
                        $("#link" + id).html(
                            "<div class='result-item p-3 rounded-lg bg-warning/10 border border-warning/30'>"
                            + "<form action=\"javascript:ajaxget('" + id + "','" + url.replace(/'/g, "\\'") + "','reget');\" name='formlink' class='flex flex-wrap items-center gap-2'>"
                            + "<span class='text-sm'>Enter captcha: " + m[2] + "</span>"
                            + "<input type='text' name='captcha_code' class='input input-bordered input-xs w-32' placeholder='captcha code' autocomplete='off' />"
                            + "<input type='hidden' name='captcha_cookie' value='" + m[1] + "' />"
                            + "<button type='submit' class='btn btn-warning btn-xs'>Go</button>"
                            + "<a onclick=\"ajaxget('" + id + "','" + url.replace(/'/g, "\\'") + "','refresh');\" href='javascript:void(0)' class='btn btn-ghost btn-xs'>Refresh</a>"
                            + "</form></div>"
                        );
                    } else {
                        $('#links').val(url + "\n" + $('#links').val());
                        $("#link" + id).html('');
                    }

                } else if (/is this link sex|liên kết sex|link sex/i.test(html)) {
                    $("#link" + id).html(
                        "<div class='result-item flex flex-wrap items-center gap-2 p-3 rounded-lg bg-error/10 border border-error/30'>"
                        + "<span class='badge badge-error badge-sm shrink-0'>Suspicious</span>"
                        + "<a href='https://www.google.com/search?q=" + encodeURIComponent(url) + "' target='" + id + "' class='link link-error text-sm break-all flex-1'>" + escapeHtml(url) + "</a>"
                        + "<a onclick=\"return ajaxget('" + id + "','" + url.replace(/'/g, "\\'") + "|not3x','reget');\" href='javascript:void(0)' class='btn btn-ghost btn-xs'>Not adult, try again</a>"
                        + "</div>"
                    );

                } else if (/please try again|mời thử lại|Mời thử lại/i.test(html)) {
                    $("#link" + id).html(
                        "<div class='result-item flex flex-wrap items-center gap-2 p-3 rounded-lg bg-error/10 border border-error/30'>"
                        + "<span class='badge badge-error badge-sm shrink-0'>Failed</span>"
                        + "<a href='" + url + "' class='link link-error text-sm break-all flex-1'>" + escapeHtml(url) + "</a>"
                        + "<a onclick=\"return ajaxget('" + id + "','" + url.replace(/'/g, "\\'") + "','reget');\" href='javascript:void(0)' class='btn btn-ghost btn-xs'>Try again</a>"
                        + "</div>"
                    );

                } else if (/click here to download/.test(html)) {
                    $("#link" + id).html(
                        "<div class='result-item p-3 rounded-lg bg-success/10 border border-success/30'>"
                        + restyleDownloadHtml(html)
                        + "</div>"
                    );

                } else {
                    renderError(id, url, html);
                }
            },
            error: function () {
                $('#submit').removeAttr('disabled');
                $("#link" + id).html(
                    "<div class='result-item flex flex-wrap items-center gap-2 p-3 rounded-lg bg-error/10 border border-error/30'>"
                    + "<span class='badge badge-error badge-sm shrink-0'>Error</span>"
                    + "<a href='" + url + "' class='link link-error text-sm break-all flex-1'>" + escapeHtml(url) + "</a>"
                    + "<a onclick=\"return ajaxget('" + id + "','" + url.replace(/'/g, "\\'") + "','reget');\" href='javascript:void(0)' class='btn btn-ghost btn-xs'>Retry</a>"
                    + "</div>"
                );
            }
        });
    }, time);
}

function renderError(id, url, html) {
    var dead = /Link Dead|errorlink|chk_error\.png|Liên kết không tồn tại|Liên kết không đúng/i.test(html);
    $("#link" + id).html(
        "<div class='result-item flex items-center gap-3 p-3 rounded-lg bg-error/10 border border-error/30'>"
        + "<span class='badge badge-error badge-sm shrink-0'>" + (dead ? "Dead" : "Error") + "</span>"
        + "<span class='text-sm text-error/80 break-all flex-1'>" + html + "</span>"
        + "</div>"
    );
}

function reseturl() {
    $("#showresults").html("");
    $("#bbcode").html("");
    $('#links').val("");
    $("#dlhere").hide(400);
    neoLinkSeq = 0;
    neoRawHtml = {};
}

function checkacc(type) {
    $("table[id='table-" + type + "'] td[id^='unknown']").html(
        "<span class='loading loading-dots loading-xs'></span>"
    );
    $.ajax({
        type: "POST",
        url:  "index.php?id=check&rand=" + Math.random(),
        data: "check=" + type,
        success: function (resp) {
            $("table[id='table-" + type + "']").html($("table[id='table-" + type + "']", resp).html());
        },
        error: function () { checkacc(type); }
    });
}

function donate(obj) {
    var errinvalid = "<div class='alert alert-error py-2 text-sm'>" + lang["invalid"] + "</div>";
    var suc1       = "<div class='alert alert-success py-2 text-sm'>" + lang["success"] + "</div>";
    var suc2       = "<div class='alert alert-info py-2 text-sm'>"    + lang["dsuccess"] + "</div>";
    var loading    = "<span class='loading loading-spinner loading-sm'></span> " + lang["getloading"];
    var account    = encodeURIComponent($("#accounts").val());

    if (!$("#type").val() || $("#type").val().length === 0) { alert("No Account Type found"); return; }
    if ($("#accounts").val().length > 5) {
        $("#wait").html(loading);
        $.ajax({
            type: "POST",
            url:  "add.php?rand=" + Math.random(),
            data: "type=" + encodeURIComponent($("#type").val()) + "&accounts=" + account,
            success: function (html) {
                if ($.trim(html) === 'true') {
                    $('#accounts').val("");
                    $("#wait").html(suc1);
                    setTimeout(function () { $("#wait").html(suc2); }, 1200);
                } else {
                    $("#wait").html(errinvalid);
                }
            },
            error: function () {
                $("#wait").html(errinvalid);
            }
        });
    } else {
        $("#wait").html(errinvalid);
    }
}

function collectDownloadLinks() {
    var links = [];
    $('#showresults a[title="click here to download"]').each(function () {
        var href = $(this).attr('href');
        if (href) links.push(href);
    });
    return links;
}

function makelist(data) {
    if ($('#showlistlink').css('display') === "none") {
        var links = collectDownloadLinks();
        if (!links.length && data) {
            var linkgens = String(data).split(/id=["']?link/i);
            $.each(linkgens, function (i) {
                if (/click here to download/.test(linkgens[i])) {
                    var href = extractHref(linkgens[i]);
                    if (href) links.push(href);
                }
            });
        }
        if (!links.length) return;
        $('#showlistlink').css('display', 'flex').hide().fadeIn(300);
        $("#listlinks").html("<textarea class='textarea textarea-bordered w-full h-64 font-mono text-sm' id='textarea'>" + links.join("\n") + "\n</textarea>");
    } else {
        $('#showlistlink').fadeOut(300);
    }
}

function bbcode(type) {
    if ($('#bbcode').css('display') !== "none" && type !== "list") {
        $('#bbcode').slideUp();
        return;
    }
    if (type === "list" && /\[b]/i.test($("#listlinks").html())) {
        var links = collectDownloadLinks();
        $("#listlinks").html("<textarea class='textarea textarea-bordered w-full h-64 font-mono text-sm' id='textarea'>" + links.join("\n") + "\n</textarea>");
        $("#report").text("Make list").show().fadeOut(3000);
        return;
    }

    var showlinkgen = "";
    $('#showresults > div[id^="link"]').each(function () {
        var id = this.id.replace('link', '');
        var chunk = neoRawHtml[id] || $(this).html();
        var view = $(this).html();
        if (/File too big|tập tin quá lớn/i.test(chunk)) {
            var m = /<b><font color=\"#00CC00\">(.*?)<\/font> <font color=\"red\">(.*?)<\/font><font color=\"#3399FF\">(.*?)<\/font> <font color=\"#FFCC00\">(.*?)<\/font><\/b>/g.exec(chunk);
            if (m) showlinkgen += "[B][color=blue]" + m[1] + "[/color][color=red] " + m[2] + " [/color][color=green] " + m[3] + " [/color][color=#d71f83] " + m[4] + " [/color][/b][br]";
        } else if (/is this link sex|liên kết sex|link sex/i.test(chunk) || /Suspicious/.test(view)) {
            var href = extractHref(view) || "";
            showlinkgen += "[B][url=https://www.google.com/search?q=" + href + "][color=red]Link sex ??? ==&#9658; [/color][color=blue]" + href + "[/color][/b][/url][br]";
        } else if (/Link Dead|errorlink|chk_error\.png|Liên kết không tồn tại/i.test(chunk)) {
            var deadHref = extractHref(chunk);
            if (deadHref) showlinkgen += "[B][url=" + deadHref + "][color=blue][s]" + deadHref + "[/s][/color][/url] errorlink [color=red] ==&#9658; Link Dead !!![/color][/b][br]";
        } else if (/click here to download/.test(chunk) || /neo-dl-name/.test(view)) {
            var href = extractHref(chunk) || extractHref(view);
            var nameMatch = /<font color=['"]?#00CC00['"]?>(.*?)<\/font>/i.exec(chunk) || /neo-dl-name[^>]*>(.*?)<\/a>/i.exec(view);
            var sizeMatch = /<font color=['"]?#FF66FF['"]?>\((.*?)\)<\/font>/i.exec(chunk) || /badge-secondary[^>]*>(.*?)<\/span>/i.exec(view);
            if (href) {
                var fname = nameMatch ? nameMatch[1] : href;
                var fsize = sizeMatch ? sizeMatch[1] : "";
                if (fname.length > 35) fname = fname.substring(0, 35) + '...';
                showlinkgen += "[b][URL=" + href + "] " + title + "  | [color=" + colorname + "] " + fname + " [/color][color=" + colorfile + "](" + fsize + ")[/color][/url][/b][br]";
            }
        }
    });

    if (showlinkgen.length < 10) return;
    if (type === "list") {
        $("#listlinks").html("<textarea class='textarea textarea-bordered w-full h-64 font-mono text-sm' id='textarea'>[center]" + showlinkgen + "[/center]</textarea>");
        $("#report").text("make BB Code").show().fadeOut(3000);
    } else {
        if ($('#bbcode').css('display') === "none") $('#bbcode').slideDown();
        $("#bbcode").html("<textarea onclick='this.focus();this.select()' class='textarea textarea-bordered w-full h-24 font-mono text-sm mt-2' id='textarea'>[center]" + showlinkgen + "[/center]</textarea>");
    }
}

function selectAllText(textbox) {
    if (!textbox) return;
    textbox.focus();
    textbox.select();
}

$('#SelectAll').click(function () {
    $('#textarea').show();
    selectAllText($('#textarea')[0]);
    $("#report").text("All text was selected").show().fadeOut(3000);
});

$('#copytext').click(function () {
    var text = $('#textarea').val() || "";
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(function () {
            $("#report").text("Copied to clipboard").show().fadeOut(3000);
        });
        return;
    }
    var area = document.getElementById('textarea');
    if (area) {
        area.focus();
        area.select();
        document.execCommand('copy');
        $("#report").text("Copied to clipboard").show().fadeOut(3000);
    }
});

function _renderAccStatus(hostId, item) {
    var statusEl = $("#status-" + hostId + "-" + item.idx);
    var noteEl   = $("#note-"   + hostId + "-" + item.idx);
    if (item.ok) {
        statusEl.html("<span class='badge badge-success badge-sm'>OK</span>");
        noteEl.html("<span class='text-xs text-success/80'>" + item.msg + "</span>");
    } else if (item.code === 'noplugin') {
        statusEl.html("<span class='badge badge-ghost badge-sm'>unknown</span>");
        noteEl.html("<span class='text-xs text-base-content/40'>" + item.msg + "</span>");
    } else {
        statusEl.html("<span class='badge badge-error badge-sm'>Fail</span>");
        noteEl.html("<span class='text-xs text-error/70'>" + item.msg + "</span>");
    }
}

function _setSpinner(hostId, show) {
    var el = $("#spinner-" + hostId);
    show ? el.removeClass('hidden') : el.addClass('hidden');
}

function _setRowLoading(hostId, idx) {
    $("#status-" + hostId + "-" + idx).html("<span class='loading loading-dots loading-xs'></span>");
    $("#note-"   + hostId + "-" + idx).html("—");
}

function checkHostOne(host, hostId, idx) {
    _setRowLoading(hostId, idx);
    _setSpinner(hostId, true);
    return $.ajax({
        type: "POST",
        url:  "index.php?rand=" + Math.random(),
        data: { checkjson: host, acc_idx: idx },
        dataType: "json",
        success: function (data) {
            if (data.error) {
                $("#status-" + hostId + "-" + idx).html("<span class='badge badge-warning badge-sm'>" + data.error + "</span>");
            } else {
                $.each(data.results, function (_, item) { _renderAccStatus(hostId, item); });
            }
        },
        error: function () {
            $("#status-" + hostId + "-" + idx).html("<span class='badge badge-error badge-sm'>Error</span>");
        },
        complete: function () { _setSpinner(hostId, false); }
    });
}

function checkHostAll(host, hostId) {
    $("#tbody-" + hostId + " tr").each(function () {
        var idx = this.id.split('-').pop();
        _setRowLoading(hostId, idx);
    });
    _setSpinner(hostId, true);
    return $.ajax({
        type: "POST",
        url:  "index.php?rand=" + Math.random(),
        data: { checkjson: host, acc_idx: -1 },
        dataType: "json",
        success: function (data) {
            if (data.error) {
                $("#tbody-" + hostId + " td[id^='status']").html("<span class='badge badge-warning badge-sm'>" + data.error + "</span>");
            } else {
                $.each(data.results, function (_, item) { _renderAccStatus(hostId, item); });
            }
        },
        error: function () {
            $("#tbody-" + hostId + " td[id^='status']").html("<span class='badge badge-error badge-sm'>Error</span>");
        },
        complete: function () { _setSpinner(hostId, false); }
    });
}

function checkAllHosts() {
    var cards = $("#checkall-container .card");
    var chain = $.Deferred().resolve().promise();
    cards.each(function () {
        var card   = $(this);
        var hostId = card.attr('id').replace('card-', '');
        var btn    = card.find('button[onclick^="checkHostAll"]');
        var host   = btn.attr('onclick').match(/checkHostAll\('([^']+)'/);
        if (!host) return;
        chain = chain.then(function () {
            return checkHostAll(host[1], hostId);
        });
    });
    return chain;
}

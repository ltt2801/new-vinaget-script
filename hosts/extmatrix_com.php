<?php

class dl_extmatrix_com extends Download
{

    public function CheckAcc($cookie)
    {
        if (!stristr($cookie, 'extm_sid')) {
            $data = $this->lib->curl("https://www.extmatrix.com/v2/", $cookie, "");
            $cook = $this->lib->GetCookies($data);
            $cookie = "{$cook} {$cookie}";
        }
        $data = $this->lib->curl("https://www.extmatrix.com/v2/account", $cookie, "");
        if (stristr($data, 'hidden max-w-32 truncate sm:inline')) {
            if (stristr($data, '>Premium until<')) {
                $expire = trim(strip_tags($this->lib->cut_str($data, '>Premium until</div>', '</div>')));
                return array(true, "Until " . $expire);
            } else if (stristr($data, '>Free account<')) {
                return array(false, "accfree");
            }
        }

        return array(false, "accinvalid");
    }

    public function Login($user, $pass)
    {
        $payload = json_encode([
            "login" => $user,
            "password" => $pass
        ]);
        $data = $this->lib->curl("https://www.extmatrix.com/v2/api/auth/login", "", $payload, 1, 1);
        $cookie = $this->lib->GetCookies($data);

        return array(true, $cookie);
    }

    public function Leech($url)
    {
        if (!preg_match('#/files/([a-zA-Z0-9]+)#i', $url, $match)) {
            return false;
        }
        $fileid = trim($match[1]);

        $data = $this->lib->curl($url, $this->lib->cookie, "", 1);
        $cook = $this->lib->GetCookies($data);

        $data = $this->lib->curl("https://www.extmatrix.com/v2/api/download/{$fileid}/go", "{$cook} {$this->lib->cookie}", "");
        if (stristr($data, '"code":"file_not_found"')) {
            $this->error("dead", true, false, 2);
        } else if ($this->isRedirect($data)) {
            return trim($this->redirect);
        }

        return false;
    }
}

/*
 * Open Source Project
 * New Vinaget by LTT
 * Version: 3.3 LTS
 * Extmatrix.com Download Plugin
 * Date: 26.10.2026
 */

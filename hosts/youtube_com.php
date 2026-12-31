<?php

/*
 * https://www.youtube.com/watch?v=ID         best mp4, merged with sound by ffmpeg (see config.php)
 *                                             without ffmpeg: 360p with sound if there is one, else the best mp4 without sound
 * https://www.youtube.com/watch?v=ID|audio   sound only (m4a)
 */
class dl_youtube_com extends Download
{
    public static function domains()
    {
        return array(
            'youtu.be',
        );
    }

    public function FreeLeech($url)
    {
        list($url, $type) = $this->linkpassword($url);

        if (!preg_match('@[?&]v=([\w-]{11})(?![\w-])@', $url, $match) && !preg_match('@^https?://[^/]+/(?:shorts/|embed/|live/|v/)?([\w-]{11})(?![\w-])@', $url, $match)) {
            $this->error("ytb_Error", true, false);
        }

        $id = $match[1];
        $audio = strtolower($type) == 'audio';
        $format = false;
        $note = '';
        $direct = !empty($this->lib->acc[$this->site]['direct']);
        $merge = !$audio && !$direct && $this->lib->has_ffmpeg();

        if (!$audio && !$merge) {
            if (!$direct) {
                $this->lib->reserved['notice'] = $this->lib->lang['ytb_noffmpeg'];
            }
            $data = $this->player($id, 3, array(
                'clientName' => 'ANDROID',
                'clientVersion' => '21.26.364',
                'androidSdkVersion' => 30,
                'osName' => 'Android',
                'osVersion' => '11',
            ), 'com.google.android.youtube/21.26.364 (Linux; U; Android 11) gzip');
            $format = $this->best($data, 'formats', 'video/mp4');
            $note = $format ? "[{$format['qualityLabel']}]" : '';
        }

        if (!$format) {
            $data = $this->player($id, 92, array(
                'clientName' => 'IOS_PRODUCER',
                'clientVersion' => '0.147.945',
                'deviceMake' => 'Apple',
                'deviceModel' => 'iPhone16,2',
                'osName' => 'iPhone',
                'osVersion' => '18.3.2.22D82',
            ), 'com.google.ios.youtubeproducer/0.147.945 (iPhone16,2; U; CPU iOS 18_3_2 like Mac OS X;)');
            $format = $this->best($data, 'adaptiveFormats', $audio ? 'audio/mp4' : 'video/mp4');
            if ($format && !$audio) {
                $sound = $merge ? $this->best($data, 'adaptiveFormats', 'audio/mp4') : false;
                if ($sound) {
                    $this->lib->reserved['audio'] = array(
                        'url' => urlencode($sound['url']),
                        'size' => (int) $sound['contentLength'],
                    );
                }
                if ($direct) {
                    $this->lib->reserved['notice'] = $this->lib->lang['ytb_direct'];
                }
                $note = "[{$format['qualityLabel']}" . ($sound ? "]" : " no sound]");
            }
        }

        if (!$format) {
            $this->error("ytb_Error", true, false);
            return false;
        }

        $title = str_replace(str_split('\\/:*?"<>|'), '_', trim($data['videoDetails']['title']));
        $this->lib->reserved['filename'] = trim("{$title} {$note}") . ($audio ? '.m4a' : '.mp4');

        return $format['url'];
    }

    private function player($id, $client_id, $client, $agent)
    {
        $client['hl'] = 'en';
        $post = json_encode(array(
            'context' => array('client' => $client),
            'videoId' => $id,
        ));

        $old_agent = $this->lib->UserAgent;
        $this->lib->UserAgent = $agent;
        $data = $this->lib->curl("https://www.youtube.com/youtubei/v1/player?prettyPrint=false", "", $post, 0, 1, 0, 0, array(
            "X-YouTube-Client-Name: {$client_id}",
            "X-YouTube-Client-Version: {$client['clientVersion']}",
        ));
        $this->lib->UserAgent = $old_agent;

        $json = json_decode($data, true);

        // private, removed, login or captcha required...
        if (isset($json['playabilityStatus']['status']) && $json['playabilityStatus']['status'] != 'OK') {
            $reason = isset($json['playabilityStatus']['reason']) ? $json['playabilityStatus']['reason'] : $json['playabilityStatus']['status'];
            $this->error(htmlspecialchars($reason), true, false);
        }

        return $json;
    }

    private function best($data, $list, $mime)
    {
        $best = false;
        if (isset($data['streamingData'][$list])) {
            foreach ($data['streamingData'][$list] as $format) {
                if (empty($format['url']) || strpos($format['mimeType'], $mime) !== 0) {
                    continue;
                }

                if (!$best || $this->score($format) > $this->score($best)) {
                    $best = $format;
                }
            }
        }

        return $best;
    }

    private function score($format)
    {
        return (isset($format['height']) ? $format['height'] : 0) * 1000000000 + $format['bitrate'];
    }
}

/*
 * Open Source Project
 * New Vinaget by LTT
 * Version: 3.3 LTS
 * Youtube.com Download Plugin
 * Date: 31.12.2026
 */

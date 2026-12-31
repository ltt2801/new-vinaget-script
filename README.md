*** CAUTION: From v25, file config.dat has been changed because of new config menu, please re-create it (including chmod 666 file) or clone new vinaget ***    
New Vinaget Script 3.3 LTS - Developed by LTT  
Worked with PHP 7. Required: php-curl, php-mbstring, php-openssl, mod_rewrite (apache)  
Referer from: https://github.com/giaythuytinh176/vinaget-script   
Contact email for request plugin updates [attach premium hosting account (if any)]: lethanhtuan2897@gmail.com  

######################################  
How to use:  
CHMOD the folder "data" to 777  
CHMOD file "data/account.dat" to 666.  
CHMOD file "data/config.dat" to 666.  
CHMOD file "data/cookie.dat" to 666.  
CHMOD file "data/online.dat" to 666.  
CHMOD file "data/log.txt" to 666.  
CHMOD file "data/datafile_descrypt.html" to 666.  
Password default: admin  
######################################  

## ffmpeg (optional, for YouTube HD)

YouTube keeps HD video and sound in 2 separate files, ffmpeg merges them into one mp4. Without ffmpeg the script still works, but YouTube links only give 360p with sound or HD without sound, and a warning is shown under the link. Requires PHP 7.4+ with `proc_open` enabled.

### Windows (WAMP, XAMPP)

1. Download `ffmpeg-release-essentials.zip` from https://www.gyan.dev/ffmpeg/builds/
2. Extract it to `C:\ffmpeg`, so that this file exists: `C:\ffmpeg\bin\ffmpeg.exe`
3. Open Start, type `environment variables`, choose **Edit the system environment variables**, then **Environment Variables**
4. In **System variables** (not User variables) select **Path**, **Edit**, **New**, enter `C:\ffmpeg\bin`, then press **OK** in all windows
5. Restart Windows, because Apache running as a service may keep the old PATH

### Linux

Debian / Ubuntu:

```
sudo apt install ffmpeg
```

Then restart the web server or php-fpm.

### Check

Open a new terminal, it must print the version:

```
ffmpeg -version
```

### Config

`config.php` uses ffmpeg from PATH by default:

```php
$ffmpeg = "ffmpeg";
```

If you can not change PATH, use the full path (it has to be set again after each update of the script):

```php
$ffmpeg = "C:/ffmpeg/bin/ffmpeg.exe"; // Windows
$ffmpeg = "/usr/bin/ffmpeg";          // Linux
```
  
Home page: http://vinaget.us  
Version: VinaGet 2.7.0 Final
  
Description:  
Vinaget is script generator premium link that allows you to download files instantly and at the best of your Internet speed.  
Vinaget is your personal proxy host protecting your real IP to download files hosted on hosters like RapidShare, bitshare.com , hotfile...  
You can now download files with full resume support from filehosts using download managers like IDM etc  
Vinaget is a Free Open Source, supported by a growing community.  
Code LeechViet by VinhNhaTrang  
Developed by ..:: [H] ::.., [FZ]  
  
Basic Features:  
Admin Panel  
Proxy Support  
Easy to get multi link and make list in one go.  
Fast download speed with vinaget script.  
Support downloads from more than 30 filehost  
Use Rewrite URL  
Make plugin independent of release (easy fix and update plugin)  
enable/disable all user can see list files.  
enable/disable other people can see your file in the list files  
enable/disable other people can download your file.  
enable/disable all user can use check account.  
enable/disable show link for cbox  
enable/disable check link 3x,porn...  
Multi password login  
Limit file size  
link checker  
3x, porn checker  
Account checker  
Donate Account  
Account Management  
Cookie Management  
Limit load file for 1 IP  
Limit file per mins  
Limit load file per time  
Auto del file per time  
Max total jobs in this host  
Max server load (linux)  

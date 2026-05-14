<?php

namespace App\Services;

class FtpConnect
{
    public static function upload($file, $slug)
    {
        $ftpConfig = config('filesystems.disks.ftp');

        $pathInfo = pathinfo($slug);
        $dirPath = $ftpConfig['root'] . ($pathInfo['dirname'] !== '.' ? '/' . $pathInfo['dirname'] : '');

        $conn = $ftpConfig['ssl']
            ? ftp_ssl_connect($ftpConfig['host'])
            : ftp_connect($ftpConfig['host']);

        if (!$conn) {
            die('FTP connect failed');
        }

        $login = ftp_login($conn, $ftpConfig['username'], $ftpConfig['password']);
        if (!$login) {
            die('FTP login failed');
        }

        ftp_pasv($conn, true);

        FtpConnect::ftpEnsureDir($conn, $dirPath);
        ftp_put($conn, $ftpConfig['root'] . $slug, $file, FTP_BINARY);

        @ftp_close($conn);
    }

    private static function ftpEnsureDir($conn, $path)
    {
        $parts = explode('/', trim($path, '/'));
        $current = '';

        foreach ($parts as $part) {
            $current .= '/' . $part;
            if (@ftp_chdir($conn, $current)) {
                ftp_chdir($conn, '/');
                continue;
            }

            if (!@ftp_mkdir($conn, $current)) {
                die("Не удалось создать директорию: $current");
            }
        }
    }

}

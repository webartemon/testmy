<?php

use App\Models\Post;
use Illuminate\Support\Facades\Http;


function downloadFile($file, $type = 'download', $method = 'music')
{

    try {

        $update = Post::where('slug', $file)->first();

        if ($update) {
            $type == 'play' ? $update->plays++ : $update->loads++;
            $update->save();
        } else {
            abort(404);
        }

        $settings = json_decode(file_get_contents(storage_path('app/settings.json')));

        $ftpUrl = $settings->url;
        $accessKey = $settings->key;
        $rootDir = $settings->local;

        $ip = request()->ip();
        $time = time();
        $signature = hash_hmac('sha256', $accessKey . $ip . $time, 'secret-key');

        $dataUrl = [
            'dir' => $rootDir,
            'file' => $update->filename,
            'name' => $update->artist . ' - ' . $update->title,
            'type' => $type,
            'lang' => '',
            'signature' => $signature,
            'ip' => $ip,
            'time' => time()
        ];

        $urlEncrypt = encryptUrl(json_encode($dataUrl), $accessKey);


        return response()->redirectTo($ftpUrl . '/' . rawurlencode($urlEncrypt), 302);

    } catch (DecryptException $e) {
        abort(403);
    }
}

function encryptUrl($data, $key)
{
    return openssl_encrypt($data, 'AES-256-CBC', $key, 0, substr($key, 0, 16));
}

function decryptUrl($data, $key)
{
    return openssl_decrypt($data, 'AES-256-CBC', $key, 0, substr($key, 0, 16));
}
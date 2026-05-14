<?php

namespace App\Services;

class CreateCover
{
    public static function create($item, $artist, $title = null, $type = 'music', $sizes = ['mini', 'big', 'mid'])
    {
        $storagePath = public_path();

        $image = new \claviska\SimpleImage();

        if($title != null){
            $name = $artist.'-'.$title;
        }else{
            $name = $artist;
        }

        foreach ($sizes as $size) {

            $uri = $storagePath . '/cover/' . $type . '/' . CreateCover::folder($name, $type, $size) . '/' . slug($name) . '_' . $size . '.webp';

            if ($size == 'mini') {
                $size_new = 60;
            } elseif ($size == 'mid') {
                $size_new = 90;
            } else {
                if($type != 'artists'){
                    $size_new = 250;
                }else{
                    $size_new = 150;
                }
            }
            $image
                ->fromFile($item)
                ->thumbnail($size_new, $size_new)
                ->toFile($uri, 'image/webp');

        }
        if (file_exists($uri)) {

            return $type != 'artists' ? '/cover/' . $type . '/' . CreateCover::folder($name, $type, $size) . '/' . slug($name) . '_' . $size . '.webp' : slug($name) . '.webp';
        }

        return false;
    }

    private static function folder($name, $type = 'music', $size)
    {
        $folder = slug($name);
        $publicPath = public_path();

        $path = "$publicPath/cover/$type/$folder";
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }

        return $folder;
    }
}

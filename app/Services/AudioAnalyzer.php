<?php

namespace App\Services;

class AudioAnalyzer
{
    public static function writeTags(string $filePath, array $tags): bool|string
    {
        require_once base_path('vendor/james-heinrich/getid3/getid3/getid3.php');
        require_once base_path('vendor/james-heinrich/getid3/getid3/write.php');

        $tagwriter = new \getid3_writetags;
        $tagwriter->filename = $filePath;
        $tagwriter->tagformats = ['id3v2.3'];
        $tagwriter->overwrite_tags = true;
        $tagwriter->remove_other_tags = false;
        $tagwriter->tag_encoding = 'UTF-8';
        $tagwriter->tag_data = $tags;

        if ($tagwriter->WriteTags()) {
            return true;
        }

        return implode("\n", $tagwriter->errors);
    }

    public static function analyze(string $filePath): array
    {
        require_once base_path('vendor/james-heinrich/getid3/getid3/getid3.php');

        $getID3 = new \getID3;
        return $getID3->analyze($filePath);
    }

    public static function analyzeTags(string $filePath, string $type = 'array'): array
    {
        //AudioAnalyzer::analyze($file, 'tags')
        require_once base_path('vendor/james-heinrich/getid3/getid3/getid3.php');

        $getID3 = new \getID3;
        $info = $getID3->analyze($filePath);

        $imageData = $mime = null;

        if($type == 'tags') {
            if (!empty($info['id3v2']['APIC'][0]['data'])) {
                $imageData = $info['id3v2']['APIC'][0]['data'] ?? '';
                $mime = $info['id3v2']['APIC'][0]['mime'] ?? 'image/jpeg';
            }

            return [
                'filename' => $info['filename'] ?? str_replace('uploads/', '', $filePath),
                'title' => $info['tags']['id3v2']['title'][0] ?? '',
                'artist' => $info['tags']['id3v2']['artist'][0] ?? '',
                'duration' => $info['playtime_string'] ?? '00:00',
                'bitrate' => isset($info['bitrate']) ? (int)number_format(round($info['bitrate'] / 1000), 0, '.', '') : 128,
                'size' => file_exists($filePath) ? filesize($filePath) : 0,
                'year' => $info['tags']['id3v2']['year'][0] ?? $info['tags']['id3v1']['year'][0] ?? $info['tags']['quicktime']['creation_date'][0] ?? null,
                'cover' => $imageData,
                'mime' => $mime,
            ];
        }else{
            return $info;
        }
    }

    public static function info(string $file)
    {

        $info = AudioAnalyzer::analyze($file);

        $title = $info['tags']['id3v2']['title'][0] ?? '';
        $artist = $info['tags']['id3v2']['artist'][0] ?? '';

        $duration = $info['playtime_string'] ?? '00:00';
        $bitrate = isset($info['bitrate']) ? (int)number_format(round($info['bitrate'] / 1000), 0, '.', '') : 128;
        $size = file_exists($file) ? filesize($file) : 0;
        $year = $info['tags']['id3v2']['year'][0]
            ?? $info['tags']['id3v1']['year'][0]
            ?? $info['tags']['quicktime']['creation_date'][0]
            ?? null;


        if ($year && preg_match('/^\d{4}$/', $year)) {
            $fullDate = $year . '-01-01';
        } elseif ($year && preg_match('/^\d{4}-\d{2}-\d{2}$/', $year)) {
            $fullDate = $year;
        } else {
            $fullDate = null;
        }

        $imageData = null;
        $mime = null;
        if (!empty($info['id3v2']['APIC'][0]['data'])) {
            $imageData = $info['id3v2']['APIC'][0]['data'] ?? null;
            $mime = $info['id3v2']['APIC'][0]['image_mime'] ?? null;
        }

        return [
            'file' => $file,
            'title' => clearTitle($title),
            'artist' => clearArtist($artist),
            'duration' => $duration,
            'bitrate' => $bitrate,
            'size' => $size,
            'year' => $fullDate,
            'cover' => $imageData,
            'mime' => $mime,
        ];
    }
    public static function updateTags($arr, $imagePath = false)
    {
        if (!$imagePath) {
            $imagePath = public_path('/images/default.webp');
        }

        $imageData = file_get_contents($imagePath);
        $imageMime = mime_content_type($imagePath);

        return AudioAnalyzer::writeTags($arr['file'], [
            'title' => [$arr['title']],
            'artist' => [$arr['artist']],
            'year' => [''],
            'album' => [''],
            'comment' => [''],
            'attached_picture' => [[
                'encodingid' => 0,
                'data' => $imageData,
                'picturetypeid' => 3,
                'description' => 'cover',
                'mime' => $imageMime,
            ]],
        ]);

    }
}

<?php

namespace App\Console\Commands;

use App\Models\Artist;
use App\Models\Genre;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Console\Command;
use Spatie\Sitemap\SitemapGenerator;
use Spatie\Sitemap\SitemapIndex;
use Spatie\Sitemap\Tags\Url;

class SitemapMake extends Command
{
    protected $signature = 'sitemap:generate';

    private $routeList = ['web.home', 'web.artists', 'web.genres'];

    public function handle()
    {
        $baseDomain = config('app.domain');

        $tags = $this->songList();
        $maxTagsPerSitemap = 5000;
        $tagGroups = array_chunk($tags, $maxTagsPerSitemap);

        foreach ($tagGroups as $index => $tagGroup) {
            $sitemapFileName = "sitemap/sitemap_$index.xml";
            $sitemap = SitemapGenerator::create($baseDomain)->getSitemap();

            foreach ($tagGroup as $tag) {
                $url = Url::create($tag);
                $sitemap->add($url);
            }

            $sitemap->writeToFile(public_path($sitemapFileName));
        }

        $sitemapIndex = SitemapIndex::create();

        foreach ($tagGroups as $index => $tagGroup) {
            $sitemapFileName = "sitemap/sitemap_$index.xml";
            $sitemapUrl = rtrim(url($sitemapFileName), '/');

            $sitemapIndex->add($sitemapUrl, now());
        }

        $sitemapIndex->writeToFile(public_path('sitemap/sitemap.xml'));
    }

    public function songList()
    {
        $list_urls = [];

        if (count($this->routeList) > 0) {
            foreach ($this->routeList as $row) {
                array_push($list_urls, route($row));
            }
        }

        foreach (Genre::all() as $row) {
            array_push($list_urls, route('view.genre', $row['slug']));
        }

        foreach (Post::where('published', 1)->get() as $row) {
            array_push($list_urls,  route('web.music', $row['slug']));
        }

        foreach (Artist::withCount('songs')->having('songs_count', '>=', 3)->get() as $row) {
            array_push($list_urls, route('view.artist', $row['slug']));
        }
        foreach (Page::all() as $row) {
            array_push($list_urls, route($row['route']));
        }

        return $list_urls;
    }
}

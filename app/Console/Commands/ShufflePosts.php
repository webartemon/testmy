<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Post;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon; // Добавлено для работы с датами

class ShufflePosts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'posts:shuffle';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Shuffles posts and related data into new tables (posts2, artist_post2, genre_post2, page_post2).';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting post shuffling process...');

        DB::beginTransaction();

        try {
            // Clear existing data in new tables
            DB::table('posts2')->truncate();
            DB::table('artist_post2')->truncate();
            DB::table('genre_post2')->truncate();
            DB::table('page_post2')->truncate();
            $this->info('Cleared data from posts2, artist_post2, genre_post2, page_post2.');

            // Get all posts and shuffle them
            $originalPosts = Post::all()->shuffle();
            $this->info('Shuffled original posts.');

            $oldToNewPostIdMap = [];

            $startDate = Carbon::create(2026, 1, 2, 0, 0, 0); // Начальная дата 02.01.2026

            foreach ($originalPosts as $originalPost) {
                try {
                    // Generate random dates
                    $randomDays = rand(0, 365 * 2); // До 2 лет после startDate
                    $randomHours = rand(0, 23);
                    $randomMinutes = rand(0, 59);
                    $randomSeconds = rand(0, 59);

                    $createdAt = $startDate->copy()
                                           ->addDays($randomDays)
                                           ->addHours($randomHours)
                                           ->addMinutes($randomMinutes)
                                           ->addSeconds($randomSeconds);
                    $updatedAt = $createdAt->copy()->addMinutes(rand(0, 60)); // updated_at позже created_at




                    // Create a new post in posts2
                    $newPost = DB::table('posts2')->insertGetId([
                        'slug' => $originalPost->slug,
                        'artist' => $originalPost->artist ?? null,
                        'title' => $originalPost->title ?? null,
                        'filename' => $originalPost->filename ?? null,
                        'bitrate' => $originalPost->bitrate ?? 128,
                        'size' => $originalPost->size ?? 0,
                        'duration' => $originalPost->duration ?? '00:00',
                        'cover' => $originalPost->cover ?? 'no',
                        'views' => $originalPost->views ?? 0,
                        'loads' => $originalPost->loads ?? 0,
                        'plays' => $originalPost->plays ?? 0,
                        'year' => $originalPost->year ?? null,
                        'rating' => $originalPost->rating ?? '3',
                        'golos' => $originalPost->golos ?? 1,
                        'blocked_countries' => $originalPost->blocked_countries ?? null,
                        'noindex' => $originalPost->noindex ?? 0,
                        'published' => $originalPost->published ?? 1,
                        'popularity' => $originalPost->popularity ?? 1,
                        'aid' => $originalPost->aid ?? null,
                        'created_at' => $createdAt,
                        'updated_at' => $updatedAt,
                        'batch' => $originalPost->batch ?? null,
                    ]);
                    $oldToNewPostIdMap[$originalPost->id] = $newPost;
                } catch (\Exception $e) {
                    $this->error("Error processing post ID: {$originalPost->id} (Title: {$originalPost->title}). Error: " . $e->getMessage());
                    // Rethrow to trigger the main catch block and rollback
                    throw $e;
                }
            }
            $this->info('Copied and shuffled posts into posts2.');

            // Copy related data
            foreach ($oldToNewPostIdMap as $oldPostId => $newPostId) {
                // Artists
                $artistRelations = DB::table('artist_post')->where('post_id', $oldPostId)->get();
                foreach ($artistRelations as $relation) {
                    DB::table('artist_post2')->insert([
                        'post_id' => $newPostId,
                        'artist_id' => $relation->artist_id,
                    ]);
                }

                // Genres
                $genreRelations = DB::table('genre_post')->where('post_id', $oldPostId)->get();
                foreach ($genreRelations as $relation) {
                    DB::table('genre_post2')->insert([
                        'post_id' => $newPostId,
                        'genre_id' => $relation->genre_id,
                        'positions' => $relation->positions ?? null,
                    ]);
                }

                // Pages
                $pageRelations = DB::table('page_post')->where('post_id', $oldPostId)->get();
                foreach ($pageRelations as $relation) {
                    DB::table('page_post2')->insert([
                        'post_id' => $newPostId,
                        'page_id' => $relation->page_id,
                        'positions' => $relation->positions ?? null,
                    ]);
                }
            }
            $this->info('Copied related data into artist_post2, genre_post2, page_post2.');

            DB::commit();
            $this->info('Post shuffling completed successfully!');
        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            $this->error('An error occurred during post shuffling: ' . $e->getMessage());
        }
    }
}

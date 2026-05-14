<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Post extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $appends = ['related_artists'];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

    }

    public function getSourceAttribute()
    {
        return $this->getTable();
    }

    public function related()
    {
        return $this->belongsToMany(Post::class);
    }

    public function categorySync(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function artistSync(): BelongsToMany
    {
        //$song->artistSync()->syncWithoutDetaching([1,2]); //Передавать ID артистов
        return $this->belongsToMany(Artist::class);
    }

    public function pageSync(): BelongsToMany
    {
        return $this->belongsToMany(Page::class)->withPivot('positions');
    }

    public function genreSync(): BelongsToMany
    {
        //$song->genreSync()->syncWithoutDetaching([1, 2, 3]); //Передавать ID жанров
        return $this->belongsToMany(Genre::class)->withPivot('positions');
    }

    public function ArtistListSlug(): BelongsToMany
    {
        //$song->artistListSlug()->get()
        return $this->belongsToMany(Artist::class);
    }
    public function PageListSlug(): BelongsToMany
    {
        //$song->CategoryListSlug()->get()
        return $this->belongsToMany(Page::class);
    }
    public function CategoryListSlug(): BelongsToMany
    {
        //$song->CategoryListSlug()->get()
        return $this->belongsToMany(Category::class);
    }

    public function GenreListSlug(): BelongsToMany
    {
        //$song->GenreListSlug()->get()
        return $this->belongsToMany(Genre::class);
    }

    public function likes()
    {
        return $this->hasMany(PostLike::class);
    }

    public function likedByUser($userId)
    {
        return $this->likes()->where('user_id', $userId)->exists();
    }

    public function likesCount()
    {
        return $this->likes()->count();
    }
    public function artists()
    {

        return $this->belongsToMany(
            Artist::class,
            'artist_post',
            'post_id',
            'artist_id'
        )->select('artists.id', 'slug', 'name');
    }

    public function getRelatedArtistsAttribute()
    {
        if (!$this->relationLoaded('artists')) {
            $this->load('artists');
        }

        return $this->artists->map(function ($artist) {
            return [
                'slug' => $artist->slug,
                'name' => $artist->name,
            ];
        })->toArray();
    }

}

@extends('layouts.app')

@if(!request('sort'))
    @section('title', $artist->name.' - слушать песни онлайн и скачать музыку mp3 бесплатно | '.config('app.name'))
    @section('description', 'Полная дискография '.$artist->name.'. На нашем сайте вы можете слушать музыку онлайн и скачать mp3 песни кумира бесплатно в хорошем качестве.')

    @php
        $h1 = $artist->name;
    @endphp
@endif
@if(request('sort') == 'popularity')
    @section('title', 'учшие песни '.$artist->name.': скачать музыку бесплатно, слушать онлайн')
    @section('description', 'Золотые хиты и самые популярные песни артиста '.$artist->name.'. Включайте плеер, чтобы слушать онлайн, или успейте скачать mp3 бесплатно.')
    @php
        $h1 = $artist->name.' - самые популярные песни';
    @endphp
@endif
@if(request('sort') == 'name')
    @section('title', 'Песни '.$artist->name.' по алфавиту: скачать mp3 бесплатно и слушать онлайн')
    @section('description', 'Все треки исполнителя '.$artist->name.' в удобном алфавитном порядке. Ищите песню по названию, чтобы скачать музыку бесплатно или слушать онлайн.')

    @php
        $h1 = $artist->name.' - все песни по алфавиту';
    @endphp
@endif

@php
    $cover = getCover($artist, 'artists', 'big');
@endphp

@section('content')
    <div class="page on" id="page-cat">
        <div class="p-cat p-artist">

            <div class="back-btn">
                @include('layouts.breadcrumbs')
            </div>
            <div class="cat-hero">
                <div class="cat-icon-wrap" style="background-image: url({{ $cover }})"></div>
                <div>
                    <h1 class="cat-h">{!! $h1 !!}</h1>
                    <div class="cat-sub">Все песни и треки исполнителя</div>
                    <div class="cat-counters">
                        <div class="cat-cnt"><i class="ti ti-music"></i> {{ $artist->songs()->count() }} {{ plural_form($artist->songs()->count(), ['трек', 'трека', 'треков']) }}</div>
                        <div class="cat-cnt"><i class="ti ti-mood-smile"></i> {{ $artist->songs()->sum('views') }}  {{ plural_form($artist->songs()->sum('views'), ['прослушивания', 'прослушивания', 'прослушиваний']) }}</div>
                    </div>
                    <button class="btn-accent" id="start-playlist-btn"
                            data-target-id="{{ (isset($tracks[0]['id']) ? $tracks[0]['id'] : null) }}">
                        <span class="icons icon-play"></span>
                        Слушать
                    </button>
                </div>
            </div>

            <div class="cat-filters">
                <a class="cf{{ (!request('sort') ? ' active' : null) }}" href="{{ route('view.artist', $artist->slug) }}">Сначала
                    новые</a>
                <a class="cf{{ (request('sort') == 'popularity' ? ' active' : null) }}"
                   href="{{ route('view.artist.sort', ['url' => $artist->slug, 'sort' => 'popularity']) }}">По популярности</a>
                <a class="cf{{ (request('sort') == 'name' ? ' active' : null) }}"
                   href="{{ route('view.artist.sort', ['url' => $artist->slug, 'sort' => 'name']) }}">По названию</a>
            </div>

            <div class="sec-hd">
                <div class="sec-title">Все треки</div>
            </div>
            <div class="track-list">
                @include('layouts.tracks', ['tracks' => $tracks])
            </div>

            {{ $tracks->links('layouts.pagination') }}


            <div class="sec-hd">
                <div class="sec-title">Похожие исполнители</div>
                <a href="{{ route('web.artists') }}" class="sec-all">Показать все →</a>
            </div>

            <div class="artists-row">
                @include('layouts.swiper-home', ['results' => $relatedArtist, 'type' => 'artists', 'route' => 'view.artist'])
            </div>
        </div>
    </div>
@endsection

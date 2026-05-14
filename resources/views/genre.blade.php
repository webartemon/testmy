@extends('layouts.app')

@if(!request('sort'))
    @section('title', $genre->h1.' -  скачать mp3 бесплатно и слушать онлайн')
    @section('description', 'Отличная '.$genre->name.' музыка для вашего плейлиста. Включайте плеер, чтобы слушать новинки онлайн, или успейте скачать mp3 бесплатно в хорошем качестве.')
    @php($h1 =$genre->h1)
@endif
@if(request('sort') == 'popularity')
    @section('title', 'Популярная '.$genre->name.' музыка: слушать топ онлайн, скачать mp3')
    @section('description', 'Самые рейтинговые хиты в жанре '.$genre->name.'. Включайте топовые треки, чтобы слушать музыку онлайн или скачать песни mp3 бесплатно на устройство.')
    @php($h1 =$genre->name.' - популярные хиты')
@endif
@if(request('sort') == 'name')
    @section('title', 'Музыка '.$genre->name.' по алфавиту: скачать бесплатно mp3, слушать онлайн')
    @section('description', 'Алфавитный указатель песен в жанре '.$genre->name.'. Быстрый поиск композиций, чтобы слушать музыку онлайн и без проблем скачать mp3 бесплатно.')
    @php($h1 = $genre->name.' по алфавиту')
@endif

@section('content')
    <div class="page on" id="page-cat">
        <div class="p-genre">

            <div class="back-btn">
                @include('layouts.breadcrumbs')
            </div>
            <div class="gn-hero">
                <div class="gn-icon-big" style="background:#dddcfc"><i class="{{ $genre->icons }}"
                                                                       style="color:#534AB7;font-size:40px"></i></div>
                <div>
                    <h1 class="gn-title">{!! $h1 !!}</h1>
                    <div class="gn-desc">{{ $genre->mini_text }}</div>
                    <div class="cat-counters">
                        <div class="gn-desc"><i
                                    class="ti ti-music"></i> {{ $genre->songs()->count() }} {{ plural_form($genre->songs()->count(), ['трек', 'трека', 'треков']) }}
                        </div>
                        <div class="gn-desc"><i
                                    class="ti ti-mood-smile"></i> {{ $genre->songs()->sum('views') }}  {{ plural_form($genre->songs()->sum('views'), ['прослушивания', 'прослушивания', 'прослушиваний']) }}
                        </div>
                    </div>
                    <button class="btn-accent" id="start-playlist-btn"
                            data-target-id="{{ (isset($tracks[0]['id']) ? $tracks[0]['id'] : null) }}">
                        <span class="icons icon-play"></span>
                        Слушать
                    </button>
                </div>
            </div>

            <div class="cat-filters">
                <a class="cf{{ (!request('sort') ? ' active' : null) }}" href="{{ route('view.genre', $genre->slug) }}">Сначала
                    новые</a>
                <a class="cf{{ (request('sort') == 'popularity' ? ' active' : null) }}"
                   href="{{ route('view.genre.sort', ['url' => $genre->slug, 'sort' => 'popularity']) }}">По
                    популярности</a>
                <a class="cf{{ (request('sort') == 'name' ? ' active' : null) }}"
                   href="{{ route('view.genre.sort', ['url' => $genre->slug, 'sort' => 'name']) }}">По названию</a>
            </div>

            <div class="sec-hd">
                <div class="sec-title">Все треки</div>
            </div>
            <div class="track-list">
                @include('layouts.tracks', ['tracks' => $tracks])
            </div>

            {{ $tracks->links('layouts.pagination') }}


            <div class="sec-hd">
                <div class="sec-title">Другие жанры</div>
                <a href="{{ route('web.genres') }}" class="sec-all">Показать все →</a>
            </div>

            <div class="gn-subgenres">
                @foreach($relatedGenre as $related)
                    <a class="sg-card" href="{{ route('view.genre', $related->slug) }}">
                        <div class="sg-dot-icon" style="background:var(--purple-l)">
                            <i class="{{ $related->icons }}" style="color:var(--purple)"></i>
                        </div>
                        <div>
                            <div class="sg-name">{{ $related->name }}</div>
                            <div class="sg-cnt">{{ $related->songs_count }} {{ plural_form($related->songs_count, ['трек', 'трека', 'треков']) }}</div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="seo-description">
                <div class="seo-container">
                    <div class="seo-content">
                        @if(!request('sort'))
                            {!! $genre->seo_text !!}
                        @endif
                        @if(request('sort') == 'popularity')
                            <h2>Топ прослушиваемых треков в жанре</h2>

                            <p>Только стопроцентные бэнгеры! Это самая популярная <strong>{{$genre->name}}
                                    музыка</strong>,
                                которая лидирует по количеству прослушиваний. Включайте топ-чарт, чтобы <strong>слушать
                                    музыку онлайн</strong>, и не забудьте <strong>скачать mp3 бесплатно</strong> для
                                офлайн-прослушивания.</p>
                        @endif
                        @if(request('sort') == 'name')
                            <h2>Полный список песен от А до Я</h2>

                            <p>Вся <strong>{{$genre->name}} музыка</strong> аккуратно выстроена по алфавиту. Если вы
                                помните
                                название искомого трека, найти его от А до Я не составит труда. Вы можете комфортно
                                <strong>слушать
                                    музыку онлайн</strong> или сразу <strong>скачать mp3 бесплатно</strong> на свой
                                телефон.
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

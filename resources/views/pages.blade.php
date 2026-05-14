@extends('layouts.app')
@if(!request('sort'))
    @section('title', $page->meta_title)
    @section('description', $page->meta_description)

    @php
        $h1 = $page->h1;
    @endphp
@endif
@if(request('sort') == 'date')
    @section('title', $page->name.' по дате: скачать mp3 бесплатно и слушать онлайн')
    @section('description', 'Каталог музыки «'.$page->name.'» (сортировка: по дате). Вы можете слушать музыку онлайн в хорошем качестве или быстро скачать mp3 треки бесплатно.')

    @php
        $h1 = $page->h1;
    @endphp
@endif
@if(request('sort') == 'popularity')
    @section('title', $page->name.' по популярности: скачать mp3 бесплатно и слушать онлайн')
    @section('description', 'Каталог музыки «'.$page->name.'» (сортировка: по дате). Вы можете слушать музыку онлайн в хорошем качестве или быстро скачать mp3 треки бесплатно.')
    @php
        $h1 = $page->h1.' <span class="tk-badge" style="background:var(--purple-l);color:#534AB7">По популярности</span>';
    @endphp
@endif
@if(request('sort') == 'name')
    @section('title', $page->name.' по названию: скачать mp3 бесплатно и слушать онлайн')
    @section('description', 'Каталог музыки «'.$page->name.'» (сортировка: по названию). Вы можете слушать музыку онлайн в хорошем качестве или быстро скачать mp3 треки бесплатно.')
    @php
        $h1 = $page->h1.' <span class="tk-badge">По названию</span>';
    @endphp
@endif

@section('content')
    <div class="page on" id="page-cat">
        <div class="p-cat">
            <div class="back-btn">
                @include('layouts.breadcrumbs')
            </div>
            <div class="cat-hero">
                <div class="cat-icon-wrap"><i class="{{ $page->icons }}"></i></div>
                <div>
                    <h1 class="cat-h">{!! $h1 !!}</h1>
                    <div class="cat-sub">{{ $page->mini_text }}</div>
                    <div class="cat-counters">
                        <div class="cat-cnt"><i class="ti ti-music"></i> {{ $page->songs()->count() }} {{ plural_form($page->songs()->count(), ['трек', 'трека', 'треков']) }}</div>
                        <div class="cat-cnt"><i class="ti ti-mood-smile"></i> {{ $page->songs()->sum('views') }}  {{ plural_form($page->songs()->sum('views'), ['прослушивания', 'прослушивания', 'прослушиваний']) }}</div>
                    </div>
                    <button class="btn-accent" id="start-playlist-btn"
                            data-target-id="{{ (isset($tracks[0]['id']) ? $tracks[0]['id'] : null) }}">
                        <span class="icons icon-play"></span>
                        Слушать
                    </button>
                </div>
            </div>

            <div class="cat-filters">
                @if($page->route == 'web.news')
                    <div class="sort-bar">
                        <a class="cf{{ (!request('sort') ? ' active' : null) }}" href="{{ route($page->route) }}">Сначала
                            новые</a>
                        <a class="cf{{ (request('sort') == 'popularity' ? ' active' : null) }}"
                           href="{{ route($page->route.'.sort', 'popularity') }}">По популярности</a>
                        <a class="cf{{ (request('sort') == 'name' ? ' active' : null) }}"
                           href="{{ route($page->route.'.sort', 'name') }}">По названию</a>
                    </div>
                @elseif($page->route == 'web.populars')
                    <div class="sort-bar">
                        <a class="cf{{ (!request('sort') ? ' active' : null) }}" href="{{ route($page->route) }}">По
                            популярности</a>
                        <a class="cf{{ (request('sort') == 'date' ? ' active' : null) }}"
                           href="{{ route($page->route.'.sort', 'date') }}">Сначала
                            новые</a>
                        <a class="cf{{ (request('sort') == 'name' ? ' active' : null) }}"
                           href="{{ route($page->route.'.sort', 'name') }}">По названию</a>
                    </div>
                @else
                    <div class="sort-bar">
                        <a class="cf{{ (!request('sort') ? ' active' : null) }}" href="{{ route($page->route) }}">Сначала
                            новые</a>
                        <a class="cf{{ (request('sort') == 'popularity' ? ' active' : null) }}"
                           href="{{ route($page->route.'.sort', 'popularity') }}">По популярности</a>
                        <a class="cf{{ (request('sort') == 'name' ? ' active' : null) }}"
                           href="{{ route($page->route.'.sort', 'name') }}">По названию</a>
                    </div>
                @endif
            </div>

            <div class="sec-hd">
                <div class="sec-title">Все треки</div>
            </div>
            <div class="track-list">
                @include('layouts.tracks', ['tracks' => $tracks])
            </div>

            {{ $tracks->links('layouts.pagination') }}

            @if(!request('sort'))
                <section class="seo-description">
                    <div class="seo-container">
                        <h2 class="seo-title">{{ $page->h2 }}</h2>

                        <div class="seo-content">
                            <p>
                                {!! $page->seo_text !!}
                            </p>
                        </div>
                    </div>
                </section>
            @endif
        </div>
    </div>
@endsection

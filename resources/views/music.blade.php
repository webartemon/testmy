@extends('layouts.app')
@section('title', $track->artist .' - '. $track->title.': скачать песню mp3 бесплатно и слушать онлайн')
@section('description', 'Песня '.$track->artist .' - '. $track->title.'. Предлагаем слушать музыку онлайн в хорошем качестве без рекламы или скачать mp3 трек бесплатно на мобильный телефон.')

@php
    $cover = getCover($track, 'music', 'big');
@endphp

@if($track->noindex == 1)
    @section('noindex', true)
@endif

@if($track->canonical != '')
    @section('canonical', route('web.music', $track->canonical))
@endif

@if($cover)
    @section('og_image', url($cover))
@endif

@section('content')
    <div class="page on" id="page-music">
        <div class="p-music">

            <div class="back-btn">
                @include('layouts.breadcrumbs')
            </div>

            <div class="tk-hero">
                <div class="tk-cover" style="background-image: url({{ $cover }})"></div>
                <div class="tk-meta">
                    <div class="tk-title">{!! implode(' & ', $list['artists']) !!}</div>
                    <div class="tk-artist-line">{{ $track->title }}</div>
                    <div class="tk-stats">
                        <div class="tk-stat"><i class="ti ti-headphones"></i> {{ $track->plays }} <span>прослушиваний</span></div>
                        <div class="tk-stat"><i class="ti ti-volume"></i> {{ $track->bitrate }} kbps</div>
                        <div class="tk-stat"><i class="ti ti-download"></i> {{ $track->loads }} скачали</div>
                        <div class="tk-stat"><i class="ti ti-clock"></i> {{ $track->duration }}</div>
                    </div>
                    <div class="tk-btns track" data-base-artist="{{ $track->artist }}"
                         data-base-title="{{ $track->title }}"
                         data-base-cover="{{ $cover }}"
                         data-base-url="{{ route('web.music', $track->slug) }}"
                         data-base-file="{{ route('music.play', $track->slug) }}" data-id="{{ $track->id }}"
                         id="{{ $track->id }}"
                         data-base-duration="{{ $track->duration }}"
                         data-base-file="{{ route('music.play', $track->slug) }}"
                         data-id="{{ $track->id }}">
                        <div class="btn-accent play-btn">
                            <span class="icons icon-play"></span>
                            Слушать
                        </div>
                        <a class="btn-outline noajax" href="{{ route('music.download', $track->slug) }}"><i
                                    class="ti ti-download"></i> Скачать</a>
                        <button class="btn-outline add-favorite" title="В избранное" data-id="{{ $track->id }}"><i
                                    class="ti ti-heart"></i> Избранное
                        </button>
                    </div>

                    <div class="tags">
                        {!! optional($page)->id ? '<a class="tk-badge" href="'.route($page->route).'">'.$page->name.'</a>' : null !!}
                        @forelse($genres as $genre)
                            <a class="tk-badge" href="{{ route('view.genre', $genre->slug) }}">{{ $genre->name }}</a>
                        @empty
                        @endforelse

                    </div>
                </div>
            </div>

            <div class="track-desc">
                <p>Вы находитесь на странице хита <strong>{{ $track->title }} - {{ $track->artist }}</strong>. Наш
                    плеер позволяет
                    <strong>слушать музыку онлайн</strong> в оригинальном студийном качестве (320 kbps). Хотите
                    забрать аудио себе? Нажмите на кнопку ниже, чтобы <strong>скачать mp3 бесплатно</strong> на
                    телефон без долгой регистрации. С нами невероятно удобно пополнять плейлисты и <strong>скачать
                        музыку</strong> в пару кликов!</p>

                @include('layouts.share', ['title' => $track->artist .' - '. $track->title.': скачать песню mp3 бесплатно и слушать онлайн'])
            </div>

            @if(count($list['related_artists']) >= 3)
                <div class="sec-hd">
                    <div class="sec-title">Треки исполнителя</div>
                    <a href="{{$list['slug'] }}" class="sec-all">Все треки →</a>
                </div>

                <div class="track-list">
                    @include('layouts.tracks', ['tracks' => $list['related_artists'], 'image' => false])
                </div>
            @endif

            <div class="sec-hd">
                <div class="sec-title">Рекомендуемые композиции</div>
            </div>

            <div class="track-list">
                @include('layouts.tracks', ['tracks' => $relatedSongs, 'image' => false])
            </div>

        </div>
    </div>
@endsection

@extends('layouts.app')
@section('title', 'Скачать музыку в mp3 бесплатно - Слушать песни онлайн в хорошем качестве | '.config('app.name'))
@section('description', 'Крупнейший музыкальный портал для меломанов. Предлагаем слушать музыку онлайн и скачать mp3 бесплатно. Наслаждайтесь новинками музыки 2026 без регистрации.')

@section('content')
    <div class="page on" id="page-home">
        <div class="p-home">

            <div class="banner">
                <div class="banner-icon"><i class="ti ti-playlist"></i></div>
                <div class="banner-info">
                    <div class="banner-tag"><i class="ti ti-bolt" style="font-size:11px;vertical-align:-1px"></i>
                        Подборка недели
                    </div>
                    <div class="banner-title">Весенний дрейф</div>
                    <div class="banner-sub">Лучшие новинки 2026 года. Инди, электроника и лёгкий джаз для любого настроения</div>
                </div>
                <a href="{{ route('web.news') }}" class="btn-accent"><i class="ti ti-player-play"
                                                                        style="font-size:15px"></i> Слушать</a>
            </div>

            <div class="sec-hd">
                <div class="sec-title">Топ артисты</div>
                <a class="sec-all" href="{{ route('web.artists') }}">Все →</a>
            </div>
            <div class="artists-row">
                @include('layouts.swiper-home', ['results' => $artists, 'type' => 'artists', 'route' => 'view.artist'])
            </div>

            <div class="sec-hd">
                <div class="sec-title">Жанры</div>
                <a href="{{ route('web.genres') }}" class="sec-all">Все →</a>
            </div>
            <div class="genres-grid home-genres">
                @foreach($genres as $genre)
                    <a href="{{ route('view.genre', $genre->slug) }}" class="g-card">
                        <div class="g-card-icon"><i class="{{ $genre->icons }}"></i></div>
                        <div class="g-card-name">{{ $genre->name }}</div>
                        <div class="g-card-count">{{ $genre->songs_count }} {{ plural_form($genre->songs_count, ['трек', 'трека', 'треков']) }}</div>
                    </a>
                @endforeach
            </div>

            <div class="sec-hd">
                <div class="sec-title">Популярные треки</div>
                <a href="{{ route('web.populars') }}" class="sec-all">Все треки →</a>
            </div>
            <div class="track-list">
                @include('layouts.tracks', ['tracks' => $tracks])
            </div>

            <div class="seo-description">
                <div class="seo-container">
                    <h1 class="seo-title">Скачать музыку в mp3 и слушать песни онлайн</h1>

                    <div class="seo-content">
                        <p>Рады приветствовать вас на нашем сервисе! Здесь каждый ценитель качественного звука сможет
                            <strong>скачать музыку бесплатно</strong> и насладиться любимыми треками. Наша огромная
                            медиатека включает всё: от легендарных ретро-шлягеров до самых горячих хитов 2026 года.</p>
                        <p>Почему пользователи выбирают нас:</p>
                        <ul>
                            <li>Моментальная загрузка — вы можете <strong>скачать mp3 бесплатно</strong> на телефон без
                                ожидания.
                            </li>
                            <li>Круглосуточный доступ — чтобы <strong>слушать музыку онлайн</strong>, не нужно покупать
                                подписку.
                            </li>
                            <li>Только чистое звучание — сохраняйте <strong>mp3 песни</strong> в высочайшем качестве 320
                                kbps.
                            </li>
                        </ul>
                        <p>Больше никаких скрытых условий. Наш сайт позволяет <strong>скачать музыку без
                                регистрации</strong>, формировать собственные плейлисты и всегда быть на одной волне с
                            мировыми музыкальными трендами. Начните слушать прямо сейчас!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

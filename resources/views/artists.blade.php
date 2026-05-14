@extends('layouts.app')
@if(!request('sort'))
    @section('title', 'Исполнители песен: скачать музыку бесплатно и слушать онлайн mp3 | '.config('app.name'))
    @section('description', 'Огромная база мировых и отечественных исполнителей. Ищите любимых музыкантов, чтобы слушать онлайн хиты и скачать mp3 песни бесплатно.')
    @php($h1 = 'Музыкальные исполнители и группы')
@endif
@if(request('sort') == 'tracks')
    @section('title', 'Популярные исполнители: слушать хиты онлайн и скачать музыку бесплатно | '.config('app.name'))
    @section('description', 'Рейтинг топовых артистов, которых слушают миллионы. Выбирайте популярных исполнителей, чтобы слушать музыку онлайн и скачать лучшие mp3 песни.')
    @php($h1 = 'Популярные исполнители и певцы')
@endif
@if(request('sort') == 'name')
    @section('title', 'Исполнители по названию: скачать музыку mp3 бесплатно, слушать песни онлайн | '.config('app.name'))
    @section('description', 'Удобный алфавитный каталог всех артистов на сайте. Найдите нужного певца или группу от А до Я, чтобы слушать онлайн и скачать mp3 музыку.')
    @php($h1 = 'Исполнители в алфавитном порядке')
@endif

@section('content')
    <div class="page on">
        <div class="p-artists">
            <div class="back-btn">
                @include('layouts.breadcrumbs')
            </div>

            <div class="sec-hd">
                <h1 class="sec-title">{{ $h1 }}</h1>
            </div>

            <div class="cat-filters">
                <a class="cf{{ (!request('sort') ? ' active' : null) }}" href="{{ route('web.artists') }}">По
                    популярности</a>
                <a class="cf{{ (request('sort') == 'tracks' ? ' active' : null) }}"
                   href="{{ route('web.artists.sort', ['sort' => 'tracks']) }}">По трекам</a>
                <a class="cf{{ (request('sort') == 'name' ? ' active' : null) }}"
                   href="{{ route('web.artists.sort', ['sort' => 'name']) }}">Названию</a>
            </div>

            <div class="artists-row">
                @foreach($artists as $artist)
                    <a class="a-card" href="{{ route('view.artist', $artist['slug']) }}">
                        <div class="a-ava"
                             style="background-image: url({{ getCover($artist, 'artists', 'mid') }})"></div>
                        <div class="a-name">{{ $artist->name }}</div>
                        <div class="a-sub">{{ shorten_number($artist->songs()->sum('views')) }} слуш.</div>
                    </a>

                @endforeach
            </div>
            {{ $artists->links('layouts.pagination') }}

            <div class="seo-description">
                <div class="seo-container">

                    @if(!request('sort'))
                        <h2 class="seo-title">Полный список артистов для скачивания песен</h2>

                        <div class="seo-content">
                            <p>В разделе <strong>Исполнители</strong> собрана гигантская база музыкантов, групп и
                                вокалистов
                                со всего мира. Мы объединили как легенд прошлого века, так и набирающих популярность
                                фрешменов 2026 года.</p>
                            <p>Перейдите на страницу кумира, чтобы погрузиться в его дискографию и <strong>слушать
                                    музыку
                                    онлайн</strong> в студийном качестве. Понравившиеся синглы и альбомы легко
                                сохранить:
                                нажмите на иконку загрузки, чтобы <strong>скачать mp3 бесплатно</strong>. Наш портал
                                гарантирует чистый звук, позволяя вам <strong>скачать музыку в хорошем качестве</strong>
                                без
                                скрытых подписок!</p>
                        </div>
                    @endif
                    @if(request('sort') == 'tracks')
                        <h2 class="seo-title">Рейтинг самых прослушиваемых музыкантов</h2>

                        <div class="seo-content">
                            <p>Звездный олимп нашего портала! Здесь находятся самые <strong>популярные
                                    исполнители</strong>,
                                собирающие миллионы лайков. Выбирайте лидеров сцены, чтобы <strong>слушать музыку
                                    онлайн</strong> и выгодно пополнять свою коллекцию, ведь у нас можно <strong>скачать
                                    mp3
                                    бесплатно</strong>.</p>
                        </div>
                    @endif
                    @if(request('sort') == 'name')
                        <h2 class="seo-title">Поиск музыкантов от А до Я</h2>

                        <div class="seo-content">
                            <p>Мы упростили навигацию! В каталоге <strong>Исполнители А-Я</strong> все музыканты
                                выстроены в
                                строгом алфавитном порядке. Находите кумиров мгновенно, чтобы непрерывно <strong>слушать
                                    музыку онлайн</strong> и быстро <strong>скачать mp3 бесплатно</strong> к себе в
                                аудиотеку.</p>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')
@section('title', 'Музыка по жанрам: слушать стили онлайн и скачать музыку mp3 бесплатно')
@section('description', 'Полный каталог музыкальных жанров. Ищете поп, рок, джаз или хип-хоп? У нас можно слушать музыку онлайн любого стиля и скачать mp3 бесплатно на телефон.')

@section('content')
    <div class="page on">
        <div class="p-cat">
            <div class="back-btn">
                @include('layouts.breadcrumbs')
            </div>

            <div class="sec-hd">
                <h1 class="sec-title">Все жанры</h1>
            </div>


            <div class="genres-grid">
                @foreach($genres as $genre)
                    <a href="{{ route('view.genre', $genre->slug) }}" class="g-card">
                        <div class="g-card-icon"><i class="{{ $genre->icons }}"></i></div>
                        <div class="g-card-name">{{ $genre->name }}</div>
                        <div class="g-card-count">{{ $genre->songs_count }} {{ plural_form($genre->songs_count, ['трек', 'трека', 'треков']) }}</div>
                    </a>
                @endforeach
            </div>

            <div class="seo-description">
                <div class="seo-container">
                    <h2 class="seo-title">Каталог музыкальных стилей для прослушивания</h2>

                    <div class="seo-content">
                        <p>На странице <strong>Музыка по жанрам</strong> мы собрали все возможные направления звукового
                            искусства. Наша команда тщательно структурировала миллионы аудиозаписей, чтобы вы могли
                            мгновенно находить нужный вайб. Любите тяжелые гитарные риффы, танцевальную электронику или
                            глубокий блюз?</p>
                        <p>Выбирайте интересную категорию и начинайте <strong>слушать музыку онлайн</strong> без пауз и
                            рекламы. Если какой-либо трек попал в самое сердце, вам доступна функция загрузки — достаточно
                            кликнуть, чтобы <strong>скачать mp3 бесплатно</strong> в память вашего устройства. Ежедневно в
                            каждый раздел добавляются <strong>новинки музыки</strong>, поэтому вы не пропустите ни одного
                            важного релиза. Используйте наш рубрикатор, чтобы удобно <strong>скачать музыку</strong>
                            любимого жанра!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

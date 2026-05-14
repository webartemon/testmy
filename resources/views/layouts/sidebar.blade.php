<aside class="sidebar drawer" id="drawer">
    <div class="drawer-head">
        <div class="drawer-logo"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.55A4 4 0 1014 17V7h4V3h-6z"/></svg>MuzTop</div>
        <button class="drawer-close" onclick="closeDrawer()" title="Закрыть меню"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg></button>
    </div>
    <div class="sb-section">Навигация</div>
    <a class="sb-item active" href="{{ route('web.home') }}"><i class="ti ti-home"></i> Главная</a>
    <a class="sb-item" href="{{ route('web.populars') }}"><i class="ti ti-flame"></i> Популярное</a>
    <a class="sb-item" href="{{ route('web.news') }}"><i class="ti ti-sparkles"></i> Новинки</a>
    <a class="sb-item" href="{{ route('web.genres') }}"><i class="ti ti-list"></i> Жанры</a>
    <a class="sb-item" href="{{ route('web.artists') }}"><i class="ti ti-user"></i> Исполнителям</a>
    <a class="sb-item" href="{{ route('view.favorite') }}"><i class="ti ti-heart"></i> Любимое</a>

    <div class="sb-divider"></div>
    <div class="sb-section">Подборки</div>

    @foreach($sidebarPages as $page)
        @if($page->id != 1 and $page->id != 2)
            <a class="sb-item" href="{{ route($page->route) }}"><i class="{{ $page->icons }}"></i> {{ $page->name }}</a>
        @endif
    @endforeach


    <div class="sb-divider"></div>
    <div class="sb-section">Жанры <a href="{{ route('web.genres') }}" class="sec-all">Все →</a></div>
    <div class="nav-links nav-links-sidebar">
    @foreach($sidebarGenres as $genre)
        <a class="nl" href="{{ route('view.genre', $genre->slug) }}">{{ $genre->name }}</a>
    @endforeach
    </div>
</aside>
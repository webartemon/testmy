
<nav class="nav">
    <a class="logo" href="{{ route('web.home') }}">
        <div class="logo-icon"><i class="ti ti-music-bolt"></i></div>
        MP3
    </a>
    <div class="nav-links">
        <a class="nl active" href="{{ route('web.home') }}">Главная</a>
        <a class="nl" href="{{ route('web.news') }}">Новинки</a>
        <a class="nl" href="{{ route('web.populars') }}">Популярное</a>
        <a class="nl" href="{{ route('view.favorite') }}">Моя музыка</a>
    </div>
    <div class="nav-right">
        <form class="search-wrap" id="searchForm" action="{{ route('web.searchSend') }}" method="POST">
            @csrf
            <input type="text" id="si" name="query" placeholder="Исполнитель или название трека…" autocomplete="off">
            <button class="sbtn" title="Искать">
                <i class="ti ti-search"></i>
            </button>
        </form>
        <button class="mob-search-icon" onclick="openMobSearch()" title="Открыть поиск">
            <svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="M21 21l-4.35-4.35"></path>
            </svg>
        </button>
        <button class="burger" onclick="openDrawer()" title="Открыть меню">
            <svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path d="M3 12h18M3 6h18M3 18h18"></path>
            </svg>
        </button>
    </div>
</nav>
@if(count($results) > 0)
    <div class="swiper">
        <div class="swiper-wrapper" style="transform: translate3d(0px, 0px, 0px);">
            @foreach($results as $result)
                <div class="swiper-slide slide-index__playlist swiper-slide-active">
                    <a class="album-slide" href="{{ route($route, $result['slug']) }}">
                        <div class="album-slide__bg">
                            <img class="album-slide__image" src="{{ getCover($result, $type, 'big') }}"
                                 fetchpriority="high"
                                 decoding="async"
                                 width="146"
                                 height="146"
                                 alt="Исполнитель: {{ $result['name'] }}">
                        </div>
                        <span class="album-slide__text">{{ $result['name'] }}</span>
                    </a>
                </div>
            @endforeach
        </div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>
@else
    <p class="error-mess child" style="display: block">Нет доступного контента.<br>Используйте поиск или измените ключевые слова для более точного поиска.</p>
@endif

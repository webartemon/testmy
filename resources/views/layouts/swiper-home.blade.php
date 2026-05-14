@if(count($results) > 0)
    <div class="swiper">
        <div class="swiper-wrapper" style="transform: translate3d(0px, 0px, 0px);">
            @foreach($results as $result)
                <div class="swiper-slide slide-index__playlist swiper-slide-active">
                    <a class="a-card album-slide" href="{{ route($route, $result['slug']) }}">
                        <div class="a-ava" style="background-image: url({{ getCover($result, $type, 'mid') }})"></div>
                        <div class="a-name">{{ $result['name'] }}</div>
                        <div class="a-sub">{{ shorten_number($result->songs_sum_views) }} слуш.</div>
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

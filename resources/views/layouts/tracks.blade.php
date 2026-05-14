@forelse($tracks as $index=>$track)
    @php
        $cover = getCover($track, 'music', 'mini');

        if(request('pageQuery')){
            $num = ($tracks->currentPage() - 1) * $tracks->perPage() + $loop->iteration;
        }else{
            $num = $index+1;
        }
    @endphp

    <div class="tr track" data-base-artist="{{ $track->artist }}" data-base-cover="{{ $cover }}"
         data-base-title="{{ $track->title }}"
         data-base-url="{{ route('web.music', $track->slug) }}"
         data-base-file="{{ route('music.play', $track->slug) }}" data-id="{{ $track->id }}" id="{{ $track->id }}"
         data-base-duration="{{ $track->duration }}" data-base-file="{{ route('music.play', $track->slug) }}"
         data-id="{{ $track->id }}">
        <span class="tr-num">{{ $num }}</span>

        <div class="tr-thumb play-btn" style="background-image: url({{$cover}});    background-size: cover;">
            <span class="icons icon-play"></span>
        </div>

        <a class="tr-info" href="{{ route('web.music', $track->slug) }}">
            <div class="tr-name">{{ $track->artist }}</div>
            <div class="tr-artist">{{ $track->title }}</div>
        </a>
        <div class="tr-dur">{{ $track->duration }}</div>
        <div class="tr-acts">
            <button class="tr-btn add-favorite" title="В избранное" data-id="{{ $track->id }}"><i class="ti ti-heart"></i></button>
            <a class="tr-btn dl" href="{{ route('web.music', $track->slug) }}"
               title="Скачать песню {{ $track->artist }} - {{ $track->title }}"><i class="ti ti-download"></i></a>
        </div>
    </div>

@empty
    <p class="error-mess child" style="display: block;text-align: center;padding: 15px;">Нет треков.<br>
        Используйте поиск или измените ключевые слова для более точного поиска.</p>
@endforelse

@extends('layouts.app')
@section('title', 'Избранная музыка пользователя | '.config('app.name'))
@section('description', 'Музыка отобранная пользователем. Только лучшие и любимые треки | '.config('app.name'))

@section('noindex', true)

@section('content')
    <div class="page on" id="page-fav">
        <div class="p-cat">
            <div class="sec-hd">
                <div class="sec-title">Избранная музыка</div>
            </div>
            <div class="track-list">
                @if(count($tracks) > 0)
                    @include('layouts.tracks', ['tracks' => $tracks])
                @else
                    <p class="error-mess child" style="display: block;text-align: center;padding: 15px;">
                        Сейчас в Вашем плейлисте нет композиций.<br>
                        Чтобы пополнить плейлист нажмите
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"></path>
                        </svg>
                        на понравившейся песне.
                @endif
            </div>

            {{ $tracks->links('layouts.pagination') }}
        </div>
    </div>

@endsection

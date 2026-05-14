@extends('layouts.app')
@section('title', 'Пошук за запитом: '.$query)
@section('description', 'Пошук за запитом: '.$query)

@section('content')
    <div class="page on" id="page-cat">
        <div class="p-cat">
            <div class="sec-hd">
                <div class="sec-title">Поиск ({{ $query }})</div>
            </div>

            <div class="track-list">
                @include('layouts.tracks', ['tracks' => $tracks, 'image' => false])
            </div>
        </div>
    </div>
@endsection

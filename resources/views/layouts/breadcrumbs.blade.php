@if (isset($breadcrumbs))
    <div class="breadcrumbs mb-3">
        <ul class="breadcrumb" itemscope itemtype="https://schema.org/BreadcrumbList">
            @foreach ($breadcrumbs as $breadcrumb)
                @if ($breadcrumb['url'] && !$loop->last)
                    <li class="breadcrumb-item" itemscope itemprop="itemListElement"
                        itemtype="https://schema.org/ListItem">
                        <a itemprop="item" href="{{ $breadcrumb['url'] }}">
                            <span itemprop="name">{{ $breadcrumb['title'] }}</span>
                        </a>
                        <meta itemprop="position" content="{{$loop->index+1}}">
                    </li>

                    <span class="icon-forward-arrow">›</span>
                @else
                    <li class="breadcrumb-item" itemscope itemprop="itemListElement"
                        itemtype="https://schema.org/ListItem">
                        <link href="{{ $breadcrumb['url'] }}" itemprop="item">
                        <span itemprop="name">{{ $breadcrumb['title'] }}</span>
                        <meta itemprop="position" content="{{$loop->index+1}}">
                    </li>
                @endif
            @endforeach
        </ul>
    </div>
@endif

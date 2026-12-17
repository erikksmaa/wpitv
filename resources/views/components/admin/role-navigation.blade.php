@php($previousTitle = null)
@foreach(app(App\Support\AdminNavigation::class)->sections(auth()->user()) as $section)
    @if($section['title'] !== $previousTitle)
        <li class="sidebar-title">{{ $section['title'] }}</li>
    @endif
    @php($previousTitle = $section['title'])
    @if($section['parent'])
        @php($sectionActive = request()->routeIs(...array_column($section['links'], 'pattern')))
        <li class="sidebar-item has-sub {{ $sectionActive ? 'active' : '' }}">
            <a href="#" class="sidebar-link"><i class="bi {{ $section['links'][0]['icon'] }}"></i><span>{{ $section['parent'] }}</span></a>
            <ul class="submenu {{ $sectionActive ? 'submenu-open' : '' }}">
                @foreach($section['links'] as $link)
                    @php($current = request()->routeIs($link['pattern']))
                    <li class="submenu-item {{ $current ? 'active' : '' }}">
                        <a href="{{ route($link['route']) }}" class="submenu-link" @if($current) aria-current="page" @endif>{{ $link['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </li>
    @else
        @foreach($section['links'] as $link)
            @php($current = request()->routeIs($link['pattern']))
            <li class="sidebar-item {{ $current ? 'active' : '' }}">
                <a href="{{ route($link['route']) }}" class="sidebar-link" @if($current) aria-current="page" @endif><i class="bi {{ $link['icon'] }}"></i><span>{{ $link['label'] }}</span></a>
            </li>
        @endforeach
    @endif
@endforeach

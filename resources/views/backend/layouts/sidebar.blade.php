<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('dashboard.profil') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ asset('backend/assets/img/copyright/logo.png') }}" alt="img-145" class="w-100">
            </span>
            <span class="app-brand-text  menu-text fw-bold ms-2"><img
                    src="{{ asset('backend/assets/img/copyright/dpukab-logo.png') }}" alt="img-145"
                    style="width:150px; "></span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1" id="menu-sidebar-1">
        <!-- Dashboards -->
        <li class="menu-item  @if (Request::is('admin') || Request::is('admin/dashboard') || Request::is('student/dashboard') || Request::is('student') || Request::is('vendor/dashboard') || Request::is('vendor')) active @else null @endif">
            <a href="{{ route('dashboard.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Dashboards">Beranda</div>
            </a>
        </li>
        @if (@!empty($menus))
        @foreach ($menus as $result)
        <li
            class="menu-item @foreach ($result['submenu'] as $val){{ \Route::is(explode('.', $val->listmenu->routes)[0] . '*') ? 'active open' : '' }} @endforeach">
            <a href="#" class="menu-link menu-toggle">
                <i class="menu-icon {{ $result['icons'] }}"></i>
                <div>{{ $result['name'] }}</div>
            </a>
            @if ($result['submenu'])
            <ul class="menu-sub">
                @foreach ($result['submenu'] as $value)
                <li class="menu-item {{ \Route::is(explode('.', $value->listmenu->routes)[0] . '*') ? 'active' : '' }}">
                    <a href="{{route($value->listmenu->routes) }}" class="menu-link">
                        <div>{{ $value->listmenu->name }}</div>
                    </a>
                </li>
                @endforeach
            </ul>
            @endif
        </li>
        @endforeach
        @endif
        <li class="menu-item ">
            <ul class="menu-sub">
                <a href="#">Notfound</a>
            </ul>
        </li>
    </ul>
    <script type="text/javascript">
        $(document).ready(function() {
            $("ul.menu-inner> li").on("click", function() {
                $("ul.menu-inner> li").removeClass("active");
                $(this).addClass("active");
            });
        });
    </script>
</aside>

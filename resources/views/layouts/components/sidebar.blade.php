<ul class="menu-inner py-1">
    <!-- Dashboard -->
    <li class="menu-item {{ request()->routeIs('backend.dashboard') ? 'active' : '' }}">
        <a href="{{ route('backend.dashboard') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-home-circle"></i>
            <div data-i18n="Analytics">Dashboard</div>
        </a>
    </li>
    <li class="menu-item {{ request()->routeIs('backend.category.*') ? 'active' : '' }}">
        <a href="javascript:void(0)" class="menu-link ">
            <i class="menu-icon tf-icons bx bx-category-alt"></i>
            <div data-i18n="Analytics">Categories</div>
        </a>
    </li>

    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-layout"></i>
            <div data-i18n="Analytics">Products</div>
        </a>

        <ul class="menu-sub">
            <li class="menu-item">
                <a href="{{ route('backend.product.create') }}" class="menu-link ">
                    <div data-i18n="Analytics">Add products</div>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('backend.product.*') }}">
                <a href="{{ route('backend.product.index') }}" class="menu-link">
                    <div data-i18n="Analytics">All products</div>
                </a>
            </li>

        </ul>

    </li>

</ul>

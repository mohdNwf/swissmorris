<nav class="admin-nav-group" aria-label="Admin menu">
    @can('view_dashboard')
    <a class="admin-nav-link {{ request()->routeIs('admin.dashboard.*') ? 'active' : '' }}" href="{{ route('admin.dashboard.index') }}">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    @endcan
@can('view_cms_pages')
    @php
        $isCmsActive = request()->routeIs('admin.common_cms*') || request()->routeIs('admin.home_cms*') || request()->routeIs('admin.product_cms*') || request()->routeIs('admin.legal_cms*') || request()->routeIs('admin.blog_cms*') || request()->routeIs('admin.contact_us_cms*');
        $cmsMenu = [
            ['label' => 'Common', 'route' => 'admin.common_cms'],
            ['label' => 'Legal Documents', 'route' => 'admin.legal_cms'],
            ['label' => 'Home Page', 'route' => 'admin.home_cms'],
            ['label' => 'Products Page', 'route' => 'admin.product_cms'],
            ['label' => 'Blog Page', 'route' => 'admin.blog_cms'],
            ['label' => 'Contact Us', 'route' => 'admin.contact_us_cms'],
        ];
    @endphp

    <div class="admin-nav-item">
        <button class="admin-nav-link dropdown-toggle-btn {{ $isCmsActive ? 'active' : '' }}"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#cmsSubmenu"
                aria-expanded="{{ $isCmsActive ? 'true' : 'false' }}"
                aria-controls="cmsSubmenu">
            <i class="bi bi-window-stack"></i>
            <span>CMS Pages</span>
            <i class="bi bi-chevron-down toggle-icon"></i>
        </button>

        <div class="collapse {{ $isCmsActive ? 'show' : '' }} admin-submenu-wrapper" id="cmsSubmenu">
            <div class="admin-submenu">
                @foreach ($cmsMenu as $item)
                    <a class="admin-submenu-link {{ request()->routeIs($item['route']) || request()->routeIs($item['route'].'_update') ? 'active' : '' }}"
                        href="{{ route($item['route']) }}">
                        <span class="bullet"></span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    @endcan

    @canany(['view_blog_categories', 'view_blogs', 'view_testimonials'])
    @php
        $isContentActive = request()->routeIs('admin.blog-category.*') || request()->routeIs('admin.blog.*') || request()->routeIs('admin.testimonial.*');
    @endphp

    <div class="admin-nav-item">
        <button class="admin-nav-link dropdown-toggle-btn {{ $isContentActive ? 'active' : '' }}"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#contentSubmenu"
                aria-expanded="{{ $isContentActive ? 'true' : 'false' }}"
                aria-controls="contentSubmenu">
            <i class="bi bi-journal-text"></i>
            <span>Content Management</span>
            <i class="bi bi-chevron-down toggle-icon"></i>
        </button>

        <div class="collapse {{ $isContentActive ? 'show' : '' }} admin-submenu-wrapper" id="contentSubmenu">
            <div class="admin-submenu">
                @can('view_blog_categories')
                <a class="admin-submenu-link {{ request()->routeIs('admin.blog-category.*') ? 'active' : '' }}"
                    href="{{ route('admin.blog-category.index') }}">
                    <span class="bullet"></span>
                    <span>Blog Categories</span>
                </a>
                @endcan
                @can('view_blogs')
                <a class="admin-submenu-link {{ request()->routeIs('admin.blog.*') ? 'active' : '' }}"
                    href="{{ route('admin.blog.index') }}">
                    <span class="bullet"></span>
                    <span>Blogs</span>
                </a>
                @endcan
                @can('view_testimonials')
                <a class="admin-submenu-link {{ request()->routeIs('admin.testimonial.*') ? 'active' : '' }}"
                    href="{{ route('admin.testimonial.index') }}">
                    <span class="bullet"></span>
                    <span>Testimonials</span>
                </a>
                @endcan
            </div>
        </div>
    </div>
    @endcanany


    @canany(['view_users', 'view_roles'])
    @php
        $isUsersActive = request()->routeIs('admin.admins.*') || request()->routeIs('admin.roles.*');
    @endphp

    <div class="admin-nav-item">
        <button class="admin-nav-link dropdown-toggle-btn {{ $isUsersActive ? 'active' : '' }}"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#usersSubmenu"
                aria-expanded="{{ $isUsersActive ? 'true' : 'false' }}"
                aria-controls="usersSubmenu">
            <i class="bi bi-people"></i>
            <span>Users</span>
            <i class="bi bi-chevron-down toggle-icon"></i>
        </button>

        <div class="collapse {{ $isUsersActive ? 'show' : '' }} admin-submenu-wrapper" id="usersSubmenu">
            <div class="admin-submenu">
                @can('view_users')
                <a class="admin-submenu-link {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}"
                    href="{{ route('admin.admins.index') }}">
                    <span class="bullet"></span>
                    <span>Admins</span>
                </a>
                @endcan
                @can('view_roles')
                <a class="admin-submenu-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}"
                    href="{{ route('admin.roles.index') }}">
                    <span class="bullet"></span>
                    <span>Roles & Permissions</span>
                </a>
                @endcan
            </div>
        </div>
    </div>
    @endcanany

     @canany(['view_brands', 'view_attributes'])
    @php
        $isMastersActive = request()->routeIs('admin.brand.*') || request()->routeIs('admin.attribute.*');
    @endphp

    <div class="admin-nav-item">
        <button class="admin-nav-link dropdown-toggle-btn {{ $isMastersActive ? 'active' : '' }}"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mastersSubmenu"
                aria-expanded="{{ $isMastersActive ? 'true' : 'false' }}"
                aria-controls="mastersSubmenu">
            <i class="bi bi-grid-3x3-gap"></i>
            <span>Masters</span>
            <i class="bi bi-chevron-down toggle-icon"></i>
        </button>

        <div class="collapse {{ $isMastersActive ? 'show' : '' }} admin-submenu-wrapper" id="mastersSubmenu">
            <div class="admin-submenu">
                @can('view_brands')
                <a class="admin-submenu-link {{ request()->routeIs('admin.brand.*') ? 'active' : '' }}"
                    href="{{ route('admin.brand.index') }}">
                    <span class="bullet"></span>
                    <span>Brands</span>
                </a>
                @endcan
                @can('view_attributes')
                <a class="admin-submenu-link {{ request()->routeIs('admin.attribute.*') ? 'active' : '' }}"
                    href="{{ route('admin.attribute.home') }}">
                    <span class="bullet"></span>
                    <span>Product Attributes</span>
                </a>
                @endcan
            </div>
        </div>
    </div>
    @endcanany

    @can('view_products')
    <a class="admin-nav-link {{ request()->routeIs('admin.product.*') ? 'active' : '' }}" href="{{ route('admin.product.index') }}">
        <i class="bi bi-smartwatch"></i>
        <span>Products</span>
    </a>
    @endcan
    
    @can('view_contacts')
    @php
        $unreadEnquiries = \App\Models\Contact::unread()->count();
    @endphp
    <a class="admin-nav-link {{ request()->routeIs('admin.contacts*') ? 'active' : '' }}" href="{{ route('admin.contacts') }}">
        <i class="bi bi-envelope"></i>
        <span>Enquiries</span>
        @if ($unreadEnquiries > 0)
            <span class="badge rounded-pill bg-danger ms-auto" title="{{ $unreadEnquiries }} unread">{{ $unreadEnquiries > 99 ? '99+' : $unreadEnquiries }}</span>
        @endif
    </a>
    @endcan



    @can('manage_settings')
    @php
        $isSettingsActive = request()->routeIs('admin.settings.*');
    @endphp

    <div class="admin-nav-item">
        <button class="admin-nav-link dropdown-toggle-btn {{ $isSettingsActive ? 'active' : '' }}"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#settingsSubmenu"
                aria-expanded="{{ $isSettingsActive ? 'true' : 'false' }}"
                aria-controls="settingsSubmenu">
            <i class="bi bi-gear-wide-connected"></i>
            <span>Settings</span>
            <i class="bi bi-chevron-down toggle-icon"></i>
        </button>

        <div class="collapse {{ $isSettingsActive ? 'show' : '' }} admin-submenu-wrapper" id="settingsSubmenu">
            <div class="admin-submenu">
                <a class="admin-submenu-link {{ request()->routeIs('admin.settings.system*') ? 'active' : '' }}"
                    href="{{ route('admin.settings.system') }}">
                    <span class="bullet"></span>
                    <span>System Settings</span>
                </a>
                <a class="admin-submenu-link {{ request()->routeIs('admin.settings.smtp*') ? 'active' : '' }}"
                    href="{{ route('admin.settings.smtp') }}">
                    <span class="bullet"></span>
                    <span>SMTP Settings</span>
                </a>
            </div>
        </div>
    </div>
    @endcan

</nav>

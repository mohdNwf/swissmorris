<header class="admin-header">
    <div class="header-left">
        <button class="sidebar-toggle-btn me-2" id="sidebarToggle" title="Toggle Sidebar">
            <i class="bi bi-list"></i>
        </button>

    </div>
    <div class="header-right">
        <a href="{{ url('/') }}" class="header-action-btn" title="View Website" target="_blank">
            <i class="bi bi-globe"></i>
        </a>

        <!-- Profile Section Dropdown -->
        <div class="dropdown profile-dropdown">
            <button class="profile-trigger" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="profile-avatar">
                    @if (auth()->check() && auth()->user()->avatar)
                        <img src="{{ asset(auth()->user()->avatar) }}" alt="Avatar">
                    @else
                        <div class="avatar-fallback">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                    @endif
                </div>
                <div class="profile-info d-none d-md-block">
                    <span class="profile-name">{{ auth()->user()->name }}</span>
                    <span class="profile-role">{{ ucfirst(auth()->user()->getRoleNames()->first() ?? auth()->user()->role) }}</span>
                </div>
                <i class="bi bi-chevron-down profile-arrow d-none d-md-block"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-3">
                <li class="dropdown-header text-start">
                    <h6 class="mb-0 text-dark fw-bold">{{ auth()->user()->name ?? 'Administrator' }}</h6>
                    <small class="text-muted">{{ auth()->user()->email }}</small>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('admin.profile') }}">
                        <i class="bi bi-person text-muted"></i>
                        <span>My Profile</span>
                    </a>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    @if (Route::has('admin.logout'))
                        <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit"
                                class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 w-100 border-0 bg-transparent text-start">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    @else
                        <a class="dropdown-item text-danger d-flex align-items-center gap-2 py-2" href="#">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Logout</span>
                        </a>
                    @endif
                </li>
            </ul>
        </div>
    </div>
</header>

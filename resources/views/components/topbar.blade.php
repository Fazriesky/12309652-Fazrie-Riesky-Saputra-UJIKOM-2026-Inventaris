@props(['userType' => 'admin', 'title' => '', 'mainText' => 'Check menu in sidebar'])

<div class="topbar">
    <div class="topbar-overlay"></div>
    <div class="topbar-header">
        <div class="topbar-branding">
            <i class="fas fa-bars menu-toggle"></i>
            <img src="{{ asset('images/logo.png') }}" alt="Logo" height="50">
            <h4 class="topbar-title">
                {{ $title ?: ($userType === 'operator' ? 'Welcome Back, Operator Wikrama' : 'Welcome Back, Admin Wikrama') }}
            </h4>
        </div>
        <div class="topbar-date">
            {{ date('d F, Y') }}
        </div>
    </div>
</div>

<div class="main-content">
    <div class="content-card">
        <div class="text-dark" style="font-weight: 600; color: #111;">
            {{ $mainText }}
        </div>

        <div class="dropdown">
            <div class="user-dropdown dropdown-toggle-custom" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa-regular fa-circle-user"></i>
                <span>
                    {{ $userType === 'operator' ? 'Operator Wikrama' : 'Admin Wikrama' }}
                    <i class="fas fa-chevron-down"></i>
                </span>
            </div>
            <ul class="dropdown-menu dropdown-menu-end mt-3">
                <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>

    <div class="mt-4">
        {{ $slot }}
    </div>
</div>

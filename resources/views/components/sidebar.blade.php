@props(['userType' => 'admin'])

<div id="sidebar">
    <div style="height: 30px;"></div>

    <div class="sidebar-heading">Menu</div>
    <ul class="sidebar-menu">
        <li>
            <a href="{{ $userType === 'admin' ? url('/admin') : url('/operator') }}"
               class="sidebar-item {{ request()->is('admin') || request()->is('operator') ? 'active' : '' }}">
                <i class="fas fa-th-large menu-icon"></i> Dashboard
            </a>
        </li>
    </ul>

    <div class="sidebar-heading mt-2">Items Data</div>
    <ul class="sidebar-menu">
        @if($userType === 'admin')
        <li>
            <a href="{{ url('/admin/categories') }}"
               class="sidebar-item {{ request()->is('admin/categories*') ? 'active' : '' }}">
                <i class="fas fa-bars menu-icon"></i> Categories
            </a>
        </li>
        @endif
        <li>
            <a href="{{ $userType === 'admin' ? url('/admin/items') : url('/operator/items') }}"
               class="sidebar-item {{ request()->is('*/items*') ? 'active' : '' }}">
                <i class="fas fa-cube menu-icon" style="transform: rotate(45deg);"></i> Items
            </a>
        </li>

        @if($userType === 'operator')
        <li>
            <a href="{{ url('/operator/lendings') }}"
               class="sidebar-item {{ request()->is('operator/lendings*') ? 'active' : '' }}">
                <i class="fas fa-sync-alt menu-icon"></i> Lending
            </a>
        </li>
        @endif
    </ul>

    <div class="sidebar-heading mt-2">Accounts</div>
    <ul class="sidebar-menu pb-4">
        @if($userType === 'admin')
        <li>
            <a href="{{ url('/admin/users') }}"
               class="sidebar-item {{ request()->is('admin/users') || request()->is('admin/users/create') || request()->is('admin/users/edit*') ? 'active' : '' }}">
                <i class="fas fa-user-tie menu-icon"></i> Admin
            </a>
        </li>
        <li>
            <a href="{{ url('/admin/users/operator') }}"
               class="sidebar-item {{ request()->is('admin/users/operator') ? 'active' : '' }}">
                <i class="fas fa-user menu-icon"></i> Operator
            </a>
        </li>
        @else
        <li>
            <a href="{{ url('/operator/users/edit') }}"
               class="sidebar-item {{ request()->is('operator/users/edit') ? 'active' : '' }}">
                <i class="fas fa-user menu-icon"></i> Edit Profile
            </a>
        </li>
        @endif
    </ul>
</div>

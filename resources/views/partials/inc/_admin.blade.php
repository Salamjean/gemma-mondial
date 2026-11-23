<li class="{{ request()->routeIs('admin.hospitals') ? 'active' : '' }}">
    <a href="{{ route('admin.hospitals') }}">
        <i class="fa fa-hospital-alt">
            <span class="path1"></span><span class="path2"></span><span class="path3"></span>
        </i>
        <span>Mes hôpitaux</span>
    </a>
</li>
<li class="{{ request()->routeIs('admin.profile') ? 'active' : '' }}">
    <a href="{{ route('admin.profile') }}">
        <i class="fa fa-user-circle">
            <span class="path1"></span><span class="path2"></span><span class="path3"></span>
        </i>
        <span>Mon profil</span>
    </a>
</li>

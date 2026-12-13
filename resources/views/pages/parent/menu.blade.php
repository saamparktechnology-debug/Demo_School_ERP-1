{{--My Children--}}
<li class="nav-item">
    <a href="{{ route('my_children') }}" class="nav-link {{ in_array(Route::currentRouteName(), ['my_children']) ? 'active' : '' }}"><i class="icon-users4"></i> <span>My Children</span></a>
</li>
<li class="nav-item">
    <a href="{{ route('my_children.attendance') }}" class="nav-link {{ in_array(Route::currentRouteName(), ['my_children.attendance']) ? 'active' : '' }}"><i class="icon-calendar22"></i> <span>Children Attendance</span></a>
</li>

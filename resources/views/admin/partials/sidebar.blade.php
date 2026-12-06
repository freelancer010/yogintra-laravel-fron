<!-- resources/views/admin/partials/sidebar.blade.php -->
<aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-color:#feeeef">
  <a href="{{ route('admin.dashboard') }}" class="brand-link text-center" style="background-color:#feeeef">
    <img src="{{ asset($app_setting->app_sticky_logo ?? 'logo.png') }}" alt="{{ $app_setting->app_name ?? 'Yogintra' }}" style="height:40px">
  </a>

  <div class="sidebar">
    <nav class="navbar-white">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
          <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <?php
          $menu = [
            'event' => [
                'title' => 'Event',
                'icon' => 'fas fa-calendar-check',
                'items' => [
                ['name' => 'View All Event', 'route' => 'admin.event.index'],
                ['name' => 'Event Booking', 'route' => 'admin.event.booking']
                ]
            ],
            'service' => [
                'title' => 'Service',
                'icon' => 'fas fa-briefcase',
                'items' => [
                ['name' => 'Service Category', 'route' => 'admin.service.category'],
                ['name' => 'All Service', 'route' => 'admin.service.index']
                ]
            ],
            'yoga_center' => [
                'title' => 'Yoga Center',
                'icon' => 'fas fa-building',
                'items' => [
                ['name' => 'View All Center', 'route' => 'admin.yoga_centers.index']
                ]
            ],
            'gallery' => [
                'title' => 'Gallery',
                'icon' => 'fas fa-images', // ✅ updated
                'items' => [
                ['name' => 'View All Category', 'route' => 'admin.gallery.category.index'],
                ['name' => 'View All Gallery', 'route' => 'admin.gallery.index']
                ]
            ],
            'blog' => [
              'title' => 'Blog',
              'icon' => 'fab fa-blogger',
              'items' => [
                ['name' => 'Blog Category', 'route' => 'admin.blog.category'],
                ['name' => 'Add New Post', 'route' => 'admin.blog.create'],
                ['name' => 'View All Post', 'route' => 'admin.blog.index']
              ]
            ],
            'landing-page' => [
              'title' => 'Landing Pages',
              'icon' => 'far fa-id-card',
              'route' => 'admin.landing-pages.index'
            ],
            'front-setting' => [
              'title' => 'Front Setting',
              'icon' => 'fas fa-home',
              'items' => [
                ['name' => 'All Slider', 'route' => 'admin.front.slider'],
                ['name' => 'Section 1', 'route' => 'admin.front.section1'],
                ['name' => 'Section 2', 'route' => 'admin.front.section2'],
                ['name' => 'Section 3', 'route' => 'admin.front.section3'],
                ['name' => 'Start Section', 'route' => 'admin.front.start-section'],
                ['name' => 'Guidance Section', 'route' => 'admin.front.guidance-section'],
                ['name' => 'FAQ Section', 'route' => 'admin.front.faq-section'],
                ['name' => 'Review Section', 'route' => 'admin.front.testimonial']
              ]
            ],
            // 'setting' => [
            //   'title' => 'Setting',
            //   'icon' => 'fas fa-tools',
            //   'items' => [
            //     ['name' => 'Application Setting', 'route' => 'admin.setting.application']
            //   ]
            // ]
          ];
        ?>

        @foreach($menu as $prefix => $section)
          @if(isset($section['route']))
            <li class="nav-item">
              <a href="{{ route($section['route']) }}" class="nav-link {{ request()->routeIs($section['route']) ? 'active' : '' }}">
                <i class="nav-icon {{ $section['icon'] }}"></i>
                <p>{{ $section['title'] }}</p>
              </a>
            </li>
          @else
          <li class="nav-item has-treeview {{ request()->is("admin/$prefix*") ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->is("admin/$prefix*") ? 'active' : '' }}">
              <i class="nav-icon {{ $section['icon'] }}"></i>
              <p>{{ $section['title'] }}<i class="fas fa-angle-left right"></i></p>
            </a>
            <ul class="nav nav-treeview">
              @foreach($section['items'] as $item)
                <li class="nav-item">
                  <a href="{{ route($item['route']) }}" class="nav-link {{ request()->routeIs($item['route']) ? 'active' : '' }}">
                    <i class="fa fa-long-arrow-right nav-icon"></i>
                    <p>{{ $item['name'] }}</p>
                  </a>
                </li>
              @endforeach
            </ul>
          </li>
          @endif
        @endforeach

        <li class="nav-item">
          <a href="{{ route('admin.setting.application') }}" class="nav-link {{ request()->is('admin/setting/application_setting') ? 'active' : '' }}">
            <i class="nav-icon fas fa-tools"></i>
            <p>Setting</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="{{ route('admin.profile.edit') }}" class="nav-link {{ request()->is('admin/profile/edit') ? 'active' : '' }}">
            <i class="nav-icon fas fa-user-cog"></i>
            <p>Profile Settings</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="{{ route('logout') }}" class="nav-link"
             onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="nav-icon fa fa-sign-out"></i>
            <p>Signout</p>
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </li>
      </ul>
    </nav>
  </div>
</aside>

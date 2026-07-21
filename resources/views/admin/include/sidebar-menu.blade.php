<!-- begin::GXON Sidebar Menu -->
    <aside class="app-menubar" id="appMenubar">
      <div class="app-navbar-brand">
        <a class="navbar-brand-logo" href="{{url('/admin-dashboard')}}">
          <img src="{{asset('admin/assets/images/logo.svg')}}" alt="GXON Admin Dashboard Logo">
        </a>
        <a class="navbar-brand-mini visible-light" href="index.html">
          <img src="{{asset('admin/assets/images/logo-text.svg')}}" alt="GXON Admin Dashboard Logo">
        </a>
        <a class="navbar-brand-mini visible-dark" href="index.html">
          <img src="{{asset('admin/assets/images/logo-text-white.svg')}}" alt="GXON Admin Dashboard Logo">
        </a>
      </div>
      <nav class="app-navbar" data-simplebar>
        <ul class="menubar">
          <li class="menu-item menu-arrow">
            <!-- <a class="menu-link" href="javascript:void(0);" role="button">
              <i class="fi fi-rr-apps"></i>
              <span class="menu-label">Dashboard</span>
            </a> -->
            <ul class="menu-inner">
              <li class="menu-item">
                <a class="menu-link" href="{{url('/admin-dashboard')}}">
                  <span class="menu-label">Dashboard</span>
                </a>
              </li>
              <li class="menu-item">
                <a class="menu-link" href="{{ url('/admin-dashboard/orders') }}">
                  <span class="menu-label">Orders</span>
                </a>
              </li>
              <li class="menu-item">
                <a class="menu-link" href="{{url('/admin-dashboard/products')}}">
                  <span class="menu-label">Products</span>
                </a>
              </li>
              <li class="menu-item">
                <a class="menu-link" href="{{url('/admin-dashboard/users')}}">
                  <span class="menu-label">Users</span>
                </a>
              </li>
              <li class="menu-item">
                <a class="menu-link" href="{{url('/admin-dashboard/contacts')}}">
                  <span class="menu-label">Contact</span>
                </a>
              </li>
              <li class="menu-item">
                <a class="menu-link" href="{{url('/admin-dashboard/order-items')}}">
                  <span class="menu-label">Orders Items</span>
                </a>
              </li>
              <!-- <li class="menu-item">
                <a class="menu-link" href="payroll.html">
                  <span class="menu-label">Payroll</span>
                </a>
              </li>
              <li class="menu-item">
                <a class="menu-link" href="analytics.html">
                  <span class="menu-label">Analytics</span>
                </a>
              </li> -->
            </ul>
          </li>
 
          
        </ul>
      </nav>
      <div class="app-footer">
        <a  class="btn btn-outline-light waves-effect btn-shadow btn-app-nav w-100">
          <i class="fi fi-rs-interrogation text-primary"></i>
          <span class="nav-text">Help and Support</span>
        </a>
      </div>
    </aside>
    <!-- end::GXON Sidebar Menu -->
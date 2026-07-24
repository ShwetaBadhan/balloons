  <!-- ========== App Menu ========== -->
  <div class="app-menu navbar-menu">
      <!-- LOGO -->
      <div class="navbar-brand-box">
    <!-- Dark Logo-->
    <a href="{{ route('dashboard') }}" class="logo logo-dark">
        <span class="logo-sm">
            <img src="{{ $settings->logo_url ?? asset('images/logo-dummy.png') }}" alt="" height="22" />
        </span>
        <span class="logo-lg">
            <img src="{{ $settings->logo_url ?? asset('images/logo-dummy.png') }}" alt="" height="21" />
        </span>
    </a>
    <!-- Light Logo-->
    <a href="{{ route('dashboard') }}" class="logo logo-light">
        <span class="logo-sm">
            <img src="{{ $settings->logo_url ?? asset('images/logo-dummy.png') }}" alt="" height="22" />
        </span>
        <span class="logo-lg">
            <img src="{{ $settings->logo_url ?? asset('images/logo-dummy.png') }}" alt="" height="21" />
        </span>
    </a>
    <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
        id="vertical-hover">
        <i class="ri-record-circle-line"></i>
    </button>
</div>

      <div id="scrollbar">
          <div class="container-fluid">
              <div id="two-column-menu"></div>
              <ul class="navbar-nav" id="navbar-nav">
                  <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                  <li class="nav-item">
                      <a class="nav-link menu-link" href="{{ route('dashboard') }}">
                          <i class="las la-house-damage"></i>
                          <span data-key="t-dashboard">Dashboard</span>
                      </a>
                  </li>

                  <li class="menu-title">
                      <i class="ri-more-fill"></i>
                      <span data-key="t-pages">Pages</span>
                  </li>
                   <li class="nav-item">
                      <a class="nav-link menu-link" href="{{ route('bookings.index') }}">
                          <i class="las la-house-damage"></i>
                          <span data-key="t-dashboard">Booking Leads</span>
                      </a>
                  </li>

                  <li class="nav-item">
                      <a class="nav-link menu-link" href="#sidebarInvoiceManagement" data-bs-toggle="collapse"
                          role="button" aria-expanded="false" aria-controls="sidebarInvoiceManagement">
                          <i class="las la-file-invoice"></i>
                          <span data-key="t-invoices">Products</span>
                      </a>
                      <div class="collapse menu-dropdown" id="sidebarInvoiceManagement">
                          <ul class="nav nav-sm flex-column">
                              <li class="nav-item">
                                  <a href="{{ route('categories.index') }}" class="nav-link" data-key="t-invoice">
                                      Category
                                  </a>
                              </li>



                              <li class="nav-item">
                                  <a class="nav-link" href="#sidebarProducts" data-bs-toggle="collapse" role="button"
                                      aria-expanded="false" aria-controls="sidebarProducts"
                                      data-key="t-products">Products
                                  </a>
                                  <div class="collapse menu-dropdown" id="sidebarProducts">
                                      <ul class="nav nav-sm flex-column">
                                          <li class="nav-item">
                                              <a href="{{ route('products.index') }}" class="nav-link"
                                                  data-key="t-product-list">
                                                  Product List
                                              </a>
                                          </li>
                                          <li class="nav-item">
                                              <a href="{{ route('products.create') }}" class="nav-link"
                                                  data-key="t-add-product">
                                                  Add Product
                                              </a>
                                          </li>
                                      </ul>
                                  </div>
                              </li>





                          </ul>
                      </div>
                  </li>

                  <li class="nav-item">
                      <a class="nav-link menu-link" href="#sidebarBlogs" data-bs-toggle="collapse"
                          role="button" aria-expanded="false" aria-controls="sidebarBlogs">
                          <i class="las la-file-invoice"></i>
                          <span data-key="t-invoices">Blogs</span>
                      </a>
                      <div class="collapse menu-dropdown" id="sidebarBlogs">
                          <ul class="nav nav-sm flex-column">
                              <li class="nav-item">
                                  <a href="{{ route('posts.index') }}" class="nav-link" data-key="t-product-list">
                                      All Blogs
                                  </a>
                              </li>
                              <li class="nav-item">
                                  <a href="{{ route('posts.create') }}" class="nav-link" data-key="t-add-product">
                                      Add New Blog
                                  </a>
                              </li>
                          </ul>
                      </div>
                  </li>



                  <li class="nav-item">
                      <a class="nav-link" href="{{ route('admin-users.index') }}" role="button" aria-expanded="false"
                          aria-controls="sidebarUsers">
                          <i class="las la-users"></i>
                          <span data-key="t-invoices">Admin Users</span>
                      </a>

                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="{{ route('settings.update') }}" role="button" aria-expanded="false"
                          aria-controls="sidebarUsers">
                          <i class="las la-users"></i>
                          <span data-key="t-invoices">Settings</span>
                      </a>

                  </li>


















              </ul>
          </div>
          <!-- Sidebar -->
      </div>

      <div class="sidebar-background"></div>
  </div>

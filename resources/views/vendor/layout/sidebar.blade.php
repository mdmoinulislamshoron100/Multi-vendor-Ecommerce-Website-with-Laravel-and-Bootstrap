<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                
                <a class="nav-link" href="{{route('dashboard.vendor')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-gauge"></i></div>
                    Dashboard
                </a>

                <!-- Products Dropdown -->
                <a class="nav-link" href="{{route('product.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                    Manage Product
                </a>

                <a class="nav-link" href="{{ route('orders.vendor') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-gear"></i></div>
                    Orders
                </a>

                <a class="nav-link" href="{{ route('profile.vendor') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                    Profile
                </a>


                

            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Logged in as:</div>
            {{ session('vendor.name') }}
        </div>
    </nav>
</div>

<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">

                <a class="nav-link" href="{{ route('dashboard.admin') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-gauge"></i></div>
                    Dashboard
                </a>

                <a class="nav-link" href="{{route('category.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-list"></i></div>
                    Manage Category
                </a>

                <a class="nav-link" href="{{ route('subcategory.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-layer-group"></i></div>
                    Manage Subcategory
                </a>

                <a class="nav-link" href="{{route('brand.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-tags"></i></div>
                    Manage Brand
                </a>

                <a class="nav-link" href="{{ route('orders.admin') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
                    Manage Orders
                </a>

                <a class="nav-link" href="{{ route('manage.vendor.admin') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-store"></i></div>
                    Manage Vendors
                </a>

                <a class="nav-link collapsed" href="javascript:;" data-bs-toggle="collapse"
                data-bs-target="#collapseSettings" aria-expanded="false" aria-controls="collapseSettings">
                    <div class="sb-nav-link-icon"><i class="fas fa-cog"></i></div>
                    Settings
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>

                <div class="collapse" id="collapseSettings" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="{{ route('banner.index') }}">Manage Banner</a>
                        <a class="nav-link" href="{{ route('footer.edit') }}">Manage Footer</a>
                    </nav>
                </div>
                
            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Logged in as:</div>
            User Name
        </div>
    </nav>
</div>

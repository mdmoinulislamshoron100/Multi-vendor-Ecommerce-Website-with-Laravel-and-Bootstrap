<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                
                <a class="nav-link" href="{{route('dashboard.user')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-gauge"></i></div>
                    Dashboard
                </a>
                <a class="nav-link" href="{{route('order.history.user')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-clock-rotate-left"></i></div>
                    Order History
                </a>
            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Logged in as:</div>
            @if(Auth::check())
                
                {{ Auth::user()->billing?->name ?? 'Not provided yet' }}
                
            @endif
        </div>
    </nav>
</div>
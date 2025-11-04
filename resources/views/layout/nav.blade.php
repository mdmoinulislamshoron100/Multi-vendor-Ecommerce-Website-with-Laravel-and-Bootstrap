<nav class="navbar navbar-expand-lg px-3" style="background-color: #00546b;">
  <div class="container-fluid d-flex align-items-center justify-content-between">
    

    <a class="navbar-brand fw-bold text-white d-flex align-items-center" href="{{url('/')}}">
      <img src="{{asset('icon/brandicon.png')}}" alt="Brand" style="height: 45px;">
    </a>

    <!-- Cart + Toggler for Mobile -->
    <div class="d-lg-none d-flex align-items-center">
      <a class="btn text-white fw-semibold me-5 rounded-pill position-relative" style="background-color: #fd7e14; border: none;" href="{{ route('cart.index') }}">
        <i class="fa-solid fa-cart-shopping"></i> 
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge">
            {{ $cart_count ?? 0 }}
        </span>
      </a>
      <button class="navbar-toggler bg-light p-2" type="button" data-bs-toggle="collapse"
              data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>

    <!-- Navbar Collapse -->
    <div class="collapse navbar-collapse" id="navbarCollapse">

        <form class="d-flex ms-lg-auto my-2 my-lg-0 search-form" action="{{ route('products.search') }}" method="GET">
        <div class="input-group">
            <input 
            type="search" 
            name="q" 
            class="form-control rounded-end-0" 
            placeholder="Search products..." 
            aria-label="Search"
            value="{{ request('q') }}">
            <button class="btn btn-light text-primary rounded-start-0" type="submit">
            <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </div>
        </form>

      <!-- Desktop Links -->
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 d-none d-lg-flex align-items-center">
        <li class="nav-item"><a class="nav-link text-white me-3 fw-semibold" href="{{ route('vendor.login') }}" target="_blank">Become a Seller</a></li>
        <li class="nav-item me-5">
        <a class="btn px-3 py-1 text-white fw-semibold rounded-pill position-relative" 
            style="background-color: #fd7e14; border: none;" 
            href="{{ route('cart.index') }}">
            <i class="fa-solid fa-cart-shopping me-1"></i> 
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge">
                {{ $cart_count ?? 0 }}
            </span>
        </a>
        </li>

            @if(Auth::check())
                
                <li class="nav-item">
                    <a class="btn px-3 py-1 text-white fw-semibold rounded-pill" style="background-color: #ed8a00; border: none;" href="{{ route('dashboard.user') }}">
                        <i class="fa-solid fa-user-tie me-1"></i> Dashboard
                    </a>
                </li>
            @else
                
                <li class="nav-item">
                    <a class="btn px-3 py-1 text-white fw-semibold rounded-pill" style="background-color: #198754; border: none;" href="{{ route('login.user') }}">
                        <i class="fa-solid fa-user-tie me-1"></i> Login
                    </a>
                </li>
            @endif
      </ul>

      <!-- Mobile Menu: Login + Seller + Category Navbar -->
      <div class="d-lg-none mt-3">
        <div class="d-flex justify-content-between mb-3">

            @if(Auth::check())
                <a class="btn btn-warning text-white fw-semibold px-3 py-1" href="{{ route('dashboard.user') }}">
                    <i class="fa-solid fa-user-tie me-1"></i> Dashboard
                </a>
            @else
                <a class="btn btn-success text-white fw-semibold px-3 py-1" href="{{ route('login.user') }}">
                    <i class="fa-solid fa-user-tie me-1"></i> Login
                </a>
            @endauth

          <a class="btn btn-outline-light fw-semibold px-3 py-1" href="{{ route('vendor.login') }}" target="_blank">Become a Seller</a>
        </div>

        <ul class="navbar-nav">

        @foreach ($navCategories as $navCategory)

        @if ($navCategory->subcategories->count() > 0)
            
            
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-light fw-semibold" href="javascript:;"
            id="mobileElectronicsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            {{$navCategory->name}}
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item"
                        href="{{ route('category.show', ['categorySlug' => $navCategory->slug]) }}">
                        All Products
                </a></li>
                @foreach ($navCategory->subcategories as $subcategory)
                    
                <li><a class="dropdown-item"
                        href="{{ route('subcategory.show', ['categorySlug' => $navCategory->slug, 'subcategorySlug' => $subcategory->slug]) }}">
                        {{$subcategory->name}}
                </a></li>

                @endforeach

            </ul>
        </li>

        @endif

        @endforeach

        </ul>

      </div>

    </div>
  </div>
</nav>

<!-- Desktop Category Navbar -->

<div class="d-none d-lg-block" style="background-color: #007899;">
  <div class="container">
    <ul class="navbar-nav d-flex flex-row justify-content-center mb-0 py-2">

        @foreach ($navCategories as $navCategory)

        @if ($navCategory->subcategories->count() > 0)

            <li class="nav-item">
                <a class="nav-link text-light fw-semibold px-3 d-flex align-items-center" href="javascript:;">
                {{ $navCategory->name }} <i class="fa-solid fa-chevron-down dropdown-icon"></i>
                </a>

                <div class="submenu">
                    <a href="{{ route('category.show', ['categorySlug'=>$navCategory->slug]) }}">All Products</a>
                    
                    @foreach ($navCategory->subcategories as $subcategory)

                        <a href="{{ route('subcategory.show', ['categorySlug'=>$navCategory->slug, 'subcategorySlug'=>$subcategory->slug]) }}">{{$subcategory->name}}</a>

                    @endforeach
                </div>

            </li>

        @endif

        @endforeach

    </ul>
  </div>
</div>

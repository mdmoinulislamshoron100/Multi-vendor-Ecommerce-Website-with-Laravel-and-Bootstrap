<footer class="mt-5">
  <div class="container-fluid" style="background-color: #00546b;">
    <div class="row text-light py-4 px-2">

      <div class="col-lg-4 col-md-6 mb-4">
        <a class="navbar-brand text-warning h-font fs-2 mb-3 d-inline-block" href="{{url('/')}}">{{$footer->title}}</a>
        <p>{{ $footer->description }}</p>
      </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <h5 class="mb-4">All Categories</h5>
        <ul class="list-unstyled footer-links d-flex flex-wrap">
            @foreach ($footerCategories as $footerCategory)
                <li class="w-50">
                    <a href="{{ route('category.show', ['categorySlug' => $footerCategory->slug]) }}" class="text-light text-decoration-none">
                        {{ $footerCategory->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>


      <div class="col-lg-2 col-md-6 mb-4">
        <h5 class="mb-4">Follow Us</h5>
        <ul class="list-unstyled footer-links">
          <li><a href="{{ $footer->facebook }}" target="_blank" class="text-light text-decoration-none"><i class="fab fa-facebook me-2"></i>Facebook</a></li>
          <li><a href="{{ $footer->whatsapp }}" target="_blank" class="text-light text-decoration-none"><i class="fab fa-whatsapp me-2"></i>Whatsapp</a></li>
          <li><a href="{{ $footer->twitter }}" target="_blank" class="text-light text-decoration-none"><i class="fab fa-twitter me-2"></i>Twitter</a></li>
          <li><a href="{{ $footer->youtube }}" target="_blank" class="text-light text-decoration-none"><i class="fab fa-youtube me-2"></i>YouTube</a></li>
          <li><a href="{{ $footer->instagram }}" target="_blank" class="text-light text-decoration-none"><i class="fab fa-instagram me-2"></i>Instagram</a></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6 mb-4">
        <h5 class="mb-4">Contact Us</h5>
        <ul class="list-unstyled footer-links">
          <li><i class="fas fa-phone-alt me-2"></i><a href="tel:{{$footer->phone1}}" class="text-light text-decoration-none">{{$footer->phone1}}</a></li>
          <li><i class="fas fa-phone-alt me-2"></i><a href="tel:{{$footer->phone2}}" class="text-light text-decoration-none">{{$footer->phone2}}</a></li>
          <li><i class="fas fa-map-marker-alt me-2"></i><a href="{{ $footer->location }}" target="_blank" class="text-decoration-none text-light"><span>Location</span></a></li>
          <li><i class="fas fa-envelope me-2"></i><a href="mailto:{{ $footer->email }}" target="_blank" class="text-light text-decoration-none">{{ $footer->email }}</a></li>
        </ul>
      </div>

    </div>

    <div class="row">
      <div class="col-12 text-center text-light py-3" style="border-top: 1px solid rgba(255,255,255,0.2);">
        &copy; 2025 AuroShop. All rights reserved.
      </div>
    </div>
  </div>
</footer>

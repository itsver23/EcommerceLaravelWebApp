<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Meta -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="keywords" content="coffee, tea, specialty store, shop" />
  <meta name="description" content="Coffee & Tea Specialty Store - premium blends, accessories, and more." />
  <meta name="author" content="Coffee & Tea Specialty Store" />
  <link rel="shortcut icon" href="front_end/images/favicon.png" type="image/x-icon">

  <title>Coffee & Tea Specialty Store</title>

  <!-- Owl Carousel -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />

  <!-- Bootstrap -->
  <link rel="stylesheet" href="front_end/css/bootstrap.css" />

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

  <!-- Custom Styles -->
  <link rel="stylesheet" href="front_end/css/style.css" />
  <link rel="stylesheet" href="front_end/css/responsive.css" />
</head>

<body>
  <!-- Hero Area -->
  <div class="hero_area">
    <!-- Header -->
    <header class="header_section fixed-top bg-light shadow-sm py-2">
  <div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <span class="fs-5">COFFEE & TEA SPECIALTY STORE</span>
      <!-- Navigation -->
      <ul class="nav justify-content-center flex-grow-1">
        <li class="nav-item">
          <a class="nav-link text-dark fw-semibold" href="{{route('index')}}">🏠︎ HOME</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark fw-semibold" href="{{route('viewallproducts')}}">☕ PRODUCTS</a>
        </li>
      </ul>
      <!-- User Options -->
      <div class="d-flex align-items-center gap-2">
        @if(Auth::check())
          <a href="{{ route('dashboard') }}" class="btn btn-link btn-sm">
           ☰ DASHBOARD
          </a>
        @else
          <a href="{{ route('login') }}" class="btn btn-link btn-sm">
            ➡️LOGIN
          </a>
          <a href="{{ route('register') }}" class="btn btn-link btn-sm">
            ➡️SIGN UP
          </a>
        @endif
        <a href="{{route('cartproducts')}}" class="btn btn-link btn-sm">
          🛒 CART ({{ $count ?? 0 }})
        </a>
      </div>
    </div>
  </div>
</header>

    <!-- End Header -->

  <!-- Shop Section -->
  <section class="shop_section layout_padding bg-light">
    <div class="container">
      @yield('index')
      @yield('product_details')
      @yield('all_products')
      @yield('viewcart_products')
    </div>
  </section>

  <!-- Scripts -->
  <script src="front_end/js/jquery-3.4.1.min.js"></script>
  <script src="front_end/js/bootstrap.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
</body>
</html>

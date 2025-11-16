<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Coffee & Tea Specialty Store</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS-->
  <link rel="stylesheet" href="admin/vendor/bootstrap/css/bootstrap.min.css">
  <!-- Font Awesome CSS-->
  <link rel="stylesheet" href="admin/vendor/font-awesome/css/font-awesome.min.css">
  <!-- Custom CSS-->
  <link rel="stylesheet" href="admin/css/custom.css">
</head>
<body>
<header class="header">
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container-fluid">
      <a href="{{route('index')}}" class="navbar-brand d-flex align-items-center">
        <i class="fa fa-coffee text-warning mr-2"></i>
        <span class="font-weight-bold text-dark">Back to Home</span>
      </a>
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-dark" href="#" data-toggle="dropdown">
            <i class="fa fa-user-circle"></i> Admin
          </a>
          <div class="dropdown-menu dropdown-menu-right">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="dropdown-item text-dark">
                <i class="fa fa-sign-out"></i> Log Out
              </button>
            </form>
          </div>
        </li>
      </ul>
    </div>
  </nav>
</header>

<div class="d-flex align-items-stretch">
  <!-- Sidebar -->

  <!-- Page Content -->
  <div class="page-content">
    <div class="page-header mb-4"></div>

    <!-- Dashboard Cards -->
    <div class="row">
      <div class="col-md-4">
        <div class="card text-center">
          <div class="card-body">
            <i class="fa fa-cube fa-2x text-primary mb-2"></i>
            <h5 class="card-title">Products</h5>
            <a href="{{route('admin.addproduct')}}" class="btn btn-sm btn-primary">Add</a>
            <a href="{{route('admin.viewproduct')}}" class="btn btn-sm btn-primary">View</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-center">
          <div class="card-body">
            <i class="fa fa-list fa-2x text-success mb-2"></i>
            <h5 class="card-title">Categories</h5>
            <a href="{{route('admin.addcategory')}}" class="btn btn-sm btn-success">Add</a>
            <a href="{{route('admin.viewcategory')}}" class="btn btn-sm btn-success">View</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-center">
          <div class="card-body">
            <i class="fa fa-shopping-cart fa-2x text-warning mb-2"></i>
            <h5 class="card-title">Orders</h5>
            <a href="{{route('admin.view_orders')}}" class="btn btn-sm btn-warning">View</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Yield Sections -->
    <section class="mt-4">
      @yield('dashboard')
      @yield('add_category')
      @yield('view_category')
      @yield('update_category')
      @yield('add_product')
      @yield('view_orders')
    </section>
  </div>
</div>

<!-- Scripts -->
<script src="admin/vendor/jquery/jquery.min.js"></script>
<script src="admin/vendor/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>

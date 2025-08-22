{{-- @if (Cache::has('app')) @dd(Cache::get('app')) @endif --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="refresh" content="{{ (config('session.lifetime') + 0.5) * 60 }}">
  <title>{{ $page_title }} :: {{ Cache::get('app')->code }}</title>
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Archivo:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Lexend:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/fontawesome-free/css/all.min.css">
  <!-- Toastr -->
  <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/toastr/toastr.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('adminlte') }}/dist/css/adminlte.min.css">
  @yield('customCSSLibrary')
  <!-- custom CSS -->
  <link rel="stylesheet" href="{{ asset('styles') }}/style.css">
</head>
<body class="hold-transition layout-top-nav layout-navbar-fixed" onclick="removeItemList()">
<div class="wrapper">
  <!-- Navbar -->
  @include('partials.navbar')
  <!-- /.navbar -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      @if (!isset($title_on_header) || $title_on_header == true)
      <div class="container">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 d-inline-block">{{ $page_title }}</h1>
            @auth
            @if (isset($urlmanage) && ($ismanagedbyeditor || Auth::user()->role=='admin'))
              &nbsp;&nbsp;&nbsp;&nbsp;
              <a href="{{ $urlmanage }}" class="btn btn-primary btn-sm align-bottom"><i class="fas fa-clipboard-list"></i> {{ __('Kelola') }}</a>
            @endisset
            @endauth
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              @php
                  if (strlen($breadcrumb)) {
                    echo '<li class="breadcrumb-item">' . __('Beranda')
                       . '</li>';
                    $breadcrumb = explode("|", $breadcrumb);
                    for ($i = 0; $i < count($breadcrumb); $i++) {
                      if ($i == count($breadcrumb)-1) echo '<li class="breadcrumb-item active">' . $breadcrumb[$i] . '</li>';
                      else echo '<li class="breadcrumb-item">' . $breadcrumb[$i] . '</li>';
                    }
                  }
              @endphp
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
      @endif
    </div>      
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container">
        @hasSection('menu_top_content')
        <div class="row">
          <div class="col-lg">
            <div class="card">
              <div class="card-body">
                @yield('menu_top_content')
              </div>
            </div>
          </div>
        </div>
        @endif
        @hasSection('dashboard_menu')
          @yield('dashboard_menu')
        @else
          <div class="row">
            <div class="col-lg">
              <div class="card">
                <div class="card-body">
                  @yield('menu_content')
                </div>
              </div>
            </div>
          </div>
          @endif
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Main Footer -->
  @include('partials.footer')
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->

<!-- jQuery -->
<script src="{{ asset('adminlte') }}/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('adminlte') }}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('adminlte') }}/plugins/moment/moment.min.js"></script>
<!-- Select2 -->
<script src="{{ asset('adminlte') }}/plugins/select2/js/select2.min.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="{{ asset('adminlte') }}/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Toastr -->
<script src="{{ asset('adminlte') }}/plugins/toastr/toastr.min.js"></script>
<!-- AdminLTE App -->
<script src="{{ asset('adminlte') }}/dist/js/adminlte.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="{{ asset('adminlte') }}/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="{{ asset('adminlte') }}/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="{{ asset('adminlte') }}/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="{{ asset('adminlte') }}/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="{{ asset('adminlte') }}/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="{{ asset('adminlte') }}/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="{{ asset('adminlte') }}/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="{{ asset('adminlte') }}/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="{{ asset('adminlte') }}/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="{{ asset('adminlte') }}/plugins/chart.js/Chart.min.js"></script>
<script src="{{ asset('scripts') }}/script.js"></script>
@yield('customJSLibrary')
<script>
  @if(session()->has('successMsg'))
    toastr.success('{{ session('successMsg') }}');
    @php session()->forget('successMsg') @endphp
  @endif
  @if(session()->has('errorMsg'))
    toastr.error('{{ session('errorMsg') }}');
    @php session()->forget('errorMsg') @endphp
  @endif
  var APP_URL = {!! json_encode(url('/')) !!};
  @yield('customJS')
  $('.select2').select2();
  $('#reservationdate').datetimepicker({
    format: 'YYYY-MM-DD'
  });
  $(function() {
    $("#datatable-1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false, "buttons": ["colvis"]
    }).buttons().container().appendTo("#datatable-1_wrapper .col-md-6:eq(0)");
    $("#datatable-chart").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false, "info": false, "pageLength": 8, "dom": '<"pull-left"f>tp',
    });
    $(".datatable-v").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false, "info": false, "pageLength": 5, "ordering": false, "dom": '<"pull-left"f>tp',
    });
  });
  @auth cntNotification(); @endauth
</script>
</body>
</html>

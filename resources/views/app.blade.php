
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>@yield('title')</title>

 <!-- header:start-->
  @include('layout.header')
  <!-- header:end-->
<!-- /END GA --></head>

<body>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>
         <!-- nav:start -->
          @include('layout.navbar')
           <!-- nav:end -->
                
         <!-- sidebar:start -->   
            @include('layout.dashboard')
            <!-- sidebar:end -->
      <!-- Main Content -->
      <div class="main-content">
      <!-- content:start-->
        @yield('content')
        <!-- content:end-->
      </div>
      <footer class="main-footer">
        <div class="footer-left">
          Copyright &copy; 2018 <div class="bullet"></div> Design By <a href="https://nauval.in/">Belal Hasan</a>
        </div>
        <div class="footer-right">
          
        </div>
      </footer>
    </div>
  </div>

  <!-- footer:start-->
   @include('layout.footer')
  <!-- footer:end-->
</body>
</html>
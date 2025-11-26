<!DOCTYPE html>
<html lang="en">

<head>
    <title>@yield('title')</title>
    <!---head :start -->
    @include('backend.partiels.header')
    <!-- head :end -->


    <!-- /END GA -->
</head>

<body>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>
            <!-- navbar :start -->
            @include('backend.partiels.navbar')
            <!-- navbar :end -->
            <div class="main-sidebar sidebar-style-2">
                <!-- aside :start -->
                @include('backend.partiels.aside')
                <!-- aside :end -->
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <!-- section:start -->
                @yield('content')
                <!-- section:end -->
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

    <!---scripts :start -->
    @include('backend.partiels.footer')
    <!-- scripts :end -->
</body>

</html>
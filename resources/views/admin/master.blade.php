<!DOCTYPE html>
<html lang="en">

<head>

    <!-- begin::GXON Meta Basic -->
    <meta charset="utf-8">
    <meta name="theme-color" content="#316AFF">
    <meta name="robots" content="index, follow">
    <meta name="author" content="LayoutDrop">
    <meta name="format-detection" content="telephone=no">
    <meta name="keywords" content="HR Management, HR Dashboard, Admin Template, Admin Dashboard, Bootstrap Admin, HR Admin Panel, Employee Management, Human Resources Dashboard, Responsive Admin Template, Web App Dashboard, HRMS Admin, Staff Management Dashboard, Bootstrap 5 Admin, Modern Admin Template, Admin UI Kit, ThemeForest Admin Template, SaaS Dashboard, Project Management Admin, HR Web Application, RTL Dashboard">
    <meta name="description" content="GXON is a professional and modern HR Management Admin Dashboard Template built with Bootstrap. It includes light and dark modes, and is ideal for managing employees, attendance, payroll, recruitment, and more — perfect for HR software and admin panels.">
    <!-- end::GXON Meta Basic -->

    <!-- begin::GXON Meta Social -->
    <meta property="og:asset" content="index-2.html">
    <meta property="og:site_name" content="GXON HR Management Admin Dashboard Template + RTL">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_US">
    <meta property="og:title" content="GXON HR Management Admin Dashboard Template + RTL">
    <meta property="og:description" content="GXON is a professional and modern HR Management Admin Dashboard Template built with Bootstrap. It includes light and dark modes, and is ideal for managing employees, attendance, payroll, recruitment, and more — perfect for HR software and admin panels.">
    <meta property="og:image" content="preview.png">
    <!-- end::GXON Meta Social -->

    <!-- begin::GXON Meta Twitter -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:asset" content="index-2.html">
    <meta name="twitter:creator" content="@layoutdrop">
    <meta name="twitter:title" content="GXON HR Management Admin Dashboard Template + RTL">
    <meta name="twitter:description" content="GXON is a professional and modern HR Management Admin Dashboard Template built with Bootstrap. It includes light and dark modes, and is ideal for managing employees, attendance, payroll, recruitment, and more — perfect for HR software and admin panels.">
    <!-- end::GXON Meta Twitter -->

    <!-- begin::GXON Website Page Title -->
    <title>GXON HR Management Admin Dashboard Template + RTL</title>
    <!-- end::GXON Website Page Title -->

    <!-- begin::GXON Mobile Specific -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- end::GXON Mobile Specific -->

    <!-- begin::GXON Favicon Tags -->
    <link rel="icon" type="image/png" href="{{asset('admin/assets/images/favicon.png')}}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{asset('admin/assets/images/apple-touch-icon.png')}}">
    <!-- end::GXON Favicon Tags -->

    <!-- begin::GXON Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&amp;display=swap" rel="stylesheet">
    <!-- end::GXON Google Fonts -->

    <!-- begin::GXON Required Stylesheet -->
    <link rel="stylesheet" href="{{asset('admin/assets/libs/flaticon/css/all/all.css')}}">
    <link rel="stylesheet" href="{{asset('admin/assets/libs/lucide/lucide.css')}}">
    <link rel="stylesheet" href="{{asset('admin/assets/libs/fontawesome/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('admin/assets/libs/simplebar/simplebar.css')}}">
    <link rel="stylesheet" href="{{asset('admin/assets/libs/node-waves/waves.css')}}">
    <link rel="stylesheet" href="{{asset('admin/assets/libs/bootstrap-select/css/bootstrap-select.min.css')}}">
    <!-- end::GXON Required Stylesheet -->

    <!-- begin::GXON CSS Stylesheet -->
    <link rel="stylesheet" href="{{asset('admin/assets/libs/flatpickr/flatpickr.min.css')}}">
    <link rel="stylesheet" href="{{asset('admin/assets/libs/datatables/datatables.min.css')}}">
    <link rel="stylesheet" href="{{asset('admin/assets/css/styles.css')}}">
    <!-- end::GXON CSS Stylesheet -->

    <!-- begin::GXON Googletagmanager -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-XWVQM68HHQ"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-XWVQM68HHQ', {
            'cookie_flags': 'SameSite=None;Secure',
            'send_page_view': true
        });
    </script>
    <!-- end::GXON Googletagmanager -->

</head>


<body>
    @auth
        @if(Auth::user()->is_admin)
            <div class="page-layout">
                @include('admin.include.header')

                @include('admin.include.sidebar-menu')
                <main>
                    @yield('content')
                </main>
                @include('admin.include.footer')
            </div>
        @else
            <main>
                @yield('content')
            </main>
        @endif
    @else
        <main>
            @yield('content')
        </main>
    @endauth

    <!-- begin::GXON Page Scripts -->
    <script src="{{asset('admin/assets/libs/global/global.min.js')}}"></script>
    <script src="{{asset('admin/assets/libs/sortable/Sortable.min.js')}}"></script>
    <script src="{{asset('admin/assets/libs/chartjs/chart.js')}}"></script>
    <script src="{{asset('admin/assets/libs/flatpickr/flatpickr.min.js')}}"></script>
    <script src="{{asset('admin/assets/libs/apexcharts/apexcharts.min.js')}}"></script>
    <script src="{{asset('admin/assets/libs/datatables/datatables.min.js')}}"></script>
    <script src="{{asset('admin/assets/js/dashboard.js')}}"></script>
    <script src="{{asset('admin/assets/js/todolist.js')}}"></script>
    <script src="{{asset('admin/assets/js/appSettings.js')}}"></script>
    <script src="{{asset('admin/assets/js/main.js')}}"></script>
    <!-- end::GXON Page Scripts -->
</body>

</html>
<!DOCTYPE html>
<html lang="id">
@include('layouts.header')

<body data-topbar="dark">
    <div id="layout-wrapper">
        @include('layouts.navbar')
        @include('layouts.sidebar')
        <div class="main-content">
            <div class="page-content">
                @yield('content')
            </div>
            @include('layouts.footer')
        </div>
    </div>
</body>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>{{ config('app.name') }} - Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesdesign" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('theme/images/logo.png') }}">
    <!-- Bootstrap Css -->
    <link href="{{ asset('theme/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('theme/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('theme/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />
</head>

<body class="auth-body-bg">
    <div class="bg-overlay"></div>
    <div class="wrapper-page">
        <div class="container-fluid p-0">
            <div class="card">
                <div class="card-body">
                    <div class="text-center mt-4">
                        <div class="mb-3">
                            <a href="#" class="auth-logo">
                                <img src="{{ asset('theme/images/logo.png') }}" height="120"
                                class="logo-dark mx-auto" alt="">
                            </a>
                        </div>
                    </div>

                    <h4 class="text-center font-size-30"><b>Sistem Bimbingan Konseling</b></h4>
                    <h4 class="text-center font-size-20"><b>Halaman Login</b></h4>

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }} </div>
                    @endif

                    <div class="p-3">
                        <form action="{{ route('auth.login') }}" method="POST" class="form-horizontal mt-1">
                            @csrf
                            <!-- Username -->
                            <div class="mb-3">
                                <input type="text" name="username" class="form-control" placeholder="Username" value="{{ old('username') }}" style="border-radius: 30px" required>
                                @error('username')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                    
                            <!-- Password -->
                            <div class="mb-3">
                                <input type="password" name="password" class="form-control" placeholder="Password" style="border-radius: 30px" required>
                                @error('password')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                    
                            <!-- Submit -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-dark w-100" style="border-radius: 30px">Log In</button>
                            </div>

                            <div class="row">
                                <div class="col-sm-12 text-center mt-3">
                                    <script>
                                        document.write(new Date().getFullYear())
                                    </script> © {{ config('app.name') }}.
                                </div>
                            </div>
                        </form>
                    </div>                    
                    <!-- end -->
                </div>
                <!-- end cardbody -->
            </div>
            <!-- end card -->
        </div>
        <!-- end container -->
    </div>
    <!-- end -->

    <!-- JAVASCRIPT -->
    <script src="{{ asset('theme/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('theme/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('theme/libs/metismenu/metisMenu.min.js') }}"></script>
    <script src="{{ asset('theme/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('theme/libs/node-waves/waves.min.js') }}"></script>

    <script src="{{ asset('theme/js/app.js') }}"></script>

</body>

</html>

@extends('frontend.master')
@section('title', 'Login - Register')
@section('content')
<main class="main">
    <div class="page-header breadcrumb-wrap">
        <div class="container">
            <div class="breadcrumb">
                <a href="index.html" rel="nofollow">Home</a>
                <span></span> Pages
                <span></span> Login / Register
            </div>
        </div>
    </div>
    <section class="pt-150 pb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 m-auto">
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="login_wrap widget-taber-content p-30 background-white border-radius-10 mb-md-5 mb-lg-0 mb-sm-5">
                                <div class="padding_eight_all bg-white">
                                    <div class="heading_s1">
                                        <h3 class="mb-30">Login</h3>
                                    </div>
                                    <form action="{{route('login.submit')}}" method="post">
                                        @csrf
                                        @if ($errors->login->any())
                                        <div class="alert alert-danger">
                                            <ul>
                                                @foreach ($errors->login->all() as $error)
                                                <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        @endif
                                        <div class="form-group">
                                            <input type="email" required name="login_email" value="{{ old('login_email') }}" class="@error('login_email', 'login') is-invalid @enderror" placeholder="Your Email">
                                            @error('login_email', 'login')<div class="text-danger font-sm mt-1">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="form-group">
                                            <input required type="password" name="login_password" class="@error('login_password', 'login') is-invalid @enderror" placeholder="Password">
                                            @error('login_password', 'login')<div class="text-danger font-sm mt-1">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="login_footer form-group">
                                            <div class="chek-form">
                                                <div class="custome-checkbox">
                                                    <input class="form-check-input" type="checkbox" name="remember" id="exampleCheckbox1" value="">
                                                    <label class="form-check-label" for="exampleCheckbox1"><span>Remember me</span></label>
                                                </div>
                                            </div>
                                            <a class="text-muted" href="#">Forgot password?</a>
                                        </div>
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-fill-out btn-block hover-up" name="login">Log in</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-1"></div>
                        <div class="col-lg-6">
                            <div class="login_wrap widget-taber-content p-30 background-white border-radius-5">
                                <div class="padding_eight_all bg-white">
                                    <div class="heading_s1">
                                        <h3 class="mb-30">Create an Account</h3>
                                    </div>
                                    <p class="mb-50 font-sm">
                                        Your personal data will be used to support your experience throughout this website, to manage access to your account, and for other purposes described in our privacy policy
                                    </p>
                                    <form action="{{route('register')}}" method="post">
                                        @csrf
                                        @if ($errors->register->any())
                                        <div class="alert alert-danger">
                                            <ul>
                                                @foreach ($errors->register->all() as $error)
                                                <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        @endif

                                        <div class="form-group">
                                            <input type="text" required name="register_name" value="{{ old('register_name') }}" class="@error('register_name', 'register') is-invalid @enderror" placeholder="Username">
                                            @error('register_name', 'register')<div class="text-danger font-sm mt-1">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="form-group">
                                            <input type="email" required name="register_email" value="{{ old('register_email') }}" class="@error('register_email', 'register') is-invalid @enderror" placeholder="Email">
                                            @error('register_email', 'register')<div class="text-danger font-sm mt-1">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="form-group">
                                            <input required type="password" name="register_password" class="@error('register_password', 'register') is-invalid @enderror" placeholder="Password">
                                            @error('register_password', 'register')<div class="text-danger font-sm mt-1">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="form-group">
                                            <input
                                                type="password"
                                                name="register_password_confirmation"
                                                required
                                                placeholder="Confirm Password">
                                        </div>
                                        <div class="login_footer form-group">
                                            <div class="chek-form">
                                                <div class="custome-checkbox">
                                                    <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox12" value="">
                                                    <label class="form-check-label" for="exampleCheckbox12"><span>I agree to terms &amp; Policy.</span></label>
                                                </div>
                                            </div>
                                            <a href="{{url('/privacy-policy')}}"><i class="fi-rs-book-alt mr-5 text-muted"></i>Lean more</a>
                                        </div>
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-fill-out btn-block hover-up" name="login">Submit &amp; Register</button>
                                        </div>
                                    </form>
                                 </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

@endsection
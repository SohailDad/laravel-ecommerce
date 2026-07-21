@extends('admin.master')

@section('title', 'Admin Login')

@section('content')
<div class="d-flex align-items-center justify-content-center min-vh-100 px-3 py-5">
    <div class="container">
        <div class="row justify-content-center w-100 mx-0">
            <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
                <div class="card shadow-sm" >
                    <div class="card-body px-4 py-5">
                        <h3 class="mb-3">Admin Login</h3>
                        <p class="text-muted">Sign in to access the dashboard.</p>

                        @if (isset($errors) && $errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('admin.login.submit') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" class="form-control" required>
                                    <button type="button" class="btn btn-white border text-muted" id="togglePassword" aria-label="Show password">
                                        <i class="fa-regular fa-eye" id="passwordEyeIcon"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('togglePassword').addEventListener('click', function () {
    const password = document.getElementById('password');
    const icon = document.getElementById('passwordEyeIcon');
    const showPassword = password.type === 'password';

    password.type = showPassword ? 'text' : 'password';
    icon.classList.toggle('fa-eye', !showPassword);
    icon.classList.toggle('fa-eye-slash', showPassword);
    this.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
});
</script>
@endsection

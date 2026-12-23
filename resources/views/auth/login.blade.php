@extends('layouts.app')

@section('content')

<div class="admin-login-area">

    <div class="container">

        <div class="row justify-content-center align-items-center">

            {{-- LEFT BRANDING PANEL --}}
            <div class="col-lg-5">

                <div class="admin-login-intro">

                    <div class="admin-login-brand">

                        <div class="admin-login-brand-icon">
                            <i class="fas fa-hands-helping"></i>
                        </div>

                        <h3>Teule Kenya</h3>

                        <p>
                            Chombo Cha Upendo – Vessel of Love.
                            Serving children and communities through
                            love, care and empowerment.
                        </p>

                    </div>

                    <div class="admin-login-message">

                        <div class="admin-login-accent"></div>

                        <h4>
                            Welcome to the Administration Portal.
                        </h4>

                        <p>
                            Manage organisational operations,
                            donor relationships and programme
                            information through your secure
                            administration workspace.
                        </p>

                    </div>

                    {{-- QUICK LINKS --}}
                    <div class="admin-login-quick-links">

                        <div class="admin-login-quick-links-title">
                            Explore Teule Kenya
                        </div>

                        <div class="admin-login-quick-links-list">

                            <a href="{{ route('giving-tuesday') }}">
                                <i class="fas fa-home"></i>
                                Home
                            </a>

                            <a href="{{ route('aboutus_home') }}">
                                <i class="fas fa-info-circle"></i>
                                About Us
                            </a>

                            <a href="{{ route('program') }}">
                                <i class="fas fa-hands-helping"></i>
                                Our Programs
                            </a>

                            <a href="{{ route('sponsorship') }}">
                                <i class="fas fa-heart"></i>
                                Sponsorship
                            </a>

                            <a href="{{ route('contact') }}">
                                <i class="fas fa-envelope"></i>
                                Contact
                            </a>

                        </div>

                    </div>

                </div>

            </div>


            {{-- RIGHT LOGIN PANEL --}}
            <div class="col-lg-5">

                <div class="admin-login-card">

                    <div class="admin-login-form-panel">

                        <div class="admin-login-heading">

                            <span class="admin-login-eyebrow">
                                SECURE ACCESS
                            </span>

                            <h2>Admin Login</h2>

                            <p>
                                Sign in to access your administration dashboard.
                            </p>

                        </div>


                        {{-- LOGIN ERRORS --}}
                        @if ($errors->any())
                            <div class="admin-login-error">
                                <i class="fas fa-exclamation-circle"></i>

                                <div>
                                    @foreach ($errors->all() as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            </div>
                        @endif


                        <form
                            method="POST"
                            action="{{ route('login') }}"
                            id="adminLoginForm"
                        >

                            @csrf

                            {{-- EMAIL --}}
                            <div class="admin-login-field">

                                <label for="email">
                                    Email Address
                                </label>

                                <div class="admin-login-input">

                                    <i class="fas fa-envelope"></i>

                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        placeholder="Enter your email address"
                                        autocomplete="username"
                                        required
                                        autofocus
                                        class="@error('email') is-invalid @enderror"
                                    >

                                </div>

                                @error('email')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>


                            {{-- PASSWORD --}}
                            <div class="admin-login-field">

                                <label for="password">
                                    Password
                                </label>

                                <div class="admin-login-input">

                                    <i class="fas fa-lock"></i>

                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        placeholder="Enter your password"
                                        autocomplete="current-password"
                                        required
                                        class="@error('password') is-invalid @enderror"
                                    >

                                    <button
                                        type="button"
                                        class="admin-password-toggle"
                                        id="togglePassword"
                                        aria-label="Show password"
                                    >
                                        <i class="fas fa-eye"></i>
                                    </button>

                                </div>

                                @error('password')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>


                            {{-- OPTIONS --}}
                            <div class="admin-login-options">

                                <label class="admin-login-remember">

                                    <input
                                        type="checkbox"
                                        name="remember"
                                        {{ old('remember') ? 'checked' : '' }}
                                    >

                                    <span>Remember me</span>

                                </label>

                                @if (Route::has('password.request'))
                                    <a
                                        href="{{ route('password.request') }}"
                                        class="admin-login-forgot"
                                    >
                                        Forgot Password?
                                    </a>
                                @endif

                            </div>


                            {{-- SUBMIT BUTTON --}}
                            <button
                                type="submit"
                                class="admin-login-submit"
                                id="loginSubmit"
                            >

                                <span class="login-submit-text">
                                    Sign In
                                </span>

                                <span
                                    class="login-submit-loading"
                                    style="display: none;"
                                >
                                    <i class="fas fa-circle-notch fa-spin"></i>
                                    Signing In...
                                </span>

                                <i class="fas fa-arrow-right login-submit-arrow"></i>

                            </button>


                            {{-- SECURITY NOTE --}}
                            <div class="admin-login-security">

                                <i class="fas fa-shield-alt"></i>

                                <span>
                                    Your access is protected by secure authentication.
                                </span>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection


@push('styles')
<style>

/* =====================================================
   LOGIN PAGE AREA
===================================================== */

.admin-login-area {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    padding: 65px 15px;
    background: #f5f6fa;
    overflow: hidden;
}

.admin-login-area::before {
    content: "";
    position: absolute;
    width: 450px;
    height: 450px;
    border-radius: 50%;
    background: rgba(0, 9, 106, 0.035);
    top: -180px;
    left: -150px;
}

.admin-login-area::after {
    content: "";
    position: absolute;
    width: 350px;
    height: 350px;
    border-radius: 50%;
    background: rgba(239, 71, 0, 0.035);
    bottom: -150px;
    right: -100px;
}

.admin-login-area > .container {
    position: relative;
    z-index: 2;
}


/* =====================================================
   LEFT BRANDING PANEL
===================================================== */

.admin-login-intro {
    position: relative;
    min-height: 550px;
    padding: 55px 45px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    background: #00096A;
    border-radius: 16px 0 0 16px;
    overflow: hidden;
}

.admin-login-intro::before {
    content: "";
    position: absolute;
    width: 280px;
    height: 280px;
    right: -120px;
    top: -100px;
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 50%;
}

.admin-login-intro::after {
    content: "";
    position: absolute;
    width: 200px;
    height: 200px;
    right: -80px;
    top: -60px;
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 50%;
}

.admin-login-brand,
.admin-login-message,
.admin-login-quick-links {
    position: relative;
    z-index: 1;
}

.admin-login-brand-icon {
    width: 65px;
    height: 65px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 25px;
    border-radius: 14px;
    background: rgba(255,255,255,0.12);
    color: var(--main-color--green);
    font-size: 27px;
}

.admin-login-brand h3 {
    color: #fff;
    font-size: 30px;
    font-weight: 800;
    margin-bottom: 14px;
}

.admin-login-brand p {
    max-width: 360px;
    color: rgba(255,255,255,0.75);
    font-size: 14px;
    line-height: 1.8;
    margin-bottom: 0;
}

.admin-login-message {
    margin-top: 65px;
}

.admin-login-accent {
    width: 45px;
    height: 4px;
    margin-bottom: 22px;
    border-radius: 5px;
    background: var(--main-color--green);
}

.admin-login-message h4 {
    color: #fff;
    font-size: 21px;
    font-weight: 700;
    line-height: 1.5;
    margin-bottom: 13px;
}

.admin-login-message p {
    color: rgba(255,255,255,0.7);
    font-size: 13px;
    line-height: 1.8;
    margin-bottom: 0;
}


/* =====================================================
   LEFT PANEL QUICK LINKS
===================================================== */

.admin-login-quick-links {
    margin-top: 45px;
    padding-top: 22px;
    border-top: 1px solid rgba(255,255,255,0.15);
}

.admin-login-quick-links-title {
    color: rgba(255,255,255,0.55);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.3px;
    text-transform: uppercase;
    margin-bottom: 14px;
}

.admin-login-quick-links-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 18px;
}

.admin-login-quick-links-list a {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: rgba(255,255,255,0.85);
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all .2s ease;
}

.admin-login-quick-links-list a:hover {
    color: var(--main-color--green);
    transform: translateX(2px);
}

.admin-login-quick-links-list i {
    font-size: 12px;
    color: var(--main-color--green);
}


/* =====================================================
   RIGHT LOGIN CARD
===================================================== */

.admin-login-card {
    min-height: 550px;
    height: 100%;
    display: flex;
    align-items: center;
    padding: 45px;
    background: #fff;
    border-radius: 0 16px 16px 0;
    box-shadow: 10px 15px 45px rgba(0,0,0,0.06);
}

.admin-login-form-panel {
    width: 100%;
}

.admin-login-heading {
    margin-bottom: 35px;
}

.admin-login-eyebrow {
    display: inline-block;
    margin-bottom: 12px;
    color: var(--main-color--green);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.admin-login-heading h2 {
    color: #00096A;
    font-size: 29px;
    font-weight: 800;
    margin-bottom: 9px;
}

.admin-login-heading p {
    color: #85859a;
    font-size: 13px;
    margin-bottom: 0;
}


/* =====================================================
   FORM FIELDS
===================================================== */

.admin-login-field {
    margin-bottom: 23px;
}

.admin-login-field label {
    display: block;
    color: #34344b;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 9px;
}

.admin-login-input {
    position: relative;
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    min-height: 52px;
    padding: 0 14px;
    border: 1px solid #e3e5ee;
    border-radius: 9px;
    background: #fafbfe;
    transition: all 0.2s ease;
}

.admin-login-input > i {
    position: static;
    transform: none;
    flex: 0 0 18px;
    color: #9292a5;
    font-size: 15px;
    text-align: center;
}

.admin-login-input input {
    flex: 1;
    min-width: 0;
    width: 100%;
    height: 50px;
    padding: 10px 0;
    border: none;
    border-radius: 0;
    background: transparent;
    color: #25253b;
    font-size: 14px;
    outline: none;
    box-shadow: none;
}

.admin-login-input input::placeholder {
    color: #a5a5b4;
}

.admin-login-input:focus-within {
    border-color: #00096A;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(0, 9, 106, 0.07);
}

.admin-login-input input:focus {
    border: none;
    background: transparent;
    box-shadow: none;
}

.admin-login-input input.is-invalid {
    border: none;
}

.admin-password-toggle {
    position: static;
    flex: 0 0 auto;
    border: 0;
    background: transparent;
    color: #88889b;
    padding: 5px;
    cursor: pointer;
}

.admin-password-toggle:hover {
    color: #00096A;
}


/* =====================================================
   REMEMBER / FORGOT PASSWORD
===================================================== */

.admin-login-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin: 5px 0 25px;
}

.admin-login-remember {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #77778b;
    font-size: 12px;
    font-weight: 500;
    margin: 0;
    cursor: pointer;
}

.admin-login-remember input {
    width: 15px;
    height: 15px;
    accent-color: #00096A;
    cursor: pointer;
}

.admin-login-forgot {
    color: #00096A;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}

.admin-login-forgot:hover {
    color: var(--main-color--green);
}


/* =====================================================
   LOGIN BUTTON
===================================================== */

.admin-login-submit {
    width: 100%;
    min-height: 52px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    border: none;
    border-radius: 9px;
    background: #00096A;
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    transition: all 0.25s ease;
    cursor: pointer;
}

.admin-login-submit i {
    font-size: 13px;
    transition: transform 0.2s ease;
}

.admin-login-submit:hover {
    background: #000052;
    color: #fff;
    box-shadow: 0 8px 20px rgba(0,9,106,0.15);
}

.admin-login-submit:hover i {
    transform: translateX(4px);
}

/* LOADING STATE */

.admin-login-submit:disabled {
    opacity: 0.85;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.admin-login-submit.is-loading {
    justify-content: center;
    gap: 10px;
}

.login-submit-loading {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
}

.login-submit-loading i {
    font-size: 15px;
}


/* =====================================================
   SECURITY NOTE
===================================================== */

.admin-login-security {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 25px;
    color: #9999aa;
    font-size: 11px;
    text-align: center;
}

.admin-login-security i {
    color: var(--main-color--green);
}


/* =====================================================
   ERROR MESSAGE
===================================================== */

.admin-login-error {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    margin-bottom: 22px;
    border: 1px solid #f3caca;
    border-radius: 8px;
    background: #fff5f5;
    color: #bd3333;
    font-size: 12px;
    line-height: 1.6;
}

.admin-login-error > i {
    margin-top: 2px;
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 991px) {

    .admin-login-area {
        padding: 40px 15px;
    }

    .admin-login-intro {
        min-height: auto;
        padding: 40px;
        border-radius: 14px 14px 0 0;
    }

    .admin-login-message {
        margin-top: 35px;
    }

    .admin-login-quick-links {
        margin-top: 30px;
    }

    .admin-login-card {
        min-height: auto;
        padding: 40px;
        border-radius: 0 0 14px 14px;
    }

}

@media (max-width: 575px) {

    .admin-login-area {
        padding: 20px 10px;
    }

    .admin-login-intro {
        padding: 30px 25px;
    }

    .admin-login-brand h3 {
        font-size: 25px;
    }

    .admin-login-message h4 {
        font-size: 18px;
    }

    .admin-login-quick-links-list {
        gap: 12px 16px;
    }

    .admin-login-card {
        padding: 30px 25px;
    }

    .admin-login-heading h2 {
        font-size: 25px;
    }

    .admin-login-options {
        align-items: flex-start;
    }

}

</style>
@endpush


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =================================================
       PASSWORD VISIBILITY TOGGLE
    ================================================= */

    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (togglePassword && passwordInput) {

        togglePassword.addEventListener('click', function () {

            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            const icon = this.querySelector('i');

            icon.classList.toggle('fa-eye', !isPassword);
            icon.classList.toggle('fa-eye-slash', isPassword);

            this.setAttribute(
                'aria-label',
                isPassword ? 'Hide password' : 'Show password'
            );

        });

    }


    /* =================================================
       LOGIN LOADING STATE
    ================================================= */

    const loginForm = document.getElementById('adminLoginForm');
    const loginSubmit = document.getElementById('loginSubmit');

    if (loginForm && loginSubmit) {

        loginForm.addEventListener('submit', function (event) {

            // Prevent duplicate submissions.
            if (loginSubmit.disabled) {
                event.preventDefault();
                return;
            }

            // Allow native HTML validation to run.
            if (!loginForm.checkValidity()) {
                return;
            }

            loginSubmit.disabled = true;
            loginSubmit.classList.add('is-loading');

            loginSubmit.querySelector('.login-submit-text').style.display = 'none';

            loginSubmit.querySelector('.login-submit-loading').style.display = 'inline-flex';

            loginSubmit.querySelector('.login-submit-arrow').style.display = 'none';

        });

    }

});
</script>
@endpush
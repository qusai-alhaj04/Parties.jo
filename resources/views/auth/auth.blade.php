<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | Parties.jo</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        :root {
            --ink: #172026;
            --ink-soft: #33424c;
            --muted: #6c7680;
            --surface: rgba(255, 255, 255, .88);
            --line: rgba(23, 32, 38, .13);
            --gold: #b98b2e;
            --gold-soft: #ead2a8;
            --green: #2f8f62;
            --red: #b94a48;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 8% 8%, rgba(234, 210, 168, .46), transparent 30%),
                radial-gradient(circle at 90% 12%, rgba(47, 111, 145, .12), transparent 28%),
                linear-gradient(135deg, #fffaf2 0%, #eef3f2 55%, #e8edef 100%);
            padding: 28px 5%;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input {
            font: inherit;
        }

        [x-cloak] {
            display: none !important;
        }

        .page-shell {
            max-width: 1180px;
            min-height: calc(100vh - 56px);
            margin: 0 auto;
            display: grid;
            grid-template-rows: auto 1fr;
            gap: 26px;
        }

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 900;
            letter-spacing: .4px;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .brand-main {
            font-size: 1.15rem;
            font-weight: 900;
            color: var(--ink);
        }

        .brand-suffix {
            font-size: 0.75rem;
            color: #b7791f;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            color: #fff;
            background: linear-gradient(135deg, #b7791f, #d97706);
            box-shadow: 0 8px 16px rgba(185, 139, 46, .25);
            font-weight: 900;
            font-size: 1.1rem;
        }

        .nav-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .pill-link,
        .submit-btn {
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 11px 16px;
            background: rgba(255, 255, 255, .68);
            color: var(--ink);
            font-weight: 850;
            cursor: pointer;
            transition: .2s ease;
        }

        .pill-link:hover,
        .submit-btn:hover {
            transform: translateY(-1px);
            border-color: rgba(185, 139, 46, .48);
        }

        .auth-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 430px;
            gap: 24px;
            align-items: stretch;
        }

        .story-panel,
        .form-panel {
            border: 1px solid rgba(185, 139, 46, .24);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .12);
            overflow: hidden;
        }

        .story-panel {
            min-height: 680px;
            border-radius: 28px;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            color: #fff;
        }

        .story-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(135deg, rgba(23, 32, 38, .98), rgba(23, 32, 38, .64)),
                url("https://images.unsplash.com/photo-1511795409834-ef04bbd61622?q=80&w=1500&auto=format&fit=crop");
            background-size: cover;
            background-position: center;
            z-index: -1;
        }

        .eyebrow {
            color: var(--gold-soft);
            font-size: .78rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-weight: 900;
            margin-bottom: 16px;
        }

        .story-panel h1 {
            font-size: clamp(2.55rem, 6vw, 5.2rem);
            line-height: .98;
            max-width: 760px;
        }

        .story-copy {
            max-width: 610px;
            color: rgba(255, 255, 255, .78);
            line-height: 1.85;
            margin-top: 18px;
            font-size: 1.02rem;
        }

        .story-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            max-width: 720px;
        }

        .stat-card {
            border: 1px solid rgba(234, 210, 168, .24);
            background: rgba(255, 255, 255, .08);
            border-radius: 16px;
            padding: 16px;
            backdrop-filter: blur(10px);
        }

        .stat-value {
            color: #fff;
            font-size: 1.5rem;
            font-weight: 900;
            margin-bottom: 5px;
        }

        .stat-label {
            color: rgba(255, 255, 255, .66);
            font-size: .85rem;
            line-height: 1.45;
        }

        .form-panel {
            border-radius: 28px;
            background: var(--surface);
            backdrop-filter: blur(16px);
            padding: 26px;
            align-self: center;
        }

        .tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            padding: 6px;
            border: 1px solid var(--line);
            background: rgba(255, 250, 242, .64);
            border-radius: 999px;
            margin-bottom: 24px;
        }

        .tab-btn {
            border: 0;
            border-radius: 999px;
            padding: 12px 10px;
            background: transparent;
            color: var(--muted);
            font-weight: 900;
            cursor: pointer;
            transition: .2s ease;
        }

        .tab-btn.is-active {
            background: var(--ink);
            color: #fff;
            box-shadow: 0 12px 24px rgba(23, 32, 38, .15);
        }

        .form-heading {
            margin-bottom: 20px;
        }

        .form-heading h2 {
            font-size: 1.8rem;
            margin-bottom: 8px;
        }

        .form-heading p {
            color: var(--muted);
            line-height: 1.65;
        }

        .field-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .field {
            display: grid;
            gap: 8px;
            margin-bottom: 14px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label,
        .group-label {
            color: var(--ink-soft);
            font-size: .78rem;
            font-weight: 900;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .input-wrap {
            position: relative;
        }

        input {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 15px;
            padding: 13px 14px;
            background: rgba(255, 255, 255, .78);
            color: var(--ink);
            outline: none;
            transition: .2s ease;
        }

        input:focus {
            border-color: rgba(185, 139, 46, .62);
            box-shadow: 0 0 0 4px rgba(185, 139, 46, .12);
        }

        .has-error input {
            border-color: rgba(185, 74, 72, .72);
            box-shadow: 0 0 0 4px rgba(185, 74, 72, .08);
        }

        .toggle-pass {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: var(--gold);
            font-weight: 900;
            cursor: pointer;
            padding: 8px;
        }

        .input-wrap input {
            padding-right: 68px;
        }

        .error-text {
            color: var(--red);
            font-size: .86rem;
            line-height: 1.45;
            font-weight: 700;
        }

        .alert {
            border-radius: 16px;
            padding: 13px 14px;
            margin-bottom: 16px;
            font-weight: 800;
            line-height: 1.5;
        }

        .alert-success {
            color: var(--green);
            background: rgba(47, 143, 98, .10);
            border: 1px solid rgba(47, 143, 98, .22);
        }

        .alert-error {
            color: var(--red);
            background: rgba(185, 74, 72, .10);
            border: 1px solid rgba(185, 74, 72, .22);
        }

        .role-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin: 10px 0 18px;
        }

        .role-card {
            display: grid;
            gap: 7px;
            border: 1px solid var(--line);
            border-radius: 17px;
            padding: 15px;
            background: rgba(255, 255, 255, .58);
            cursor: pointer;
            transition: .2s ease;
        }

        .role-card.is-selected {
            border-color: rgba(185, 139, 46, .72);
            background: rgba(185, 139, 46, .10);
        }

        .role-card input {
            display: none;
        }

        .role-title {
            color: var(--ink);
            font-weight: 900;
        }

        .role-note {
            color: var(--muted);
            font-size: .86rem;
            line-height: 1.45;
        }

        .strength {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 5px;
            margin-top: 10px;
        }

        .strength span {
            height: 5px;
            border-radius: 999px;
            background: rgba(23, 32, 38, .10);
        }

        .strength span.is-on {
            background: var(--gold);
        }

        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin: 6px 0 18px;
            color: var(--muted);
            font-size: .94rem;
        }

        .text-link {
            color: var(--gold);
            font-weight: 900;
        }

        .submit-btn {
            width: 100%;
            padding: 14px 18px;
            background: var(--ink);
            border-color: var(--ink);
            color: #fff;
        }

        .small-note {
            margin-top: 16px;
            text-align: center;
            color: var(--muted);
            font-size: .92rem;
            line-height: 1.55;
        }

        @media (max-width: 980px) {
            .auth-layout {
                grid-template-columns: 1fr;
            }

            .story-panel {
                min-height: 460px;
            }
        }

        @media (max-width: 620px) {
            body {
                padding: 18px;
            }

            .top-bar {
                align-items: flex-start;
                flex-direction: column;
            }

            .nav-actions {
                justify-content: flex-start;
            }

            .story-panel,
            .form-panel {
                border-radius: 22px;
            }

            .story-panel {
                padding: 26px;
                min-height: 440px;
            }

            .story-stats,
            .field-grid,
            .role-grid {
                grid-template-columns: 1fr;
            }

            .form-panel {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    @php
    $registerFields = ['first_name', 'last_name', 'phone', 'role'];
    $hasRegisterError = collect($registerFields)->contains(fn ($field) => $errors->has($field))
    || ($errors->has('email') && old('first_name'))
    || ($errors->has('password') && old('first_name'));
    $initialTab = $hasRegisterError || request()->routeIs('register') ? 'register' : 'login';
    $oldRole = old('role', 'customer');
    @endphp

    <main class="page-shell" x-data="authPage('{{ $initialTab }}', '{{ $oldRole }}')" x-cloak>
        <header class="top-bar">
            <a href="{{ url('/') }}" class="brand" aria-label="Parties home">
                <span class="brand-mark">P</span>
                <span class="brand-text">
                    <span class="brand-main">Parties</span>
                    <span class="brand-suffix">.jo</span>
                </span>
            </a>
            <nav class="nav-actions" aria-label="Primary navigation">
                <a class="pill-link" href="{{ url('/services') }}">Browse Services</a>
                <a class="pill-link" href="{{ route('home') }}">Home</a>
                @auth
                <a class="pill-link" href="{{ route('bookings.index') }}">My Bookings</a>
                @endauth
            </nav>
        </header>

        <section class="auth-layout">
            <div class="story-panel">
                <div>
                    <div class="eyebrow">Event Services Platform</div>
                    <h1>Plan the night people remember.</h1>
                    <p class="story-copy">
                        Parties.jo connects customers with trusted wedding and event providers, from venues and photography to styling, catering, and car rentals.
                    </p>
                </div>
                <div class="story-stats" aria-label="Platform highlights">
                    <div class="stat-card">
                        <div class="stat-value">01</div>
                        <div class="stat-label">Create an account as a customer or provider.</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">02</div>
                        <div class="stat-label">Browse services and request the date you need.</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">03</div>
                        <div class="stat-label">Track every booking from pending to approved.</div>
                    </div>
                </div>
            </div>

            <aside class="form-panel" aria-label="Authentication form">
                <div class="tabs">
                    <button type="button" class="tab-btn" @click="tab = 'login'" :class="{ 'is-active': tab === 'login' }">Sign In</button>
                    <button type="button" class="tab-btn" @click="tab = 'register'" :class="{ 'is-active': tab === 'register' }">Create Account</button>
                </div>

                @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
                @endif

                <div x-show="tab === 'login'" x-transition>
                    <div class="form-heading">
                        <h2>Welcome back</h2>
                        <p>Sign in to manage your bookings, services, and event plans.</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="field {{ $errors->has('email') && !old('first_name') ? 'has-error' : '' }}">
                            <label for="login_email">Email Address</label>
                            <input id="login_email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="name@example.com">
                            @if ($errors->has('email') && !old('first_name'))
                            <p class="error-text">{{ $errors->first('email') }}</p>
                            @endif
                        </div>

                        <div class="field {{ $errors->has('password') && !$hasRegisterError ? 'has-error' : '' }}">
                            <label for="login_password">Password</label>
                            <div class="input-wrap">
                                <input id="login_password" :type="showLoginPassword ? 'text' : 'password'" name="password" required autocomplete="current-password" placeholder="Enter your password">
                                <button class="toggle-pass" type="button" @click="showLoginPassword = !showLoginPassword" x-text="showLoginPassword ? 'Hide' : 'Show'"></button>
                            </div>
                            @if ($errors->has('password') && !$hasRegisterError)
                            <p class="error-text">{{ $errors->first('password') }}</p>
                            @endif
                        </div>

                        <div class="form-footer">
                            <label style="text-transform:none; letter-spacing:0; font-size:.94rem; color:var(--muted);">
                                <input type="checkbox" name="remember" style="width:auto; accent-color: var(--gold); margin-right: 6px;">
                                Remember me
                            </label>
                            <a class="text-link" href="{{ route('password.request') }}">Forgot password?</a>
                        </div>

                        <button class="submit-btn" type="submit">Sign In</button>
                    </form>
                </div>

                <div x-show="tab === 'register'" x-transition>
                    <div class="form-heading">
                        <h2>Create your account</h2>
                        <p>Choose your role first, then complete your profile details.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="group-label">Account Type</div>
                        <div class="role-grid">
                            <label class="role-card" :class="{ 'is-selected': role === 'customer' }">
                                <input type="radio" name="role" value="customer" x-model="role">
                                <span class="role-title">Customer</span>
                                <span class="role-note">Book and track services for your event.</span>
                            </label>
                            <label class="role-card" :class="{ 'is-selected': role === 'service_provider' }">
                                <input type="radio" name="role" value="service_provider" x-model="role">
                                <span class="role-title">Service Provider</span>
                                <span class="role-note">Publish services and manage requests.</span>
                            </label>
                        </div>
                        @error('role') <p class="error-text" style="margin-bottom: 14px;">{{ $message }}</p> @enderror

                        <div class="field-grid">
                            <div class="field {{ $errors->has('first_name') ? 'has-error' : '' }}">
                                <label for="first_name">First Name</label>
                                <input id="first_name" type="text" name="first_name" value="{{ old('first_name') }}" required autocomplete="given-name">
                                @error('first_name') <p class="error-text">{{ $message }}</p> @enderror
                            </div>

                            <div class="field {{ $errors->has('last_name') ? 'has-error' : '' }}">
                                <label for="last_name">Last Name</label>
                                <input id="last_name" type="text" name="last_name" value="{{ old('last_name') }}" required autocomplete="family-name">
                                @error('last_name') <p class="error-text">{{ $message }}</p> @enderror
                            </div>

                            <div class="field full {{ $errors->has('email') && old('first_name') ? 'has-error' : '' }}">
                                <label for="register_email">Email Address</label>
                                <input id="register_email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                                @if ($errors->has('email') && old('first_name'))
                                <p class="error-text">{{ $errors->first('email') }}</p>
                                @endif
                            </div>

                            <div class="field full {{ $errors->has('phone') ? 'has-error' : '' }}">
                                <label for="phone">Phone Number</label>
                                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel" placeholder="07XXXXXXXX">
                                @error('phone') <p class="error-text">{{ $message }}</p> @enderror
                            </div>

                            <div class="field full {{ $errors->has('password') && $hasRegisterError ? 'has-error' : '' }}">
                                <label for="register_password">Password</label>
                                <div class="input-wrap">
                                    <input id="register_password" :type="showRegisterPassword ? 'text' : 'password'" name="password" x-model="password" @input="calculateStrength()" required autocomplete="new-password" placeholder="Use at least 8 characters">
                                    <button class="toggle-pass" type="button" @click="showRegisterPassword = !showRegisterPassword" x-text="showRegisterPassword ? 'Hide' : 'Show'"></button>
                                </div>
                                <div class="strength" aria-hidden="true">
                                    <template x-for="level in 4" :key="level">
                                        <span :class="{ 'is-on': level <= strength }"></span>
                                    </template>
                                </div>
                                @if ($errors->has('password') && $hasRegisterError)
                                <p class="error-text">{{ $errors->first('password') }}</p>
                                @endif
                            </div>

                            <div class="field full">
                                <label for="password_confirmation">Confirm Password</label>
                                <div class="input-wrap">
                                    <input id="password_confirmation" :type="showConfirmPassword ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password">
                                    <button class="toggle-pass" type="button" @click="showConfirmPassword = !showConfirmPassword" x-text="showConfirmPassword ? 'Hide' : 'Show'"></button>
                                </div>
                            </div>
                        </div>

                        <button class="submit-btn" type="submit">Create Account</button>
                        <p class="small-note">After registration, sign in and we will send you to the right dashboard.</p>
                    </form>
                </div>
            </aside>
        </section>
    </main>

    <script>
        function authPage(initialTab, initialRole) {
            return {
                tab: initialTab,
                role: initialRole || 'customer',
                password: '',
                strength: 0,
                showLoginPassword: false,
                showRegisterPassword: false,
                showConfirmPassword: false,
                calculateStrength() {
                    let score = 0;
                    if (this.password.length >= 8) score++;
                    if (/[A-Z]/.test(this.password)) score++;
                    if (/[0-9]/.test(this.password)) score++;
                    if (/[^A-Za-z0-9]/.test(this.password)) score++;
                    this.strength = score;
                }
            }
        }
    </script>

    @vite('resources/css/app.css')
</body>

</html>
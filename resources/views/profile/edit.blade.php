<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Parties.jo</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        :root {
            --ink: #172026;
            --ink-soft: #33424c;
            --muted: #6c7680;
            --paper: #fffdf8;
            --surface: rgba(255, 255, 255, .84);
            --line: rgba(23, 32, 38, .12);
            --gold: #b98b2e;
            --gold-soft: #ead2a8;
            --mist: #eef3f2;
            --green: #2f8f62;
            --amber: #b7791f;
            --red: #b94a48;
            --blue: #2f6f91;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 8% 8%, rgba(234, 210, 168, .45), transparent 30%),
                radial-gradient(circle at 94% 18%, rgba(47, 111, 145, .12), transparent 28%),
                linear-gradient(135deg, #fffaf2 0%, #eef3f2 55%, #e8edef 100%);
            padding: 2px  0px;
        }

        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        [x-cloak] { display: none !important; }

        .page-shell { max-width: 100%; margin: 0 auto; }

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 30px;
            margin-right: 0px;
            margin-left: 0px;
            padding-right: 15px;
            background: white;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 900;
            color: var(--ink);
            letter-spacing: .4px;
            padding:8px 20px
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .brand-main {
            font-size: 1.15rem;
            font-weight: 900;
        }

        .brand-suffix {
            font-size: 0.75rem;
            color: var(--amber);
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
            background: linear-gradient(135deg, var(--amber), #d97706);
            box-shadow: 0 8px 16px rgba(185, 139, 46, .25);
            font-weight: 900;
            font-size: 1.1rem;
            margin:10px;
        }

        .nav-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
            
        }

        .pill-link,
        .btn {
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 11px 16px;
            background: rgba(255, 255, 255, .68);
            color: var(--ink);
            font-weight: 800;
            cursor: pointer;
            transition: .2s ease;
        }

        .pill-link:hover,
        .btn:hover { transform: translateY(-1px); border-color: rgba(185, 139, 46, .45); }

        .btn-primary {
            background: var(--ink);
            border-color: var(--ink);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--ink-soft);
            border-color: var(--ink-soft);
        }

        .profile-container {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 420px;
            gap: 24px;
            margin: 24px;
        }

        .profile-info {
            border: 1px solid rgba(185, 139, 46, .24);
            background: var(--surface);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .11);
            backdrop-filter: blur(14px);
            border-radius: 24px;
            padding: 24px ;
            
        }

        .profile-info h2 {
            font-size: 1.8rem;
            margin-bottom: 8px;
            color: var(--ink);
        }

        .profile-info p {
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .info-item {
            padding: 16px;
            background: rgba(255, 255, 255, .5);
            border-radius: 12px;
            border: 1px solid var(--line);
        }

        .info-label {
            color: var(--muted);
            font-size: .9rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .info-value {
            color: var(--ink);
            font-weight: 700;
            font-size: 1.05rem;
        }

        .info-item.full {
            grid-column: 1 / -1;
        }

        .form-section {
            border: 1px solid rgba(185, 139, 46, .24);
            background: var(--surface);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .11);
            backdrop-filter: blur(14px);
            border-radius: 24px;
            padding: 32px;
            margin-top: 24px;
        }

        .form-section h3 {
            font-size: 1.3rem;
            margin-bottom: 6px;
            color: var(--ink);
        }

        .form-section p {
            color: var(--muted);
            margin-bottom: 20px;
            font-size: .95rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: var(--ink);
            font-weight: 700;
            margin-bottom: 8px;
            font-size: .95rem;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 12px 16px;
            background: rgba(255, 255, 255, .6);
            color: var(--ink);
            transition: .2s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--amber);
            background: rgba(255, 255, 255, .9);
            box-shadow: 0 0 0 3px rgba(185, 139, 46, .1);
        }

        .form-actions {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-top: 24px;
        }

        .form-success {
            color: var(--green);
            font-weight: 700;
            font-size: .95rem;
        }

        .back-btn {
           font-weight: 700;
            color: #374151; /* text-gray-700 */
            border: 1px solid #e5e7eb; /* border-gray-200 */
            padding: 0.375rem 0.75rem; /* py-1.5 px-3 */
            border-radius: 9999px; /* rounded-full */
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .back-btn:hover {
            color: #b45309; /* hover:text-amber-700 */
  background-color: #fef3c7; /* hover:bg-amber-100 */
        }

        .role-badge {
            display: inline-block;
            padding: 8px 14px;
            background: linear-gradient(135deg, rgba(185, 139, 46, .15), rgba(217, 119, 6, .1));
            border: 1px solid rgba(185, 139, 46, .3);
            border-radius: 999px;
            color: var(--amber);
            font-weight: 700;
            font-size: .85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        @media (max-width: 800px) {
            .profile-container {
                grid-template-columns: 1fr;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<main class="page-shell">
    <!-- Header -->
    <header class="top-bar">
        @php
            if (auth()->check() && auth()->user()->role === 'admin') {
                $logoUrl = route('admin.dashboard');
            } elseif (auth()->check() && auth()->user()->role === 'service_provider') {
                $logoUrl = route('services.my_services');
            } else {
                $logoUrl = route('home');
            }
        @endphp
        <a href="{{ $logoUrl }}" class="brand" aria-label="Parties home">
            <span class="brand-mark">P</span>
            <span class="brand-text">
                <span class="brand-main">Parties</span>
                <span class="brand-suffix">.jo</span>
            </span>
        </a>
        <nav class="nav-actions" aria-label="Primary navigation">
            <span class="role-badge">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</span>
            @php
                if ($user->role === 'admin') {
                    $backUrl = route('admin.dashboard');
                    $backLabel = 'Dashboard';
                    
                    
                } elseif ($user->role === 'service_provider') {
                    $backUrl = route('services.my_services');
                    $backLabel = 'My Services';
                } else {
                    $backUrl = route('home');
                    $backLabel = 'Home';
                    $fUrl = route('favorites.index');
                    $bUrl = route('bookings.index');
                    $oUrl = route('services.index');
                    $aUrl = route('about');
                    $cUrl = route('contact');
                    $pUrl = route('profile.edit');
                    echo "<a href='$fUrl' class='back-btn'>Favorites</a>";
                    echo "<a href='$bUrl' class='back-btn'>Bookings</a>";
                    echo "<a href='$oUrl' class='back-btn'>Orders</a>";
                    echo "<a href='$aUrl' class='back-btn'>About Us</a>";
                    echo "<a href='$cUrl' class='back-btn'>Contact Us</a>";
                    
                }
            @endphp
            <a href="{{ $backUrl }}" class="back-btn"> {{ $backLabel }}</a>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button class="pill-link" type="submit">Logout</button>
            </form>
        </nav>
    </header>

    <!-- Profile Content -->
    <div class="profile-container">
        <!-- Profile Information Display -->
        <div class="profile-info">
            <h2>{{ $user->first_name }} {{ $user->last_name }}</h2>
            <p>Manage your account information and settings</p>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">First Name</div>
                    <div class="info-value">{{ $user->first_name }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Last Name</div>
                    <div class="info-value">{{ $user->last_name }}</div>
                </div>

                <div class="info-item full">
                    <div class="info-label">Email Address</div>
                    <div class="info-value">{{ $user->email }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Phone</div>
                    <div class="info-value">{{ $user->phone ?? 'Not provided' }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Role</div>
                    <div class="info-value" style="text-transform: capitalize;">{{ str_replace('_', ' ', $user->role) }}</div>
                </div>

                <div class="info-item full">
                    <div class="info-label">Address</div>
                    <div class="info-value">{{ $user->address ?? 'Not provided' }}</div>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="form-section">
            <h3>Update Profile</h3>
            <p>Edit your information</p>

            <form method="post" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')

                <div class="form-group">
                    <label for="first_name">First Name</label>
                    <input id="first_name" name="first_name" type="text" required autofocus value="{{ old('first_name', $user->first_name) }}" />
                    @error('first_name') <span style="color: var(--red); font-size: .85rem;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input id="last_name" name="last_name" type="text" required value="{{ old('last_name', $user->last_name) }}" />
                    @error('last_name') <span style="color: var(--red); font-size: .85rem;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" />
                    @error('email') <span style="color: var(--red); font-size: .85rem;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input id="phone" name="phone" type="tel" placeholder="+962 xxx xxx xxx" value="{{ old('phone', $user->phone) }}" />
                    @error('phone') <span style="color: var(--red); font-size: .85rem;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <input id="address" name="address" type="text" placeholder="Your address" value="{{ old('address', $user->address) }}" />
                    @error('address') <span style="color: var(--red); font-size: .85rem;">{{ $message }}</span> @enderror
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">Save Changes</button>
                    @if (session('status') === 'profile-updated')
                        <span class="form-success">✓ Profile updated!</span>
                    @endif
                </div>
            </form>
        </div>
    </div>
</main>

<!-- Customer Footer -->
@vite('resources/css/app.css')
<x-footer-customer />
</body>
</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Parties.jo</title>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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



        body {
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 8% 8%, rgba(234, 210, 168, .45), transparent 30%),
                radial-gradient(circle at 94% 18%, rgba(47, 111, 145, .12), transparent 28%),
                linear-gradient(135deg, #fffaf2 0%, #eef3f2 55%, #e8edef 100%);
        }
        .nav-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        button,
        input,
        select {
            font: inherit;
        }

        .socials a {
            color: inherit;
            text-decoration: none;
            display: flex;
        }

        .page-shell {
            max-width: 1180px;
            margin: 34px auto 0;
            padding: 28px 5% 56px;
        }

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 34px;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 900;
            color: var(--ink);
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
        }
        .brand-suffix {
            font-size: 0.75rem;
            color: var(--amber);
            font-weight: 900;
            letter-spacing: 1px;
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
        .btn:hover {
            transform: translateY(-1px);
            border-color: rgba(185, 139, 46, .45);
        }

        .btn-primary {
            background: var(--ink);
            border-color: var(--ink);
            color: #fff;
        }
        .layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .image-box {
            height: 420px;
            border-radius: 20px;
            background-size: cover;
            background-position: center;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .1);
        }

        .content-box {
            background: var(--surface);
            padding: 30px;
            border-radius: 20px;
            border: 1px solid var(--line);
        }

        h1 {
            margin-bottom: 15px;
        }

        p {
            color: var(--muted);
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .socials {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .icon {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            border: 1px solid var(--line);
            font-size: 18px;
            transition: .2s;
        }

        .icon:hover {
            background: var(--ink);
            color: #fff;
        }

        @media(max-width:800px) {
            .layout {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    @include('layouts.navigation')
    <div class="page-shell">

        <div class="layout">

            <!-- Left Video -->
            <div class="image-box" style="overflow: hidden; position: relative; background-color: #000;">
                <video src="{{ asset('parties.mp4') }}" autoplay muted loop playsinline controls
                       style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: contain;"></video>
            </div>

            <!-- Right Content -->
            <div class="content-box" x-data="{ show:true }">

                <h1>About Parties.jo</h1>

                <p>
                    Parties.jo is a platform designed to connect customers with the best event service providers.
                    Whether you're planning a wedding, birthday, or special event — we make it easy.
                </p>

                <p>
                    Our goal is to simplify booking services and help providers grow their business
                    by reaching more customers in Jordan.
                </p>

                <!-- Social Icons -->
                <div class="socials">
                    <a href="#" class="icon">
                        <i class="fab fa-facebook-f"></i>
                    </a>

                    <a href="#" class="icon">
                        <i class="fab fa-github"></i>
                    </a>
                </div>

            </div>

        </div>

    </div>

    <!-- Customer Footer -->
    <div class="w-full">
        <x-footer-customer />
    </div>

</body>

</html>

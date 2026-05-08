<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages | Parties.jo</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @vite('resources/css/app.css')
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

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 8% 8%, rgba(234, 210, 168, .45), transparent 30%),
                radial-gradient(circle at 94% 18%, rgba(47, 111, 145, .12), transparent 28%),
                linear-gradient(135deg, #fffaf2 0%, #eef3f2 55%, #e8edef 100%);
        }

        .page-shell {
            max-width: 1280px;
            margin: 0 auto;
            padding: 28px 5% 56px;
            flex: 1;
            width: 100%;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select {
            font: inherit;
        }

        [x-cloak] {
            display: none !important;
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
            gap: 12px;
            font-weight: 900;
            color: var(--ink);
            letter-spacing: .4px;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: #fff;
            background: linear-gradient(135deg, var(--ink), #2e3e4a);
            box-shadow: 0 14px 28px rgba(23, 32, 38, .16);
        }

        .nav-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .pill-link {
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 11px 16px;
            background: rgba(255, 255, 255, .68);
            color: var(--ink);
            font-weight: 800;
            cursor: pointer;
            transition: .2s ease;
        }

        .pill-link:hover {
            transform: translateY(-1px);
            border-color: rgba(185, 139, 46, .45);
        }

        .panel {
            border: 1px solid rgba(185, 139, 46, .24);
            background: var(--surface);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .11);
            backdrop-filter: blur(14px);
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 24px;
        }

        .panel-title {
            font-size: 1.5rem;
            font-weight: 900;
            margin-bottom: 24px;
            color: var(--ink);
        }

        .message-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .message-card {
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.6);
            transition: 0.2s ease;
        }

        .message-card.unread {
            border-left: 4px solid var(--amber);
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .message-sender {
            font-weight: 900;
            font-size: 1.1rem;
            color: var(--ink);
        }

        .message-email {
            color: var(--muted);
            font-size: 0.9rem;
            font-weight: 600;
        }

        .message-subject {
            font-weight: 800;
            color: var(--ink-soft);
            margin-bottom: 8px;
            font-size: 1.05rem;
        }

        .message-body {
            color: var(--ink-soft);
            line-height: 1.6;
            margin-bottom: 16px;
            white-space: pre-wrap;
        }

        .message-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
            color: var(--muted);
            border-top: 1px solid var(--line);
            padding-top: 12px;
        }

        .btn-small {
            padding: 6px 12px;
            font-size: 0.85rem;
            border-radius: 6px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .7);
            color: var(--ink);
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-small:hover {
            background: var(--ink);
            color: #fff;
        }

        .flash {
            margin-bottom: 18px;
            border-radius: 16px;
            padding: 14px 16px;
            font-weight: 800;
        }

        .flash-success {
            color: var(--green);
            background: rgba(47, 143, 98, .10);
            border: 1px solid rgba(47, 143, 98, .22);
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--muted);
        }

        .pagination {
            margin-top: 24px;
        }
    </style>
</head>

<body>
    <main class="page-shell">
        <header class="top-bar" style="margin-bottom: 18px;">
            <a href="{{ route('admin.dashboard') }}" class="brand" aria-label="Parties home">
                <span class="brand-mark">P</span>
                <span>Parties.jo</span>
            </a>
            <nav class="nav-actions" aria-label="Primary navigation">
                <a class="pill-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="pill-link" href="{{ route('reviews.index') }}">Manage Reviews</a>
                <a class="pill-link" href="{{ route('categories.index') }}">Manage Categories</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button class="pill-link" type="submit">Logout</button>
                </form>
            </nav>
        </header>

        @if (session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
        @endif

        <div class="panel">
            <h1 class="panel-title">Contact Messages</h1>
            
            @if($messages->isEmpty())
                <div class="empty-state">
                    <p>No messages found in the inbox.</p>
                </div>
            @else
                <div class="message-list">
                    @foreach($messages as $message)
                        <div class="message-card {{ !$message->is_read ? 'unread' : '' }}">
                            <div class="message-header">
                                <div>
                                    <div class="message-sender">{{ $message->name }}</div>
                                    <div class="message-email"><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></div>
                                </div>
                                @if(!$message->is_read)
                                    <span style="background: var(--amber); color: white; padding: 2px 8px; border-radius: 99px; font-size: 0.75rem; font-weight: 800;">NEW</span>
                                @endif
                            </div>
                            
                            <div class="message-subject">Subject: {{ $message->subject }}</div>
                            <div class="message-body">{{ $message->message }}</div>
                            
                            <div class="message-meta">
                                <span>Sent: {{ $message->created_at->format('M d, Y h:i A') }}</span>
                                @if(!$message->is_read)
                                    <form action="{{ route('admin.messages.read', $message) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-small">Mark as Read</button>
                                    </form>
                                @else
                                    <span style="color: var(--green); font-weight: 700;">Read</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="pagination">
                    {{ $messages->links() }}
                </div>
            @endif
        </div>
    </main>

    <!-- Admin Footer (Slim Bar) -->
    <x-footer-admin />
</body>

</html>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category | Parties.jo</title>
    <style>
        :root {
            --ink: #172026;
            --muted: #6c7680;
            --surface: rgba(255, 255, 255, .88);
            --line: rgba(23, 32, 38, .13);
            --gold: #b98b2e;
            --green: #2f8f62;
            --red: #b94a48;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 8% 8%, rgba(234, 210, 168, .44), transparent 30%),
                radial-gradient(circle at 94% 18%, rgba(47, 111, 145, .12), transparent 28%),
                linear-gradient(135deg, #fffaf2 0%, #eef3f2 55%, #e8edef 100%);
            padding: 28px 5% 56px;
        }

        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }

        .page-shell { max-width: 900px; margin: 0 auto; }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 28px;
        }

        .brand { font-weight: 950; display: flex; align-items: center; gap: 8px; }
        .brand-mark {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            color: #fff;
            background: linear-gradient(135deg, var(--ink), #2e3e4a);
        }

        .pill-link {
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 11px 16px;
            background: rgba(255, 255, 255, .68);
            color: var(--ink);
            font-weight: 850;
            cursor: pointer;
        }

        .form-card {
            border: 1px solid rgba(185, 139, 46, .24);
            border-radius: 24px;
            background: var(--surface);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .11);
            padding: 34px;
        }

        .form-header { margin-bottom: 24px; }
        .form-header h1 { font-size: 2rem; margin-bottom: 8px; }
        .form-header p { color: var(--muted); line-height: 1.6; }

        .form-section {
            margin-bottom: 24px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--line);
        }

        .form-section:last-of-type {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .section-title { font-size: 1.15rem; margin-bottom: 16px; color: var(--ink); font-weight: 900; }

        .form-group { display: grid; gap: 8px; margin-bottom: 16px; }

        label {
            color: var(--muted);
            font-size: .78rem;
            font-weight: 900;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        input, select, textarea {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 15px;
            padding: 13px 14px;
            background: rgba(255, 255, 255, .8);
            color: var(--ink);
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: rgba(185, 139, 46, .62);
            box-shadow: 0 0 0 4px rgba(185, 139, 46, .12);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
            font-family: inherit;
        }

        .image-preview {
            padding: 12px;
            border: 1px solid var(--line);
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .preview-img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 8px;
        }

        .error-text {
            color: var(--red);
            font-size: .86rem;
            font-weight: 700;
        }

        .submit-btn {
            width: 100%;
            background: var(--ink);
            border: 1px solid var(--ink);
            color: #fff;
            padding: 14px 16px;
            border-radius: 15px;
            font-size: 1rem;
            font-weight: 900;
            cursor: pointer;
        }

        .back-btn {
            margin-top: 12px;
            text-align: center;
            padding: 12px 16px;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: rgba(255, 255, 255, .68);
            cursor: pointer;
            transition: .2s ease;
        }

        .back-btn:hover { transform: translateY(-1px); }
    </style>
</head>
<body>
<main class="page-shell">
    <header class="top-bar">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            <span class="brand-mark">P</span>
            Parties.jo
        </a>
        <a class="pill-link" href="{{ route('categories.index') }}">← Back to Categories</a>
    </header>

    <section class="form-card">
        <div class="form-header">
            <h1>Edit Category</h1>
            <p>Update the category details and image.</p>
        </div>

        <form method="POST" action="{{ route('categories.update', $category) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Category Info -->
            <div class="form-section">
                <h2 class="section-title">Category Information</h2>

                <div class="form-group">
                    <label for="name">Category Name *</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required>
                    @error('name') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description', $category->description) }}</textarea>
                    @error('description') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="section">Section *</label>
                    <select id="section" name="section" required>
                        <option value="groom" @selected(old('section', $category->section) === 'groom')>Groom Services</option>
                        <option value="bride" @selected(old('section', $category->section) === 'bride')>Bride Services</option>
                        <option value="client" @selected(old('section', $category->section) === 'client')>Event Services (Client)</option>
                    </select>
                    @error('section') <p class="error-text">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Media -->
            <div class="form-section">
                <h2 class="section-title">Category Image</h2>

                @if ($category->images && is_array($category->images) && count($category->images) > 0)
                    <div class="image-preview">
                        <img src="{{ asset('storage/' . $category->images[0]) }}" alt="{{ $category->name }}" class="preview-img">
                        <p style="color: var(--muted); font-size: .85rem; margin-top: 8px;">Current image</p>
                    </div>
                @endif

                <div class="form-group">
                    <label for="image">Update Image</label>
                    <input id="image" type="file" name="image" accept="image/*">
                    @error('image') <p class="error-text">{{ $message }}</p> @enderror
                    <small style="color: var(--muted);">Leave empty to keep current image. JPG, PNG, or WebP. Maximum 5MB.</small>
                </div>
            </div>

            <!-- Submit -->
            <button class="submit-btn" type="submit">Save Changes</button>
            <a class="back-btn" href="{{ route('categories.index') }}">Cancel</a>
        </form>
    </section>
</main>
</body>
</html>

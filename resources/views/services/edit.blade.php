<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Service | Parties.jo</title>
    <style>
        :root {
            --ink: #172026;
            --muted: #6c7680;
            --surface: rgba(255, 255, 255, .88);
            --line: rgba(23, 32, 38, .13);
            --gold: #b98b2e;
            --green: #2f8f62;
            --red: #b94a48;
            --amber: #b7791f;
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
            border-color: rgba(185, 139, 46, .45);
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

        .status-info {
            padding: 16px;
            border-radius: 16px;
            margin-bottom: 24px;
            display: grid;
            gap: 8px;
        }

        .status-pending {
            background: rgba(183, 121, 31, .10);
            border: 1px solid rgba(183, 121, 31, .22);
            color: var(--amber);
        }

        .status-approved {
            background: rgba(47, 143, 98, .10);
            border: 1px solid rgba(47, 143, 98, .22);
            color: var(--green);
        }

        .status-rejected {
            background: rgba(185, 74, 72, .10);
            border: 1px solid rgba(185, 74, 72, .22);
            color: var(--red);
        }

        .status-title {
            font-weight: 900;
            font-size: .85rem;
        }

        .status-desc {
            font-size: .92rem;
        }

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
            min-height: 120px;
            resize: vertical;
            font-family: inherit;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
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
            border-color: var(--ink);
            color: #fff;
            padding: 14px 16px;
            font-size: 1rem;
            font-weight: 900;
        }

        .back-btn {
            margin-top: 12px;
            text-align: center;
            padding: 12px 16px;
        }

        @media (max-width: 780px) {
            body { padding-inline: 18px; }
            .top-bar { flex-direction: column; align-items: flex-start; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<main class="page-shell">
    <header class="top-bar">
        <a class="brand" href="{{ url('/') }}">
            <span class="brand-mark">P</span>
            Parties.jo
        </a>
        <a class="pill-link" href="{{ route('services.my_services') }}">← Back to My Services</a>
    </header>

    <section class="form-card">
        <div class="form-header">
            <h1>Edit Service</h1>
            <p>Update your service details. Changes will be reviewed before going live.</p>
        </div>

        @if ($service->status === 'pending')
            <div class="status-info status-pending">
                <div class="status-title">⏳ Pending Review</div>
                <div class="status-desc">This service is awaiting admin approval. You can still edit it.</div>
            </div>
        @elseif ($service->status === 'approved')
            <div class="status-info status-approved">
                <div class="status-title">✓ Approved</div>
                <div class="status-desc">Your service is live and visible to customers.</div>
            </div>
        @elseif ($service->status === 'rejected')
            <div class="status-info status-rejected">
                <div class="status-title">✗ Rejected</div>
                <div class="status-desc">{{ $service->reject_reason_admin ?? 'Admin rejected this service. Please review and try again.' }}</div>
            </div>
        @endif

        <form method="POST" action="{{ route('services.update', $service) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="form-section">
                <h2 class="section-title">Basic Information</h2>

                <div class="form-group">
                    <label for="name">Service Name *</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $service->name) }}" required>
                    @error('name') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" required>{{ old('description', $service->description) }}</textarea>
                    @error('description') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="category_id">Category *</label>
                        <select id="category_id" name="category_id" required>
                            <option value="">Select a category...</option>
                            @forelse ($categories as $section => $cats)
                                <optgroup label="{{ ucfirst($section) }}">
                                    @foreach ($cats as $cat)
                                        <option value="{{ $cat->id }}" @selected(old('category_id', $service->category_id) == $cat->id)>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @empty
                                <option disabled>No categories available</option>
                            @endforelse
                        </select>
                        @error('category_id') <p class="error-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label for="price">Price (JOD) *</label>
                        <input id="price" type="number" name="price" step="0.01" value="{{ old('price', $service->price) }}" required>
                        @error('price') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Details -->
            <div class="form-section">
                <h2 class="section-title">Service Details</h2>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="location">Location</label>
                        <input id="location" type="text" name="location" value="{{ old('location', $service->location) }}" placeholder="e.g., Amman, Zarqa">
                        @error('location') <p class="error-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label for="capacity">Capacity (guests)</label>
                        <input id="capacity" type="number" name="capacity" value="{{ old('capacity', $service->capacity) }}" placeholder="Maximum guests">
                        @error('capacity') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="features">Features</label>
                    <textarea id="features" name="features" placeholder="e.g., Photography, Videography, Editing">{{ old('features', is_array($service->features) ? implode(', ', $service->features) : $service->features) }}</textarea>
                    @error('features') <p class="error-text">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Media -->
            <div class="form-section">
                <h2 class="section-title">Service Image</h2>

                @if ($service->images && is_array($service->images) && count($service->images) > 0)
                    <div class="image-preview">
                        <img src="{{ asset('storage/' . $service->images[0]) }}" alt="{{ $service->name }}" class="preview-img">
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
            <a class="pill-link back-btn" href="{{ route('services.my_services') }}">Cancel</a>
        </form>
    </section>
</main>
</body>
</html>

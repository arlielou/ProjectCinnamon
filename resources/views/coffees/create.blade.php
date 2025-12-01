<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Coffee - Cinnamon Cafe</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>☕ Add New Coffee</h1>

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Whoops!</strong> Please fix the following errors:
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('coffees.store') }}" method="POST" class="form-card">
            @csrf

            <div class="form-group">
                <label for="name">Coffee Name <span class="required">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Cappuccino" required>
            </div>

            <div class="form-group">
                <label for="description">Description <span class="required">*</span></label>
                <textarea id="description" name="description" placeholder="Describe this coffee..." required>{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="price">Price (Rp) <span class="required">*</span></label>
                <input type="number" id="price" name="price" value="{{ old('price') }}" placeholder="35000" step="1000" min="0" required>
            </div>

            <div class="form-group">
                <label for="category_id">Category <span class="required">*</span></label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-submit">💾 Save Coffee</button>
                <a href="{{ route('coffees.index') }}" class="btn btn-cancel">← Back</a>
            </div>
        </form>
    </div>
</body>
</html>

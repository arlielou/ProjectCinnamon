<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Coffee - Cinnamon Cafe</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>☕ Edit Coffee: {{ $coffee->name }}</h1>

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

        <form action="{{ route('coffees.update', $coffee->id) }}" method="POST" class="form-card">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Coffee Name <span class="required">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $coffee->name) }}" required>
            </div>

            <div class="form-group">
                <label for="description">Description <span class="required">*</span></label>
                <textarea id="description" name="description" required>{{ old('description', $coffee->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="price">Price (Rp) <span class="required">*</span></label>
                <input type="number" id="price" name="price" value="{{ old('price', $coffee->price) }}" step="1000" min="0" required>
            </div>

            <div class="form-group">
                <label for="category_id">Category <span class="required">*</span></label>
                <select id="category_id" name="category_id" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $coffee->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-submit">💾 Update Coffee</button>
                <a href="{{ route('coffees.index') }}" class="btn btn-cancel">← Back</a>
            </div>
        </form>
    </div>
</body>
</html>

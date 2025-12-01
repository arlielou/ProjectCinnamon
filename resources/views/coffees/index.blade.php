<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Menu - Cinnamon Cafe</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>☕ Coffee Menu</h1>

        <a href="{{ route('coffees.create') }}" class="btn btn-add">+ Add New Coffee</a>

        @if(session('success'))
            <div class="alert alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                ✗ {{ session('error') }}
            </div>
        @endif

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Category</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coffees as $index => $coffee)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $coffee->name }}</strong></td>
                        <td>{{ $coffee->description }}</td>
                        <td>Rp {{ number_format($coffee->price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge">{{ $coffee->category->name }}</span>
                        </td>
                        <td>
                            <a href="{{ route('coffees.edit', $coffee->id) }}" class="btn btn-edit">Edit</a>
                            <form action="{{ route('coffees.destroy', $coffee->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete" onclick="return confirm('Delete {{ $coffee->name }}?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: #999;">
                            No coffees available. <a href="{{ route('coffees.create') }}" style="color: #6F4E37;">Add one now!</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

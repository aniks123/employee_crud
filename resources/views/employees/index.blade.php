<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head> <link rel="icon" href="https://laravel.com/img/favicon/favicon-32x32.png" type="image/png">
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h3 class="mb-0">Employee List</h3>
                <a href="{{ route('employees.create') }}" class="btn btn-light btn-sm">Add New Employee</a>
            </div>
            <div class="card-body">
                
                <form action="{{ route('employees.index') }}" method="GET" class="mb-4">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search name or position..." value="{{ $search }}">
                        <button class="btn btn-primary" type="submit">Search</button>
                        @if($search)
                            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover table-bordered text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Position</th>
                                <th>Salary</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($employees as $emp)
                            <tr>
                                <td>{{ $emp->name }}</td>
                                <td>{{ $emp->email }}</td>
                                <td>{{ $emp->position }}</td>
                                <td>₱{{ number_format($emp->salary, 2) }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('employees.edit', $emp->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                        <form action="{{ route('employees.destroy', $emp->id) }}" method="POST" 
                                              onsubmit="return confirm('Are you sure you want to delete {{ $emp->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted p-4">No records found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 d-flex justify-content-center">
                    {{ $employees->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To Do List</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- 00. Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid col-md-7">
            <div class="navbar-brand">Simple To Do List</div>
            <div class="navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Akun Saya
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="#">Logout</a></li>
                            <li><a class="dropdown-item" href="#">Update Data</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- 01. Content -->
        <h1 class="text-center mb-4">To Do List</h1>

        <!-- Tampilkan pesan sukses jika ada -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-md-8">
                <!-- 02. Form input data -->
                <div class="card mb-3">
                    <div class="card-body">
                        <form id="todo-form" action="{{ route('todo.store') }}" method="POST">
                            @csrf
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="task" id="todo-input" placeholder="Tambah task baru" required value="">
                                <button class="btn btn-primary" type="submit">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- 03. Searching -->
                <div class="card mb-3">
                    <div class="card-body">
                        <form action="{{ route('todo.index') }}" method="GET">
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="search" placeholder="Masukkan kata kunci" value="{{ request('search') }}">
                                <button class="btn btn-secondary" type="submit">Cari</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- 04. Display Data -->
                <div class="card">
                    <div class="card-body">
                        <!-- Filter by Status -->
                        <div class="mb-3">
                            <a href="{{ route('todo.index') }}" class="btn btn-outline-primary">Semua</a>
                            <a href="{{ route('todo.index', ['is_done' => 0]) }}" class="btn btn-outline-warning">Belum Selesai</a>
                            <a href="{{ route('todo.index', ['is_done' => 1]) }}" class="btn btn-outline-success">Selesai</a>
                        </div>

                        <ul class="list-group mb-4" id="todo-list">
                            @forelse ($todos as $todo)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="task-text">{{ $todo->task }}</span>
                                    <div class="btn-group">
                                        <button class="btn btn-danger btn-sm delete-btn" onclick="event.preventDefault(); document.getElementById('delete-form-{{ $todo->id }}').submit();">✕</button>
                                        <button class="btn btn-primary btn-sm edit-btn" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $todo->id }}" aria-expanded="false">✎</button>
                                    </div>

                                    <!-- 05. Update Data -->
                                    <form id="delete-form-{{ $todo->id }}" action="{{ route('todo.destroy', $todo->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>

                                    <li class="list-group-item collapse" id="collapse-{{ $todo->id }}">
                                        <form action="{{ route('todo.update', $todo->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="task" value="{{ $todo->task }}">
                                                    <button class="btn btn-outline-primary" type="submit">Update</button>
                                                </div>
                                            </div>
                                            <div class="d-flex">
                                                <div class="radio px-2">
                                                    <label>
                                                        <input type="radio" value="1" name="is_done" {{ $todo->is_done == 1 ? 'checked' : '' }}> Selesai
                                                    </label>
                                                </div>
                                                <div class="radio">
                                                    <label>
                                                        <input type="radio" value="0" name="is_done" {{ $todo->is_done == 0 ? 'checked' : '' }}> Belum
                                                    </label>
                                                </div>
                                            </div>
                                        </form>
                                    </li>
                                </li>
                            @empty
                                <li class="list-group-item">Tidak ada data.</li>
                            @endforelse
                        </ul>

                        <!-- Pagination -->
                        {{ $todos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle (popper.js included) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

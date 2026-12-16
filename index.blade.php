<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To Do List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f1f2f4;
            font-family: Arial, sans-serif;
            color: #333;
        }

        .container {
            max-width: 720px;
        }

        h2 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 18px;
        }

        .card {
            border: 1px solid #e1e1e1;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .card-body {
            padding: 18px;
        }

        .section-title {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .form-label {
            font-size: 12px;
            margin-bottom: 5px;
        }

        .form-control {
            font-size: 13px;
            border-radius: 5px;
        }

        .btn-primary {
            background-color: #0d8df0;
            border-color: #0d8df0;
            font-size: 12px;
            padding: 7px 12px;
        }

        .table {
            font-size: 12px;
            margin-bottom: 0;
        }

        .table th {
            font-weight: 600;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .badge {
            font-size: 10px;
            font-weight: 500;
            padding: 5px 8px;
        }

        .status-pending {
            background-color: #ffc928;
            color: #333;
        }

        .status-completed {
            background-color: #198754;
            color: white;
        }

        .btn-edit {
            color: #0d8df0;
            background-color: white;
            border: 1px solid #0d8df0;
        }

        .btn-delete {
            color: #dc3545;
            background-color: white;
            border: 1px solid #dc3545;
        }

        .btn-sm {
            font-size: 11px;
            padding: 3px 7px;
        }

        .empty-task {
            text-align: center;
            color: #888;
            padding: 15px !important;
        }

        .alert {
            font-size: 13px;
        }

        @media (max-width: 576px) {
            .container {
                padding-left: 15px;
                padding-right: 15px;
            }

            .table {
                font-size: 10px;
            }

            .btn-sm {
                font-size: 10px;
                padding: 3px 5px;
            }
        }
    </style>
</head>

<body>

<div class="container py-4">

    <h2>To Do List</h2>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Pesan error --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Tambah Tugas --}}
    <div class="card mb-3">
        <div class="card-body">

            <div class="section-title">Tambah Tugas</div>

            <form action="/tasks" method="POST">
                @csrf

                <div class="mb-2">
                    <label class="form-label">Nama Tugas</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea
                        name="description"
                        class="form-control"
                        rows="3"
                        required
                    >{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Tambah
                </button>
            </form>

        </div>
    </div>

    {{-- Daftar Tugas --}}
    <div class="card">
        <div class="card-body">

            <div class="section-title">Daftar Tugas</div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Nama Tugas</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($tasks as $task)

                            <tr>
                                <td>{{ $task->name }}</td>

                                <td>{{ $task->description }}</td>

                                <td>
                                    @if($task->status == 'pending')
                                        <span class="badge status-pending">
                                            pending
                                        </span>
                                    @else
                                        <span class="badge status-completed">
                                            completed
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-1">

                                        <a
                                            href="/tasks/{{ $task->id }}/edit"
                                            class="btn btn-sm btn-edit"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="/tasks/{{ $task->id }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus tugas ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-delete"
                                            >
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="empty-task">
                                    Belum ada tugas.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

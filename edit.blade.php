<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas</title>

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
            padding: 20px;
        }

        .form-label {
            font-size: 13px;
            margin-bottom: 6px;
        }

        .form-control,
        .form-select {
            font-size: 13px;
            border-radius: 5px;
        }

        .btn {
            font-size: 12px;
            padding: 7px 12px;
        }
    </style>
</head>

<body>

<div class="container py-4">

    <h2>Edit Tugas</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form action="/tasks/{{ $task->id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Tugas</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $task->name) }}"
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
                    >{{ old('description', $task->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="pending"
                            {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="completed"
                            {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>
                            Completed
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update
                </button>

                <a href="/" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>

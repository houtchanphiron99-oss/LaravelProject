
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Information</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>
        body {
            background: #f0f4f8;
            font-family: 'Segoe UI', sans-serif;
        }

        .main-container {
            max-width: 1100px;
            margin: 55px auto;
        }

        .student-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }

        .page-header {
            background: linear-gradient(135deg, #1769aa, #3b82f6);
            color: white;
            padding: 30px;
        }

        .table thead th {
            background: #eaf2ff;
            color: #1769aa;
            padding: 16px;
        }

        .table tbody td {
            padding: 16px;
            vertical-align: middle;
        }

        .btn {
            border-radius: 9px;
            font-weight: 600;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }
    </style>
</head>

<body>

<div class="container main-container">

    <div class="card student-card">

        <!-- Header -->
        <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h2 class="fw-bold">
                    <i class="bi bi-mortarboard-fill me-2"></i>
                    Student Information
                </h2>

                <p class="mb-0">
                    All registered student information.
                </p>
            </div>

            <a href="{{ url('/student-form') }}" class="btn btn-light">
                <i class="bi bi-person-plus-fill me-2"></i>
                Add Student
            </a>

        </div>

        <div class="card-body p-4">

            <!-- Success Message -->
            @if(session('success'))
                <div id="success-message"
                     class="alert alert-success alert-dismissible fade show">

                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}

                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Error Message -->
            @if(session('error'))
                <div id="error-message"
                     class="alert alert-danger alert-dismissible fade show">

                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    {{ session('error') }}

                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Total Students -->
            <div class="bg-light rounded p-3 mb-4">
                <h6 class="text-secondary">Total Students</h6>

                <h3 class="fw-bold text-primary">
                    {{ $students->count() }}
                </h3>
            </div>

            <!-- Student Table -->
            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Major</th>
                            <th>Gender</th>
                            <th>Address</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($students as $student)

                            <tr>
                                <td>{{ $student->id }}</td>

                                <td class="fw-semibold">
                                    <i class="bi bi-person-circle text-primary me-2"></i>
                                    {{ $student->name }}
                                </td>

                                <td>
                                    <span class="badge bg-primary-subtle text-primary">
                                        {{ $student->major }}
                                    </span>
                                </td>

                                <td>{{ $student->gender }}</td>

                                <td>
                                    <i class="bi bi-geo-alt text-secondary me-1"></i>
                                    {{ $student->address }}
                                </td>

                                <!-- Edit and Delete Buttons -->
                                <td>
                                    <div class="action-buttons justify-content-center">

                                        <!-- Edit Button -->
                                        <a href="{{ url('/students/'.$student->id.'/edit') }}"
                                           class="btn btn-warning btn-sm text-white">

                                            <i class="bi bi-pencil-square"></i>
                                            Edit
                                        </a>

                                        <!-- Delete Button -->
                                        <form action="{{ url('/students/'.$student->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this student?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-5">

                                    <i class="bi bi-people fs-1 text-secondary"></i>

                                    <h5 class="mt-3">No Students Found</h5>

                                    <p class="text-muted">
                                        Please register your first student.
                                    </p>

                                    <a href="{{ url('/student-form') }}"
                                       class="btn btn-primary">

                                        Register Student
                                    </a>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <p class="text-center text-muted mt-4">
        © 2026 Student Registration System. All Rights Reserved.
    </p>

</div>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<!-- Auto Hide Messages After 2 Seconds -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        setTimeout(function () {

            // Success Message
            let successMessage = document.getElementById('success-message');

            if (successMessage) {
                let alert = bootstrap.Alert.getOrCreateInstance(successMessage);
                alert.close();
            }

            // Error Message
            let errorMessage = document.getElementById('error-message');

            if (errorMessage) {
                let alert = bootstrap.Alert.getOrCreateInstance(errorMessage);
                alert.close();
            }

        }, 2000);

    });
</script>

</body>
</html>

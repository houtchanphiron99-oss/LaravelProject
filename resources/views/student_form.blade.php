
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>
        body {
            background: #f0f4f8;
            font-family: 'Segoe UI', sans-serif;
        }

        .main-container {
            max-width: 950px;
            margin: 55px auto;
        }

        .registration-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }

        .form-header {
            background: linear-gradient(135deg, #1769aa, #3b82f6);
            color: white;
            padding: 35px;
        }

        .form-header i {
            font-size: 45px;
        }

        .form-body {
            padding: 35px;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
        }

        .form-control, .form-select {
            padding: 12px 15px;
            border-radius: 9px;
            border: 1px solid #dbe3ec;
        }

        .form-control:focus, .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.12);
        }

        .btn {
            padding: 11px 25px;
            border-radius: 9px;
            font-weight: 600;
        }

        .section-title {
            color: #1769aa;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .required {
            color: red;
        }
    </style>

</head>

<body>

<div class="container main-container">

    <div class="card registration-card">

        <!-- Header -->
        <div class="form-header text-center">

            <i class="bi bi-mortarboard-fill"></i>

            <h2 class="fw-bold mt-3">
                Student Registration
            </h2>

            <p class="mb-0">
                Please complete the form below to register a new student.
            </p>

        </div>

        <!-- Form Body -->
        <div class="form-body">

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}

                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Error Message -->
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Please check the following errors:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h5 class="section-title">
                <i class="bi bi-person-vcard me-2"></i>
                Student Information
            </h5>

            <!-- Registration Form -->
            <form action="{{ url('/student-form') }}" method="POST">

                @csrf

                <div class="row g-4">

                    <!-- Name -->
                    <div class="col-md-6">

                        <label class="form-label">
                            Full Name <span class="required">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Enter student's full name"
                               value="{{ old('name') }}"
                               required>

                    </div>

                    <!-- Major Dropdown -->
                    <div class="col-md-6">

                        <label class="form-label">
                            Major <span class="required">*</span>
                        </label>

                        <select name="major" class="form-select" required>

                            <option value="">Select Your Major</option>

                            <option value="Information Technology"
                                {{ old('major') == 'Information Technology' ? 'selected' : '' }}>
                                Information Technology (IT)
                            </option>

                            <option value="Computer Science"
                                {{ old('major') == 'Computer Science' ? 'selected' : '' }}>
                                Computer Science
                            </option>

                            <option value="Computer Networking"
                                {{ old('major') == 'Computer Networking' ? 'selected' : '' }}>
                                Computer Networking
                            </option>

                            <option value="Software Engineering"
                                {{ old('major') == 'Software Engineering' ? 'selected' : '' }}>
                                Software Engineering
                            </option>

                            <option value="Information Systems"
                                {{ old('major') == 'Information Systems' ? 'selected' : '' }}>
                                Information Systems
                            </option>

                            <option value="Business Management"
                                {{ old('major') == 'Business Management' ? 'selected' : '' }}>
                                Business Management
                            </option>

                            <option value="Marketing"
                                {{ old('major') == 'Marketing' ? 'selected' : '' }}>
                                Marketing
                            </option>

                            <option value="Accounting"
                                {{ old('major') == 'Accounting' ? 'selected' : '' }}>
                                Accounting
                            </option>

                        </select>

                    </div>

                    <!-- Gender -->
                    <div class="col-md-6">

                        <label class="form-label">
                            Gender <span class="required">*</span>
                        </label>

                        <select name="gender" class="form-select" required>

                            <option value="">Select Gender</option>

                            <option value="Male"
                                {{ old('gender') == 'Male' ? 'selected' : '' }}>
                                Male
                            </option>

                            <option value="Female"
                                {{ old('gender') == 'Female' ? 'selected' : '' }}>
                                Female
                            </option>

                            <option value="Other"
                                {{ old('gender') == 'Other' ? 'selected' : '' }}>
                                Other
                            </option>

                        </select>

                    </div>

                    <!-- Address -->
                    <div class="col-md-6">

                        <label class="form-label">
                            Address <span class="required">*</span>
                        </label>

                        <input type="text"
                               name="address"
                               class="form-control"
                               placeholder="Enter student's address"
                               value="{{ old('address') }}"
                               required>

                    </div>

                </div>

                <hr class="my-4">

                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-2">

                    <button type="reset" class="btn btn-outline-secondary">

                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset

                    </button>

                    <button type="submit" class="btn btn-primary">

                        <i class="bi bi-person-plus-fill me-1"></i>
                        Register Student

                    </button>

                </div>

            </form>

        </div>

    </div>

    <!-- Footer -->
    <p class="text-center text-muted mt-4">
        © 2026 Student Registration System. All Rights Reserved.
    </p>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

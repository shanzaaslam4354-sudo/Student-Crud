<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Edit Student</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 30px 20px;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e0f2fe, #eef2ff);
            color: #1e293b;
        }

        .container {
            width: 100%;
            max-width: 600px;
        }

        .form-card {
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: white;
            box-shadow: 0 15px 40px rgba(15, 23, 42, 0.12);
        }

        .form-header {
            padding: 25px 30px;
            background: #0f172a;
            color: white;
        }

        .form-header h1 {
            margin-bottom: 8px;
            font-size: 28px;
        }

        .form-header p {
            color: #cbd5e1;
            font-size: 14px;
        }

        .student-number {
            display: inline-block;
            margin-top: 12px;
            padding: 5px 10px;
            border-radius: 20px;
            background: #1e293b;
            color: #93c5fd;
            font-size: 13px;
            font-weight: bold;
        }

        .form-body {
            padding: 30px;
        }

        .error-box {
            margin-bottom: 22px;
            padding: 15px 18px;
            border: 1px solid #fca5a5;
            border-radius: 8px;
            background: #fef2f2;
            color: #b91c1c;
        }

        .error-box strong {
            display: block;
            margin-bottom: 8px;
        }

        .error-box ul {
            padding-left: 20px;
        }

        .error-box li {
            margin-bottom: 4px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-size: 14px;
            font-weight: bold;
        }

        .required {
            color: #ef4444;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            background: white;
            color: #0f172a;
            font-size: 15px;
            transition: 0.2s;
        }

        input:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.17);
        }

        .input-error {
            border-color: #ef4444;
        }

        .field-error {
            display: block;
            margin-top: 6px;
            color: #dc2626;
            font-size: 13px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 8px;
        }

        .update-button,
        .back-button {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .update-button {
            flex: 1;
            background: #f59e0b;
            color: white;
        }

        .update-button:hover {
            background: #d97706;
            transform: translateY(-1px);
        }

        .back-button {
            background: #e2e8f0;
            color: #334155;
        }

        .back-button:hover {
            background: #cbd5e1;
        }

        @media (max-width: 500px) {
            body {
                padding: 20px 12px;
            }

            .form-header,
            .form-body {
                padding: 22px 20px;
            }

            .form-header h1 {
                font-size: 24px;
            }

            .buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h1>Edit Student</h1>

                <p>Update the student’s information below.</p>

                <span class="student-number">
                    Student ID: #{{ $student->id }}
                </span>
            </div>

            <div class="form-body">
                @if ($errors->any())
                    <div class="error-box">
                        <strong>Please correct the following errors:</strong>

                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    action="{{ route('students.update', $student->id) }}"
                    method="POST"
                >
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="name">
                            Student Name
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $student->name) }}"
                            placeholder="Enter student name"
                            class="@error('name') input-error @enderror"
                        >

                        @error('name')
                            <span class="field-error">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">
                            Email Address
                            <span class="required">*</span>
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $student->email) }}"
                            placeholder="Enter email address"
                            class="@error('email') input-error @enderror"
                        >

                        @error('email')
                            <span class="field-error">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="course">
                            Course
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="course"
                            name="course"
                            value="{{ old('course', $student->course) }}"
                            placeholder="Enter course name"
                            class="@error('course') input-error @enderror"
                        >

                        @error('course')
                            <span class="field-error">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="buttons">
                        <button
                            type="submit"
                            class="update-button"
                        >
                            Update Student
                        </button>

                        <a
                            href="{{ route('students.index') }}"
                            class="back-button"
                        >
                            Back to Students
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
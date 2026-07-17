<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Student Management</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            padding: 50px 20px;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e0f2fe, #eef2ff);
            color: #1e293b;
        }

        .container {
            width: 100%;
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .title-section h1 {
            margin-bottom: 7px;
            font-size: 32px;
            color: #0f172a;
        }

        .title-section p {
            color: #64748b;
        }

        .add-button {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
        }

        .add-button:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .message {
            margin-bottom: 20px;
            padding: 14px 18px;
            border: 1px solid #86efac;
            border-radius: 8px;
            background: #dcfce7;
            color: #166534;
        }

        .table-card {
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: white;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #0f172a;
            color: white;
        }

        th {
            padding: 16px;
            text-align: left;
            font-size: 14px;
            letter-spacing: 0.4px;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #e2e8f0;
            color: #475569;
        }

        tbody tr {
            transition: 0.2s;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .student-id {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 6px;
            background: #e0e7ff;
            color: #3730a3;
            font-weight: bold;
        }

        .student-name {
            color: #0f172a;
            font-weight: bold;
        }

        .course-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #ecfdf5;
            color: #047857;
            font-size: 13px;
            font-weight: bold;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .edit-button,
        .delete-button {
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .edit-button {
            background: #f59e0b;
        }

        .edit-button:hover {
            background: #d97706;
        }

        .delete-button {
            background: #ef4444;
        }

        .delete-button:hover {
            background: #dc2626;
        }

        .empty-message {
            padding: 40px;
            color: #64748b;
            text-align: center;
        }

        @media (max-width: 700px) {
            body {
                padding: 25px 12px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .add-button {
                width: 100%;
                text-align: center;
            }

            .title-section h1 {
                font-size: 26px;
            }

            th,
            td {
                padding: 12px;
                white-space: nowrap;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="title-section">
                <h1>Student Management</h1>

                <p>View, add, edit and delete student records.</p>
            </div>

            <a
                href="{{ route('students.create') }}"
                class="add-button"
            >
                + Add New Student
            </a>
        </div>

        @if (session('success'))
            <div class="message">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email Address</th>
                            <th>Course</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($students as $student)
                            <tr>
                                <td>
                                    <span class="student-id">
                                        #{{ $student->id }}
                                    </span>
                                </td>

                                <td class="student-name">
                                    {{ $student->name }}
                                </td>

                                <td>
                                    {{ $student->email }}
                                </td>

                                <td>
                                    <span class="course-badge">
                                        {{ $student->course }}
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">
                                        <a
                                            href="{{ route('students.edit', $student->id) }}"
                                            class="edit-button"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('students.destroy', $student->id) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="delete-button"
                                                onclick="return confirm('Are you sure you want to delete this student?')"
                                            >
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td
                                    colspan="5"
                                    class="empty-message"
                                >
                                    No student records found. Click “Add New Student” to add one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
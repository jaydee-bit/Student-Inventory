<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #e8eaf0;
            font-family: Arial, sans-serif;
        }

        .top-header {
            background-color: #3a4a8c;
            color: white;
            padding: 18px 28px;
            font-size: 22px;
            font-weight: bold;
        }

        .panel-blue {
            background-color: #4355a1;
            border-radius: 12px;
            overflow: hidden;
        }

        .table-header-row th {
            background-color: #364390;
            color: rgba(255, 255, 255, 0.75);
            font-size: 12px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 14px 16px;
            border: none;
        }

        .table-custom td {
            color: #4a4a4a;
            padding: 14px 16px;
            border-color: rgba(255, 255, 255, 0.08);
            vertical-align: middle;
        }

        .table-custom tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.12);
        }

        .btn-edit {
            background-color: #364390;
            color: white;
            border: 1px solid white;
            border-radius: 4px;
            padding: 4px 14px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            margin-right: 4px;
        }

        .btn-edit:hover {
            background-color: #404d96;
            color: white;
        }

        .btn-delete {
            background-color: #c0392b;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 4px 14px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-delete:hover {
            background-color: #a93226;
            color: white;
        }

        .panel-title {
            font-size: 17px;
            font-weight: bold;
            color: white;
            padding: 20px 20px 0;
        }

        .btn {
            background-color: #364390;
            color: white;
        }

        .btn:hover {
            background-color: #404d96;
            color: white;
        }
    </style>
</head>

<body>

    <!--Header-->
    <div class="top-header">Student Inventory</div>

    <!--Flash Message -->
    <?php if (isset($_GET['msg'])): ?>
        <?php
        $alertClass = (isset($_GET['type']) && $_GET['type'] === 'delete') ? 'alert-danger' : 'alert-success';
        ?>
        <div class="container py-3">
            <div class="alert <?= $alertClass ?> alert-dismissible fade show mb-0" role="alert">
                <?= htmlspecialchars($_GET['msg']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Main content -->
    <div class="container py-4">

        <!-- Add Student button above the table -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="add.php" class="btn btn-sm">+ Add Student</a>
        </div>

        <!-- TABLE PANEL -->
        <div class="panel-blue">
            <div class="panel-title">Student Records Table</div>
            <div class="table-responsive mt-2">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr class="table-header-row">
                            <th>ID</th>
                            <th>NAME</th>
                            <th>COURSE</th>
                            <th>EMAIL</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Include DB connection and fetch all student records (READ)
                        include 'config.php';
                        $result = $conn->query("SELECT * FROM students");

                        if ($result->num_rows > 0):
                            while ($row = $result->fetch_assoc()):
                        ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['course']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td>
                                        <!-- EDIT: goes to edit.php with student ID -->
                                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                                        <!-- DELETE: confirms then sends ID to delete.php -->
                                        <a href="delete.php?id=<?= $row['id'] ?>"
                                            class="btn-delete"
                                            onclick="return confirm('Delete this student?')">Delete</a>
                                    </td>
                                </tr>
                            <?php
                            endwhile;
                        else:
                            ?>
                            <tr>
                                <td colspan="5" class="text-center fst-italic py-4" style="color:rgba(255,255,255,0.45);">
                                    No student records found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
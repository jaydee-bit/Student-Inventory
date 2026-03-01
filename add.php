<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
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
            padding: 28px;
            color: white;
        }
        .panel-title {
            font-size: 18px;
            font-weight: bold;
            color: white;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding-bottom: 12px;
        }
        .input-custom {
            background-color: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 6px;
            color: white;
            padding: 10px 14px;
            font-size: 14px;
            width: 100%;
        }
        .input-custom:focus {
            background-color: rgba(255, 255, 255, 0.28);
            border-color: rgba(255, 255, 255, 0.6);
            color: white;
            outline: none;
            box-shadow: none;
        }
        .input-custom::placeholder {
            color: rgba(255, 255, 255, 0.45);
        }
        .form-label-custom {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 6px;
            display: block;
        }
        .btn-submit {
            background-color: white;
            color: #3a4a8c;
            font-weight: bold;
            font-size: 15px;
            border: none;
            border-radius: 6px;
            padding: 12px;
            width: 100%;
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #eef0ff;
        }
        .btn-cancel {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: rgba(255, 255, 255, 0.65);
            font-size: 13px;
            text-decoration: none;
        }
        .btn-cancel:hover {
            color: white;
        }
    </style>
</head>

<body>

    <div class="top-header">Student Inventory</div>

    <div class="container py-4">
        <div class="row">
            <div class="col-12 mx-auto col-md-5 col-lg-4">
                <div class="panel-blue">
                    <div class="panel-title">Student Form</div>

                    <!-- ADD FORM: sends data via POST to insert.php -->
                    <form method="POST" action="insert.php">

                        <!-- NAME -->
                        <div class="mb-3">
                            <label class="form-label-custom">Name:</label>
                            <input type="text" name="name" class="input-custom" placeholder="Name" required>
                        </div>

                        <!-- COURSE -->
                        <div class="mb-3">
                            <label class="form-label-custom">Course:</label>
                            <input type="text" name="course" class="input-custom" placeholder="Course" required>
                        </div>

                        <!-- EMAIL -->
                        <div class="mb-3">
                            <label class="form-label-custom">Email:</label>
                            <input type="email" name="email" class="input-custom" placeholder="Email" required>
                        </div>

                        <!-- SUBMIT: saves new student to the database -->
                        <button type="submit" class="btn-submit mt-1">Add Student</button>

                    </form>

                    <!-- Cancel returns to index.php without saving -->
                    <a href="index.php" class="btn-cancel">Cancel</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
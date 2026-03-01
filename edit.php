<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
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
            border-bottom: 1px solid rgba(255,255,255,0.2); 
            padding-bottom: 12px; 
        }
        .input-custom { 
            background-color: rgba(255,255,255,0.18); 
            border: 1px solid rgba(255,255,255,0.25); 
            border-radius: 6px; 
            color: white; 
            padding: 10px 14px; 
            font-size: 14px; 
            width: 100%; }
        .input-custom:focus { 
            background-color: rgba(255,255,255,0.28); 
            border-color: rgba(255,255,255,0.6); 
            color: white; outline: none; 
            box-shadow: none; }
        .input-custom::placeholder { 
            color: rgba(255,255,255,0.45); 
        }
        .form-label-custom { 
            font-size: 13px; 
            color: rgba(255,255,255,0.85); 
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
            color: rgba(255,255,255,0.65); 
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
                <div class="panel-title">Edit Student</div>

                <?php
                // STEP 6: Load the student's current data to pre-fill the form
                include 'config.php';
                $id = (int)$_GET['id'];
                $res = $conn->query("SELECT * FROM students WHERE id=$id");
                $student = $res->fetch_assoc();

                // Redirect if student ID doesn't exist
                if (!$student) {
                    header("Location: index.php?msg=Student not found.&type=delete");
                    exit();
                }
                ?>

                <!-- EDIT FORM: pre-filled with student data, sends to update.php -->
                <form method="POST" action="update.php">

                    <!-- Hidden field passes student ID to update.php -->
                    <input type="hidden" name="id" value="<?= $student['id'] ?>">

                    <!-- NAME: pre-filled -->
                    <div class="mb-3">
                        <label class="form-label-custom">Name:</label>
                        <input type="text" name="name" class="input-custom"
                               placeholder="Name"
                               value="<?= htmlspecialchars($student['name']) ?>" required>
                    </div>

                    <!-- COURSE: pre-filled -->
                    <div class="mb-3">
                        <label class="form-label-custom">Course:</label>
                        <input type="text" name="course" class="input-custom"
                               placeholder="Course"
                               value="<?= htmlspecialchars($student['course']) ?>" required>
                    </div>

                    <!-- EMAIL: pre-filled -->
                    <div class="mb-3">
                        <label class="form-label-custom">Email:</label>
                        <input type="email" name="email" class="input-custom"
                               placeholder="Email"
                               value="<?= htmlspecialchars($student['email']) ?>" required>
                    </div>

                    <!-- SUBMIT: saves updated data to the database -->
                    <button type="submit" class="btn-submit mt-1">Update Student</button>

                </form>

                <!-- Cancel returns to index.php without saving changes -->
                <a href="index.php" class="btn-cancel">Cancel</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

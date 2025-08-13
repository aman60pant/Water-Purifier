<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e0f7fa, #e1bee7);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .forgot-card {
            background-color: #fff;
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            width: 100%;
            max-width: 400px;
        }

        .forgot-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(33, 150, 243, 0.25);
        }

        .submit-btn {
            background: linear-gradient(45deg, #42a5f5, #7e57c2);
            border: none;
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            background: linear-gradient(45deg, #1e88e5, #5e35b1);
            transform: scale(1.02);
        }

        h3 {
            color: #6a1b9a;
            font-weight: 700;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="forgot-card">
        <h3 class="text-center">Forgot Password</h3>
        <form action="manager_forgot_password_submit.php
        " method="post" autocomplete="off">
            <div class="mb-4">
                <label for="phone" class="form-label fw-semibold">Phone Number</label>
                <input type="text" class="form-control rounded-pill" id="phone" name="phone" placeholder="Enter your phone number" required>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-primary rounded-pill py-2 submit-btn">Send SMS</button>
            </div>
        </form>
    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Foodpanda Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #ff416c, #ff4b2b);
            min-height: 100vh;
        }

        .dashboard-card {
            margin-top: 80px;
            border-radius: 12px;
            padding: 30px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .navbar {
            background: #ffffff !important;
        }

        .brand {
            font-weight: bold;
            color: #ff416c;
        }

        .info-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
        <span class="navbar-brand brand">🍔 Foodpanda</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-danger btn-sm">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="dashboard-card">

                <h3 class="mb-3">Welcome, {{ auth()->user()->name }} 🎉</h3>

                <p class="text-muted">
                    You have successfully logged in via SSO from Ecommerce System.
                </p>

                <div class="info-box">
                    <strong>Email:</strong> {{ auth()->user()->email }} <br>
                    <strong>User ID:</strong> {{ auth()->user()->id }} <br>
                    <strong>Login Time:</strong> {{ now()->format('d M Y, h:i A') }}
                </div>

                <hr>

                <div class="mt-3">
                    <a href="http://ecommerce-app.test" class="btn btn-primary">
                        Go Back to Ecommerce 🛒
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>

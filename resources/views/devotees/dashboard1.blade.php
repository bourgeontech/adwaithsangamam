<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kaladi Ayyappa Sangamam - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
        }
        .navbar {
            background-color: #6c1aa6;
        }
        .navbar-brand, .nav-link, .logout-btn {
            color: #fff !important;
        }
        .dashboard-header {
            text-align: center;
            margin: 40px 0 20px;
        }
        .dashboard-header h2 {
            color: #6c1aa6;
            font-weight: bold;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
        }
        .card h5 {
            color: #6c1aa6;
            font-weight: 600;
        }
        .welcome-msg {
            margin-bottom: 30px;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">Kaladi Ayyappa Sangamam</a>
        <div class="ms-auto">
            <form method="POST" action="{{ route('devotee.logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light logout-btn">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container">
    <div class="dashboard-header">
        <h2>Welcome, {{ Auth::guard('devotee')->user()->name }}!</h2>
        <p class="welcome-msg">This is your Devotee Dashboard. You can view your registration details and manage your profile.</p>
    </div>

    <div class="row g-4">

        <!-- Registration Details Card -->
        <div class="col-md-6">
            <div class="card p-3">
                <h5>Your Registration Info</h5>
                <p><strong>Email:</strong> {{ Auth::guard('devotee')->user()->email }}</p>
                <p><strong>Phone:</strong> {{ Auth::guard('devotee')->user()->phone }}</p>
                <p><strong>No. of Times Sabarimala Visited:</strong> {{ Auth::guard('devotee')->user()->no_times_sabarimala }}</p>
                <p><strong>Devotee Type:</strong> {{ Auth::guard('devotee')->user()->devoteeType->name ?? 'N/A' }}</p>
                <a href="#" class="btn btn-primary btn-sm mt-2">View Full Details</a>
            </div>
        </div>

        <!-- Address Details Card -->
        <div class="col-md-6">
            <div class="card p-3">
                <h5>Address</h5>
                <p><strong>Postal Address:</strong> {{ Auth::guard('devotee')->user()->postal_address }}</p>
                <p><strong>State:</strong> {{ Auth::guard('devotee')->user()->state }}</p>
                <p><strong>Country:</strong> {{ Auth::guard('devotee')->user()->country }}</p>
                <p><strong>Pincode:</strong> {{ Auth::guard('devotee')->user()->pincode }}</p>
                <a href="#" class="btn btn-primary btn-sm mt-2">Edit Address</a>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

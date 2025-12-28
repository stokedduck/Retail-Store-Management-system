<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Store Management System</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>

    <!-- Custom CSS -->
    <style>
        /* Hero Section */
        .hero {
            background: linear-gradient(90deg, #0d6efd, #6610f2);
            color: #fff;
            min-height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: bold;
        }

        .hero p {
            font-size: 1.2rem;
        }

        /* Features Section */
        .features h2 {
            text-align: center;
            margin-bottom: 3rem;
            font-weight: bold;
        }

        .feature {
            text-align: center;
            padding: 2rem 1rem;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .feature i {
            color: #0d6efd;
            margin-bottom: 1rem;
        }

        /* Footer */
        footer {
            background: #343a40;
            color: #fff;
            padding: 2rem 0;
            text-align: center;
        }
    </style>
</head>

<body>
    <?php include("header.php"); ?>

    <!-- Hero Section -->
    <header class="hero">
        <div class="container">
            <h1>Welcome to Store!</h1>
            <p>Your solution for efficient and effective store operations.</p>
            <a href="login.php" class="btn btn-light btn-lg mt-3">Get Started</a>
        </div>
    </header>

    <!-- Features Section -->
    <section class="features py-5 bg-light">
        <div class="container">
            <h2>Key Features</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature">
                        <i class="fas fa-cash-register fa-3x"></i>
                        <h3 class="mt-3">Point of Sale (POS)</h3>
                        <p>Efficiently manage sales transactions and payments at your store.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature">
                        <i class="fas fa-box-open fa-3x"></i>
                        <h3 class="mt-3">Inventory Management</h3>
                        <p>Track and control your store's inventory with ease.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature">
                        <i class="fas fa-users fa-3x"></i>
                        <h3 class="mt-3">Customer Management</h3>
                        <p>Build and maintain strong customer relationships with our tools.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('footer.php'); ?>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
global $conn;
include "mysql_connect.php";

if (!isset($_GET['nic']) && !isset($_POST['update'])) {
    header("Location: customer-list.php");
    exit();
}

/* UPDATE CUSTOMER */
if (isset($_POST['update'])) {

    $oldNic  = $_POST['old_nic'];
    $nic     = $_POST['nic'];
    $name    = $_POST['name'];
    $address = $_POST['address'];
    $salary  = $_POST['salary'];

    $sql = "UPDATE customer
            SET nic='$nic',
                name='$name',
                address='$address',
                salary='$salary'
            WHERE nic='$oldNic'";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: customer-list.php?msg=updated");
        exit();
    }
}

/* LOAD CUSTOMER */
$nic = $_GET['nic'];

$sql = "SELECT * FROM customer WHERE nic='$nic'";
$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Customer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #69a6ce;
            --secondary-color: #b98acc;
            --accent-color: #ee8176;
            --text-color: #333;
            --light-text: #777;
            --bg-color: #f0f4f8;
            --card-bg: #fff;
            --border-color: #e0e0e0;
        }

        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
        }

        .gradient-text {
            background: linear-gradient(135deg, #71b7e6, #69a6ce, #b98acc, #ee8176);
            background-size: 300% 300%;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientBG 8s ease infinite;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .btn-warning-custom {
            background: linear-gradient(135deg, #f5b06b, #f0a050);
            color: white;
            border: none;
            padding: 0.7rem 2rem;
            border-radius: 30px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-warning-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(240, 160, 80, 0.4);
            color: white;
        }

        .btn-secondary-custom {
            background: white;
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
            padding: 0.7rem 2rem;
            border-radius: 30px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        .btn-secondary-custom:hover {
            background: rgba(105, 166, 206, 0.1);
        }

        .card-modern {
            background: var(--card-bg);
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .form-control-modern {
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 0.8rem 1rem;
            transition: all 0.3s ease;
        }
        .form-control-modern:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(105, 166, 206, 0.2);
        }

        .form-label-modern {
            font-weight: 500;
            color: var(--text-color);
            margin-bottom: 0.5rem;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
            margin-top: 1.5rem;
        }

        @media (max-width: 768px) {
            .form-actions {
                flex-wrap: wrap;
            }
            .btn-warning-custom,
            .btn-secondary-custom {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>

<div class="container py-4">

    <?php include "header.php"; ?>

    <div class="card-modern">
        <div class="card-body p-4">

            <h3 class="mb-4"><i class="fas fa-edit me-2" style="color: var(--secondary-color);"></i>Update Customer</h3>

            <form method="POST">

                <input type="hidden" name="old_nic" value="<?php echo $row['nic']; ?>">

                <div class="row g-4">

                    <div class="col-md-3">
                        <label class="form-label-modern"><i class="fas fa-id-card me-1" style="color: var(--primary-color);"></i>NIC</label>
                        <input type="text" name="nic" class="form-control form-control-modern" value="<?php echo $row['nic']; ?>" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label-modern"><i class="fas fa-user me-1" style="color: var(--primary-color);"></i>Name</label>
                        <input type="text" name="name" class="form-control form-control-modern" value="<?php echo $row['name']; ?>" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label-modern"><i class="fas fa-map-marker-alt me-1" style="color: var(--primary-color);"></i>Address</label>
                        <input type="text" name="address" class="form-control form-control-modern" value="<?php echo $row['address']; ?>" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label-modern"><i class="fas fa-dollar-sign me-1" style="color: var(--primary-color);"></i>Salary</label>
                        <input type="number" step="0.01" name="salary" class="form-control form-control-modern" value="<?php echo $row['salary']; ?>" required>
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit" name="update" class="btn-warning-custom">
                        <i class="fas fa-sync-alt"></i> Update Customer
                    </button>
                    <a href="customer-list.php" class="btn-secondary-custom">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
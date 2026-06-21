<?php
include "mysql_connect.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer List</title>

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

        .btn-primary-custom {
            background: linear-gradient(135deg, #71b7e6, #69a6ce);
            color: white;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 30px;
            font-weight: 500;
            box-shadow: 0 4px 15px rgba(113, 183, 230, 0.3);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(113, 183, 230, 0.4);
            color: white;
        }

        .btn-warning-custom {
            background: linear-gradient(135deg, #f5b06b, #f0a050);
            color: white;
            border: none;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .btn-warning-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(240, 160, 80, 0.4);
            color: white;
        }

        .btn-danger-custom {
            background: linear-gradient(135deg, #ee8176, #e06050);
            color: white;
            border: none;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .btn-danger-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(238, 129, 118, 0.4);
            color: white;
        }

        .card-modern {
            background: var(--card-bg);
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .table-modern thead {
            background: linear-gradient(135deg, #69a6ce, #b98acc);
            color: white;
        }
        .table-modern thead th {
            font-weight: 500;
            border: none;
            padding: 1rem 0.75rem;
            white-space: nowrap;
        }
        .table-modern tbody tr {
            transition: all 0.3s ease;
        }
        .table-modern tbody tr:hover {
            background-color: rgba(105, 166, 206, 0.08);
        }
        .table-modern tbody td {
            padding: 0.8rem 0.75rem;
            vertical-align: middle;
        }

        /* Fix for action buttons column */
        .table-modern tbody td:last-child {
            white-space: nowrap;
            width: 220px;
            min-width: 220px;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            align-items: center;
            flex-wrap: nowrap;
        }

        .alert-modern {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header-gradient {
            background: linear-gradient(135deg, #f8f9fa, #ffffff);
            border-bottom: 3px solid transparent;
            border-image: linear-gradient(135deg, #71b7e6, #b98acc, #ee8176);
            border-image-slice: 1;
        }

        /* Responsive fixes */
        @media (max-width: 768px) {
            .table-modern tbody td:last-child {
                white-space: normal;
                min-width: auto;
            }
            .action-buttons {
                flex-wrap: wrap;
            }
            .btn-warning-custom,
            .btn-danger-custom {
                font-size: 0.75rem;
                padding: 0.3rem 0.7rem;
            }
        }
    </style>
</head>

<body>

<div class="container py-4">

    <?php include "header.php"; ?>

    <!-- Success Messages -->
    <?php if(isset($_GET['msg']) && $_GET['msg']=="added"){ ?>
        <div class="alert alert-modern alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="fas fa-check-circle me-2" style="color: #4caf50;"></i>
            Customer added successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <?php if(isset($_GET['msg']) && $_GET['msg']=="updated"){ ?>
        <div class="alert alert-modern alert-primary alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="fas fa-sync-alt me-2" style="color: #69a6ce;"></i>
            Customer updated successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <?php if(isset($_GET['msg']) && $_GET['msg']=="deleted"){ ?>
        <div class="alert alert-modern alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="fas fa-trash-alt me-2" style="color: #f44336;"></i>
            Customer deleted successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <!-- Customer Table -->
    <div class="card-modern">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h3 class="mb-0"><i class="fas fa-users me-2" style="color: var(--primary-color);"></i>Customer List</h3>
                <a href="customer.php" class="btn-primary-custom">
                    <i class="fas fa-plus-circle"></i> Add Customer
                </a>
            </div>

            <div class="table-responsive">

                <table class="table table-modern table-hover align-middle">

                    <thead>
                        <tr>
                            <th><i class="fas fa-id-card me-1"></i> NIC</th>
                            <th><i class="fas fa-user me-1"></i> Name</th>
                            <th><i class="fas fa-map-marker-alt me-1"></i> Address</th>
                            <th><i class="fas fa-dollar-sign me-1"></i> Salary</th>
                            <th class="text-center"><i class="fas fa-cog me-1"></i> Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $sql = "SELECT * FROM customer ORDER BY name ASC";
                    $result = mysqli_query($conn, $sql);

                    if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)){
                    ?>

                        <tr>
                            <td><span class="badge bg-light text-dark p-2"><?php echo $row['nic']; ?></span></td>
                            <td><strong><?php echo $row['name']; ?></strong></td>
                            <td><?php echo $row['address']; ?></td>
                            <td><span class="fw-bold" style="color: var(--primary-color);">Rs. <?php echo number_format($row['salary'], 2); ?></span></td>
                            <td>
                                <div class="action-buttons justify-content-center">
                                    <a href="update.php?nic=<?php echo $row['nic']; ?>" class="btn-warning-custom">
                                        <i class="fas fa-edit"></i> Update
                                    </a>
                                    <a href="delete.php?nic=<?php echo $row['nic']; ?>" class="btn-danger-custom" onclick="return confirm('Delete this customer?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>

                    <?php
                        }
                    } else {
                    ?>

                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-2x d-block mb-2" style="color: var(--light-text);"></i>
                                No customers found.
                            </td>
                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
setTimeout(function () {
    let alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        alert.classList.remove('show');
        setTimeout(() => alert.remove(), 300);
    });
}, 4000);
</script>

</body>
</html>
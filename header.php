<div class="card-modern mb-4" style="background: linear-gradient(135deg, #f8f9fa, #ffffff); border-bottom: 3px solid transparent; border-image: linear-gradient(135deg, #71b7e6, #b98acc, #ee8176); border-image-slice: 1;">
    <div class="card-body text-center py-4">

        <h1 class="fw-bold" style="font-size: 2.5rem;">
            <span class="gradient-text">Customer Management System</span>
        </h1>

        <p class="text-muted mb-3">
            <i class="fas fa-database me-1" style="color: var(--primary-color);"></i>
            PHP + MySQL + Bootstrap CRUD
        </p>

        <nav class="navbar navbar-expand-lg justify-content-center">

            <ul class="navbar-nav gap-2">

                <li class="nav-item">
                    <a class="nav-link fw-semibold px-3 py-2 rounded-pill <?php echo basename($_SERVER['PHP_SELF']) == 'customer-list.php' ? 'active' : ''; ?>" 
                       href="customer-list.php" 
                       style="<?php echo basename($_SERVER['PHP_SELF']) == 'customer-list.php' ? 'background: linear-gradient(135deg, #71b7e6, #69a6ce); color: white;' : 'color: var(--text-color);'; ?>">
                        <i class="fas fa-list me-1"></i> Customer List
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold px-3 py-2 rounded-pill <?php echo basename($_SERVER['PHP_SELF']) == 'customer.php' ? 'active' : ''; ?>" 
                       href="customer.php"
                       style="<?php echo basename($_SERVER['PHP_SELF']) == 'customer.php' ? 'background: linear-gradient(135deg, #71b7e6, #69a6ce); color: white;' : 'color: var(--text-color);'; ?>">
                        <i class="fas fa-plus-circle me-1"></i> Add Customer
                    </a>
                </li>

            </ul>

        </nav>

    </div>
</div>

<style>
    .nav-link {
        transition: all 0.3s ease;
    }
    .nav-link:not(.active):hover {
        background: rgba(105, 166, 206, 0.1);
        transform: translateY(-2px);
    }
    .active {
        box-shadow: 0 4px 15px rgba(113, 183, 230, 0.3);
    }
</style>
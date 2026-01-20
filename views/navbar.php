<nav class="navbar" style="margin-bottom: 80px;">
    <div class="container">
        <a href="dashboard.php" class="navbar-brand">
            <i class="fa-solid fa-house text-dark text-start"></i>
        </a>

        <div class="navbar-nav mx-auto d-flex flex-row align-items-center fw-bold text-secondary">
            <span class="navbar-text">Welcome,
        <?php
        if (isset($_SESSION['full_name'])) {
            echo $_SESSION['full_name'];
        }
        ?>
           </span>
        </div>
    </div>
</nav>

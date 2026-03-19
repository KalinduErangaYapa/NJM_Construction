<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <?php include __DIR__ . '/../layout/admin_sidebar.php'; ?>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <h1 class="h2 border-bottom pb-2 mb-3">Dashboard</h1>
            
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <h5 class="card-title">Services</h5>
                            <p class="card-text display-4"><?php echo (int)($serviceCount ?? 0); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <h5 class="card-title">Projects</h5>
                            <p class="card-text display-4"><?php echo (int)($projectCount ?? 0); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-warning">
                        <div class="card-body">
                            <h5 class="card-title">Pending Quotes</h5>
                            <p class="card-text display-4"><?php echo (int)($pendingQuoteCount ?? 0); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
        </main>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>

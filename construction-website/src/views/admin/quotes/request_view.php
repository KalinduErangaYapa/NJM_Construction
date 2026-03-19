<?php include __DIR__ . '/../../layout/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <?php include __DIR__ . '/../../layout/admin_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Request Details</h1>
                <a href="/admin/requests" class="btn btn-secondary">Back</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Date</dt>
                        <dd class="col-sm-9"><?php echo htmlspecialchars((string)($request['created_at'] ?? '')); ?></dd>

                        <dt class="col-sm-3">Name</dt>
                        <dd class="col-sm-9"><?php echo htmlspecialchars((string)($request['name'] ?? '')); ?></dd>

                        <dt class="col-sm-3">Email</dt>
                        <dd class="col-sm-9"><?php echo htmlspecialchars((string)($request['email'] ?? '')); ?></dd>

                        <dt class="col-sm-3">Phone</dt>
                        <dd class="col-sm-9"><?php echo htmlspecialchars((string)($request['phone'] ?? '')); ?></dd>

                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9"><?php echo htmlspecialchars((string)($request['status'] ?? '')); ?></dd>

                        <dt class="col-sm-3">Message</dt>
                        <dd class="col-sm-9">
                            <div class="border rounded p-3 bg-light">
                                <?php echo nl2br(htmlspecialchars((string)($request['message'] ?? ''))); ?>
                            </div>
                        </dd>
                    </dl>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>


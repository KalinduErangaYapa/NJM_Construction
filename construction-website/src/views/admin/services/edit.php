<?php include __DIR__ . '/../../layout/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <?php include __DIR__ . '/../../layout/admin_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Edit Service</h1>
                <a href="/admin/services" class="btn btn-secondary">Back</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form action="/admin/services/update" method="POST">
                        <input type="hidden" name="id" value="<?php echo (int)$service['id']; ?>">

                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" required value="<?php echo htmlspecialchars((string)$service['title']); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Icon (FontAwesome class)</label>
                            <input type="text" name="icon" class="form-control" value="<?php echo htmlspecialchars((string)($service['icon'] ?? 'fa-hammer')); ?>" placeholder="e.g. fa-tools">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="5"><?php echo htmlspecialchars((string)($service['description'] ?? '')); ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>


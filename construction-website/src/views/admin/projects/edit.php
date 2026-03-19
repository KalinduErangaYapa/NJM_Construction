<?php include __DIR__ . '/../../layout/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <?php include __DIR__ . '/../../layout/admin_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Edit Project</h1>
                <a href="/admin/projects" class="btn btn-secondary">Back</a>
            </div>

            <?php if (!empty($_SESSION['flash_error'])): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars((string)$_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <form action="/admin/projects/update" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo (int)$project['id']; ?>">

                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" required value="<?php echo htmlspecialchars((string)$project['title']); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="5"><?php echo htmlspecialchars((string)($project['description'] ?? '')); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Add More Images (optional)</label>
                            <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
                            <div class="form-text">You can select multiple images.</div>
                        </div>

                        <?php $images = $project['images'] ?? []; ?>
                        <?php if (!empty($images)): ?>
                            <div class="mb-3">
                                <div class="form-label mb-2">Current Images</div>
                                <div class="row g-2">
                                    <?php foreach ($images as $img): ?>
                                        <?php
                                            $imgId = (int)($img['id'] ?? 0);
                                            $imgPath = (string)($img['image_path'] ?? '');
                                        ?>
                                        <div class="col-6 col-md-4 col-lg-3">
                                            <div class="border rounded p-2 h-100">
                                                <img src="<?php echo htmlspecialchars($imgPath); ?>" alt="Project image" class="img-fluid rounded" style="height: 110px; width: 100%; object-fit: cover;">
                                                <?php if ($imgId > 0): ?>
                                                    <div class="form-check mt-2">
                                                        <input class="form-check-input" type="checkbox" name="remove_images[]" value="<?php echo $imgId; ?>" id="rm_<?php echo $imgId; ?>">
                                                        <label class="form-check-label small" for="rm_<?php echo $imgId; ?>">Remove</label>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="form-text mt-2">Select “Remove” on images you want to delete, then click Save.</div>
                            </div>
                        <?php endif; ?>

                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>


<?php include __DIR__ . '/../layout/header.php'; ?>

<?php
    $images = $project['images'] ?? [];
    $primary = (string)($project['image_path'] ?? '');
    if (empty($images) && $primary !== '') {
        $images = [['image_path' => $primary]];
    }
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0"><?php echo htmlspecialchars((string)($project['title'] ?? 'Project')); ?></h1>
        <a href="/portfolio" class="btn btn-outline-secondary">Back to Projects</a>
    </div>

    <?php if (!empty($images)): ?>
        <div id="projectCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
            <div class="carousel-inner rounded shadow-sm">
                <?php foreach ($images as $idx => $img): ?>
                    <?php $path = (string)($img['image_path'] ?? ''); ?>
                    <div class="carousel-item <?php echo $idx === 0 ? 'active' : ''; ?>">
                        <img src="<?php echo htmlspecialchars($path); ?>" class="d-block w-100" alt="Project image" style="height: 420px; object-fit: cover;">
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (count($images) > 1): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#projectCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#projectCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Description</h5>
            <p class="card-text mb-0"><?php echo nl2br(htmlspecialchars((string)($project['description'] ?? ''))); ?></p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>


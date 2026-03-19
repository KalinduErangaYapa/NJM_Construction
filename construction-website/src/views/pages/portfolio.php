<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container py-5">
    <h1 class="text-center mb-5">Our Projects</h1>
    
    <div class="row">
        <?php if(empty($projects)): ?>
            <div class="col-12 text-center">
                <p>No projects found yet.</p>
            </div>
        <?php else: ?>
            <?php foreach($projects as $project): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <?php if($project['image_path']): ?>
                        <img src="<?php echo htmlspecialchars($project['image_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($project['title']); ?>" style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="fas fa-image fa-3x"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($project['title']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($project['description']); ?></p>
                        <a class="btn btn-sm btn-outline-primary" href="/portfolio/view?id=<?php echo (int)$project['id']; ?>">View</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>

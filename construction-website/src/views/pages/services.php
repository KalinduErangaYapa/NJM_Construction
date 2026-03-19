<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container py-5">
    <h1 class="text-center mb-5">Our Services</h1>
    
    <div class="row">
        <?php if(empty($services)): ?>
            <div class="col-12 text-center">
                <p>No services found. Please check back later.</p>
            </div>
        <?php else: ?>
            <?php foreach($services as $service): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <i class="fas <?php echo htmlspecialchars($service['icon'] ?? 'fa-hammer'); ?> feature-icon mb-3 text-warning" style="font-size: 3rem;"></i>
                        <h3 class="card-title h4"><?php echo htmlspecialchars($service['title']); ?></h3>
                        <p class="card-text"><?php echo htmlspecialchars($service['description']); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>

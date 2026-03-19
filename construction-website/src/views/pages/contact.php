<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="text-center mb-4">Request a Quote</h1>
            
            <?php if(isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="/contact/submit" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Project Details</label>
                            <textarea name="message" class="form-control" rows="5" placeholder="Describe your project..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-warning w-100 btn-lg">Submit Request</button>
                    </form>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <h3>Or Call Us Directly</h3>
                <p class="h4 text-primary"><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                <p class="text-muted">Monday - Friday, 9am - 6pm</p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>

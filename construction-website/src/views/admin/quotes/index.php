<?php include __DIR__ . '/../../layout/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <?php include __DIR__ . '/../../layout/admin_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Manage Quotes</h1>
                <a href="/admin/quotes/create" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create New Quote
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>Quote #</th>
                            <th>Client</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($quotes as $quote): ?>
                        <tr>
                            <td><?php echo $quote['quote_number']; ?></td>
                            <td><?php echo $quote['client_name']; ?></td>
                            <td><?php echo $quote['created_at']; ?></td>
                            <td><span class="badge bg-secondary"><?php echo $quote['status']; ?></span></td>
                            <td>
                                <a href="/admin/quotes/edit?id=<?php echo $quote['id']; ?>" class="btn btn-sm btn-primary" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <a href="/admin/quotes/pdf?id=<?php echo $quote['id']; ?>" class="btn btn-sm btn-info" target="_blank" title="Download PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                                <a href="/admin/invoices/convert?quote_id=<?php echo $quote['id']; ?>" class="btn btn-sm btn-success" title="Convert to Invoice" onclick="return confirm('Generate Invoice from this Quote?')">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>
<?php include __DIR__ . '/../../layout/footer.php'; ?>

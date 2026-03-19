<?php include __DIR__ . '/../../layout/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <?php include __DIR__ . '/../../layout/admin_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <h1 class="h2 pt-3 pb-2 mb-3 border-bottom">Manage Invoices</h1>
            
            <div class="table-responsive">
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Client</th>
                            <th>Issue Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($invoices as $invoice): ?>
                        <tr>
                            <td><?php echo $invoice['invoice_number']; ?></td>
                            <td><?php echo $invoice['client_name']; ?></td>
                            <td><?php echo $invoice['issue_date']; ?></td>
                            <td>$<?php echo number_format($invoice['total_amount'], 2); ?></td>
                            <td><span class="badge bg-warning text-dark"><?php echo $invoice['status']; ?></span></td>
                            <td>
                                <a href="/admin/invoices/edit?id=<?php echo $invoice['id']; ?>" class="btn btn-sm btn-primary" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <a href="/admin/invoices/pdf?id=<?php echo $invoice['id']; ?>" class="btn btn-sm btn-info" target="_blank">
                                    <i class="fas fa-file-pdf"></i> PDF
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

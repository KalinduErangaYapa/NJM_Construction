<?php include __DIR__ . '/../../layout/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <?php include __DIR__ . '/../../layout/admin_sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pt-3">
                <h2>Edit Invoice</h2>
                <a href="/admin/invoices" class="btn btn-secondary">Back</a>
            </div>

            <form action="/admin/invoices/update" method="POST">
                <input type="hidden" name="id" value="<?php echo (int)$invoice['id']; ?>">

                <div class="card mb-4">
                    <div class="card-header">Invoice Details</div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Invoice #</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars((string)($invoice['invoice_number'] ?? '')); ?>" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <?php $curStatus = (string)($invoice['status'] ?? 'unpaid'); ?>
                                <select name="status" class="form-select">
                                    <?php foreach (['unpaid','paid','overdue'] as $s): ?>
                                        <option value="<?php echo $s; ?>" <?php echo $curStatus === $s ? 'selected' : ''; ?>>
                                            <?php echo ucfirst($s); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Client Name</label>
                                <input type="text" name="client_name" class="form-control" required
                                       value="<?php echo htmlspecialchars((string)($invoice['client_name'] ?? '')); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Client Email</label>
                                <input type="email" name="client_email" class="form-control" required
                                       value="<?php echo htmlspecialchars((string)($invoice['client_email'] ?? '')); ?>">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Issue Date</label>
                                <input type="date" name="issue_date" class="form-control" required
                                       value="<?php echo htmlspecialchars((string)($invoice['issue_date'] ?? date('Y-m-d'))); ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Due Date</label>
                                <input type="date" name="due_date" class="form-control" required
                                       value="<?php echo htmlspecialchars((string)($invoice['due_date'] ?? date('Y-m-d'))); ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tax Rate (%)</label>
                                <input type="number" step="0.01" name="tax_rate" class="form-control"
                                       value="<?php echo htmlspecialchars((string)($invoice['tax_rate'] ?? 0)); ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">Materials / Items</div>
                    <div class="card-body">
                        <div id="items-container-materials">
                            <?php $mIndex = 0; foreach (($materials ?? []) as $item): ?>
                                <div class="row mb-2 item-row">
                                    <div class="col-md-6">
                                        <input type="text" name="items[<?php echo $mIndex; ?>][description]" class="form-control" placeholder="Description"
                                               value="<?php echo htmlspecialchars((string)($item['description'] ?? '')); ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" step="0.01" name="items[<?php echo $mIndex; ?>][quantity]" class="form-control" placeholder="Qty"
                                               value="<?php echo htmlspecialchars((string)($item['quantity'] ?? 1)); ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" step="0.01" name="items[<?php echo $mIndex; ?>][price]" class="form-control" placeholder="Unit Price"
                                               value="<?php echo htmlspecialchars((string)($item['unit_price'] ?? 0)); ?>">
                                    </div>
                                </div>
                            <?php $mIndex++; endforeach; ?>

                            <?php if (($mIndex ?? 0) === 0): ?>
                                <div class="row mb-2 item-row">
                                    <div class="col-md-6">
                                        <input type="text" name="items[0][description]" class="form-control" placeholder="Description">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" step="0.01" name="items[0][quantity]" class="form-control" placeholder="Qty" value="1">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" step="0.01" name="items[0][price]" class="form-control" placeholder="Unit Price">
                                    </div>
                                </div>
                                <?php $mIndex = 1; ?>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="btn btn-sm btn-success mt-2" onclick="addMaterialItem()">+ Add Item</button>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <span>Work Fees (optional)</span>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" id="workFeesNewPage"
                                   name="work_fees_new_page" value="1" <?php echo !empty($workFeesNewPage) ? 'checked' : ''; ?>>
                            <label class="form-check-label small" for="workFeesNewPage">Start on new page</label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="items-container-workfees">
                            <?php $wIndex = 0; foreach (($work ?? []) as $item): ?>
                                <?php $unit = (string)($item['qty_unit'] ?? ''); ?>
                                <div class="row mb-2 item-row">
                                    <div class="col-md-5">
                                        <input type="text" name="work_items[<?php echo $wIndex; ?>][description]" class="form-control" placeholder="Work fee description (or LS: ... )"
                                               value="<?php echo htmlspecialchars((string)($item['description'] ?? '')); ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" step="0.01" name="work_items[<?php echo $wIndex; ?>][quantity]" class="form-control" placeholder="Qty"
                                               value="<?php echo htmlspecialchars((string)($item['quantity'] ?? 1)); ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <select name="work_items[<?php echo $wIndex; ?>][qty_unit]" class="form-select">
                                            <option value="" <?php echo $unit === '' ? 'selected' : ''; ?>>(no unit)</option>
                                            <option value="Cu Ft." <?php echo $unit === 'Cu Ft.' ? 'selected' : ''; ?>>Cu Ft.</option>
                                            <option value="L Ft." <?php echo $unit === 'L Ft.' ? 'selected' : ''; ?>>L Ft.</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" step="0.01" name="work_items[<?php echo $wIndex; ?>][price]" class="form-control" placeholder="Unit Price / Amount"
                                               value="<?php echo htmlspecialchars((string)($item['unit_price'] ?? 0)); ?>">
                                    </div>
                                </div>
                            <?php $wIndex++; endforeach; ?>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addWorkFeeItem()">+ Add Work Fee</button>
                        <div class="form-text mt-2">
                            Tip: for a lump-sum line (Qty/Price show as “-”), use <code>LS: Your description</code>, Qty = 1, Unit Price = amount.
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">Save Invoice</button>
            </form>
        </main>
    </div>
</div>

<script>
let materialIndex = <?php echo (int)($mIndex ?? 0); ?>;
let workFeeIndex = <?php echo (int)($wIndex ?? 0); ?>;

function addMaterialItem() {
    const container = document.getElementById('items-container-materials');
    const div = document.createElement('div');
    div.className = 'row mb-2 item-row';
    div.innerHTML = `
        <div class="col-md-6">
            <input type="text" name="items[${materialIndex}][description]" class="form-control" placeholder="Description">
        </div>
        <div class="col-md-3">
            <input type="number" step="0.01" name="items[${materialIndex}][quantity]" class="form-control" placeholder="Qty" value="1">
        </div>
        <div class="col-md-3">
            <input type="number" step="0.01" name="items[${materialIndex}][price]" class="form-control" placeholder="Unit Price">
        </div>
    `;
    container.appendChild(div);
    materialIndex++;
}

function addWorkFeeItem() {
    const container = document.getElementById('items-container-workfees');
    const div = document.createElement('div');
    div.className = 'row mb-2 item-row';
    div.innerHTML = `
        <div class="col-md-5">
            <input type="text" name="work_items[${workFeeIndex}][description]" class="form-control" placeholder="Work fee description (or LS: ... )">
        </div>
        <div class="col-md-2">
            <input type="number" step="0.01" name="work_items[${workFeeIndex}][quantity]" class="form-control" placeholder="Qty" value="1">
        </div>
        <div class="col-md-2">
            <select name="work_items[${workFeeIndex}][qty_unit]" class="form-select">
                <option value="">(no unit)</option>
                <option value="Cu Ft.">Cu Ft.</option>
                <option value="L Ft.">L Ft.</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="number" step="0.01" name="work_items[${workFeeIndex}][price]" class="form-control" placeholder="Unit Price / Amount">
        </div>
    `;
    container.appendChild(div);
    workFeeIndex++;
}
</script>

<?php include __DIR__ . '/../../layout/footer.php'; ?>


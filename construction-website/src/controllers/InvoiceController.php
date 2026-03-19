<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Invoice;
use App\Models\Quote;
use Dompdf\Dompdf;
use Dompdf\Options;

class InvoiceController extends Controller {
    private $invoiceModel;
    private $quoteModel;

    public function __construct() {
        $this->invoiceModel = new Invoice();
        $this->quoteModel = new Quote();
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        $invoices = $this->invoiceModel->getAll();
        $this->view('admin/invoices/index', ['invoices' => $invoices]);
    }

    // Convert Quote to Invoice
    public function convert() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        
        $quoteId = $_GET['quote_id'] ?? null;
        if ($quoteId) {
            $quote = $this->quoteModel->getQuote($quoteId);
            if ($quote) {
                // Calculate total
                $total = 0;
                foreach ($quote['items'] as $item) {
                    $total += $item['quantity'] * $item['unit_price'];
                }

                $invoiceId = $this->invoiceModel->create([
                    'invoice_number' => 'INV-' . time(),
                    'quote_id' => $quoteId,
                    'client_name' => $quote['client_name'],
                    'client_email' => $quote['client_email'],
                    'issue_date' => date('Y-m-d'),
                    'due_date' => date('Y-m-d', strtotime('+30 days')),
                    'subtotal' => $total,
                    'total_amount' => $total
                ]);

                // Copy items
                foreach ($quote['items'] as $item) {
                    $this->invoiceModel->addItem($invoiceId, $item['description'], $item['quantity'], $item['unit_price']);
                }

                // Update quote status (optional, implementing direct SQL or method in QuoteModel would be better but skipping for brevity)
                // $this->quoteModel->updateStatus($quoteId, 'invoiced'); 
            }
        }
        $this->redirect('/admin/invoices');
    }

    public function pdf() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        
        $id = $_GET['id'] ?? null;
        $invoice = $this->invoiceModel->getInvoice($id);

        if (!$invoice) die("Invoice not found");

        // Enrich invoice with linked quote subject (for first-page title like quote PDF)
        if (!empty($invoice['quote_id'])) {
            $q = $this->quoteModel->getQuote($invoice['quote_id']);
            if ($q && !empty($q['subject'])) {
                $invoice['quote_subject'] = $q['subject'];
            }
        }

        $options = new Options();
        $options->set('defaultFont', 'Helvetica');
        $dompdf = new Dompdf($options);

        ob_start();
        $data = ['invoice' => $invoice];
        extract($data);
        include __DIR__ . '/../views/pdf/invoice_template.php'; 
        $html = ob_get_clean();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $dompdf->stream("Invoice_" . $invoice['invoice_number'] . ".pdf", ["Attachment" => false]);
    }

    public function edit() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('/admin/invoices');

        $invoice = $this->invoiceModel->getInvoice($id);
        if (!$invoice) die("Invoice not found");

        // Split items into materials and work fees (same markers as quotes)
        $materials = [];
        $work = [];
        $inWork = false;
        $workFeesNewPage = false;

        $items = $invoice['items'] ?? [];
        for ($i = 0; $i < count($items); $i++) {
            $desc = (string)($items[$i]['description'] ?? '');
            if ($desc === '[PAGEBREAK]') {
                $next = $items[$i + 1]['description'] ?? null;
                if ($next === '## Work fees') {
                    $workFeesNewPage = true;
                }
                continue;
            }
            if ($desc === '## Work fees') {
                $inWork = true;
                continue;
            }

            $row = $items[$i];

            $unit = '';
            if (preg_match('/^\{U:([^}]+)\}\s*/', $desc, $m)) {
                $unit = trim((string)$m[1]);
                $desc = preg_replace('/^\{U:[^}]+\}\s*/', '', $desc);
                $row['description'] = $desc;
            }
            $row['qty_unit'] = $unit;

            if ($inWork) $work[] = $row;
            else $materials[] = $row;
        }

        $this->view('admin/invoices/edit', [
            'invoice' => $invoice,
            'materials' => $materials,
            'work' => $work,
            'workFeesNewPage' => $workFeesNewPage,
        ]);
    }

    public function update() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/invoices');
        }

        $id = $_POST['id'] ?? null;
        if (!$id) $this->redirect('/admin/invoices');

        $invoice = $this->invoiceModel->getInvoice($id);
        if (!$invoice) die("Invoice not found");

        $clientName = $_POST['client_name'] ?? '';
        $clientEmail = $_POST['client_email'] ?? '';
        $issueDate = $_POST['issue_date'] ?? ($invoice['issue_date'] ?? date('Y-m-d'));
        $dueDate = $_POST['due_date'] ?? ($invoice['due_date'] ?? date('Y-m-d', strtotime('+30 days')));
        $status = $_POST['status'] ?? ($invoice['status'] ?? 'unpaid');
        $allowedStatuses = ['unpaid', 'paid', 'overdue'];
        if (!in_array($status, $allowedStatuses, true)) $status = 'unpaid';

        $taxRate = (float)($_POST['tax_rate'] ?? ($invoice['tax_rate'] ?? 0));

        // Replace items
        $this->invoiceModel->deleteItems($id);

        $subtotal = 0.0;

        $items = $_POST['items'] ?? [];
        if (is_array($items)) {
            foreach ($items as $item) {
                $desc = trim((string)($item['description'] ?? ''));
                if ($desc === '') continue;
                $qty = (float)($item['quantity'] ?? 0);
                $price = (float)($item['price'] ?? 0);
                $this->invoiceModel->addItem($id, $desc, $qty, $price);
                $subtotal += ($qty * $price);
            }
        }

        $workItems = $_POST['work_items'] ?? null;
        if (is_array($workItems)) {
            $hasAnyWork = false;
            foreach ($workItems as $wi) {
                $d = trim((string)($wi['description'] ?? ''));
                if ($d !== '') { $hasAnyWork = true; break; }
            }

            if ($hasAnyWork) {
                if (!empty($_POST['work_fees_new_page'])) {
                    $this->invoiceModel->addItem($id, '[PAGEBREAK]', 0, 0);
                }
                $this->invoiceModel->addItem($id, '## Work fees', 0, 0);

                foreach ($workItems as $wi) {
                    $desc = trim((string)($wi['description'] ?? ''));
                    if ($desc === '') continue;

                    $qty = $wi['quantity'] ?? 0;
                    $price = $wi['price'] ?? 0;
                    $qtyUnit = trim((string)($wi['qty_unit'] ?? ''));
                    $allowedUnits = ['Cu Ft.', 'L Ft.', ''];
                    if (!in_array($qtyUnit, $allowedUnits, true)) {
                        $qtyUnit = '';
                    }

                    if (stripos(ltrim($desc), 'LS:') === 0 && ($qty === '' || $qty === null)) {
                        $qty = 1;
                    }

                    if ($qtyUnit !== '' && stripos(ltrim($desc), 'LS:') !== 0) {
                        $desc = "{U:$qtyUnit} " . $desc;
                    }

                    $qtyF = (float)$qty;
                    $priceF = (float)$price;
                    $this->invoiceModel->addItem($id, $desc, $qtyF, $priceF);
                    $subtotal += ($qtyF * $priceF);
                }
            }
        }

        $taxAmount = $subtotal * ($taxRate / 100.0);
        $totalAmount = $subtotal + $taxAmount;

        $this->invoiceModel->updateInvoice($id, [
            'client_name' => $clientName,
            'client_email' => $clientEmail,
            'issue_date' => $issueDate,
            'due_date' => $dueDate,
            'subtotal' => $subtotal,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'total_amount' => $totalAmount,
            'status' => $status,
        ]);

        $this->redirect('/admin/invoices');
    }
}

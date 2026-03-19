<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Quote;
use Dompdf\Dompdf;
use Dompdf\Options;

class QuoteController extends Controller {
    private $quoteModel;

    public function __construct() {
        $this->quoteModel = new Quote();
    }

    // Public: Handle Contact Form / Quote Request
    public function submitRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'],
                'email' => $_POST['email'],
                'phone' => $_POST['phone'],
                'message' => $_POST['message']
            ];
            $this->quoteModel->createRequest($data);
            $this->view('pages/contact', ['success' => 'Your quote request has been sent!']);
        }
    }

    // Admin: List Quote Requests
    public function adminRequests() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        $requests = $this->quoteModel->getAllRequests();
        $this->view('admin/quotes/requests', ['requests' => $requests]);
    }

    // Admin: View Quote Request
    public function viewRequest() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('/admin/requests');

        $request = $this->quoteModel->getRequest($id);
        if (!$request) die("Request not found");

        $this->view('admin/quotes/request_view', ['request' => $request]);
    }

    // Admin: List Generated Quotes
    public function adminQuotes() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        $quotes = $this->quoteModel->getAllQuotes();
        $this->view('admin/quotes/index', ['quotes' => $quotes]);
    }

    // Admin: Create New Quote (Form)
    public function create() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        $this->view('admin/quotes/create');
    }

    // Admin: Store New Quote
    public function store() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $quoteId = $this->quoteModel->createQuote([
                'quote_number' => 'Q-' . time(),
                'client_name' => $_POST['client_name'],
                'client_email' => $_POST['client_email'],
                'subject' => $_POST['subject'] ?? null,
            ]);

            // Add materials/items
            if (isset($_POST['items']) && is_array($_POST['items'])) {
                foreach ($_POST['items'] as $item) {
                    $desc = trim((string)($item['description'] ?? ''));
                    if ($desc !== '') {
                        $qty = $item['quantity'] ?? 0;
                        $price = $item['price'] ?? 0;
                        $this->quoteModel->addItem($quoteId, $desc, $qty, $price);
                    }
                }
            }

            // Add work fees section (optional)
            $workItems = $_POST['work_items'] ?? null;
            if (is_array($workItems)) {
                $hasAnyWork = false;
                foreach ($workItems as $wi) {
                    $d = trim((string)($wi['description'] ?? ''));
                    if ($d !== '') { $hasAnyWork = true; break; }
                }

                if ($hasAnyWork) {
                    // Start on new page (optional)
                    if (!empty($_POST['work_fees_new_page'])) {
                        $this->quoteModel->addItem($quoteId, '[PAGEBREAK]', 0, 0);
                    }
                    $this->quoteModel->addItem($quoteId, '## Work fees', 0, 0);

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

                        // If user entered LS: ... and left qty empty, default qty to 1
                        if (stripos(ltrim($desc), 'LS:') === 0 && ($qty === '' || $qty === null)) {
                            $qty = 1;
                        }

                        // Store unit as a token in description so the PDF can print "Cu Ft. 4 500" etc.
                        // (We keep quantity numeric in DB to avoid schema change.)
                        if ($qtyUnit !== '' && stripos(ltrim($desc), 'LS:') !== 0) {
                            $desc = "{U:$qtyUnit} " . $desc;
                        }

                        $this->quoteModel->addItem($quoteId, $desc, $qty, $price);
                    }
                }
            }

            $this->redirect('/admin/quotes');
        }
    }

    public function edit() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('/admin/quotes');

        $quote = $this->quoteModel->getQuote($id);
        if (!$quote) die("Quote not found");

        // Split items into materials and work fees for UI
        $materials = [];
        $work = [];
        $inWork = false;
        $workFeesNewPage = false;

        $items = $quote['items'] ?? [];
        for ($i = 0; $i < count($items); $i++) {
            $desc = (string)($items[$i]['description'] ?? '');
            if ($desc === '[PAGEBREAK]') {
                // Consider as work-fees "new page" when directly before "## Work fees"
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

            // Extract unit token (work fees)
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

        $this->view('admin/quotes/edit', [
            'quote' => $quote,
            'materials' => $materials,
            'work' => $work,
            'workFeesNewPage' => $workFeesNewPage,
        ]);
    }

    public function update() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/quotes');
        }

        $id = $_POST['id'] ?? null;
        if (!$id) $this->redirect('/admin/quotes');

        $quote = $this->quoteModel->getQuote($id);
        if (!$quote) die("Quote not found");

        $subject = $_POST['subject'] ?? null;
        $clientName = $_POST['client_name'] ?? '';
        $clientEmail = $_POST['client_email'] ?? '';
        $status = $_POST['status'] ?? ($quote['status'] ?? 'draft');
        $allowedStatuses = ['draft', 'sent', 'accepted', 'rejected', 'invoiced'];
        if (!in_array($status, $allowedStatuses, true)) $status = 'draft';

        // Replace items (delete all then re-add)
        $this->quoteModel->deleteItems($id);

        $total = 0.0;

        $items = $_POST['items'] ?? [];
        if (is_array($items)) {
            foreach ($items as $item) {
                $desc = trim((string)($item['description'] ?? ''));
                if ($desc === '') continue;
                $qty = (float)($item['quantity'] ?? 0);
                $price = (float)($item['price'] ?? 0);
                $this->quoteModel->addItem($id, $desc, $qty, $price);
                $total += ($qty * $price);
            }
        }

        // Work fees (optional) - keep same storage logic as create()
        $workItems = $_POST['work_items'] ?? null;
        if (is_array($workItems)) {
            $hasAnyWork = false;
            foreach ($workItems as $wi) {
                $d = trim((string)($wi['description'] ?? ''));
                if ($d !== '') { $hasAnyWork = true; break; }
            }

            if ($hasAnyWork) {
                if (!empty($_POST['work_fees_new_page'])) {
                    $this->quoteModel->addItem($id, '[PAGEBREAK]', 0, 0);
                }
                $this->quoteModel->addItem($id, '## Work fees', 0, 0);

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
                    $this->quoteModel->addItem($id, $desc, $qtyF, $priceF);
                    $total += ($qtyF * $priceF);
                }
            }
        }

        $this->quoteModel->updateQuote($id, [
            'client_name' => $clientName,
            'client_email' => $clientEmail,
            'subject' => $subject,
            'status' => $status,
            'total_amount' => $total,
        ]);

        $this->redirect('/admin/quotes');
    }

    // Generate PDF
    public function pdf() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        
        $id = $_GET['id'] ?? null;
        $quote = $this->quoteModel->getQuote($id);

        if (!$quote) die("Quote not found");

        // Initialize Dompdf
        $options = new Options();
        $options->set('defaultFont', 'Helvetica');
        $dompdf = new Dompdf($options);

        // Generate HTML
        ob_start();
        $data = ['quote' => $quote];
        extract($data);
        include __DIR__ . '/../views/pdf/quote_template.php'; 
        $html = ob_get_clean();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $dompdf->stream("Quote_" . $quote['quote_number'] . ".pdf", ["Attachment" => false]);
    }
}

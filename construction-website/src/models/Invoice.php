<?php

namespace App\Models;

use App\Core\Model;

class Invoice extends Model {
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO invoices (invoice_number, quote_id, client_name, client_email, issue_date, due_date, subtotal, total_amount, status) VALUES (:invoice_number, :quote_id, :client_name, :client_email, :issue_date, :due_date, :subtotal, :total_amount, 'unpaid')");
        $stmt->execute([
            'invoice_number' => $data['invoice_number'],
            'quote_id' => $data['quote_id'] ?? null,
            'client_name' => $data['client_name'],
            'client_email' => $data['client_email'],
            'issue_date' => $data['issue_date'],
            'due_date' => $data['due_date'],
            'subtotal' => $data['subtotal'],
            'total_amount' => $data['total_amount'] // Ignoring tax for simplicity in this step
        ]);
        return $this->db->lastInsertId();
    }

    public function addItem($invoiceId, $description, $quantity, $unitPrice) {
        $stmt = $this->db->prepare("INSERT INTO invoice_items (invoice_id, description, quantity, unit_price) VALUES (:invoice_id, :description, :quantity, :unit_price)");
        return $stmt->execute([
            'invoice_id' => $invoiceId,
            'description' => $description,
            'quantity' => $quantity,
            'unit_price' => $unitPrice
        ]);
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM invoices ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function getInvoice($id) {
        $stmt = $this->db->prepare("SELECT * FROM invoices WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $invoice = $stmt->fetch();
        if ($invoice) {
            $stmtItems = $this->db->prepare("SELECT * FROM invoice_items WHERE invoice_id = :id");
            $stmtItems->execute(['id' => $id]);
            $invoice['items'] = $stmtItems->fetchAll();
        }
        return $invoice;
    }

    public function updateInvoice($id, array $data) {
        $stmt = $this->db->prepare(
            "UPDATE invoices
             SET client_name = :client_name,
                 client_email = :client_email,
                 issue_date = :issue_date,
                 due_date = :due_date,
                 subtotal = :subtotal,
                 tax_rate = :tax_rate,
                 tax_amount = :tax_amount,
                 total_amount = :total_amount,
                 status = :status
             WHERE id = :id"
        );
        return $stmt->execute([
            'id' => $id,
            'client_name' => $data['client_name'],
            'client_email' => $data['client_email'],
            'issue_date' => $data['issue_date'],
            'due_date' => $data['due_date'],
            'subtotal' => $data['subtotal'],
            'tax_rate' => $data['tax_rate'],
            'tax_amount' => $data['tax_amount'],
            'total_amount' => $data['total_amount'],
            'status' => $data['status'],
        ]);
    }

    public function deleteItems($invoiceId) {
        $stmt = $this->db->prepare("DELETE FROM invoice_items WHERE invoice_id = :id");
        return $stmt->execute(['id' => $invoiceId]);
    }
}

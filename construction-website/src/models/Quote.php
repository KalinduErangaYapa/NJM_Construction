<?php

namespace App\Models;

use App\Core\Model;

class Quote extends Model {
    public function countPendingRequests(): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM quote_requests WHERE status = 'pending'");
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    // Quote Requests (From Contact Form)
    public function createRequest($data) {
        $stmt = $this->db->prepare("INSERT INTO quote_requests (name, email, phone, message) VALUES (:name, :email, :phone, :message)");
        return $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'message' => $data['message']
        ]);
    }

    public function getAllRequests() {
        $stmt = $this->db->query("SELECT * FROM quote_requests ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function getRequest($id) {
        $stmt = $this->db->prepare("SELECT * FROM quote_requests WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    // Actual Quotes (For PDF/Invoicing)
    public function createQuote($data) {
        // Support optional subject column (auto-migrate if missing).
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO quotes (quote_number, client_name, client_email, subject, status, created_at)
                 VALUES (:quote_number, :client_name, :client_email, :subject, 'draft', NOW())"
            );
            $stmt->execute([
                'quote_number' => $data['quote_number'],
                'client_name' => $data['client_name'],
                'client_email' => $data['client_email'],
                'subject' => $data['subject'] ?? null,
            ]);
        } catch (\PDOException $e) {
            // If subject column is missing, try to add it once, then retry insert.
            if (stripos($e->getMessage(), "Unknown column 'subject'") !== false) {
                try {
                    $this->db->exec("ALTER TABLE quotes ADD COLUMN subject VARCHAR(255) NULL AFTER client_email");
                    $stmt = $this->db->prepare(
                        "INSERT INTO quotes (quote_number, client_name, client_email, subject, status, created_at)
                         VALUES (:quote_number, :client_name, :client_email, :subject, 'draft', NOW())"
                    );
                    $stmt->execute([
                        'quote_number' => $data['quote_number'],
                        'client_name' => $data['client_name'],
                        'client_email' => $data['client_email'],
                        'subject' => $data['subject'] ?? null,
                    ]);
                } catch (\PDOException $e2) {
                    // Fall back (no permissions to alter table, etc.)
                    $stmt = $this->db->prepare(
                        "INSERT INTO quotes (quote_number, client_name, client_email, status, created_at)
                         VALUES (:quote_number, :client_name, :client_email, 'draft', NOW())"
                    );
                    $stmt->execute([
                        'quote_number' => $data['quote_number'],
                        'client_name' => $data['client_name'],
                        'client_email' => $data['client_email'],
                    ]);
                }
            } else {
                $stmt = $this->db->prepare(
                    "INSERT INTO quotes (quote_number, client_name, client_email, status, created_at)
                     VALUES (:quote_number, :client_name, :client_email, 'draft', NOW())"
                );
                $stmt->execute([
                    'quote_number' => $data['quote_number'],
                    'client_name' => $data['client_name'],
                    'client_email' => $data['client_email'],
                ]);
            }
        }
        return $this->db->lastInsertId();
    }

    public function addItem($quoteId, $description, $quantity, $unitPrice) {
        $stmt = $this->db->prepare("INSERT INTO quote_items (quote_id, description, quantity, unit_price) VALUES (:quote_id, :description, :quantity, :unit_price)");
        return $stmt->execute([
            'quote_id' => $quoteId,
            'description' => $description,
            'quantity' => $quantity,
            'unit_price' => $unitPrice
        ]);
    }

    public function getQuote($id) {
        $stmt = $this->db->prepare("SELECT * FROM quotes WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $quote = $stmt->fetch();
        if ($quote) {
            $stmtItems = $this->db->prepare("SELECT * FROM quote_items WHERE quote_id = :id");
            $stmtItems->execute(['id' => $id]);
            $quote['items'] = $stmtItems->fetchAll();
        }
        return $quote;
    }

    public function getAllQuotes() {
        $stmt = $this->db->query("SELECT * FROM quotes ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function updateQuote($id, array $data) {
        $stmt = $this->db->prepare(
            "UPDATE quotes
             SET client_name = :client_name,
                 client_email = :client_email,
                 subject = :subject,
                 status = :status,
                 total_amount = :total_amount
             WHERE id = :id"
        );
        return $stmt->execute([
            'id' => $id,
            'client_name' => $data['client_name'],
            'client_email' => $data['client_email'],
            'subject' => $data['subject'],
            'status' => $data['status'],
            'total_amount' => $data['total_amount'],
        ]);
    }

    public function deleteItems($quoteId) {
        $stmt = $this->db->prepare("DELETE FROM quote_items WHERE quote_id = :id");
        return $stmt->execute(['id' => $quoteId]);
    }
}

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Quote <?php echo $quote['quote_number']; ?></title>
    <style>
        /* Reserve space for header on every page (prevents overlap) */
        @page { margin: 78mm 16mm 20mm 16mm; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #000; }

        /* Header is positioned into the top page margin area */
        .header { position: fixed; top: -70mm; left: 0; right: 0; height: 70mm; font-family: "Times New Roman", Times, serif; }
        .header-inner { width: 100%; }
        .brand {
            font-weight: 800;
            font-size: 18px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin: 0;
            padding: 0;
            line-height: 1.1;
            text-align: center;
        }
        .tagline { margin: 2px 0 0 0; font-size: 14px; text-align: center; }
        .contact { font-size: 11px; line-height: 1.45; text-align: left; }
        .contact-table { width: 100%; border-collapse: collapse; }
        .contact-table td { padding: 0 0 2px 0; vertical-align: top; }
        .contact-label { width: 36mm; white-space: nowrap; font-weight: 700; }
        .rule { border-bottom: 1px solid #000; margin-top: 10px; }

        .content { margin-top: 0; }
        /* Date on top-right like sample */
        .date {
            margin: 0 0 18px 0;
            text-align: right;
            font-size: 18px;
            font-family: "Times New Roman", Times, serif;
        }
        /* First page title (Quote Subject / Title) */
        .subject {
            margin: 0 0 18px 0;
            font-size: 20px;
            font-weight: 700;
            font-family: "Times New Roman", Times, serif;
            text-align: left;
        }
        .client { margin: 0 0 10px 0; font-size: 11px; }

        table.items { width: 100%; border-collapse: collapse; }
        table.items thead th {
            font-weight: 700;
            padding: 7px 8px;
            text-align: left;
            border: 1px solid #000;
            border-top: 2px solid #000;
            background: #fff;
        }
        table.items td {
            padding: 7px 8px;
            vertical-align: top;
            border: 1px solid #bbb;
        }
        .col-desc { width: 52%; }
        .col-qty { width: 18%; text-align: center; white-space: nowrap; }
        .col-price { width: 15%; text-align: right; }
        .col-amt { width: 15%; text-align: right; }

        .section-page-title {
            font-weight: 700;
            font-size: 18px;
            margin: 8px 0 10px 0;
            font-family: "Times New Roman", Times, serif;
        }
        .section-title {
            font-weight: 700;
            font-size: 18px;
            padding: 16px 0 10px 0;
            border: none !important;
            font-family: "Times New Roman", Times, serif;
        }
        .total-row td {
            font-weight: 700;
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
            background: #fff;
        }
        .total-label { text-align: right; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
<?php
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function fmt_rs($n) {
    if ($n === null || $n === '') return '';
    return number_format((float)$n, 2, '.', ' ');
}
function fmt_qty($n) {
    if ($n === null || $n === '') return '';
    $f = (float)$n;
    $isInt = abs($f - (int)$f) < 0.00001;
    return $isInt ? number_format($f, 0, '.', ' ') : number_format($f, 2, '.', ' ');
}
function is_lump_sum_desc(string $desc): bool {
    return strncasecmp(ltrim($desc), 'LS:', 3) === 0;
}
function parse_qty_unit(string $desc): array {
    // Returns: [unit|null, cleanedDesc]
    if (preg_match('/^\{U:([^}]+)\}\s*/', $desc, $m)) {
        $unit = trim($m[1]);
        $cleaned = preg_replace('/^\{U:[^}]+\}\s*/', '', $desc);
        return [$unit !== '' ? $unit : null, $cleaned];
    }
    return [null, $desc];
}
function clean_desc(string $desc): string {
    $d = trim($desc);
    [$unit, $d] = parse_qty_unit($d);
    if (is_lump_sum_desc($d)) {
        return trim(substr($d, 3));
    }
    return $d;
}
$createdAt = $quote['created_at'] ?? null;
$dateText = $createdAt ? date('d/m/Y', strtotime($createdAt)) : date('d/m/Y');
$subject = trim((string)($quote['subject'] ?? ''));
?>

    <div class="header">
        <div class="brand">NJM CONSTRUCTION</div>
        <div class="tagline">Houses &amp; Buildings Construction</div>
        <table class="header-inner" cellspacing="0" cellpadding="0" style="margin-top: 6px;">
            <tr>
                <td style="width: 33.33%; vertical-align: top; text-align: left;">
                    <div class="contact">
                        T.P.. - 077 613 27 54<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;071 310 78 76<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;011 218 80 56
                    </div>
                </td>
                <td style="width: 33.33%; vertical-align: top; text-align: center;">
                    <div class="contact" style="text-align:center;">
                        Re. No: WF 4948<br>
                        E-mail : <span style="text-decoration: underline; color: #06c;">nalakajinendra@gmail.com</span>
                    </div>
                </td>
                <td style="width: 33.33%; vertical-align: top; text-align: right;">
                    <div class="contact" style="text-align:right;">
                        No:400/D/26<br>
                        Sandagirithanna,<br>
                        Udagewaththa,<br>
                        Meegoda
                    </div>
                </td>
            </tr>
        </table>
        <div class="rule"></div>
    </div>

    <div class="content">
        <div class="date"><?php echo h($dateText); ?></div>
        <?php if ($subject !== ''): ?>
            <div class="subject"><?php echo h($subject); ?></div>
        <?php endif; ?>

        <?php if (!empty($quote['client_name']) || !empty($quote['client_email'])): ?>
            <div class="client">
                <strong><?php echo h($quote['client_name'] ?? ''); ?></strong>
                <?php if (!empty($quote['client_email'])): ?>
                    <div><?php echo h($quote['client_email']); ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php
        $grandTotal = 0.0;
        $sectionTotal = 0.0;
        $rowNo = 1;
        $items = $quote['items'] ?? [];
        $hasPageBreak = false;
        $tableOpen = false;

        $openTable = function () use (&$tableOpen) {
            if ($tableOpen) return;
            $tableOpen = true;
            echo '<table class="items">';
            echo '<thead><tr>'
                . '<th class="col-desc">Description</th>'
                . '<th class="col-qty">Quantity</th>'
                . '<th class="col-price">Price</th>'
                . '<th class="col-amt">Amount(Rs.)</th>'
                . '</tr></thead><tbody>';
        };

        $closeTable = function () use (&$tableOpen) {
            if (!$tableOpen) return;
            echo '</tbody></table>';
            $tableOpen = false;
        };

        $printTotalRow = function (float $amount) {
            echo '<tr class="total-row">'
                . '<td colspan="3" class="total-label">Total</td>'
                . '<td class="col-amt">' . fmt_rs($amount) . '</td>'
                . '</tr>';
        };

        foreach ($items as $item) {
            $descRaw = (string)($item['description'] ?? '');
            $desc = trim($descRaw);
            $qty = $item['quantity'] ?? '';
            $unit = $item['unit_price'] ?? '';

            if ($desc === '') continue;

            // Page break marker
            if (strcasecmp($desc, '[PAGEBREAK]') === 0 || strcasecmp($desc, 'PAGEBREAK') === 0) {
                $hasPageBreak = true;
                if ($tableOpen) {
                    $printTotalRow($sectionTotal);
                    $closeTable();
                }
                echo '<div class="page-break"></div>';
                $sectionTotal = 0.0;
                $rowNo = 1;
                continue;
            }

            // Section heading marker: "## Work fees" (render as page title above the table)
            if (str_starts_with($desc, '##')) {
                $title = trim(ltrim($desc, '# '));
                if ($tableOpen) {
                    $printTotalRow($sectionTotal);
                    $closeTable();
                    $sectionTotal = 0.0;
                }
                echo '<div class="section-page-title">' . h($title) . '</div>';
                $rowNo = 1;
                continue;
            }

            $openTable();

            $lineTotal = (float)$qty * (float)$unit;
            $sectionTotal += $lineTotal;
            $grandTotal += $lineTotal;

            $isLump = is_lump_sum_desc($desc);
            [$qtyUnitToken, $descNoToken] = parse_qty_unit($desc);
            $descOut = clean_desc($desc);
            $qtyOut = $isLump ? '-' : fmt_qty($qty);
            if (!$isLump && $qtyUnitToken) {
                $qtyOut = $qtyUnitToken . ' ' . $qtyOut;
            }
            echo '<tr>'
                . '<td class="col-desc">' . h($rowNo . ') ' . $descOut) . '</td>'
                . '<td class="col-qty">' . h($qtyOut) . '</td>'
                . '<td class="col-price">' . ($isLump ? '-' : fmt_rs($unit)) . '</td>'
                . '<td class="col-amt">' . fmt_rs($lineTotal) . '</td>'
                . '</tr>';

            $rowNo++;
        }

        if ($tableOpen) {
            $printTotalRow($sectionTotal);
            if ($hasPageBreak) {
                echo '<tr class="total-row">'
                    . '<td colspan="3" class="total-label">Grand Total</td>'
                    . '<td class="col-amt">' . fmt_rs($grandTotal) . '</td>'
                    . '</tr>';
            }
            $closeTable();
        }
        ?>
    </div>

    <script type="text/php">
    if (isset($pdf)) {
        $font = $fontMetrics->get_font("Helvetica", "normal");
        $size = 10;
        $text = "-- {PAGE_NUM} of {PAGE_COUNT} --";
        $width = $fontMetrics->get_text_width($text, $font, $size);
        $x = ($pdf->get_width() - $width) / 2;
        $y = $pdf->get_height() - 28;
        $pdf->page_text($x, $y, $text, $font, $size, array(0,0,0));
    }
    </script>
</body>
</html>

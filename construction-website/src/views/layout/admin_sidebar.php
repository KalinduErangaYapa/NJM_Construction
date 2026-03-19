<?php
// Simple shared sidebar for all admin pages
$uri = $_SERVER['REQUEST_URI'] ?? '/admin';
if (($q = strpos($uri, '?')) !== false) {
    $uri = substr($uri, 0, $q);
}

$isActive = function (string $path) use ($uri): string {
    if ($path === '/admin') {
        return $uri === '/admin' ? ' active' : '';
    }
    return str_starts_with($uri, $path) ? ' active' : '';
};
?>

<div class="col-md-2 d-none d-md-block bg-light sidebar">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link<?php echo $isActive('/admin'); ?>" href="/admin">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link<?php echo $isActive('/admin/services'); ?>" href="/admin/services">
                    <i class="fas fa-list me-2"></i> Services
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link<?php echo $isActive('/admin/projects'); ?>" href="/admin/projects">
                    <i class="fas fa-project-diagram me-2"></i> Projects
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link<?php echo $isActive('/admin/quotes'); ?>" href="/admin/quotes">
                    <i class="fas fa-file-invoice-dollar me-2"></i> Quotes
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link<?php echo $isActive('/admin/invoices'); ?>" href="/admin/invoices">
                    <i class="fas fa-receipt me-2"></i> Invoices
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link<?php echo $isActive('/admin/requests'); ?>" href="/admin/requests">
                    <i class="fas fa-envelope-open-text me-2"></i> Requests
                </a>
            </li>
        </ul>
    </div>
</div>


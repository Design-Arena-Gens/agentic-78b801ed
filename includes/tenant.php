<?php
require_once __DIR__ . '/auth.php';

function current_client_id(): ?int {
    if (isset($_SESSION['client_id'])) return (int)$_SESSION['client_id'];
    if (isset($_SESSION['admin_client_id'])) return (int)$_SESSION['admin_client_id'];
    return null;
}

function assert_client_context(): void {
    if (!has_role('Admin') && !isset($_SESSION['client_id'])) {
        http_response_code(400);
        echo 'Client context missing.';
        exit;
    }
}

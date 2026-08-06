<?php
require_once __DIR__ . '/../../config/session.php';
requireRole('owner');
require_once __DIR__ . '/../../koneksi.php';

// Reserved for owner-specific actions
// Currently, all owner views are read-only

header('Location: /kiki_laundry/owner/dashboard.php');
exit;
?>

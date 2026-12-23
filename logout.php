<?php
/**
 * SwiftDrive Rentals - Sign Out
 * Negombo, Sri Lanka
 */

require_once __DIR__ . '/includes/auth.php';

logout_user();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
set_flash('success', 'You have been signed out successfully.');
header("Location: index.php");
exit;

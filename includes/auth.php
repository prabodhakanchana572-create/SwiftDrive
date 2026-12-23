<?php
/**
 * SwiftDrive Rentals - Authentication & Session Helper
 * Negombo, Sri Lanka
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Generate or get current CSRF token
 */
function get_csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token from POST
 */
function verify_csrf_token(?string $token): bool {
    if (!$token || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Check if a user is logged in
 */
function is_logged_in(): bool {
    return !empty($_SESSION['user_id']) && !empty($_SESSION['user_role']);
}

/**
 * Get current authenticated user details
 */
function current_user(): ?array {
    if (!is_logged_in()) {
        return null;
    }
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'] ?? 'User',
        'email' => $_SESSION['user_email'] ?? '',
        'role' => $_SESSION['user_role'] ?? 'customer',
        'licence' => $_SESSION['user_licence'] ?? '',
    ];
}

/**
 * Check if user possesses a specific role or one of given roles
 */
function has_role($roles): bool {
    if (!is_logged_in()) {
        return false;
    }
    $user_role = $_SESSION['user_role'] ?? '';
    if (is_array($roles)) {
        return in_array($user_role, $roles, true);
    }
    return $user_role === $roles;
}

/**
 * Protect customer/user pages
 */
function require_login(string $redirect = 'login.php'): void {
    if (!is_logged_in()) {
        $_SESSION['flash_error'] = 'Please sign in to access this page.';
        header("Location: $redirect");
        exit;
    }
}

/**
 * Protect staff/admin dashboards with role enforcement
 */
function require_role($roles, string $redirect = 'login.php'): void {
    require_login($redirect);
    if (!has_role($roles)) {
        $_SESSION['flash_error'] = 'Access denied: You do not have permission to view that page.';
        header("Location: index.php");
        exit;
    }
}

/**
 * Set session upon successful login
 */
function login_user(array $user): void {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_licence'] = $user['driving_licence_number'] ?? '';
}

/**
 * Terminate user session
 */
function logout_user(): void {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

/**
 * Set flash message
 */
function set_flash(string $type, string $message): void {
    $_SESSION["flash_{$type}"] = $message;
}

/**
 * Get and clear flash message
 */
function get_flash(string $type): ?string {
    $key = "flash_{$type}";
    if (!empty($_SESSION[$key])) {
        $msg = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $msg;
    }
    return null;
}

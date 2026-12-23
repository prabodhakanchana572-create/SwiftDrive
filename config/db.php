<?php
/**
 * SwiftDrive Rentals - Database Configuration & Connection
 * Negombo, Sri Lanka
 * 
 * Uses MySQLi with prepared statements and graceful $db_error handling.
 */

// Enable error reporting during development if desired
// mysqli_report(MYSQLI_REPORT_OFF);

$db_host = getenv('DB_HOST') ?: '127.0.0.1';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') ?: '';
$db_name = getenv('DB_NAME') ?: 'swiftdrive_rentals';
$db_port = getenv('DB_PORT') ? (int)getenv('DB_PORT') : 3306;

$conn = null;
$db_error = null;

try {
    // Suppress warning to handle connection error cleanly via $db_error
    $conn = @new mysqli($db_host, $db_user, $db_pass, $db_name, $db_port);

    if ($conn->connect_errno) {
        $db_error = "Database Connection Failed: (" . $conn->connect_errno . ") " . $conn->connect_error;
        $conn = null;
    } else {
        $conn->set_charset('utf8mb4');
    }
} catch (Throwable $e) {
    $db_error = "Database Exception: " . $e->getMessage();
    $conn = null;
}

/**
 * Check if the database connection is currently active
 * @return bool
 */
function has_db_connection(): bool {
    global $conn, $db_error;
    return ($conn instanceof mysqli) && ($db_error === null);
}

/**
 * Execute a prepared SELECT statement with typed parameter binding
 * 
 * @param string $sql SQL query with ? placeholders
 * @param string $types Types string (e.g. 's' for string, 'i' for int, 'd' for double)
 * @param array $params Array of parameters to bind
 * @return array Array of associative rows
 */
function db_fetch_all(string $sql, string $types = '', array $params = []): array {
    global $conn, $db_error;
    if (!has_db_connection()) {
        return [];
    }

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $db_error = "SQL Prepare Error: " . $conn->error;
        return [];
    }

    if (!empty($types) && !empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    if (!$stmt->execute()) {
        $db_error = "SQL Execute Error: " . $stmt->error;
        $stmt->close();
        return [];
    }

    $result = $stmt->get_result();
    $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();

    return $rows;
}

/**
 * Fetch a single associative record using a prepared statement
 */
function db_fetch_one(string $sql, string $types = '', array $params = []): ?array {
    $rows = db_fetch_all($sql, $types, $params);
    return !empty($rows) ? $rows[0] : null;
}

/**
 * Execute an INSERT, UPDATE, or DELETE prepared statement
 * 
 * @return int Insert ID on INSERT, affected rows on UPDATE/DELETE, or -1 on failure
 */
function db_execute(string $sql, string $types = '', array $params = []): int {
    global $conn, $db_error;
    if (!has_db_connection()) {
        return -1;
    }

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $db_error = "SQL Prepare Error: " . $conn->error;
        return -1;
    }

    if (!empty($types) && !empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    if (!$stmt->execute()) {
        $db_error = "SQL Execute Error: " . $stmt->error;
        $stmt->close();
        return -1;
    }

    $insert_id = $conn->insert_id;
    $affected = $stmt->affected_rows;
    $stmt->close();

    return $insert_id > 0 ? (int)$insert_id : (int)$affected;
}

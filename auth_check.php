<?php
// Establish safe session tracking before processing DOM elements
// FIXED: Explicitly configuring session cookie path so it works across all sub-folders perfectly
if (session_status() === PHP_SESSION_NONE) {
    if (!headers_sent()) {
        session_set_cookie_params([
            'path' => '/',
            'samesite' => 'Lax'
        ]);
    }
    session_start();
}

/**
 * Central Institutional Access Clearance Handler
 * Inspects security context variables before allowing dashboard rendering.
 *
 * @param string $required_role Explicit role string key target ('admins', 'teachers', 'students', 'parents')
 */
function verify_session_clearance($required_role) {
    
    // Inject strict HTTP headers to kill client browser visual cache retention
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");
    
    // FIXED: Clean validation checking that safely trims and matches the role
    $current_role = isset($_SESSION['user_role']) ? trim($_SESSION['user_role']) : '';
    $current_id   = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';

    if (empty($current_id) || empty($current_role) || $current_role !== $required_role) {
        
        // Securely purge leftover session variables if they don't match
        unset($_SESSION['user_id']);
        unset($_SESSION['user_role']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_email']);
        
        $_SESSION['error'] = "Access Denied: Please authenticate with valid credentials to open this terminal dashboard.";
        
        // Reverse-map internal table keys to incoming URL view parameter layout targets
        $url_map = [
            'admins'   => 'admin',
            'teachers' => 'teacher',
            'students' => 'student',
            'parents'  => 'parent' ,
        ];
        $target_param = isset($url_map[$required_role]) ? $url_map[$required_role] : '';
        
        // Redirect unauthorized users back to the core login screen
        header("Location: ../login.php?role=" . $target_param);
        exit();
    }
}
?>
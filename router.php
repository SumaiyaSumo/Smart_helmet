<?php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$aliases = [
    '/' => '/index.php',
    '/api/readings' => '/api/receive_data.php',
    '/api/demo' => '/api/demo.php'
];

$path = $aliases[$path] ?? $path;

// ========== ALLOWED PHP ROUTES ==========

$public = [

    // Existing routes
    '/actions/delete_worker.php',
    '/actions/delete_supervisor.php',
    '/index.php',

    // Admin pages
    '/admin/admin_login.php',
    '/admin/admin_dashboard.php',
    '/admin/manage_supervisors.php',
    '/admin/manage_workers.php',
    '/admin/manage_helmets.php',

    // Supervisor pages
    '/supervisor/supervisor_login.php',
    '/supervisor/supervisor_dashboard.php',
    '/supervisor/worker_details.php',
    '/supervisor/alert_history.php',

    // Existing actions
    '/actions/login_process.php',
    '/actions/logout.php',
    '/actions/save_supervisor.php',
    '/actions/save_worker.php',
    '/actions/save_helmet.php',
    '/actions/acknowledge_alert.php',

    // Existing APIs
    '/api/receive_data.php',
    '/api/get_worker_data.php',
    '/api/demo.php',
    '/api/emergency_recommendations.php',

    // NEW: TTS voice messaging APIs
    '/api/send_voice_message.php',
    '/api/get_voice_messages.php',
    '/api/ack_voice_message.php',
    '/api/voice_message_history.php'
];

if (in_array($path, $public, true)) {
    require __DIR__ . $path;
    return;
}

// ========== ALLOWED STATIC ASSETS ==========

$assets = [
    '/assets/vendor/chartjs/chart.umd.min.js' => 'text/javascript',
    '/assets/vendor/tabler/tabler.min.css' => 'text/css',
    '/assets/vendor/tabler/tabler.min.js' => 'text/javascript',
    '/assets/bootstrap.min.css' => 'text/css',
    '/assets/style.css' => 'text/css',
    '/assets/dashboard.js' => 'text/javascript',
    '/assets/worker.js' => 'text/javascript',
    '/assets/emergency.js' => 'text/javascript',
'/assets/voice_messages.js' => 'text/javascript'
];

if (isset($assets[$path])) {

    header('Content-Type: ' . $assets[$path]);
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: public, max-age=86400');

    readfile(__DIR__ . $path);

    return;
}

// ========== UNKNOWN ROUTES ==========

http_response_code(404);
echo 'Not found';
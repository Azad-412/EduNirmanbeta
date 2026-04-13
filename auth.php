<?php
declare(strict_types=1);

require_once __DIR__ . "/db.php";

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function is_logged_in(): bool
{
    return isset($_SESSION["user"]) && is_array($_SESSION["user"]) && isset($_SESSION["user"]["id"]);
}

function require_login(): void
{
    if (!is_logged_in()) {
        header("Location: login.php");
        exit;
    }
}

function current_user_id(): int
{
    return (int)($_SESSION["user"]["id"] ?? 0);
}

function login_user(array $userRow): void
{
    $_SESSION["user"] = [
        "id" => (int)$userRow["id"],
        "name" => (string)$userRow["name"],
        "email" => (string)$userRow["email"],
    ];
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), "", time() - 42000, $params["path"], $params["domain"], (bool)$params["secure"], (bool)$params["httponly"]);
    }
    session_destroy();
}

function ensure_progress_rows_for_user(int $userId): void
{
    $modules = ["reading", "listening", "speaking", "writing"];

    $conn = db();
    $stmt = $conn->prepare("SELECT module_name FROM progress WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $res = $stmt->get_result();

    $existing = [];
    while ($row = $res->fetch_assoc()) {
        $existing[(string)$row["module_name"]] = true;
    }

    $ins = $conn->prepare("INSERT INTO progress (user_id, module_name, video_complete, pdf_complete, demo_exam_complete, final_exam_complete) VALUES (?, ?, 0, 0, 0, 0)");
    foreach ($modules as $m) {
        if (!isset($existing[$m])) {
            $ins->bind_param("is", $userId, $m);
            $ins->execute();
        }
    }
}

function get_progress(int $userId, string $moduleName): array
{
    $conn = db();
    $stmt = $conn->prepare("SELECT video_complete, pdf_complete, demo_exam_complete, final_exam_complete FROM progress WHERE user_id = ? AND module_name = ? LIMIT 1");
    $stmt->bind_param("is", $userId, $moduleName);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) {
        return [
            "video_complete" => 0,
            "pdf_complete" => 0,
            "demo_exam_complete" => 0,
            "final_exam_complete" => 0,
        ];
    }
    return $row;
}

function set_progress_step_complete(int $userId, string $moduleName, string $step): void
{
    $allowed = ["video_complete", "pdf_complete", "demo_exam_complete", "final_exam_complete"];
    if (!in_array($step, $allowed, true)) {
        throw new RuntimeException("Invalid progress step.");
    }
    $conn = db();
    $sql = "UPDATE progress SET {$step} = 1 WHERE user_id = ? AND module_name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $userId, $moduleName);
    $stmt->execute();
}


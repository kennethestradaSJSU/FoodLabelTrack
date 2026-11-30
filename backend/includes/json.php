<?php
header("Content-Type: application/json; charset=UTF-8");

function respond($status, $payload)
{
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

function requirePost()
{
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        respond(405, ["ok" => false, "message" => "Use POST."]);
    }

    if (!checkCsrf()) {
        respond(403, ["ok" => false, "message" => "Your session expired. Reload the page and try again."]);
    }
}

function requireLoginJson()
{
    if (currentUserId() === null) {
        respond(401, ["ok" => false, "message" => "Please log in."]);
    }
}

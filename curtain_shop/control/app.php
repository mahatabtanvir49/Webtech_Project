<?php
function query(string $key): string
{
    return is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
}

function csrf(): string
{
    return '<input type="hidden" name="token" value="'.e($_SESSION['token']).'">';
}

function go(string $url, string $message = ''): void
{
    if ($message !== '') {
        $_SESSION['flash'] = $message;
    }
    header('Location: '.$url, true, 303);
    exit;
}

function jsonResponse(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function friendly(Throwable $e): string
{
    if ($e instanceof DomainException) {
        return $e->getMessage();
    }
    if ($e instanceof PDOException) {
        switch ($e->errorInfo[1] ?? null) {
            case 1062: return 'That email, employee ID or item name is already in use. Choose a different one.';
            case 1451: return 'This record is still in use. Keep it or remove the linked records first.';
            case 1452: return 'The linked record is unavailable. Refresh and try again.';
            case 1213: return 'Another update was in progress. Please retry.';
        }
    }
    error_log($e->getMessage());
    return 'Unable to complete the request. Check MySQL and the Apache error log.';
}

function render(string $template, array $values = []): void
{
    global $page, $actor, $flash, $error, $role;
    extract($values, EXTR_SKIP);
    require __DIR__.'/../view/layout.php';
    exit;
}

function positiveId(string $text): int
{
    return ctype_digit($text) && strlen($text) <= 10 ? (int)$text : 0;
}

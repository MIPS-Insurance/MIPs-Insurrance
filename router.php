<?php
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (!is_string($uriPath)) {
  http_response_code(400);
  exit;
}

$decodedPath = $uriPath;
for ($i = 0; $i < 5; $i++) {
  $nextPath = rawurldecode($decodedPath);
  if ($nextPath === $decodedPath) {
    break;
  }
  $decodedPath = $nextPath;
}

$segments = [];
foreach (explode('/', str_replace('\\', '/', $decodedPath)) as $segment) {
  if ($segment === '' || $segment === '.') {
    continue;
  }
  if ($segment === '..') {
    array_pop($segments);
    continue;
  }
  $segments[] = strtolower($segment);
}

$normalizedPath = implode('/', $segments);
if (
  $normalizedPath === 'uploads'
  || str_starts_with($normalizedPath, 'uploads/')
  || $normalizedPath === 'data/submissions'
  || str_starts_with($normalizedPath, 'data/submissions/')
) {
  http_response_code(404);
  exit;
}

return false;

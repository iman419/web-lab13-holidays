<?php

// GET api/health.php -> {"status":"ok","commit":"3f2a9c1"}
// Railway and Render set the commit of the running deployment.

header('Content-Type: application/json; charset=utf-8');

$commit = getenv('RAILWAY_GIT_COMMIT_SHA') ?: getenv('RENDER_GIT_COMMIT') ?: 'local';

echo json_encode(['status' => 'ok', 'commit' => substr($commit, 0, 7)]);

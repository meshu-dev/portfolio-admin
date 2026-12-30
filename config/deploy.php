<?php

return [
    // Shared with this repository's deploy workflow, which sends it to POST /api/deploy. Without it nothing can deploy.
    'webhook_secret' => env('DEPLOY_WEBHOOK_SECRET'),
];

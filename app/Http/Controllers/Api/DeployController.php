<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeployTagRequest;
use App\Jobs\DeployTagJob;
use Illuminate\Http\JsonResponse;

class DeployController extends Controller
{
    /**
     * Queues the deploy of a git tag. It can't run during the request, as it reloads the server handling it.
     */
    public function deploy(DeployTagRequest $request): JsonResponse
    {
        $tag = $request->validated('tag');

        DeployTagJob::dispatch($tag);

        return response()->json(['success' => true, 'message' => "Deploy of {$tag} has been queued"], 202);
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\SyncService;
use Illuminate\Http\Request;

class SyncController extends Controller
{
    protected $syncService;

    public function __construct(SyncService $syncService)
    {
        $this->syncService = $syncService;
    }

    public function upload(Request $request)
    {
        $request->validate([
            'records' => 'required|array',
            'records.*.uuid' => 'required|string',
            'records.*.record_type' => 'required|string|in:household,individual',
            'records.*.action' => 'required|string|in:create,update,delete',
            'records.*.payload' => 'required|array',
        ]);

        $results = $this->syncService->upload(
            $request->records,
            $request->user()->id,
            $request->header('X-Device-Id', 'unknown')
        );

        return response()->json(['results' => $results]);
    }

    public function download(Request $request)
    {
        $data = $this->syncService->download($request->user()->id);
        return response()->json($data);
    }

    public function checkConflicts(Request $request)
    {
        $request->validate(['uuids' => 'required|array']);
        $conflicts = $this->syncService->checkConflicts($request->uuids);
        return response()->json(['conflicts' => $conflicts]);
    }

    public function status(Request $request)
    {
        $status = $this->syncService->getSyncStatus($request->header('X-Device-Id', 'unknown'));
        return response()->json($status);
    }
}

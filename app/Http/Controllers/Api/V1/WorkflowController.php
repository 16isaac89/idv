<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Household;
use Illuminate\Http\Request;

class WorkflowController extends Controller
{
    public function review(Request $request, $uuid)
    {
        $household = Household::where('uuid', $uuid)->firstOrFail();
        $success = $household->transitionTo('under_review', null, $request->user()->id);
        if (!$success) {
            return response()->json(['message' => 'Invalid status transition.'], 422);
        }
        return response()->json(['message' => 'Household moved to review.', 'status' => $household->fresh()->status]);
    }

    public function approve(Request $request, $uuid)
    {
        $household = Household::where('uuid', $uuid)->firstOrFail();
        $success = $household->transitionTo('approved', $request->input('reason'), $request->user()->id);
        if (!$success) {
            return response()->json(['message' => 'Invalid status transition.'], 422);
        }
        return response()->json(['message' => 'Household approved.', 'status' => $household->fresh()->status]);
    }

    public function reject(Request $request, $uuid)
    {
        $household = Household::where('uuid', $uuid)->firstOrFail();
        $request->validate(['reason' => 'required|string']);
        $success = $household->transitionTo('rejected', $request->reason, $request->user()->id);
        if (!$success) {
            return response()->json(['message' => 'Invalid status transition.'], 422);
        }
        return response()->json(['message' => 'Household rejected.', 'status' => $household->fresh()->status]);
    }

    public function flag(Request $request, $uuid)
    {
        $household = Household::where('uuid', $uuid)->firstOrFail();
        $request->validate(['reason' => 'required|string']);
        $success = $household->transitionTo('flagged', $request->reason, $request->user()->id);
        if (!$success) {
            return response()->json(['message' => 'Invalid status transition.'], 422);
        }
        return response()->json(['message' => 'Household flagged.', 'status' => $household->fresh()->status]);
    }

    public function requestCorrection(Request $request, $uuid)
    {
        $household = Household::where('uuid', $uuid)->firstOrFail();
        $request->validate(['reason' => 'required|string']);
        $success = $household->transitionTo('correction_required', $request->reason, $request->user()->id);
        if (!$success) {
            return response()->json(['message' => 'Invalid status transition.'], 422);
        }
        return response()->json(['message' => 'Correction requested.', 'status' => $household->fresh()->status]);
    }
}

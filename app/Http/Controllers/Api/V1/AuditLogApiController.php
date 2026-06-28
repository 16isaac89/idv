<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogApiController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user');
        if ($request->filled('user_id')) $query->where('user_id', $request->user_id);
        if ($request->filled('description')) $query->where('description', 'like', '%' . $request->description . '%');
        return response()->json($query->latest()->paginate(50));
    }
}

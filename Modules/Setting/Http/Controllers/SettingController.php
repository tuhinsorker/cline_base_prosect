<?php

namespace Modules\Setting\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Setting\Entities\ActivityLog;
use Modules\Setting\Http\DataTables\ActivityLogDataTable;

class SettingController extends Controller
{
    public function __construct()
    {
        // The log holds what every user changed, values included: reading and deleting it need their permissions
        $this->middleware('permission:read_activity_log')->only('activityLog');
        $this->middleware('permission:delete_activity_log')->only(['activityLogDestroy', 'multipleDeleteActivityLog']);
    }

    public function settings()
    {
        return redirect()->route('applications.application');
    }

    public function activityLog(ActivityLogDataTable $datatables)
    {
        return $datatables->render('setting::activity_log');
    }

    public function activityLogDestroy($id)
    {
        $log = ActivityLog::find($id);
        if (!$log) {
            return response()->json(['status' => false, 'message' => __('Log not found')]);
        }

        $log->delete();

        return response()->json(['status' => true, 'message' => __('Log deleted')]);
    }

    public function multipleDeleteActivityLog(Request $request)
    {
        $ids = array_filter(array_map('intval', explode(',', (string) $request->ids)));
        if ($ids === []) {
            return response()->json(['status' => false, 'message' => __('Please select at least one log')]);
        }

        $deleted = ActivityLog::whereIn('id', $ids)->delete();

        return response()->json(['status' => true, 'message' => $deleted . ' ' . __('log(s) deleted')]);
    }
}

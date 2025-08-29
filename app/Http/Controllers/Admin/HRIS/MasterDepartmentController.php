<?php

namespace App\Http\Controllers\Admin\HRIS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use DataTables;
use Carbon\Carbon;

use App\Models\HRIS\MasterDepartment;

class MasterDepartmentController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_department'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:sync_department'], ['only' => ['syncDataHris']]);
    }

    public function index()
    {
        $data = [
            "title" => "Master Departments",
        ];
        return view('backend.master_department.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = MasterDepartment::all();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->editColumn('updated_at', function ($row) {
                        if ($row->updated_at) {
                            return Carbon::parse($row->updated_at)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i');
                        } else {
                            return null;
                        }
                    })
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function syncDataHris()
    {
        try {
            $api = Http::get(env('API_SERVICE_URL') . '/hris/get_department');
            $contents = $api->getBody()->getContents();
            $decode = json_decode($contents, true);

            $data = [
                'error' => false,
                'message' => 'Sync data successfull',
                'data' => $decode['data'],
            ];

            return $data;
        } catch (\Exception $e) {
            $data = [
                'error' => true,
                'message' => 'Error sync Data: ' . $e->getMessage()
            ];
            return $data;
        }
    }
}
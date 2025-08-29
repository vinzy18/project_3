<?php

namespace App\Http\Controllers\Admin\SAP;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use DataTables;
use Carbon\Carbon;

use App\Models\SAP\SAPWarehouse;

class WarehouseController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_sap_warehouse'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:sync_sap_warehouse'], ['only' => ['syncData']]);
    }

    public function index()
    {
        $data = [
            "title" => "Warehouse SAP",
        ];
        return view('backend.sap_master_data.warehouse_index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = SAPWarehouse::orderBy('WhsCode', 'asc');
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

    public function syncData()
    {
        try {
            $api = Http::get(env('API_SERVICE_URL') . '/sap/get_warehouse');
            $contents = $api->getBody()->getContents();
            $decode = json_decode($contents, true);

            $data = [
                'error' => false,
                'message' => 'Sync data warehouse successfull',
                'data' => $decode['data'],
            ];

            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error Sync Warehouse SAP Data: '.$th->getMessage()], 500);
        }
    }
}
<?php

namespace App\Http\Controllers\Admin\AssetManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use DataTables;
use Carbon\Carbon;

use App\Models\AssetManagement\PenerimaanAssetMR;
use App\Models\AssetManagement\PenerimaanAssetMRDetail;
use App\Models\AssetManagement\FixAssetsMaster;
use App\Models\AssetManagement\ConfigurationAssetDepartment;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use App\Models\JobMailer;
use App\Models\User;

class PenerimaanAssetMDCController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_penerimaan_mr_mdc'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:penerimaan_asset_mdc_create'], ['only' => ['create','store']]);
        $this->middleware(['permission:penerimaan_asset_mdc_show'], ['only' => ['show']]);
        $this->middleware(['permission:penerimaan_asset_mdc_confirm'], ['only' => ['confirm']]);
        $this->middleware(['permission:penerimaan_asset_mdc_cancel'], ['only' => ['cancel']]);
    }

    public function index()
    {
        $data = [
            "title" => "Asset Receipt (from MR)",
        ];
        return view('backend.asset_management.penerimaan_mr_mdc.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = PenerimaanAssetMR::orderBy('created_at', 'desc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->editColumn('receive_date', function ($row) {
                        if ($row->receive_date) {
                            return Carbon::parse($row->receive_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y');
                        } else {
                            return null;
                        }
                    })
                    ->editColumn('status', function($row) {
                        if ($row->status == 'draft') {
                            return '<span class="badge bg-warning">Draft</span>';
                        } else if ($row->status == 'confirmed') {
                            return '<span class="badge bg-success">Confirmed</span>';
                        } else if ($row->status == 'cancel') {
                            return '<span class="badge bg-danger">Canceled</span>';
                        }
                    })
                    ->addColumn('assets_count', function ($row) {
                        return PenerimaanAssetMRDetail::where('header_id', $row->id)->count() ?? 0;
                    })
                    ->addColumn('action', function ($row) {
                        $btn = "";
                        if ($row->status == 'draft') {
                            $btn = (auth()->user()->can('penerimaan_asset_mdc_confirm') ? '<a
                                        class="btn btn-success btn-xs btn-square mdi mdi-check btn_confirm"
                                        data-id="'.$row->id.'"
                                        data-receive_number="'.$row->receive_number.'" ></a> &nbsp;' : '').
                                    (auth()->user()->can('penerimaan_asset_mdc_cancel') ? '<a
                                        class="btn btn-danger btn-xs btn-square mdi mdi-close btn_cancel"
                                        data-id="'.$row->id.'"
                                        data-receive_number="'.$row->receive_number.'" ></a> &nbsp;' : '');
                        }
                        return '
                                ' . (auth()->user()->can('penerimaan_asset_mdc_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('penerimaan.asset.mdc.show', $row->id) . '"></a> &nbsp;' : '') .
                                $btn;
                    })
                    ->rawColumns(['action','status'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['message' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function create()
    {
        $data = [
            "title" => "Create Receiving Asset MR MDC",
            "department" => ConfigurationAssetDepartment::all(),
            "dept_request" => $this->getDeptRequest(),
            "requestor" => $this->getRequestor(),
        ];
        return view('backend.asset_management.penerimaan_mr_mdc.create', compact('data'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'mr_number' => 'required',
                'receive_date' => 'required',
                'asset_department' => 'required',
            ]);

            $headerModel = new PenerimaanAssetMR();

            $header = PenerimaanAssetMR::create([
                'receive_number' => $headerModel->generateReceiveNumber(),
                'mr_id' => $request->input('mr_id'),
                'mr_number' => $request->input('mr_number'),
                'mr_date' => $request->input('creation_date'),
                'mr_type' => $request->input('mr_type'),
                'fix_asset_id' => $request->input('fix_asset_id'),
                'requester' => $request->input('requester'),
                'requester_id' => $request->input('requester_id'),
                'requester_name' => $request->input('requester_name'),
                'purchase_type' => $request->input('purchase_type'),
                'department_request_id' => $request->input('department_request_id'),
                'department_request_name' => $request->input('department_request'),
                'branch' => $request->input('branch'),
                'item_service_type' => $request->input('item_service_type'),
                'item_class_id' => $request->input('item_class_id'),
                'item_class_name' => $request->input('item_class'),
                'description' => $request->input('description'),
                'asset_department_id' => $request->input('asset_department'),
                'asset_department_name' => MasterDepartment::where('hris_id', $request->input('asset_department'))->get()->first()->nama_departemen ?? null,
                'status' => 'draft',
                'receive_date' => $request->input('receive_date'),
                'created_by' => auth()->user()->samaccountname,
            ]);

            $search_detail = PenerimaanAssetMRDetail::where('mr_id', $request->input('mr_id'))
            ->whereNull('header_id')->get();

            if (count($search_detail) > 0) {
                foreach ($search_detail as $row) {
                    $detail = PenerimaanAssetMRDetail::where('id', $row->id)->first();
                    $detail->header_id = $header->id;
                    $detail->asset_department_id = $request->input('asset_department');
                    $detail->asset_department_name = MasterDepartment::where('hris_id', $request->input('asset_department'))->get()->first()->nama_departemen ?? null;
                    $detail->save();
                }
            }

            return redirect()->route('penerimaan.asset.mdc.show', $header->id)
                    ->with('success','Success Create Receiving Asset MR MDC');
        } catch (\Throwable $th) {
            return redirect()->route('penerimaan.asset.mdc.create')
                    ->with('error','Error Create Receiving Asset MR MDC: '.$th->getMessage());
        }
    }

    public function show($id)
    {
        $data = [
            "title" => "Detail Receiving Asset MR MDC",
            "header" => PenerimaanAssetMR::find($id),
            "department" => ConfigurationAssetDepartment::all(),
        ];
        return view('backend.asset_management.penerimaan_mr_mdc.show', compact('data'));
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'mr_number' => 'required',
                'receive_date' => 'required',
                'asset_department' => 'required',
            ]);

            $header = PenerimaanAssetMR::find($id);
            $header->mr_number = $request->input('mr_number');
            $header->receive_date = $request->input('receive_date');
            $header->asset_department_id = $request->input('asset_department');
            $header->updated_by = auth()->user()->samaccountname;
            $header->save();

            return redirect()->route('penerimaan.asset.mdc.show', $id)
                ->with('success','Success Update Receiving Asset MR MDC');
        } catch (\Throwable $th) {
            return redirect()->route('penerimaan.asset.mdc.show', $id)
                ->with('error','Error Update Receiving Asset MR MDC: '.$th->getMessage());
        }
    }

    public function cancel(Request $request)
    {
        try {
            $data = PenerimaanAssetMR::find($request->input('id'));
            $data->status = 'cancel';
            $data->updated_by = auth()->user()->samaccountname;
            $data->save();
            return response()->json(['message' => 'Success Cancel Receiving Asset MR MDC']);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'Error Cancel Receiving Asset MR MDC: '.$th->getMessage()], 500);
        }
    }

    public function confirm(Request $request)
    {
        try {
            $data = PenerimaanAssetMR::find($request->input('id'));
            $data->status = 'confirmed';
            $data->updated_by = auth()->user()->samaccountname;

            $detail = PenerimaanAssetMRDetail::where('header_id', $request->input('id'))->get();
            foreach ($detail as $row) {
                $find_asset_in_table_asset = FixAssetsMaster::where('fix_asset_number', $row->fix_asset_number)->get();
                if (count($find_asset_in_table_asset) > 0) {
                    return response()->json(['error' => 'Asset already found in fix asset master'], 500);
                }
            }

            foreach ($detail as $row) {
                FixAssetsMaster::create([
                    'fix_asset_number' => $row->fix_asset_number,
                    'fix_asset_name' => $row->fix_asset_name,
                    'category_item_id' => $row->category_item_id,
                    'category_item_name' => $row->category_item_name,
                    'item_manufacture_id' => $row->item_manufacture_id,
                    'manufacture_name' => $row->manufacture_name,
                    'asset_department_id' => $row->asset_department_id,
                    'asset_department_name' => $row->asset_department_name,
                    'asset_status' => 'available',
                    'asset_condition' => 'new',
                    'asset_location_id' => 1,
                    'asset_location_name' => 'Head Office',
                    'mr_id' => $row->mr_id,
                    'mr_number' => $row->mr_number,
                    'receive_id' => $row->header_id,
                    'created_by' => auth()->user()->samaccountname,
                ]);
            }
            $data->save();

            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => MasterEmployee::where('nik_karyawan', auth()->user()->nik)->first()->corporate_mail ?? null,
                'cc_to' => MasterEmployee::where('nama_karyawan', $data->requester_name)->first()->corporate_mail ?? null.'; '. User::where('samacountname', $data->created_by)->first()->email ?? null,
                'subject_mail' => 'Asset has been received!',
                'description_mail' => 'MR Number '. $data->mr_number . ' has been confirmed.',
                'mail_type' => 'receivingAsset',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
                'ticket_id' => $data->id,
                'status_id' => 6,
                'ticket_type' => 'receivingAsset',
            ]);

            return response()->json(['message' => 'Success Confirm Receiving Asset MR MDC']);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'Error Confirm Receiving Asset MR MDC: '.$th->getMessage()], 500);
        }
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->input('id');
            $remove_type = $request->input('remove_type');
            try {
                if ($remove_type == 'header') {
                    PenerimaanAssetMRDetail::where('header_id', $id)->delete();
                    PenerimaanAssetMR::find($id)->delete();
                } else if ($remove_type == 'detail'){
                    PenerimaanAssetMRDetail::find($id)->delete();
                }

                return response()->json(['success' => 'Data removed successfully'], 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error update data: ' . $th->getMessage()], 500);
            }
        }
    }

    public function searchMr(Request $request)
    {
        if ($request->ajax()) {
			$mr_number = strtoupper($request->input('mr_number'));
			$dept_request = $request->input('dept_request');
            $requestor = $request->input('requestor');
            $mr_id = $request->input('mr_id');
            $fix_asset_number = $request->input('fix_asset_number');
            $type_search = $request->input('type_search');

            try {
                $mr_header = $this->getMRHeader($mr_number, $dept_request, $requestor, $mr_id, $fix_asset_number);

                $arr_result = array();
                if ($type_search == 'individual') {
                    if (count($mr_header) > 0) {
                        $arr_result = array(
                            "id" => $mr_header[0]['id'],
                            "name" => $mr_header[0]['name'],
                            "fix_asset_id" => $mr_header[0]['fix_asset_id'],
                            "fix_asset" => $mr_header[0]['fix_asset'],
                            "creation_date" => Carbon::parse($mr_header[0]['creation_date'])->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d'),
                            "requester" => $mr_header[0]['requester'],
                            "item_service_type" => $mr_header[0]['item_service_type'],
                            "purchase_type" => $mr_header[0]['purchase_type'],
                            "requester_id" => $mr_header[0]['requester_id'],
                            "requester_name" => $mr_header[0]['requester_name'],
                            "department_id" => $mr_header[0]['department_id'],
                            "department" => $mr_header[0]['department'],
                            "branch_id" => $mr_header[0]['branch_id'],
                            "description" => $mr_header[0]['description'],
                            "item_class_id" => $mr_header[0]['item_class_id'],
                            "item_class_name" => $mr_header[0]['item_class_name'],
                        );

                        $mr_detail = $this->getMRDetail($mr_id);

                        $count_detail = PenerimaanAssetMRDetail::where('mr_id', $mr_id)
                                ->whereNotNull('header_id')->count('id');

                        if ($count_detail == count($mr_detail)) {
                            return response()->json(['error' => 'All asset items in material request number '. $mr_header[0]['name'] .' have been received'], 500);
                        }

                        if (count($mr_detail) > 0) {
                            foreach ($mr_detail as $row) {
                                $search_detail = PenerimaanAssetMRDetail::where('mr_id', $mr_id)
                                ->where('detail_id', $row['id'])
                                ->whereNull('header_id')->get();

                                if (count($search_detail) > 0) {
                                    PenerimaanAssetMRDetail::where('mr_id', $mr_id)
                                    ->where('detail_id', $row['id'])
                                    ->whereNull('header_id')->delete();
                                }

                                $search_found = PenerimaanAssetMRDetail::join('penerimaan_asset_header as pah', 'penerimaan_asset_detail.header_id', '=', 'pah.id')
                                    ->where('penerimaan_asset_detail.mr_id', $mr_id)
                                    ->where('penerimaan_asset_detail.detail_id', $row['id'])
                                    ->whereNotNull('penerimaan_asset_detail.header_id')
                                    ->where('pah.status', '!=', 'cancel')
                                    ->orderBy('penerimaan_asset_detail.detail_id', 'asc')
                                    ->first();

                                if (!$search_found) {
                                    PenerimaanAssetMRDetail::create([
                                        'mr_id' => $mr_id,
                                        'detail_id' => $row['id'],
                                        "mr_number" => $row['mr_number'],
                                        "description" => $row['description'],
                                        "fix_asset_number" => $row['fix_asset_number'],
                                        "fix_asset_name" => $row['item_name'],
                                        "category_item_id" => $row['category_item_id'],
                                        "category_item_name" => $row['category_item'],
                                        "item_manufacture_id" => $row['item_manufacture_id'],
                                        "manufacture_name" => $row['manufacture_name'],
                                        "qty_item" => (int)$row['qty_to_buy_item'],
                                        "product_uom_id" => $row['product_uom_id'],
                                        "uom" => $row['uom'],
                                        "project_id" => $row['project_code_id'],
                                        "project_code" => $row['project_code'],
                                        "project_name" => $row['project_name'],
                                        "date_required" => Carbon::parse($row['date_required'])->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d'),
                                        'header_id' => null,
                                    ]);
                                }
                            }
                        }

                    } else {
                        $arr_result = array(
                            "id" => "",
                            "name" => "",
                            "fix_asset_id" => "",
                            "fix_asset" => "",
                            "creation_date" => "",
                            "requester" => "",
                            "item_service_type" => "",
                            "purchase_type" => "",
                            "requester_id" => "",
                            "requester_name" => "",
                            "department_id" => "",
                            "department" => "",
                            "branch_id" => "",
                            "description" => "",
                            "item_class_id" => "",
                            "item_class_name" => "",
                        );
                    }

                } else {
                    if (count($mr_header) > 0) {
                        foreach ($mr_header as $row){
                        $arr_result[] = array(
                                'action'   	        => '<button class="btn btn-primary btn-xs btn-square mdi mdi-plus btn_add" data-id="'.$row['id'].'" data-mr_number="'.$row['name'].'"></button> &nbsp;' .
                                                        '<button class="btn btn-info btn-xs btn-square mdi mdi-view-list btn_detail" data-id="'.$row['id'].'"></button>',
                                'mr_id'   	        => $row['id'],
                                'mr_number'   	    => $row['name'],
                                'fix_asset_id' 	    => $row['fix_asset_id'],
                                'fix_asset'   	    => $row['fix_asset'],
                                'dept_request'   	=> $row['department'],
                                'requestor'   	    => $row['requester_name'],
                                'item_class_name'   => $row['item_class_name'],
                            );
                        }
                    }
                }

                echo json_encode($arr_result);
            } catch (\Throwable $th) {
                return response()->json(['error' => 'Error search material request: ' . $th->getMessage()], 500);
            }
        }
    }

    public function searchMrDetail(Request $request)
    {
        if ($request->ajax()) {
			$mr_id = $request->input('mr_id');

            try {
                $mr_detail = $this->getMRDetail($mr_id);

                $arr_result = array();
                if (count($mr_detail) > 0) {
                    foreach ($mr_detail as $row){
                        $arr_result[] = array(
                            'action'            => '<button
                                                    class="btn btn-primary btn-xs btn-square mdi mdi-plus btn_add"
                                                    data-detail_id="'.$row['id'].'"
                                                    data-mr_id="'.$row['request_id'].'"
                                                    data-mr_number="'.$row['mr_number'].'"
                                                    data-description="'.$row['description'].'"
                                                    data-fix_asset_number="'.$row['fix_asset_number'].'"
                                                    data-fix_asset_name="'.$row['item_name'].'"
                                                    data-category_item_id="'.$row['category_item_id'].'"
                                                    data-category_item_name="'.$row['category_item'].'"
                                                    data-item_manufacture_id="'.$row['item_manufacture_id'].'"
                                                    data-manufacture_name="'.$row['manufacture_name'].'"
                                                    data-qty_item="'.$row['qty_to_buy_item'].'"
                                                    data-uom="'.$row['uom'].'"
                                                    data-project_id="'.$row['project_code_id'].'"
                                                    data-project_code="'.$row['project_code'].'"
                                                    data-project_name="'.$row['project_name'].'"
                                                    data-date_required="'.Carbon::parse($row['date_required'])->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d').'">
                                                    </button>',
                            'fix_asset_number'  => $row['fix_asset_number'],
                            'item_name'   	    => $row['item_name'],
                            'item_category' 	=> $row['category_item'],
                            'manufacture_name'  => $row['manufacture_name'],
                            'uom'   	        => $row['uom'],
                            'project_name'   	=> $row['project_code']. '-' .$row['project_name'],
                        );
                    }
                }
                // dd($arr_result);

                echo json_encode($arr_result);
            } catch (\Throwable $th) {
                return response()->json(['error' => 'Error search material request: ' . $th->getMessage()], 500);
            }
        }
    }

    private function getDeptRequest()
    {
        try {
            $api = Http::get(env('API_SERVICE_URL') . '/mr/get_department');
            $contents = $api->getBody()->getContents();
            $decode = json_decode($contents, true);

            return $decode['data'];
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getRequestor()
    {
        try {
            $api = Http::get(env('API_SERVICE_URL') . '/mr/get_requestor');
            $contents = $api->getBody()->getContents();
            $decode = json_decode($contents, true);

            return $decode['data'];
        } catch (\Exception $e) {
            return [];
        }
    }

    public function datatableMRDetail(Request $request)
    {
        if ($request->ajax()) {
            try {
                $mr_id = $request->input('mr_id');
                if ($request->input('form_type') == 'new') {
                    $data = PenerimaanAssetMRDetail::whereNull('header_id')->where('mr_id', $mr_id)->get();
                } else if ($request->input('form_type') == 'show') {
                    $data = PenerimaanAssetMRDetail::where('header_id', $request->input('header_id'))->get();
                }
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->editColumn('status', function($row) {
                        if ($row->status == 'draft') {
                            return '<span class="badge bg-warning">Draft</span>';
                        } else if ($row->status == 'confirmed') {
                            return '<span class="badge bg-success">Confirmed</span>';
                        } else if ($row->status == 'cancel') {
                            return '<span class="badge bg-danger">Canceled</span>';
                        }
                    })
                    ->addColumn('action', function ($row) {
                        return (auth()->user()->can('penerimaan_asset_mdc_create') ? '<a
                        class="btn btn-danger btn-xs btn-square mdi mdi-delete btn_remove"
                        data-id="'.$row->id.'"
                        data-fix_asset_number="'.$row->fix_asset_number.'" ></a> &nbsp;' : '');
                    })
                    ->rawColumns(['action','status'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['message' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function addAsset(Request $request)
    {
        if ($request->ajax()) {
            try {

                if ($request->input('type') == 'new') {
                    $search_found = PenerimaanAssetMRDetail::where('mr_id', $request->input('mr_id'))
                                    ->where('detail_id', $request->input('detail_id'))
                                    ->whereNull('header_id')
                                    ->first();
                    if ($search_found) {
                        return response()->json(['error' => 'Asset already added in table'], 500);
                    }
                }

                $search_found2 = PenerimaanAssetMRDetail::join('penerimaan_asset_header as pah', 'penerimaan_asset_detail.header_id', '=', 'pah.id')
                                ->where('penerimaan_asset_detail.mr_id', $request->input('mr_id'))
                                ->where('penerimaan_asset_detail.detail_id', $request->input('detail_id'))
                                ->whereNotNull('penerimaan_asset_detail.header_id')
                                ->where('pah.status', '!=', 'cancel')
                                ->orderBy('penerimaan_asset_detail.detail_id', 'asc')
                                ->first();
                if ($search_found2) {
                    return response()->json(['error' => 'Asset already added in receive number '.$search_found2->receive_number], 500);
                }

                PenerimaanAssetMRDetail::create([
                    'mr_id' => $request->input('mr_id'),
                    'detail_id' => $request->input('detail_id'),
                    "mr_number" => $request->input('mr_number'),
                    "description" => $request->input('description'),
                    "fix_asset_number" => $request->input('fix_asset_number'),
                    "fix_asset_name" => $request->input('fix_asset_name'),
                    "category_item_id" => $request->input('category_item_id'),
                    "category_item_name" => $request->input('category_item_name'),
                    "item_manufacture_id" => $request->input('item_manufacture_id'),
                    "manufacture_name" => $request->input('manufacture_name'),
                    "qty_item" => (int)$request->input('qty_item'),
                    "uom" => $request->input('uom'),
                    "project_id" => $request->input('project_id'),
                    "project_code" => $request->input('project_code'),
                    "project_name" => $request->input('project_name'),
                    "date_required" => Carbon::parse($request->input('date_required'))->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d'),
                    'header_id' => $request->input('header_id'),
                ]);

                return response()->json(['message' => 'Success Add Asset']);
            } catch (\Throwable $th) {
                return response()->json(['error' => 'Error Add Asset: '.$th->getMessage()], 500);
            }
        }
    }

    private function getMRHeader($mr_number, $dept_request, $requestor, $mr_id, $fix_asset_number)
    {
        try {
            $api = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->withBody(json_encode([
                "mr_number" => $mr_number,
                "department" => $dept_request,
                "requestor" => $requestor,
                "mr_id" => $mr_id,
                "fix_asset_number" => $fix_asset_number,
            ]), 'application/json')->get(
                env('API_SERVICE_URL') . '/mr/get_material_request'
            );
            $contents = $api->getBody()->getContents();
            $decode = json_decode($contents, true);

            return $decode['data'];
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getMRDetail($mr_id)
    {
        try {
            $api = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->withBody(json_encode([
                "mr_id" => $mr_id,
            ]), 'application/json')->get(
                env('API_SERVICE_URL') . '/mr/get_mr_detail'
            );
            $contents = $api->getBody()->getContents();
            $decode = json_decode($contents, true);

            return $decode['data'];
        } catch (\Exception $e) {
            return [];
        }
    }
}

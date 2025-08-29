<?php

namespace App\Http\Controllers\Admin\SAP;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use DataTables;
use Carbon\Carbon;

use App\Models\SAP\SAPItemProduct;
use App\Models\SAP\SAPItemGroup;

use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ItemProductController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_sap_item_product'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:sync_sap_item_product'], ['only' => ['syncData']]);
    }

    public function index()
    {
        $item_groups = SAPItemGroup::all();
        $data = [
            "title" => "Item Product SAP",
            "item_groups" => $item_groups,
        ];
        return view('backend.sap_master_data.item_product_index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = SAPItemProduct::orderBy('ItemCode', 'asc')
                    ->select('ItemCode', 'ItemName', 'ItmsGrpCod', 'SUom', 'IUom', 'updated_at');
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
                    ->addColumn('action', function ($row) {
                        return '<button 
                                    class="btn btn-primary btn-xs btn-square mdi mdi-plus btn_add" 
                                    data-item_code="'.$row['ItemCode'].'" 
                                    data-item_name="'.$row['ItemName'].'" 
                                    data-item_group="'.$row['ItmsGrpCod'].'" 
                                    data-purc_uom="'.$row['SUom'].'" 
                                    data-sell_uom="'.$row['IUom'].'">
                                </button>';
                    })
                    ->addColumn('print_qrcode', function ($row) {
                        return '<a href="'.route('sap.item.product.print_qrcode', $row['ItemCode']).'" class="btn btn-info btn-xs btn-square mdi mdi-printer" target="_blank"></a>';
                    })
                    ->rawColumns(['action','status', 'print_qrcode'])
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
            $api = Http::get(env('API_SERVICE_URL') . '/sap/get_item_product');
            $contents = $api->getBody()->getContents();
            $decode = json_decode($contents, true);

            $data = [
                'error' => false,
                'message' => 'Sync data item product successfull',
                'data' => $decode['data'],
            ];

            return response()->json($data);
        } catch (\Exception $th) {
            return response()->json(['error' => 'Error Sync Item Product SAP Data: '.$th->getMessage()], 500);
        }
    }

    public function printQrcode($id)
    {
        try {
            $item_product = SAPItemProduct::where('ItemCode', $id)->first();
            if ($item_product) {
                $data = [
                    'qr_text' => 'https://example.com',
                    'label' => $item_product->ItemCode,
                    'name' => $item_product->ItemName,
                ];

                $pdf = Pdf::loadView('backend.sap_master_data.pdf.item_product_print_qrcode', compact('data'));
                $pdf->setPaper([0, 0, 141.73, 113.38], 'portrait');
                return $pdf->stream('qr-code.pdf');
            } else {
                return redirect()->back()->withErrors(['error' => 'Item Product not found']);
            }
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Error printing QR code: ' . $e->getMessage()]);
        }
    }
}
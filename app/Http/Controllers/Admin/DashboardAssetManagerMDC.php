<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Facades\Response;

use App\Models\AssetManagement\FixAssetsMaster;
use App\Models\JobMailer;
use Spatie\Permission\Models\Permission;
use App\Models\TicketMDC;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\IOFactory;

class DashboardAssetManagerMDC extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_asset_mdc_dashboard_manager'], ['only' => ['index', 'filterData']]);
    }

    public function index()
    {
        $today = Carbon::today();
        $oneMonthFromNow = $today->copy()->addMonth();
        $threeMonthsFromNow = $today->copy()->addMonths(3);

        $assets = FixAssetsMaster::where([['asset_department_id', 16]])->where('calibration', 'yes')->orderBy('next_calibration_date', 'asc')->get();
        $arr_result = array();
        foreach ($assets as $asset) {
            $date_calibration = $asset->next_calibration_date ? $asset->next_calibration_date : 'No Date';
            $ticket = TicketMDC::where('id_alat', $asset->id)->where('status_id', '!=', '6')->where('category_id','=','3')->whereBetween('created_at', [$asset->last_calibration_date, $asset->next_calibration_date])->first();

            $status_tiket = $ticket ? 'bg-primary' : 'bg-danger';
            if($ticket){
                $no_ticket    = $ticket->ticket_number;
            }else {
                if($asset->next_calibration_date < $threeMonthsFromNow){
                    $status_tiket = 'bg-danger';
                    $no_ticket ='No Tickets';
                } else{
                    $status_tiket = 'bg-light';
                    $no_ticket ='No Tickets';
                }
            }

            $calibration_less_than_one_month_arr = FixAssetsMaster::where('id', $asset->id)->where('calibration', 'yes')->where('next_calibration_date', '<', $oneMonthFromNow)->exists();
            $status_calibration = $calibration_less_than_one_month_arr ? 'bg-danger' : 'bg-warning';

            if($status_calibration == 'bg-warning') {
                $calibration_less_than_three_months_arr = FixAssetsMaster::where('id', $asset->id)->where('calibration', 'yes')->whereBetween('next_calibration_date', [$oneMonthFromNow, $threeMonthsFromNow])->exists();;
                $status_calibration = $calibration_less_than_three_months_arr ? 'bg-warning' : 'bg-primary';
            }

            $arr_result[] = array(
                'id'   	                        => $asset->id,
                'fix_asset_name'   	            => $asset->fix_asset_name,
                'serial_number'                 => $asset->serial_number,
                'merk'                          => $asset->merk,
                'type'                          => $asset->type,
                'calibration'                   => $asset->calibration,
                'asset_location_name'           => $asset->asset_location_name,
                'next_calibration_date'   	    => $asset->next_calibration_date,
                'calibration'   	            => $asset->calibration,
                'status_tiket'                  => $status_tiket,
                'no_tiket'                      => $no_ticket,
                'status_calibration'            => $status_calibration,
                'date_calibration'              => $date_calibration,
                'fix_asset_number'              => $asset->fix_asset_number,
                'oneMonthFromNow'               => $oneMonthFromNow,
            );
        }

        $data = [
            "title" => "Asset Management Dashboard",
            "data_asset" => $arr_result,
            "total_asset" => FixAssetsMaster::where([['asset_department_id', 16]])->count(),
            "total_asset_ho" => FixAssetsMaster::where([['asset_department_id', 16], ['asset_location_id', 1]])->count(),
            "total_asset_site" => FixAssetsMaster::where([['asset_department_id', 16], ['asset_location_id', '!=', 1]])->count(),
            "calibration_less_than_one_month" => FixAssetsMaster::where('calibration', 'yes')
                ->where('next_calibration_date', '<', $oneMonthFromNow)
                ->count(),
            "calibration_less_than_three_months" => FixAssetsMaster::where('calibration', 'yes')
                ->whereBetween('next_calibration_date', [$oneMonthFromNow, $threeMonthsFromNow])
                ->count(),
            "calibration_more_than_three_months" => FixAssetsMaster::where('calibration', 'yes')
                ->where('next_calibration_date', '>', $threeMonthsFromNow)
                ->count(),
        ];

        return view('backend.dashboard_asset_manager_mdc', compact('data'));
    }

    public function exportExpiredAssets(Request $request)
    {
        $filter = $request->input('filter');

        $query = FixAssetsMaster::query();

        // Apply filter
        switch ($filter) {
            case '<1':
                $query->where('calibration', 'yes')
                    ->where('next_calibration_date', '<', now()->addMonth());
                break;

            case '1-3':
                $query->where('calibration', 'yes')
                    ->whereBetween('next_calibration_date', [now()->addMonth(), now()->addMonths(3)]);
                break;

            case '>3':
                $query->where('calibration', 'yes')
                    ->where('next_calibration_date', '>', now()->addMonths(3));
                break;

            case 'all':
                $query->where('calibration', 'yes');
                break;
        }

        $assets = $query->get([
            'id', 'last_calibration_date', 'fix_asset_number', 'fix_asset_name', 'serial_number', 'merk', 
            'type', 'next_calibration_date', 'asset_location_name'
        ]);

        // Buat Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'Fix Asset Number');
        $sheet->setCellValue('B1', 'Fix Asset Name');
        $sheet->setCellValue('C1', 'Serial Number');
        $sheet->setCellValue('D1', 'Merk');
        $sheet->setCellValue('E1', 'Type');
        $sheet->setCellValue('F1', 'Type');
        $sheet->setCellValue('H1', 'Next Calibration Date');
        $sheet->setCellValue('H1', 'Location');

        // Data
        $row = 2; // Start from the second row
        foreach ($assets as $asset) {
            $sheet->setCellValue("A{$row}", $asset->fix_asset_number);
            $sheet->setCellValue("B{$row}", $asset->fix_asset_name);
            $sheet->setCellValue("C{$row}", $asset->serial_number);
            $sheet->setCellValue("D{$row}", $asset->merk);
            $sheet->setCellValue("E{$row}", $asset->type);
            $sheet->setCellValue("F{$row}", $asset->last_calibration_date);
            $sheet->setCellValue("G{$row}", $asset->next_calibration_date);
            $sheet->setCellValue("H{$row}", $asset->asset_location_name);
            $row++;
        }

        // Simpan ke output
        $filename = "expired_assets_{$filter}.xlsx";
        $writer = new Xlsx($spreadsheet);

        // Response dengan download file
        $temp_file = tempnam(sys_get_temp_dir(), $filename);
        $writer->save($temp_file);

        return Response::download($temp_file, $filename)->deleteFileAfterSend(true);
    }

}
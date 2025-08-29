<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\RRFReference;
use App\Models\HRIS\LokasiKerja;
use Illuminate\Http\Request;
use DataTables;
use DateTime;
use Illuminate\Support\Facades\DB;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Exports\MonthlyDataExport;
use Maatwebsite\Excel\Facades\Excel;

class RrfDashboardController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_rrf_dashboard'], ['only' => ['index', 'indexData']]);
    }

    public function index()
    {
        $data = [
            "title" => "Ticket Technician",
        ];
        return view('backend.ticket_mdc_technician.index', compact('data'));
    }

    public function indexRrf()
    {
        // Data HOC (Current month)
        // $currentMonth = Carbon::now()->month;
        $count_rrf = RRFReference::where('status', 1)->count(); //count waiting RRF

        // var_dump($count_rrf);die;
        $data = [
            "title" => "RRF Dashboard",
        ];
        // dd($status_ticket['reject']);
        return view('backend.dashboard_rrf', compact('data'));
    }

    public function filterDataRrf(Request $request)
    {
        $year = $request->input('tahun');
        $month  = $request->input('bulan');

        $output = array();
        try {
            // Grafik Bulan Tahun
            $monthly = []; // Initialize directly
            for ($i = 1; $i <= 12; $i++) {
                $semua_bulan = str_pad($i, 2, "0", STR_PAD_LEFT); // Looping semua bulan
                $monthly[] = [
                    'bulan' => date('M', mktime(0, 0, 0, $i, 1)),
                    'rrf_yearly' => $this->data_rrf($semua_bulan, $year),
                    'rrf_use_existing_yearly' => $this->data_rrf($semua_bulan, $year),
                    'rrf_purchase_request_yearly' => $this->data_rrf($semua_bulan, $year),
                    'rrf_required_yearly' => $this->data_rrf_required($semua_bulan, $year),
                ];
            }
            // var_dump($monthly);
            // die;

            // Counting data (month)
            $month_data[] = [
                'rrf_monthly_use_existing' => $this->data_rrf($month, $year),
                'rrf_monthly_purchase_request' => $this->data_rrf($month, $year),
                'rrf_require_date' => $this->data_rrf_required($month, $year),
            ];

            $filtered_month = [
                'data' => $month_data,
            ];

            return response()->json([
                'success' => true,
                'rrf_yearly' => $monthly,
                'filtered_month' => $filtered_month
            ]);

            // var_dump($data);die;

            // return $data;
        } catch (\Throwable $th) {
            $data = [
                'error' => true,
                'message' => 'Error filtering ticket: ' . $th->getMessage()
            ];
            return $data;
        }
    }

    private function data_rrf($bulan, $tahun)
    {
        try {
            $data = DB::table('rrf_references as rrfre')
                ->selectRaw("
                COUNT(DISTINCT CASE WHEN deliver_type = 'Purchase Request' THEN rrfre.id END) AS purchase_request_count,
                COUNT(DISTINCT CASE WHEN deliver_type = 'Use Existing' THEN rrfre.id END) AS use_existing_count,
                COUNT(DISTINCT CASE WHEN deliver_type = 'cancel' THEN rrfre.id END) AS cancel_count,
                COUNT(DISTINCT rrfre.id) AS total_count,
                COUNT(CASE WHEN rrfre.status = 1 THEN rrfre.id END) AS status_1_count,
                COUNT(CASE WHEN rrfre.status = 3 THEN rrfre.id END) AS status_3_count,
                COUNT(CASE WHEN rrfre.status = 13 THEN rrfre.id END) AS status_13_count,
                COUNT(CASE WHEN rrfre.status = 7 THEN rrfre.id END) AS status_7_count,
                COUNT(CASE WHEN rrfre.status = 11 THEN rrfre.id END) AS status_11_count,
                (
                    COUNT(DISTINCT CASE WHEN deliver_type IN ('Purchase Request', 'Use Existing') THEN rrfre.id END) +
                    COUNT(DISTINCT CASE WHEN rrfre.status = 11 THEN rrfre.id END) +
                    COUNT(DISTINCT CASE WHEN rrfre.status = 1 THEN rrfre.id END)
                ) AS total_deliver_type_count
            ")
                ->whereMonth('created_at', $bulan)
                ->whereYear('created_at', $tahun)
                ->first();

            // var_dump($data);die;

            return $data;
        } catch (\Throwable $th) {
            // Handle the exception here, e.g., log it or return an error message
            return 0;
        }
    }

    private function data_rrf_required($bulan, $tahun)
    {
        try {
            $data = DB::table('rrf_references as rrfre')
                ->selectRaw("
                COUNT(DISTINCT rrfre.id) - 
                SUM(CASE WHEN rrfre.status = 11 THEN 1 ELSE 0 END) AS required_date_count
            ")
                ->where(DB::raw("EXTRACT(MONTH FROM require_date)"), '=', $bulan)
                ->where(DB::raw("EXTRACT(YEAR FROM require_date)"), '=', $tahun)
                ->first();

            return $data;
        } catch (\Throwable $th) {
            // Handle the exception here, e.g., log it or return an error message
            return 0;
        }
    }

    public function ExportDataRrf(Request $request)
    {
        try {
            $date_from = $request->input('date_from');
            $date_to  = $request->input('date_to');

            // Validate date format before using it
            $dateFrom = \DateTime::createFromFormat('Y-m-d', $date_from);
            $dateTo = \DateTime::createFromFormat('Y-m-d', $date_to);

            // Create new Spreadsheet object
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();

            // Set document properties
            $spreadsheet->getProperties()->setCreator('Helpdesk 3')
                ->setLastModifiedBy('Helpdesk 3')
                ->setTitle('Office 2007 XLSX RRF Integration')
                ->setSubject('Office 2007 XLSX RRF Integration')
                ->setDescription('RRF Data export document generated using PHP classes.')
                ->setKeywords('office 2007 openxml php')
                ->setCategory('RRF Integration result file');

            $sheet = $spreadsheet->getActiveSheet();

            // Set the merged header title
            $sheet->mergeCells('A1:M1');
            $sheet->setCellValue('A1', 'RRF Data');
            $sheet->mergeCells('A2:M2');
            $sheet->setCellValue('A2', 'Period: ' . $dateFrom->format('d/m/Y') . ' - ' . $dateTo->format('d/m/Y'));

            // Style the merged header
            $sheet->getStyle('A1:A2')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 12,
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'FFFF00', // Yellow background
                    ],
                ],
            ]);

            // Add column headers
            $sheet->setCellValue('A3', 'RRF Number')
                ->setCellValue('B3', 'Requestor NIK')
                ->setCellValue('C3', 'Requestor Name')
                ->setCellValue('D3', 'Department')
                ->setCellValue('E3', 'Project')
                ->setCellValue('F3', 'Required Date')
                ->setCellValue('G3', 'Position')
                ->setCellValue('H3', 'Status RRF')
                ->setCellValue('I3', 'Deliver Type')
                ->setCellValue('J3', 'Asset Number')
                ->setCellValue('K3', 'Created Date')
                ->setCellValue('L3', 'Job Location')
                ->setCellValue('M3', 'Employeement Status');

            // Fetch data from the database
            $rrfReference = RRFReference::join('master_departments', 'rrf_references.dept_id', '=', 'master_departments.id')
                ->whereDate('rrf_references.created_at', '>=', $date_from)
                ->whereDate('rrf_references.created_at', '<=', $date_to)
                ->orderBy('rrf_references.created_at', 'asc')
                ->get();

            // var_dump($rrfRefere/nce);die;
            $row = 4; // Starting row for data
            foreach ($rrfReference as $res) {

                $location = LokasiKerja::where('hris_id', $res->loc_id)->first()->nama_lokasi ?? null;

                $statusRrf = $res->status ?? '-';
                $employementStatus = $res->employement_status ?? '-';

                // Check if status is 7 and change the value
                if ($statusRrf == 1) {
                    $statusRrf = 'Waiting Approval - Manager';
                } elseif ($statusRrf == 2) {
                    $statusRrf = 'Waiting Agreed - Director';  // Optional: add more conditions if necessary
                } elseif ($statusRrf == 3) {
                    $statusRrf = 'Waiting Approval - President Director';  // Optional: add more conditions if necessary
                } elseif ($statusRrf == 4) {
                    $statusRrf = 'Waiting Acknowledge - HCBS';  // Optional: add more conditions if necessary
                } elseif ($statusRrf == 5) {
                    $statusRrf = 'Hired';  // Optional: add more conditions if necessary
                } elseif ($statusRrf == 11) {
                    $statusRrf = 'Cancel';  // Optional: add more conditions if necessary
                } elseif ($statusRrf == 7) {
                    $statusRrf = 'Recruitment Proccess';  // Optional: add more conditions if necessary
                } elseif ($statusRrf == 8) {
                    $statusRrf = 'Waiting Approval - Senior Dept Head';  // Optional: add more conditions if necessary
                } elseif ($statusRrf == 13) {
                    $statusRrf = 'Ready to Deliver';  // Optional: add more conditions if necessary
                }

                if ($employementStatus == 1) {
                    $employementStatus = 'Probation / Permanent';
                } elseif ($employementStatus == 2) {
                    $employementStatus = 'Contract / Temporary';  // Optional: add more conditions if necessary
                } elseif ($employementStatus == 3) {
                    $employementStatus = 'Contract / Duration';  // Optional: add more conditions if necessary
                } 

                $sheet->setCellValue('A' . $row, $res->reference_code)
                    ->setCellValue('B' . $row, $res->requestor_nik ?? '-') // Replace with actual data keys
                    ->setCellValue('C' . $row, $res->requestor_name ?? '-')
                    ->setCellValue('D' . $row, $res->nama_departemen ?? '-')
                    ->setCellValue('E' . $row, $res->project ?? '-')
                    ->setCellValue('F' . $row, $res->require_date ?? '-')
                    ->setCellValue('G' . $row, $res->position ?? '-')
                    ->setCellValue('H' . $row, $statusRrf)  // Set the status based on condition
                    ->setCellValue('I' . $row, $res->deliver_type ?? '-')
                    ->setCellValue('J' . $row, $res->asset_number ?? '-')
                    ->setCellValue('K' . $row, $res->created_at ?? '-')
                    ->setCellValue('L' . $row, $location ?? '-')
                    ->setCellValue('M' . $row, $employementStatus ?? '-');

                $row++;
            }

            // Style the header row
            $sheet->getStyle('A3:M3')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => \PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE],
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => '4CAF50', // Green background
                    ],
                ],
            ]);

            // Add borders to the data rows
            $sheet->getStyle('A3:M' . ($row - 1))->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['argb' => '000000'],
                    ],
                ],
            ]);

            // Set auto size for columns
            foreach (range('A', 'M') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }

            // Write the file to the browser
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $fileName = 'rrf_data_' . date('Ymd') . '.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');

            $writer->save('php://output');
            exit;
        } catch (\Throwable $th) {
            // Handle exceptions
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }
}

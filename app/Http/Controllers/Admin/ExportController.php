<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use DateTime;

use App\Models\User;
use App\Models\TicketMDC;
use App\Models\Status;
use App\Models\Category;
use App\Models\Lokasi;
use App\Models\CaseModel;
use App\Models\MasterSeverity;
use App\Models\TiketMDCAttachment;
use App\Models\HistoryTicket;
use App\Models\Hoc;
use App\Models\JobMailer;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use App\Models\HRIS\LokasiKerja;
use App\Models\MasterHseCategory;
use App\Models\MasterImpact;
use App\Models\MasterKondisi;
use App\Models\MasterProbability;
use App\Models\MasterQualityCategory;
use App\Models\MasterQualitySpecific;
use App\Models\MasterRiskLevel;
use App\Models\MasterTindakan;
use App\Models\MasterTipePelaporan;
use Spatie\Permission\Models\Permission;
use App\Models\ServiceReportMDC;
use App\Models\AssetManagement\FixAssetsMaster;
use App\Models\SAP\SAPProjectCode;
use App\Models\SAP\SAPWarehouse;
use App\Models\TicketICT;
use App\Models\HistoryTicketICT;
use App\Models\ICTCases;
use App\Models\ICTCategory;
use App\Models\ICTSeverity;
use App\Models\ICTSubcategory;
use App\Models\AssetManagement\FixAssetMasterAcc;
use App\Models\AssetManagement\AssetHandoverDetail;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ExportController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:can_export_excel'], ['only' => ['export']]);
    }

    public function export(Request $request)
    {
        $period = $request->input('period');
        $report_type = $request->input('report_type');
        $dept_id = $request->input('dept_id');

        $dates = explode(" - ", $period);

        // Convert the dates
        $startDate = $this->convertDate($dates[0]);
        $endDate = $this->convertDate($dates[1]);

        if ($report_type == 'service_report') {
            $this->export_service_report_mdc($startDate, $endDate);
        } else if ($report_type == 'ticket') {
            $this->export_ticket_mdc($startDate, $endDate);
        } else if ($report_type == 'hoc') {
            $this->export_hoc($startDate, $endDate);
        } else if ($report_type == 'hoc_dept'){
            $this->export_hoc_dept($startDate, $endDate, $dept_id);
        } else if ($report_type == 'hoc_dept_2'){
            $this->export_hoc_dept_2($startDate, $endDate, $dept_id);
        } else if ($report_type == 'ticket_ict'){
            $this->export_ticket_ict($startDate, $endDate, $request);
        }
    }

    private function export_service_report_mdc($date_from, $date_to)
    {
        try {
            // Create new Spreadsheet object
            $spreadsheet = new Spreadsheet();

            // Set document properties
            $spreadsheet->getProperties()->setCreator('Helpdesk 3')
                ->setLastModifiedBy('Helpdesk 3')
                ->setTitle('Office 2007 XLSX Service Report')
                ->setSubject('Office 2007 XLSX Service Report')
                ->setDescription('Service Report document for Office 2007 XLSX, generated using PHP classes.')
                ->setKeywords('office 2007 openxml php')
                ->setCategory('Service Report result file');
            $sheet = $spreadsheet->getActiveSheet();

            // Set the merged header title
            $sheet->mergeCells('A1:K1');
            $sheet->setCellValue('A1', 'Service Report');
            $sheet->mergeCells('A2:K2');
            $sheet->setCellValue('A2', 'Period: ' . DateTime::createFromFormat('Y-m-d', $date_from)->format('d/m/Y') . ' - ' . DateTime::createFromFormat('Y-m-d', $date_to)->format('d/m/Y'));

            // Style the merged header
            $sheet->getStyle('A1:A2')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 12,
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'FFFF00', // Yellow background
                    ],
                ],
            ]);
            // Add some data
            $sheet->setCellValue('A3', 'Ticket Number')
                ->setCellValue('B3', 'Nama Alat')
                ->setCellValue('C3', 'Merk')
                ->setCellValue('D3', 'Type')
                ->setCellValue('E3', 'SN')
                ->setCellValue('F3', 'Department')
                ->setCellValue('G3', 'Creation Date')
                ->setCellValue('H3', 'Checked Date')
                ->setCellValue('I3', 'Resolve Date')
                ->setCellValue('J3', 'Status')
                ->setCellValue('K3', 'Note');

            $ticket = TicketMDC::whereDate('created_at', '>=', $date_from)
                                ->whereDate('created_at', '<=', $date_to)
                                ->orderBy('created_at', 'asc')->get();
            // Resolve Ticket
            $get_status = [
                'status_id' => Status::where('name', 'Resolve')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            $row = 4;
            foreach ($ticket as $res) {
                $resolve_data = HistoryTicket::where('ticket_id', $res->id)
                ->where('status_id', $get_status['status_id'])
                ->orderBy('created_at', 'desc')
                ->first()->created_at ?? null;

                if ($resolve_data) {
                    $resolve_date = Carbon::parse($resolve_data)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s');
                } else {
                    $resolve_date = '';
                }

                if (!empty($res->case_id)) {
                    $case = CaseModel::where('id', $res->case_id)->first()->name ?? '';
                } else {
                    $case = $res->case_text ?? '';
                }

                $creation_time_ticket = Carbon::parse($res->created_at)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') ?? '';
                $start_time_ticket = Carbon::parse($res->start_time)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') ?? '';
                $end_time_ticket = Carbon::parse($res->end_time)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') ?? '';

                $sheet->setCellValue('A' . $row, $res->ticket_number)
                    ->setCellValue('B' . $row, FixAssetsMaster::where('id', $res->id_alat)->first()->fix_asset_name ?? '')
                    ->setCellValue('C' . $row, FixAssetsMaster::where('id', $res->id_alat)->first()->merk ?? '')
                    ->setCellValue('D' . $row, FixAssetsMaster::where('id', $res->id_alat)->first()->type ?? '')
                    ->setCellValue('E' . $row, FixAssetsMaster::where('id', $res->id_alat)->first()->serial_number ?? '')
                    ->setCellValue('F' . $row, MasterDepartment::where('hris_id', $res->department_id)->first()->nama_departemen)
                    ->setCellValue('G' . $row, $creation_time_ticket)
                    ->setCellValue('H' . $row, $start_time_ticket .' - '.$end_time_ticket)
                    ->setCellValue('I' . $row, $resolve_date)
                    ->setCellValue('J' . $row, Status::where('id', $res->status_id)->first()->name ?? '')
                    ->setCellValue('K' . $row, $case);
                $row++;
            }

            // Style the header row
            $sheet->getStyle('A3:K3')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => Color::COLOR_WHITE],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => '4CAF50',
                    ],
                ],
            ]);

            // Add borders to the data rows
            $sheet->getStyle('A3:K' . ($row - 1))->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => '000000'],
                    ],
                ],
            ]);

            // Set auto size for columns
            foreach (range('A', 'K') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }

            // Write the file to the browser
            $writer = new Xlsx($spreadsheet);
            $fileName = 'service report.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');
            $writer->save('php://output');
            return true;
        } catch (\Throwable $th) {
            // Handle the exception here, e.g., log it or return an error message
            dd($th->getMessage());
        }
    }

    private function export_ticket_mdc($date_from, $date_to)
    {
        try {
            // Create new Spreadsheet object
            $spreadsheet = new Spreadsheet();

            // Set document properties
            $spreadsheet->getProperties()->setCreator('Helpdesk 3')
                ->setLastModifiedBy('Helpdesk 3')
                ->setTitle('Office 2007 XLSX MDC Ticket')
                ->setSubject('Office 2007 XLSX MDC Ticket')
                ->setDescription('MDC Ticket document for Office 2007 XLSX, generated using PHP classes.')
                ->setKeywords('office 2007 openxml php')
                ->setCategory('MDC Ticket result file');
            $sheet = $spreadsheet->getActiveSheet();

            // Set the merged header title
            $sheet->mergeCells('A1:AH1');
            $sheet->setCellValue('A1', 'MDC Ticket');
            $sheet->mergeCells('A2:AH2');
            $sheet->setCellValue('A2', 'Period: ' . DateTime::createFromFormat('Y-m-d', $date_from)->format('d/m/Y') . ' - ' . DateTime::createFromFormat('Y-m-d', $date_to)->format('d/m/Y'));

            // Style the merged header
            $sheet->getStyle('A1:A2')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 12,
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'FFFF00', // Yellow background
                    ],
                ],
            ]);

            // Add some data
            $sheet->setCellValue('A3', 'Ticket Number')
                ->setCellValue('B3', 'Severity')
                ->setCellValue('C3', 'Category')
                ->setCellValue('D3', 'Case')
                ->setCellValue('E3', 'Nama Alat')
                ->setCellValue('F3', 'Merk')
                ->setCellValue('G3', 'Type')
                ->setCellValue('H3', 'SN')
                ->setCellValue('I3', 'Lokasi')
                ->setCellValue('J3', 'Subject Ticket')
                ->setCellValue('K3', 'Description Ticket')
                ->setCellValue('L3', 'Creation Date')
                ->setCellValue('M3', 'Ticket Status')
                ->setCellValue('N3', 'Requestor')
                ->setCellValue('O3', 'Department')
                ->setCellValue('P3', 'Assign To')
                ->setCellValue('Q3', 'Start Date')
                ->setCellValue('R3', 'End Date')
                ->setCellValue('S3', 'Assign By')
                ->setCellValue('T3', 'Assign Date')
                ->setCellValue('U3', 'Response Date')
                ->setCellValue('V3', 'Response Status')
                ->setCellValue('W3', 'Hold Time')
                ->setCellValue('X3', 'Resume Time')
                ->setCellValue('Y3', 'Resolve Date')
                ->setCellValue('Z3', 'Resolve Status')
                ->setCellValue('AA3', 'Analysis')
                ->setCellValue('AB3', 'Action Plan')
                ->setCellValue('AC3', 'Kategori Kerusakan')
                ->setCellValue('AD3', 'Penyebab Kerusakan')
                ->setCellValue('AE3', 'Hasil Perbaikan')
                ->setCellValue('AF3', 'Nama Teknisi')
                ->setCellValue('AG3', 'Nama User')
                ->setCellValue('AH3', 'Vendor Name');

            $ticket = TicketMDC::whereDate('created_at', '>=', $date_from)
                                ->whereDate('created_at', '<=', $date_to)
                                ->orderBy('created_at', 'asc')->get();
            // Resolve Ticket
            $get_status = [
                'status_id' => Status::where('name', 'Resolve')->first()->id ?? null,
                // Add other permissions here if needed
            ];
            $row = 4;
            foreach ($ticket as $res) {
                if (!empty($res->case_id)) {
                    $case = CaseModel::where('id', $res->case_id)->first()->name ?? '';
                } else {
                    $case = $res->case_text ?? '';
                }

                $creation_time_ticket = Carbon::parse($res->created_at)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') ?? '';
                $assign_time = Carbon::parse($res->assign_time)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') ?? '';
                $response_date = Carbon::parse($res->response_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') ?? '';
                $start_time_ticket = Carbon::parse($res->start_time)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') ?? '';
                $end_time_ticket = Carbon::parse($res->end_time)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') ?? '';
                $hold_time_ticket = Carbon::parse($res->hold_time)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') ?? '';
                $resume_time_ticket = Carbon::parse($res->resume_time)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') ?? '';

                $resolve_data = HistoryTicket::where('ticket_id', $res->id)
                ->where('status_id', $get_status['status_id'])
                ->orderBy('created_at', 'desc')
                ->first()->created_at ?? null;

                if ($resolve_data) {
                    $resolve_date = Carbon::parse($resolve_data)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s');
                } else {
                    $resolve_date = '';
                }

                $service_report = ServiceReportMDC::where('ticket_id', $res->id)->first();
                if (!empty($service_report->penyebab_kerusakan)) {
                    if ($service_report->penyebab_kerusakan == 'dll') {
                        $penyebab_kerusakan = 'Dll: ('. $service_report->penyebab_kerusakan_lainnya.')';
                    } else if ($service_report->penyebab_kerusakan == 'software') {
                        $penyebab_kerusakan = 'Software';
                    } else if ($service_report->penyebab_kerusakan == 'hardware') {
                        $penyebab_kerusakan = 'Hardware';
                    }
                } else {
                    $penyebab_kerusakan = '';
                }

                if (!empty($service_report->hasil_perbaikan)) {
                    if ($service_report->hasil_perbaikan == 'tidak') {
                        $hasil_perbaikan = 'Tidak Berfungsi ('. $service_report->hasil_perbaikan_text.')';
                    } else if ($service_report->hasil_perbaikan == 'berfungsi') {
                        $hasil_perbaikan = 'Berfungsi dengan baik';
                    }
                } else {
                    $hasil_perbaikan = '';
                }
                $sheet->setCellValue('A' . $row, $res->ticket_number)
                    ->setCellValue('B' . $row, MasterSeverity::where('id', $res->severity_id)->first()->name ?? '')
                    ->setCellValue('C' . $row, Category::where('id', $res->category_id)->first()->name ?? '')
                    ->setCellValue('D' . $row, $case)
                    ->setCellValue('E' . $row, FixAssetsMaster::where('id', $res->id_alat)->first()->fix_asset_name ?? '')
                    ->setCellValue('F' . $row, FixAssetsMaster::where('id', $res->id_alat)->first()->merk ?? '')
                    ->setCellValue('G' . $row, FixAssetsMaster::where('id', $res->id_alat)->first()->type ?? '')
                    ->setCellValue('H' . $row, FixAssetsMaster::where('id', $res->id_alat)->first()->serial_number ?? '')
                    ->setCellValue('I' . $row, Lokasi::where('id', $res->lokasi_id)->first()->name ?? '')
                    ->setCellValue('J' . $row, $res->subject ?? '')
                    ->setCellValue('K' . $row, $res->description ?? '')
                    ->setCellValue('L' . $row, $creation_time_ticket)
                    ->setCellValue('M' . $row, Status::where('id', $res->status_id)->first()->name ?? '')
                    ->setCellValue('N' . $row, MasterEmployee::where('nik_karyawan', $res->from)->first()->nama_karyawan ?? '')
                    ->setCellValue('O' . $row, MasterDepartment::where('hris_id', $res->department_id)->first()->nama_departemen)
                    ->setCellValue('P' . $row, MasterEmployee::where('nik_karyawan', $res->to)->first()->nama_karyawan ?? '')
                    ->setCellValue('Q' . $row, $start_time_ticket)
                    ->setCellValue('R' . $row, $end_time_ticket)
                    ->setCellValue('S' . $row, MasterEmployee::where('nik_karyawan', $res->assign_by)->first()->nama_karyawan ?? '')
                    ->setCellValue('T' . $row, $assign_time)
                    ->setCellValue('U' . $row, $response_date)
                    ->setCellValue('V' . $row, $res->status_response)
                    ->setCellValue('W' . $row, $hold_time_ticket)
                    ->setCellValue('X' . $row, $resume_time_ticket)
                    ->setCellValue('Y' . $row, $resolve_date)
                    ->setCellValue('Z' . $row, $res->status_resolving)
                    ->setCellValue('AA' . $row, $service_report->analysis ?? '')
                    ->setCellValue('AB' . $row, $service_report->action_plan ?? '')
                    ->setCellValue('AC' . $row, $service_report->kategori_kerusakan ?? '')
                    ->setCellValue('AD' . $row, $penyebab_kerusakan)
                    ->setCellValue('AE' . $row, $hasil_perbaikan)
                    ->setCellValue('AF' . $row, MasterEmployee::where('nik_karyawan', $res->to)->first()->nama_karyawan ?? '')
                    ->setCellValue('AG' . $row, MasterEmployee::where('nik_karyawan', $res->from)->first()->nama_karyawan ?? '')
                    ->setCellValue('AH' . $row, $service_report->vendor_name ?? '');
                $row++;
            }

            // Style the header row
            $sheet->getStyle('A3:AF3')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => Color::COLOR_WHITE],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => '4CAF50',
                    ],
                ],
            ]);

            // Add borders to the data rows
            $sheet->getStyle('A3:AH' . ($row - 1))->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => '000000'],
                    ],
                ],
            ]);

            // Set auto size for columns
            foreach (range('A', 'I') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }
            foreach (range('L', 'Z') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }
            $columnIDs = [];
            for ($i = ord('A'); $i <= ord('Z'); $i++) {
                for ($j = ord('C'); $j <= ord('Z'); $j++) {
                    $columnIDs[] = chr($i) . chr($j);
                }
            }

            foreach ($columnIDs as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }
            // Set column K width to 100 and enable text wrap
            $sheet->getColumnDimension('J')->setWidth(60);
            $sheet->getStyle('J')->getAlignment()->setWrapText(true);

            $sheet->getColumnDimension('K')->setWidth(60);
            $sheet->getStyle('K')->getAlignment()->setWrapText(true);

            $sheet->getColumnDimension('AA')->setWidth(60);
            $sheet->getStyle('AA')->getAlignment()->setWrapText(true);

            $sheet->getColumnDimension('AB')->setWidth(60);
            $sheet->getStyle('AB')->getAlignment()->setWrapText(true);

            // Write the file to the browser
            $writer = new Xlsx($spreadsheet);
            $fileName = 'ticke mdc.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');
            $writer->save('php://output');
            return true;
        } catch (\Throwable $th) {
            // Handle the exception here, e.g., log it or return an error message
            dd($th->getMessage());
        }
    }

    private function export_hoc($date_from, $date_to)
    {
        try {
            // Create new Spreadsheet object
            $spreadsheet = new Spreadsheet();

            // Set document properties
            $spreadsheet->getProperties()->setCreator('Helpdesk 3')
                ->setLastModifiedBy('Helpdesk 3')
                ->setTitle('Office 2007 XLSX HOC')
                ->setSubject('Office 2007 XLSX HOC')
                ->setDescription('HOC document for Office 2007 XLSX, generated using PHP classes.')
                ->setKeywords('office 2007 openxml php')
                ->setCategory('HOC result file');
            $sheet = $spreadsheet->getActiveSheet();

            // Set the merged header title
            $sheet->mergeCells('A1:AK1');
            $sheet->setCellValue('A1', 'Hazard Observation Card');
            $sheet->mergeCells('A2:AK2');
            $sheet->setCellValue('A2', 'Period: ' . DateTime::createFromFormat('Y-m-d', $date_from)->format('d/m/Y') . ' - ' . DateTime::createFromFormat('Y-m-d', $date_to)->format('d/m/Y'));

            // Style the merged header
            $sheet->getStyle('A1:A2')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 12,
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'FFFF00', // Yellow background
                    ],
                ],
            ]);

            // Add some data
            $sheet->setCellValue('A3', 'Created Date')
                ->setCellValue('B3', 'Email')
                ->setCellValue('C3', 'Lokasi Kerja')
                ->setCellValue('D3', 'Department')
                ->setCellValue('E3', 'Site')
                ->setCellValue('F3', 'Creator Name')
                ->setCellValue('G3', 'Creator NIK')
                ->setCellValue('H3', 'Area yang diamati')
                ->setCellValue('I3', 'Observation Date')
                ->setCellValue('J3', 'Observation Time')
                ->setCellValue('K3', 'Tipe Pelaporan')
                ->setCellValue('L3', 'HSE Category')
                ->setCellValue('M3', 'Deskripsi Tindakan/Kondisi (Aman)')
                ->setCellValue('N3', 'Deskripsi Tindakan/Kondisi (Tidak Aman)')
                ->setCellValue('O3', 'Tindakan/Kondisi')
                ->setCellValue('P3', 'Rincian Tindakan')
                ->setCellValue('Q3', 'Rincian Kondisi')
                ->setCellValue('R3', 'Rincian Tindakan/Kondisi Lainnya')
                ->setCellValue('S3', 'Respon Tindakan/Kondisi')
                ->setCellValue('T3', 'Deskripsi Nearmiss')
                ->setCellValue('U3', 'Pembuatan Laporan')
                ->setCellValue('V3', 'Respon Nearmiss')
                ->setCellValue('W3', 'Report Type (Quality)')
                ->setCellValue('X3', 'Lokasi Spesifik (Quality)')
                ->setCellValue('Y3', 'Room Of Improvement')
                ->setCellValue('Z3', 'Room Of Improvement Detail')
                ->setCellValue('AA3', 'Detail Quality')
                ->setCellValue('AB3', 'Respon Quality')
                ->setCellValue('AC3', 'Probabilitas')
                ->setCellValue('AD3', 'Dampak')
                ->setCellValue('AE3', 'Level Risiko')
                ->setCellValue('AF3', 'Tenggat Waktu')
                ->setCellValue('AG3', 'Status HOC')
                ->setCellValue('AH3', 'PIC QHSE')
                ->setCellValue('AI3', 'Progress')
                ->setCellValue('AJ3', 'Deskripsi Manager')
                ->setCellValue('AK3', 'Deskripsi Karyawan');

            $hoc = Hoc::whereDate('created_at', '>=', $date_from)
                        ->whereDate('created_at', '<=', $date_to)
                        ->orderBy('created_at', 'asc')->get();
            // Resolve Ticket
            $get_status = [
                'status_id' => Status::where('name', 'Resolve')->first()->id ?? null,
                // Add other permissions here if needed
            ];
            $row = 4;
            foreach ($hoc as $res) {
                $creator = MasterEmployee::where('nik_karyawan', $res->nik)->first() ?? null;
                $assign_to = MasterEmployee::where('nik_karyawan', $res->assign_to)->first()->nama_karyawan ?? null;
                $type = MasterTipePelaporan::where('id', $res->type)->first()->name ?? null;
                $quality_category = MasterQualityCategory::where('id', $res->quality_category)->first()->name ?? null;
                $hse_category = MasterHseCategory::where('id', $res->obs_action)->first()->name ?? null;
                $quality_specific = MasterQualitySpecific::where('id', $res->quality_specific)->first()->name ?? null;
                $tindakan = MasterTindakan::where('id', $res->tindakan_risk)->first()->tindakan ?? null;
                $kondisi = MasterKondisi::where('id', $res->kondisi_risk)->first()->kondisi ?? null;
                $probability = MasterProbability::where('id', $res->probability)->first()->name ?? null;
                $impact = MasterImpact::where('id', $res->impact)->first()->name ?? null;
                $risk_level = MasterRiskLevel::where('id', $res->risk_level)->first()->name ?? null;
                $status = Status::where('id', $res->status_id)->first()->name ?? null;

                $sheet->setCellValue('A' . $row, $res->created_at)
                    ->setCellValue('B' . $row, $creator->corporate_mail ?? '')
                    ->setCellValue('C' . $row, $creator->lokasi_kerja ?? '')
                    ->setCellValue('D' . $row, $creator->department_name ?? '')
                    ->setCellValue('E' . $row, $res->site_location ?? '')
                    ->setCellValue('F' . $row, $res->created_by ?? '')
                    ->setCellValue('G' . $row, $res->nik ?? '')
                    ->setCellValue('H' . $row, $res->working_area ?? '')
                    ->setCellValue('I' . $row, $res->obs_date ?? '')
                    ->setCellValue('J' . $row, $res->obs_time ?? '')
                    ->setCellValue('K' . $row, $type ?? '')
                    ->setCellValue('L' . $row, $hse_category ?? '')
                    ->setCellValue('M' . $row, $res->safe_detail ?? '')
                    ->setCellValue('N' . $row, $res->unsafe_detail ?? '')
                    ->setCellValue('O' . $row, $res->tindakan_kondisi ?? '')
                    ->setCellValue('P' . $row, $tindakan ?? '')
                    ->setCellValue('Q' . $row, $kondisi ?? '')
                    ->setCellValue('R' . $row, $res->others_risk ?? '')
                    ->setCellValue('S' . $row, $res->unsafe_response ?? '')
                    ->setCellValue('T' . $row, $res->nearmiss_detail ?? '')
                    ->setCellValue('U' . $row, $res->accident_report ?? '')
                    ->setCellValue('V' . $row, $res->nearmiss_response ?? '')
                    ->setCellValue('W' . $row, $res->quality_report_type ?? '')
                    ->setCellValue('X' . $row, $res->spesific_location)
                    ->setCellValue('Y' . $row, $quality_category ?? '')
                    ->setCellValue('Z' . $row, $quality_specific ?? '')
                    ->setCellValue('AA' . $row, $res->quality_detail ?? '')
                    ->setCellValue('AB' . $row, $res->quality_respond ?? '')
                    ->setCellValue('AC' . $row, $probability ?? '')
                    ->setCellValue('AD' . $row, $impact ?? '')
                    ->setCellValue('AE' . $row, $risk_level ?? '')
                    ->setCellValue('AF' . $row, $res->end_date ?? '')
                    ->setCellValue('AG' . $row, $status ?? '')
                    ->setCellValue('AH' . $row, $assign_to ?? '')
                    ->setCellValue('AI' . $row, $res->progress ?? 0)
                    ->setCellValue('AJ' . $row, $res->pic_detail ?? '')
                    ->setCellValue('AK' . $row, $res->employee_detail ?? '');
                $row++;
            }

            // Style the header row
            $sheet->getStyle('A3:AK3')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => Color::COLOR_WHITE],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => '4CAF50',
                    ],
                ],
            ]);

            // Add borders to the data rows
            $sheet->getStyle('A3:AK' . ($row - 1))->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => '000000'],
                    ],
                ],
            ]);

            // Set auto size for columns
            foreach (range('A', 'I') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }
            foreach (range('L', 'X') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }
            $columnIDs = [];
            for ($i = ord('A'); $i <= ord('Z'); $i++) {
                for ($j = ord('A'); $j <= ord('Z'); $j++) {
                    $columnIDs[] = chr($i) . chr($j);
                }
            }

            foreach ($columnIDs as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }
            // Set column K width to 100 and enable text wrap
            $sheet->getColumnDimension('J')->setWidth(60);
            $sheet->getStyle('J')->getAlignment()->setWrapText(true);

            $sheet->getColumnDimension('K')->setWidth(60);
            $sheet->getStyle('K')->getAlignment()->setWrapText(true);

            $sheet->getColumnDimension('Y')->setWidth(60);
            $sheet->getStyle('Y')->getAlignment()->setWrapText(true);

            $sheet->getColumnDimension('Z')->setWidth(60);
            $sheet->getStyle('Z')->getAlignment()->setWrapText(true);

            // Write the file to the browser
            $writer = new Xlsx($spreadsheet);
            $fileName = 'hoc.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');
            $writer->save('php://output');
            return true;
        } catch (\Throwable $th) {
            // Handle the exception here, e.g., log it or return an error message
            dd($th->getMessage());
        }
    }

    private function export_hoc_dept($date_from, $date_to, $dept_id)
    {
        try {
            // Create new Spreadsheet object
            $spreadsheet = new Spreadsheet();

            // Set document properties
            $spreadsheet->getProperties()->setCreator('Helpdesk 3')
                ->setLastModifiedBy('Helpdesk 3')
                ->setTitle('Office 2007 XLSX HOC')
                ->setSubject('Office 2007 XLSX HOC')
                ->setDescription('HOC document for Office 2007 XLSX, generated using PHP classes.')
                ->setKeywords('office 2007 openxml php')
                ->setCategory('HOC result file');
            $sheet = $spreadsheet->getActiveSheet();

            // Set the merged header title
            $sheet->mergeCells('A1:AK1');
            $sheet->setCellValue('A1', 'Hazard Observation Card');
            $sheet->mergeCells('A2:AK2');
            $sheet->setCellValue('A2', 'Period: ' . DateTime::createFromFormat('Y-m-d', $date_from)->format('d/m/Y') . ' - ' . DateTime::createFromFormat('Y-m-d', $date_to)->format('d/m/Y'));

            // Style the merged header
            $sheet->getStyle('A1:A2')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 12,
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'FFFF00', // Yellow background
                    ],
                ],
            ]);

            // Add some data
            $sheet->setCellValue('A3', 'Created Date')
                ->setCellValue('B3', 'Email')
                ->setCellValue('C3', 'Lokasi Kerja')
                ->setCellValue('D3', 'Department')
                ->setCellValue('E3', 'Site')
                ->setCellValue('F3', 'Creator Name')
                ->setCellValue('G3', 'Creator NIK')
                ->setCellValue('H3', 'Area yang diamati')
                ->setCellValue('I3', 'Observation Date')
                ->setCellValue('J3', 'Observation Time')
                ->setCellValue('K3', 'Tipe Pelaporan')
                ->setCellValue('L3', 'HSE Category')
                ->setCellValue('M3', 'Deskripsi Tindakan/Kondisi (Aman)')
                ->setCellValue('N3', 'Deskripsi Tindakan/Kondisi (Tidak Aman)')
                ->setCellValue('O3', 'Tindakan/Kondisi')
                ->setCellValue('P3', 'Rincian Tindakan')
                ->setCellValue('Q3', 'Rincian Kondisi')
                ->setCellValue('R3', 'Rincian Tindakan/Kondisi Lainnya')
                ->setCellValue('S3', 'Respon Tindakan/Kondisi')
                ->setCellValue('T3', 'Deskripsi Nearmiss')
                ->setCellValue('U3', 'Pembuatan Laporan')
                ->setCellValue('V3', 'Respon Nearmiss')
                ->setCellValue('W3', 'Report Type (Quality)')
                ->setCellValue('X3', 'Lokasi Spesifik (Quality)')
                ->setCellValue('Y3', 'Room Of Improvement')
                ->setCellValue('Z3', 'Room Of Improvement Detail')
                ->setCellValue('AA3', 'Detail Quality')
                ->setCellValue('AB3', 'Respon Quality')
                ->setCellValue('AC3', 'Probabilitas')
                ->setCellValue('AD3', 'Dampak')
                ->setCellValue('AE3', 'Level Risiko')
                ->setCellValue('AF3', 'Tenggat Waktu')
                ->setCellValue('AG3', 'Status HOC')
                ->setCellValue('AH3', 'PIC QHSE')
                ->setCellValue('AI3', 'Progress')
                ->setCellValue('AJ3', 'Deskripsi Manager')
                ->setCellValue('AK3', 'Deskripsi Karyawan');

            $hoc = Hoc::whereDate('created_at', '>=', $date_from)
                        ->whereDate('created_at', '<=', $date_to)
                        ->where('escalation', $dept_id)
                        ->orderBy('created_at', 'asc')->get();
            // Resolve Ticket
            $get_status = [
                'status_id' => Status::where('name', 'Resolve')->first()->id ?? null,
                // Add other permissions here if needed
            ];
            $row = 4;
            foreach ($hoc as $res) {
                $creator = MasterEmployee::where('nik_karyawan', $res->nik)->first() ?? null;
                $assign_to = MasterEmployee::where('nik_karyawan', $res->assign_to)->first()->nama_karyawan ?? null;
                $type = MasterTipePelaporan::where('id', $res->type)->first()->name ?? null;
                $quality_category = MasterQualityCategory::where('id', $res->quality_category)->first()->name ?? null;
                $hse_category = MasterHseCategory::where('id', $res->obs_action)->first()->name ?? null;
                $quality_specific = MasterQualitySpecific::where('id', $res->quality_specific)->first()->name ?? null;
                $tindakan = MasterTindakan::where('id', $res->tindakan_risk)->first()->tindakan ?? null;
                $kondisi = MasterKondisi::where('id', $res->kondisi_risk)->first()->kondisi ?? null;
                $probability = MasterProbability::where('id', $res->probability)->first()->name ?? null;
                $impact = MasterImpact::where('id', $res->impact)->first()->name ?? null;
                $risk_level = MasterRiskLevel::where('id', $res->risk_level)->first()->name ?? null;
                $status = Status::where('id', $res->status_id)->first()->name ?? null;

                $sheet->setCellValue('A' . $row, $res->created_at)
                    ->setCellValue('B' . $row, $creator->corporate_mail ?? '')
                    ->setCellValue('C' . $row, $creator->lokasi_kerja ?? '')
                    ->setCellValue('D' . $row, $creator->department_name ?? '')
                    ->setCellValue('E' . $row, $res->site_location ?? '')
                    ->setCellValue('F' . $row, $res->created_by ?? '')
                    ->setCellValue('G' . $row, $res->nik ?? '')
                    ->setCellValue('H' . $row, $res->working_area ?? '')
                    ->setCellValue('I' . $row, $res->obs_date ?? '')
                    ->setCellValue('J' . $row, $res->obs_time ?? '')
                    ->setCellValue('K' . $row, $type ?? '')
                    ->setCellValue('L' . $row, $hse_category ?? '')
                    ->setCellValue('M' . $row, $res->safe_detail ?? '')
                    ->setCellValue('N' . $row, $res->unsafe_detail ?? '')
                    ->setCellValue('O' . $row, $res->tindakan_kondisi ?? '')
                    ->setCellValue('P' . $row, $tindakan ?? '')
                    ->setCellValue('Q' . $row, $kondisi ?? '')
                    ->setCellValue('R' . $row, $res->others_risk ?? '')
                    ->setCellValue('S' . $row, $res->unsafe_response ?? '')
                    ->setCellValue('T' . $row, $res->nearmiss_detail ?? '')
                    ->setCellValue('U' . $row, $res->accident_report ?? '')
                    ->setCellValue('V' . $row, $res->nearmiss_response ?? '')
                    ->setCellValue('W' . $row, $res->quality_report_type ?? '')
                    ->setCellValue('X' . $row, $res->spesific_location)
                    ->setCellValue('Y' . $row, $quality_category ?? '')
                    ->setCellValue('Z' . $row, $quality_specific ?? '')
                    ->setCellValue('AA' . $row, $res->quality_detail ?? '')
                    ->setCellValue('AB' . $row, $res->quality_respond ?? '')
                    ->setCellValue('AC' . $row, $probability ?? '')
                    ->setCellValue('AD' . $row, $impact ?? '')
                    ->setCellValue('AE' . $row, $risk_level ?? '')
                    ->setCellValue('AF' . $row, $res->end_date ?? '')
                    ->setCellValue('AG' . $row, $status ?? '')
                    ->setCellValue('AH' . $row, $assign_to ?? '')
                    ->setCellValue('AI' . $row, $res->progress ?? 0)
                    ->setCellValue('AJ' . $row, $res->pic_detail ?? '')
                    ->setCellValue('AK' . $row, $res->employee_detail ?? '');
                $row++;
            }

            // Style the header row
            $sheet->getStyle('A3:AK3')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => Color::COLOR_WHITE],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => '4CAF50',
                    ],
                ],
            ]);

            // Add borders to the data rows
            $sheet->getStyle('A3:AK' . ($row - 1))->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => '000000'],
                    ],
                ],
            ]);

            // Set auto size for columns
            foreach (range('A', 'I') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }
            foreach (range('L', 'X') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }
            $columnIDs = [];
            for ($i = ord('A'); $i <= ord('Z'); $i++) {
                for ($j = ord('A'); $j <= ord('Z'); $j++) {
                    $columnIDs[] = chr($i) . chr($j);
                }
            }

            foreach ($columnIDs as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }
            // Set column K width to 100 and enable text wrap
            $sheet->getColumnDimension('J')->setWidth(60);
            $sheet->getStyle('J')->getAlignment()->setWrapText(true);

            $sheet->getColumnDimension('K')->setWidth(60);
            $sheet->getStyle('K')->getAlignment()->setWrapText(true);

            $sheet->getColumnDimension('Y')->setWidth(60);
            $sheet->getStyle('Y')->getAlignment()->setWrapText(true);

            $sheet->getColumnDimension('Z')->setWidth(60);
            $sheet->getStyle('Z')->getAlignment()->setWrapText(true);

            // Write the file to the browser
            $writer = new Xlsx($spreadsheet);
            $fileName = 'hoc.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');
            $writer->save('php://output');
            return true;
        } catch (\Throwable $th) {
            // Handle the exception here, e.g., log it or return an error message
            dd($th->getMessage());
        }
    }

    private function export_hoc_dept_2($date_from, $date_to, $dept_id)
    {
        try {
            // Create new Spreadsheet object
            $spreadsheet = new Spreadsheet();

            // Set document properties
            $spreadsheet->getProperties()->setCreator('Helpdesk 3')
                ->setLastModifiedBy('Helpdesk 3')
                ->setTitle('Office 2007 XLSX HOC')
                ->setSubject('Office 2007 XLSX HOC')
                ->setDescription('HOC document for Office 2007 XLSX, generated using PHP classes.')
                ->setKeywords('office 2007 openxml php')
                ->setCategory('HOC result file');
            $sheet = $spreadsheet->getActiveSheet();

            // Set the merged header title
            $sheet->mergeCells('A1:AK1');
            $sheet->setCellValue('A1', 'Hazard Observation Card');
            $sheet->mergeCells('A2:AK2');
            $sheet->setCellValue('A2', 'Period: ' . DateTime::createFromFormat('Y-m-d', $date_from)->format('d/m/Y') . ' - ' . DateTime::createFromFormat('Y-m-d', $date_to)->format('d/m/Y'));

            // Style the merged header
            $sheet->getStyle('A1:A2')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 12,
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'FFFF00', // Yellow background
                    ],
                ],
            ]);

            // Add some data
            $sheet->setCellValue('A3', 'Created Date')
                ->setCellValue('B3', 'Email')
                ->setCellValue('C3', 'Lokasi Kerja')
                ->setCellValue('D3', 'Department')
                ->setCellValue('E3', 'Site')
                ->setCellValue('F3', 'Creator Name')
                ->setCellValue('G3', 'Creator NIK')
                ->setCellValue('H3', 'Area yang diamati')
                ->setCellValue('I3', 'Observation Date')
                ->setCellValue('J3', 'Observation Time')
                ->setCellValue('K3', 'Tipe Pelaporan')
                ->setCellValue('L3', 'HSE Category')
                ->setCellValue('M3', 'Deskripsi Tindakan/Kondisi (Aman)')
                ->setCellValue('N3', 'Deskripsi Tindakan/Kondisi (Tidak Aman)')
                ->setCellValue('O3', 'Tindakan/Kondisi')
                ->setCellValue('P3', 'Rincian Tindakan')
                ->setCellValue('Q3', 'Rincian Kondisi')
                ->setCellValue('R3', 'Rincian Tindakan/Kondisi Lainnya')
                ->setCellValue('S3', 'Respon Tindakan/Kondisi')
                ->setCellValue('T3', 'Deskripsi Nearmiss')
                ->setCellValue('U3', 'Pembuatan Laporan')
                ->setCellValue('V3', 'Respon Nearmiss')
                ->setCellValue('W3', 'Report Type (Quality)')
                ->setCellValue('X3', 'Lokasi Spesifik (Quality)')
                ->setCellValue('Y3', 'Room Of Improvement')
                ->setCellValue('Z3', 'Room Of Improvement Detail')
                ->setCellValue('AA3', 'Detail Quality')
                ->setCellValue('AB3', 'Respon Quality')
                ->setCellValue('AC3', 'Probabilitas')
                ->setCellValue('AD3', 'Dampak')
                ->setCellValue('AE3', 'Level Risiko')
                ->setCellValue('AF3', 'Tenggat Waktu')
                ->setCellValue('AG3', 'Status HOC')
                ->setCellValue('AH3', 'PIC QHSE')
                ->setCellValue('AI3', 'Progress')
                ->setCellValue('AJ3', 'Deskripsi Manager')
                ->setCellValue('AK3', 'Deskripsi Karyawan');

            $hoc = Hoc::whereDate('created_at', '>=', $date_from)
                        ->whereDate('created_at', '<=', $date_to)
                        ->where('department_id', $dept_id)
                        ->orderBy('created_at', 'asc')->get();
            // Resolve Ticket
            $get_status = [
                'status_id' => Status::where('name', 'Resolve')->first()->id ?? null,
                // Add other permissions here if needed
            ];
            $row = 4;
            foreach ($hoc as $res) {
                $creator = MasterEmployee::where('nik_karyawan', $res->nik)->first() ?? null;
                $assign_to = MasterEmployee::where('nik_karyawan', $res->assign_to)->first()->nama_karyawan ?? null;
                $type = MasterTipePelaporan::where('id', $res->type)->first()->name ?? null;
                $quality_category = MasterQualityCategory::where('id', $res->quality_category)->first()->name ?? null;
                $hse_category = MasterHseCategory::where('id', $res->obs_action)->first()->name ?? null;
                $quality_specific = MasterQualitySpecific::where('id', $res->quality_specific)->first()->name ?? null;
                $tindakan = MasterTindakan::where('id', $res->tindakan_risk)->first()->tindakan ?? null;
                $kondisi = MasterKondisi::where('id', $res->kondisi_risk)->first()->kondisi ?? null;
                $probability = MasterProbability::where('id', $res->probability)->first()->name ?? null;
                $impact = MasterImpact::where('id', $res->impact)->first()->name ?? null;
                $risk_level = MasterRiskLevel::where('id', $res->risk_level)->first()->name ?? null;
                $status = Status::where('id', $res->status_id)->first()->name ?? null;

                $sheet->setCellValue('A' . $row, $res->created_at)
                    ->setCellValue('B' . $row, $creator->corporate_mail ?? '')
                    ->setCellValue('C' . $row, $creator->lokasi_kerja ?? '')
                    ->setCellValue('D' . $row, $creator->department_name ?? '')
                    ->setCellValue('E' . $row, $res->site_location ?? '')
                    ->setCellValue('F' . $row, $res->created_by ?? '')
                    ->setCellValue('G' . $row, $res->nik ?? '')
                    ->setCellValue('H' . $row, $res->working_area ?? '')
                    ->setCellValue('I' . $row, $res->obs_date ?? '')
                    ->setCellValue('J' . $row, $res->obs_time ?? '')
                    ->setCellValue('K' . $row, $type ?? '')
                    ->setCellValue('L' . $row, $hse_category ?? '')
                    ->setCellValue('M' . $row, $res->safe_detail ?? '')
                    ->setCellValue('N' . $row, $res->unsafe_detail ?? '')
                    ->setCellValue('O' . $row, $res->tindakan_kondisi ?? '')
                    ->setCellValue('P' . $row, $tindakan ?? '')
                    ->setCellValue('Q' . $row, $kondisi ?? '')
                    ->setCellValue('R' . $row, $res->others_risk ?? '')
                    ->setCellValue('S' . $row, $res->unsafe_response ?? '')
                    ->setCellValue('T' . $row, $res->nearmiss_detail ?? '')
                    ->setCellValue('U' . $row, $res->accident_report ?? '')
                    ->setCellValue('V' . $row, $res->nearmiss_response ?? '')
                    ->setCellValue('W' . $row, $res->quality_report_type ?? '')
                    ->setCellValue('X' . $row, $res->spesific_location)
                    ->setCellValue('Y' . $row, $quality_category ?? '')
                    ->setCellValue('Z' . $row, $quality_specific ?? '')
                    ->setCellValue('AA' . $row, $res->quality_detail ?? '')
                    ->setCellValue('AB' . $row, $res->quality_respond ?? '')
                    ->setCellValue('AC' . $row, $probability ?? '')
                    ->setCellValue('AD' . $row, $impact ?? '')
                    ->setCellValue('AE' . $row, $risk_level ?? '')
                    ->setCellValue('AF' . $row, $res->end_date ?? '')
                    ->setCellValue('AG' . $row, $status ?? '')
                    ->setCellValue('AH' . $row, $assign_to ?? '')
                    ->setCellValue('AI' . $row, $res->progress ?? 0)
                    ->setCellValue('AJ' . $row, $res->pic_detail ?? '')
                    ->setCellValue('AK' . $row, $res->employee_detail ?? '');
                $row++;
            }

            // Style the header row
            $sheet->getStyle('A3:AK3')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => Color::COLOR_WHITE],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => '4CAF50',
                    ],
                ],
            ]);

            // Add borders to the data rows
            $sheet->getStyle('A3:AK' . ($row - 1))->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => '000000'],
                    ],
                ],
            ]);

            // Set auto size for columns
            foreach (range('A', 'I') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }
            foreach (range('L', 'X') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }
            $columnIDs = [];
            for ($i = ord('A'); $i <= ord('Z'); $i++) {
                for ($j = ord('A'); $j <= ord('Z'); $j++) {
                    $columnIDs[] = chr($i) . chr($j);
                }
            }

            foreach ($columnIDs as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }
            // Set column K width to 100 and enable text wrap
            $sheet->getColumnDimension('J')->setWidth(60);
            $sheet->getStyle('J')->getAlignment()->setWrapText(true);

            $sheet->getColumnDimension('K')->setWidth(60);
            $sheet->getStyle('K')->getAlignment()->setWrapText(true);

            $sheet->getColumnDimension('Y')->setWidth(60);
            $sheet->getStyle('Y')->getAlignment()->setWrapText(true);

            $sheet->getColumnDimension('Z')->setWidth(60);
            $sheet->getStyle('Z')->getAlignment()->setWrapText(true);

            // Write the file to the browser
            $writer = new Xlsx($spreadsheet);
            $fileName = 'hoc.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');
            $writer->save('php://output');
            return true;
        } catch (\Throwable $th) {
            // Handle the exception here, e.g., log it or return an error message
            dd($th->getMessage());
        }
    }

    // Export Asset Master
    public function export_asset_master() 
    {
        $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
        if (auth()->user()->hasRole('Financial Controller')){
            $this->export_asset_master_financial_controller();      // check role Financial Controller first
        } else if ($employee->department_hris_id == 16) {
            $this->export_asset_master_mdc();
        } else if ($employee->department_hris_id == 3) {
            $this->export_asset_master_ict();
        }
    }

    private function export_asset_master_mdc()
    {
        try {
            // Create new Spreadsheet object
            $spreadsheet = new Spreadsheet();

            // Set document properties
            $spreadsheet->getProperties()->setCreator('Helpdesk 3')
                ->setLastModifiedBy('Helpdesk 3')
                ->setTitle('Office 2007 XLSX Master Assets')
                ->setSubject('Office 2007 XLSX Master Assets')
                ->setDescription('Master Assets document for Office 2007 XLSX, generated using PHP classes.')
                ->setKeywords('office 2007 openxml php')
                ->setCategory('Master Assets result file');
            $sheet = $spreadsheet->getActiveSheet();

            // Add some data
            $sheet->setCellValue('A1', 'Fix Asset Number')
                ->setCellValue('B1', 'Asset Name')
                ->setCellValue('D1', 'Merk')
                ->setCellValue('C1', 'Type')
                ->setCellValue('E1', 'Serial Number')
                ->setCellValue('F1', 'Location')
                ->setCellValue('G1', 'Status')
                ->setCellValue('H1', 'Invetory Number')
                ->setCellValue('I1', 'Purchase Date')
                ->setCellValue('J1', 'Need Calibration')
                ->setCellValue('K1', 'Last Calibration')
                ->setCellValue('L1', 'Next Calibration')
                ->setCellValue('M1', 'Sertificate Number')
                ->setCellValue('N1', 'Warranty Period (month)')
                ->setCellValue('O1', 'Warranty Start Date')
                ->setCellValue('P1', 'Warranty End Date')
                ->setCellValue('Q1', 'Supplier Name');

            $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
            $data = FixAssetsMaster::where('asset_department_id', $employee->department_hris_id)->orderBy('fix_asset_number', 'asc')->get();
            $row = 2;
            foreach ($data as $res) {
                $purchase_date = Carbon::parse($res->purchase_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y') ?? '';
                $last_calibration_date = Carbon::parse($res->last_calibration_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y') ?? '';
                $next_calibration_date = Carbon::parse($res->next_calibration_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y') ?? '';
                $warranty_start_date = Carbon::parse($res->warranty_start_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y') ?? '';
                $warranty_end_date = Carbon::parse($res->warranty_end_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y') ?? '';

                $sheet->setCellValue('A' . $row, $res->fix_asset_number)
                    ->setCellValue('B' . $row, $res->fix_asset_name)
                    ->setCellValue('C' . $row, $res->merk)
                    ->setCellValue('D' . $row, $res->type)
                    ->setCellValue('E' . $row, $res->serial_number)
                    ->setCellValue('F' . $row, SAPWarehouse::where('WhsCode', $res->warehouse_code)->first()->WhsName ?? '-')
                    ->setCellValue('G' . $row, $res->asset_status)
                    ->setCellValue('H' . $row, $res->inventory_number)
                    ->setCellValue('I' . $row, $purchase_date)
                    ->setCellValue('J' . $row, $res->calibration)
                    ->setCellValue('K' . $row, $last_calibration_date)
                    ->setCellValue('L' . $row, $next_calibration_date)
                    ->setCellValue('M' . $row, $res->last_certificate_no)
                    ->setCellValue('N' . $row, $res->warranty_period)
                    ->setCellValue('O' . $row, $warranty_start_date)
                    ->setCellValue('P' . $row, $warranty_end_date)
                    ->setCellValue('Q' . $row, $res->supplier_name);
                $row++;
            }

            // Style the header row
            $sheet->getStyle('A1:Q1')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => Color::COLOR_WHITE],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => '4CAF50',
                    ],
                ],
            ]);

            // Add borders to the data rows
            $sheet->getStyle('A1:Q' . ($row - 1))->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => '000000'],
                    ],
                ],
            ]);

            // Set auto size for columns
            foreach (range('A', 'Q') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }

            // Write the file to the browser
            $writer = new Xlsx($spreadsheet);
            $fileName = 'master assets.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');
            $writer->save('php://output');
            exit;
        } catch (\Throwable $th) {
            return redirect()->route('master.assets.index')
                    ->with('error','Error during export excel: '.$th->getMessage());
        }
    }

    private function export_asset_master_ict()
    {
        try {
            // Create new Spreadsheet object
            $spreadsheet = new Spreadsheet();

            // Set document properties
            $spreadsheet->getProperties()->setCreator('Helpdesk 3')
                ->setLastModifiedBy('Helpdesk 3')
                ->setTitle('Office 2007 XLSX Master Assets')
                ->setSubject('Office 2007 XLSX Master Assets')
                ->setDescription('Master Assets document for Office 2007 XLSX, generated using PHP classes.')
                ->setKeywords('office 2007 openxml php')
                ->setCategory('Master Assets result file');
            $sheet = $spreadsheet->getActiveSheet();

            // Add some data
            $sheet->setCellValue('A1', 'Fix Asset Number')
                ->setCellValue('B1', 'Asset Name')
                ->setCellValue('C1', 'Asset Category')
                ->setCellValue('D1', 'Merk')
                ->setCellValue('E1', 'Type')
                ->setCellValue('F1', 'Serial Number')
                ->setCellValue('G1', 'Service Tag')
                ->setCellValue('H1', 'Hostname')
                ->setCellValue('I1', 'Location')
                ->setCellValue('J1', 'Site Name')
                ->setCellValue('K1', 'Status')
                ->setCellValue('L1', 'Invetory Number')
                ->setCellValue('M1', 'Purchase Date')
                ->setCellValue('N1', 'Processor Name')
                ->setCellValue('O1', 'RAM')
                ->setCellValue('P1', 'OS Name')
                ->setCellValue('Q1', 'OS Version')
                ->setCellValue('R1', 'Warranty Period (month)')
                ->setCellValue('S1', 'Warranty Start Date')
                ->setCellValue('T1', 'Warranty End Date')
                ->setCellValue('U1', 'Supplier Name')
                ->setCellValue('V1', 'Handover Status')
                ->setCellValue('W1', 'Handover Form Number')
                ->setCellValue('X1', 'Recipient User')
                ->setCellValue('Y1', 'Completeness Count');

            $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
            $data = FixAssetsMaster::where('asset_department_id', $employee->department_hris_id)->orderBy('fix_asset_number', 'asc')->get();
            $row = 2;
            foreach ($data as $res) {
                $purchase_date = Carbon::parse($res->purchase_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y') ?? '';
                $warranty_start_date = Carbon::parse($res->warranty_start_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y') ?? '';
                $warranty_end_date = Carbon::parse($res->warranty_end_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y') ?? '';

                // Serah Terima
                $status_serah_terima = null;
                $no_serah_terima = null;
                $user_penerima = null;
                $count = 0;
                if ($res->asset_department_id == 3) {
                    $cek_handover = AssetHandoverDetail::where('asset_id', $res->id)
                        ->whereIn('ownership_status', ['WAITING', 'ACTIVE'])
                        ->first();

                        $status = 'No';
                        $no_form = null;
                        $nama_user = null;
                    if ($cek_handover) {
                        $status = 'Yes';
                        $no_form = $cek_handover->form_number ?? null;
                        $nama_user = $cek_handover->own_by ?? null;
                    }
                    $status_serah_terima = $status;
                    $no_serah_terima = $no_form;
                    $user_penerima = $nama_user;

                    $cek_completeness = FixAssetMasterAcc::where('asset_id', $res->id)
                        ->count('id');
                    $count = $cek_completeness;
                }

                // Serah Terima
                $status_serah_terima = null;
                $no_serah_terima = null;
                $user_penerima = null;
                $count = 0;
                if ($res->asset_department_id == 3) {
                    $cek_handover = AssetHandoverDetail::where('asset_id', $res->id)
                        ->whereIn('ownership_status', ['WAITING', 'ACTIVE'])
                        ->first();

                        $status = 'No';
                        $no_form = null;
                        $nama_user = null;
                    if ($cek_handover) {
                        $status = 'Yes';
                        $no_form = $cek_handover->form_number ?? null;
                        $nama_user = $cek_handover->own_by ?? null;
                    }
                    $status_serah_terima = $status;
                    $no_serah_terima = $no_form;
                    $user_penerima = $nama_user;

                    $cek_completeness = FixAssetMasterAcc::where('asset_id', $res->id)
                        ->count('id');
                    $count = $cek_completeness;
                }

                $sheet->setCellValue('A' . $row, $res->fix_asset_number)
                    ->setCellValue('B' . $row, $res->fix_asset_name)
                    ->setCellValue('C' . $row, $res->category_item_name)
                    ->setCellValue('D' . $row, $res->merk)
                    ->setCellValue('E' . $row, $res->type)
                    ->setCellValue('F' . $row, $res->serial_number)
                    ->setCellValue('G' . $row, $res->service_tag)
                    ->setCellValue('H' . $row, $res->hostname)
                    ->setCellValue('I' . $row, LokasiKerja::where('hris_id', $res->asset_location_id)->first()->nama_lokasi ?? '-')
                    ->setCellValue('J' . $row, SAPProjectCode::where('PrjCode', $res->project_code)->first()->PrjName ?? '-')
                    ->setCellValue('K' . $row, $res->asset_status)
                    ->setCellValue('L' . $row, $res->inventory_number)
                    ->setCellValue('M' . $row, $purchase_date)
                    ->setCellValue('N' . $row, $res->processor_name)
                    ->setCellValue('O' . $row, $res->ram)
                    ->setCellValue('P' . $row, $res->os_name)
                    ->setCellValue('Q' . $row, $res->os_version)
                    ->setCellValue('R' . $row, $res->warranty_period)
                    ->setCellValue('S' . $row, $warranty_start_date)
                    ->setCellValue('T' . $row, $warranty_end_date)
                    ->setCellValue('U' . $row, $res->supplier_name)
                    ->setCellValue('V' . $row, $status_serah_terima)
                    ->setCellValue('W' . $row, $no_serah_terima)
                    ->setCellValue('X' . $row, $user_penerima)
                    ->setCellValue('Y' . $row, $count);
                $row++;
            }

            // Style the header row
            $sheet->getStyle('A1:Y1')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => Color::COLOR_WHITE],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => '4CAF50',
                    ],
                ],
            ]);

            // Add borders to the data rows
            $sheet->getStyle('A1:Y' . ($row - 1))->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => '000000'],
                    ],
                ],
            ]);

            // Set auto size for columns
            foreach (range('A', 'Y') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }

            // Write the file to the browser
            $writer = new Xlsx($spreadsheet);
            $fileName = 'master assets.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');
            $writer->save('php://output');
            exit;
        } catch (\Throwable $th) {
            return redirect()->route('master.assets.index')
                    ->with('error','Error during export excel: '.$th->getMessage());
        }
    }

    private function export_asset_master_financial_controller()
    {
        try {
            // Create new Spreadsheet object
            $spreadsheet = new Spreadsheet();

            // Set document properties
            $spreadsheet->getProperties()->setCreator('Helpdesk 3')
                ->setLastModifiedBy('Helpdesk 3')
                ->setTitle('Office 2007 XLSX Master Assets')
                ->setSubject('Office 2007 XLSX Master Assets')
                ->setDescription('Master Assets document for Office 2007 XLSX, generated using PHP classes.')
                ->setKeywords('office 2007 openxml php')
                ->setCategory('Master Assets result file');
            $sheet = $spreadsheet->getActiveSheet();

            // Add some data
            $sheet->setCellValue('A1', 'Fix Asset Number')
                ->setCellValue('B1', 'Asset Name')
                ->setCellValue('C1', 'Asset Department')
                ->setCellValue('D1', 'Asset Category')
                ->setCellValue('E1', 'Merk')
                ->setCellValue('F1', 'Type')
                ->setCellValue('G1', 'Serial Number')
                ->setCellValue('H1', 'Service Tag')
                ->setCellValue('I1', 'Hostname')
                ->setCellValue('J1', 'Location')
                ->setCellValue('K1', 'Site Name')
                ->setCellValue('L1', 'Status')
                ->setCellValue('M1', 'Invetory Number')
                ->setCellValue('N1', 'Purchase Date')
                ->setCellValue('O1', 'Need Calibration')
                ->setCellValue('P1', 'Last Calibration')
                ->setCellValue('Q1', 'Next Calibration')
                ->setCellValue('R1', 'Sertificate Number')
                ->setCellValue('S1', 'Processor Name')
                ->setCellValue('T1', 'RAM')
                ->setCellValue('U1', 'OS Name')
                ->setCellValue('V1', 'OS Version')
                ->setCellValue('W1', 'Warranty Period (month)')
                ->setCellValue('X1', 'Warranty Start Date')
                ->setCellValue('Y1', 'Warranty End Date')
                ->setCellValue('Z1', 'Supplier Name');

            $data = FixAssetsMaster::query()->orderBy('fix_asset_number', 'asc')->get();
            $row = 2;
            foreach ($data as $res) {
                $purchase_date = Carbon::parse($res->purchase_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y') ?? '';
                $warranty_start_date = Carbon::parse($res->warranty_start_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y') ?? '';
                $warranty_end_date = Carbon::parse($res->warranty_end_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y') ?? '';

                $sheet->setCellValue('A' . $row, $res->fix_asset_number)
                    ->setCellValue('B' . $row, $res->fix_asset_name)
                    ->setCellValue('C' . $row, $res->asset_department_name)
                    ->setCellValue('D' . $row, $res->category_item_name)
                    ->setCellValue('E' . $row, $res->merk)
                    ->setCellValue('F' . $row, $res->type)
                    ->setCellValue('G' . $row, $res->serial_number)
                    ->setCellValue('H' . $row, $res->service_tag)
                    ->setCellValue('I' . $row, $res->hostname)
                    ->setCellValue('J' . $row, LokasiKerja::where('hris_id', $res->asset_location_id)->first()->nama_lokasi ?? '-')
                    ->setCellValue('K' . $row, SAPProjectCode::where('PrjCode', $res->project_code)->first()->PrjName ?? '-')
                    ->setCellValue('L' . $row, $res->asset_status)
                    ->setCellValue('M' . $row, $res->inventory_number)
                    ->setCellValue('N' . $row, $purchase_date)
                    ->setCellValue('O' . $row, $res->calibration)
                    ->setCellValue('P' . $row, $res->last_calibration_date)
                    ->setCellValue('Q' . $row, $res->next_calibration_date)
                    ->setCellValue('R' . $row, $res->last_certificate_no)
                    ->setCellValue('S' . $row, $res->processor_name)
                    ->setCellValue('T' . $row, $res->ram)
                    ->setCellValue('U' . $row, $res->os_name)
                    ->setCellValue('V' . $row, $res->os_version)
                    ->setCellValue('W' . $row, $res->warranty_period)
                    ->setCellValue('X' . $row, $warranty_start_date)
                    ->setCellValue('Y' . $row, $warranty_end_date)
                    ->setCellValue('Z' . $row, $res->supplier_name);
                $row++;
            }

            // Style the header row
            $sheet->getStyle('A1:Z1')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => Color::COLOR_WHITE],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => '4CAF50',
                    ],
                ],
            ]);

            // Add borders to the data rows
            $sheet->getStyle('A1:Z' . ($row - 1))->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => '000000'],
                    ],
                ],
            ]);

            // Set auto size for columns
            foreach (range('A', 'Z') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }

            // Write the file to the browser
            $writer = new Xlsx($spreadsheet);
            $fileName = 'master assets.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');
            $writer->save('php://output');
            exit;
        } catch (\Throwable $th) {
            return redirect()->route('master.assets.index')
                    ->with('error','Error during export excel: '.$th->getMessage());
        }
    }
    
    private function export_ticket_ict($date_from, $date_to, $request)
    {
        try {
            // Create new Spreadsheet object
            $spreadsheet = new Spreadsheet();

            // Set document properties
            $spreadsheet->getProperties()->setCreator('Helpdesk 3')
                ->setLastModifiedBy('Helpdesk 3')
                ->setTitle('Office 2007 XLSX ICT Ticket')
                ->setSubject('Office 2007 XLSX ICT Ticket')
                ->setDescription('ICT Ticket document for Office 2007 XLSX, generated using PHP classes.')
                ->setKeywords('office 2007 openxml php')
                ->setCategory('ICT Ticket result file');
            $sheet = $spreadsheet->getActiveSheet();

            // Set the merged header title
            $sheet->mergeCells('A1:V1');
            $sheet->setCellValue('A1', 'Ticket ICT');
            $sheet->mergeCells('A2:V2');
            $sheet->setCellValue('A2', 'Period: ' . DateTime::createFromFormat('Y-m-d', $date_from)->format('d/m/Y') . ' - ' . DateTime::createFromFormat('Y-m-d', $date_to)->format('d/m/Y'));

            // Style the merged header
            $sheet->getStyle('A1:A2')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 12,
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'FFFF00', // Yellow background
                    ],
                ],
            ]);

            // Add some data
            $sheet->setCellValue('A3', 'Ticket Number')
                ->setCellValue('B3', 'Requestor')
                ->setCellValue('C3', 'Department')
                ->setCellValue('D3', 'Assign to')
                ->setCellValue('E3', 'Ticket Type')
                ->setCellValue('F3', 'Severity')
                ->setCellValue('G3', 'Category')
                ->setCellValue('H3', 'Subcategory')
                ->setCellValue('I3', 'Case')
                ->setCellValue('J3', 'Subject Ticket')
                ->setCellValue('K3', 'Description Ticket')
                ->setCellValue('L3', 'Create Date')
                ->setCellValue('M3', 'Ticket Status')
                ->setCellValue('N3', 'Assign By')
                ->setCellValue('O3', 'Assign Date')
                ->setCellValue('P3', 'End Date')
                ->setCellValue('Q3', 'Response Date')
                ->setCellValue('R3', 'Response Status')
                ->setCellValue('S3', 'Hold Time')
                ->setCellValue('T3', 'Resume Time')
                ->setCellValue('U3', 'Resolve Date')
                ->setCellValue('V3', 'Resolve Status')
                ->setCellValue('W3', 'Keterangan Employee');

            $ticket = TicketICT::whereDate('created_at', '>=', $date_from)
                                ->whereDate('created_at', '<=', $date_to);

            $status_id = $request->input('status_id');
            $exportType = $request->input('export_type');
                                
            if ($exportType === 'by_status' && !empty($status_id)) {
                if (is_array($status_id)) {
                    $status_ids = Status::whereIn('name', $status_id)->pluck('id')->toArray();
                    $ticket->whereIn('status_id', $status_ids);
                } elseif ($status_id === 'open') {
                    $openStatusIds = Status::whereIn('name', ['Waiting', 'Assign', 'On Progress', 'Clarify', 'Clarified', 'Re-Open', 'Hold', 'Transfer'])->pluck('id')->toArray();
                    $ticket->whereIn('status_id', $openStatusIds);
                } elseif ($status_id === 'closed') {
                    $closedStatusIds = Status::whereIn('name', ['Resolve', 'Closed', 'Rejected'])->pluck('id')->toArray();
                    $ticket->whereIn('status_id', $closedStatusIds);
                }
            }
                                
            $ticket = $ticket->orderBy('created_at', 'asc')->get();
            // Resolve Ticket
            $get_status = [
                'status_id' => Status::where('name', 'Resolve')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            $row = 4;
            foreach ($ticket as $res) {
                $user = User::where('nik', $res->assign_to)->first();
                $creation_time_ticket = $res->created_at ? Carbon::parse($res->created_at)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') : '';
                $assign_time = $res->assign_time ? Carbon::parse($res->assign_time)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') : '';
                $response_date = $res->response_date ? Carbon::parse($res->response_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') : '';
                $end_time_ticket = $res->end_time ? Carbon::parse($res->end_time)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') : '';
                $hold_time_ticket = $res->hold_time ? Carbon::parse($res->hold_time)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') : '';
                $resume_time_ticket = $res->resume_time ? Carbon::parse($res->resume_time)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') : '';
                if($res->status_id == 11){
                    $descriptionkaryawan = HistoryTicketICT::where('ticket_id', $res->id)->where('status_id', 11)->pluck('description')->implode(', ');
                } else {
                    $descriptionkaryawan = HistoryTicketICT::where('ticket_id', $res->id)->where('creator_id', $user->id)->pluck('description')->implode(', ');
                }
                $resolve_date = $res->resolve_date ? Carbon::parse($res->resolve_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') : '';

                $sheet->setCellValue('A' . $row, $res->ticket_number)
                    ->setCellValue('B' . $row, $res->creator_name)
                    ->setCellValue('C' . $row, MasterDepartment::where('hris_id', $res->creator_dept)->first()->nama_departemen)
                    ->setCellValue('D' . $row, MasterEmployee::where('nik_karyawan', $res->assign_to)->first()->nama_karyawan ?? '')
                    ->setCellValue('E' . $row, $res->ticket_type)
                    ->setCellValue('F' . $row, ICTSeverity::where('id', $res->ict_severity_id)->first()->name ?? '')
                    ->setCellValue('G' . $row, ICTCategory::where('id', $res->category_id)->first()->name ?? '')
                    ->setCellValue('H' . $row, ICTSubcategory::where('id', $res->subcategory_id)->first()->name ?? '')
                    ->setCellValue('I' . $row, ICTCases::where('id', $res->case_id)->first()->name ?? '')
                    ->setCellValue('J' . $row, $res->subject)
                    ->setCellValue('K' . $row, $res->description)
                    ->setCellValue('L' . $row, $creation_time_ticket)
                    ->setCellValue('M' . $row, Status::where('id', $res->status_id)->first()->name ?? '')
                    ->setCellValue('N' . $row, MasterEmployee::where('nik_karyawan', $res->assign_by)->first()->nama_karyawan ?? '')
                    ->setCellValue('O' . $row, $assign_time)
                    ->setCellValue('P' . $row, $end_time_ticket)
                    ->setCellValue('Q' . $row, $response_date)
                    ->setCellValue('R' . $row, $res->status_response)
                    ->setCellValue('S' . $row, $hold_time_ticket)
                    ->setCellValue('T' . $row, $resume_time_ticket)
                    ->setCellValue('U' . $row, $resolve_date)
                    ->setCellValue('V' . $row, $res->status_resolve)
                    ->setCellValue('W' . $row, $descriptionkaryawan);
                $row++;
            }

            $sheet->getStyle('K4:W' . ($row - 1))->getAlignment()->setWrapText(true);
            $sheet->getStyle('W4:W' . ($row - 1))->getAlignment()->setWrapText(true);
            $sheet->getColumnDimension('J')->setWidth(50);
            $sheet->getColumnDimension('K')->setWidth(50);

            // Style the header row
            $sheet->getStyle('A3:W3')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => Color::COLOR_WHITE],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => '4CAF50',
                    ],
                ],
            ]);

            // Add borders to the data rows
            $sheet->getStyle('A3:W' . ($row - 1))->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => '000000'],
                    ],
                ],
            ]);

            // Set auto size for columns
            foreach (range('A', 'I') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }
            foreach (range('L', 'Z') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }
            $columnIDs = [];
            for ($i = ord('A'); $i <= ord('Z'); $i++) {
                for ($j = ord('C'); $j <= ord('Z'); $j++) {
                    $columnIDs[] = chr($i) . chr($j);
                }
            }

            foreach ($columnIDs as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }

            // Write the file to the browser
            $writer = new Xlsx($spreadsheet);
            $fileName = 'ticket ict.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');
            $writer->save('php://output');
            return true;
        } catch (\Throwable $th) {
            // Handle the exception here, e.g., log it or return an error message
            dd($th->getMessage());
        }
    }

    // Function to convert date from mm/dd/yyyy to yyyy-mm-dd
    function convertDate($dateStr) {
        $date = DateTime::createFromFormat('m/d/Y', $dateStr);
        return $date->format('Y-m-d');
    }
}
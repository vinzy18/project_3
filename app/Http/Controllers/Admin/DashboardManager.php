<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use DateTime;

use App\Models\TicketMDC;
use App\Models\Status;
use App\Models\Category;
use App\Models\Lokasi;
use App\Models\CaseModel;
use App\Models\MasterSeverity;
use App\Models\MasterAsset;
use App\Models\TiketMDCAttachment;
use App\Models\HistoryTicket;
use App\Models\JobMailer;
use App\Models\ServiceReportMDC;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use Spatie\Permission\Models\Permission;

class DashboardManager extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_mdc_dashboard_manager'], ['only' => ['index', 'filterData', 'data_tiket_bulanan']]);
    }
        
    public function index()
    {
        // Header Menu
        $status_ticket = [
            'waiting' => Status::where('name', 'Waiting')->first()->id ?? null,
            'clarify' => Status::where('name', 'Clarify')->first()->id ?? null,
            'resolve' => Status::where('name', 'Resolve')->first()->id ?? null,
            'close' => Status::where('name', 'Closed')->first()->id ?? null,
            // Add other permissions here if needed
        ];

        // For previous month
        $today = Carbon::today();

        // Calculate the start and end of the previous month
        $previousMonthStart = $today->subMonth()->startOfMonth()->toDateTimeString();
        $previousMonthEnd = $today->endOfMonth()->toDateTimeString();

        // Calculate the start and end of the current month
        $currentMonthStart = Carbon::now()->startOfMonth()->toDateTimeString();
        $currentMonthEnd = Carbon::now()->endOfMonth()->toDateTimeString();

        // Count tickets from the previous month
        $ticketCountPreviousMonth = TicketMDC::whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])
            ->count();

        // Count tickets from the current month
        $ticketCountCurrentMonth = TicketMDC::whereBetween('created_at', [$currentMonthStart, $currentMonthEnd])
            ->count();

        // Calculate the percentage change
        if ($ticketCountPreviousMonth != 0) {
            $percentageChange = (($ticketCountCurrentMonth - $ticketCountPreviousMonth) / $ticketCountPreviousMonth) * 100;
        } else {
            if ($ticketCountCurrentMonth > 0) {
                $percentageChange = 100; // If there were no tickets last month but there are tickets this month
            } else {
                $percentageChange = 0; // If there were no tickets last month and no tickets this month
            }
        }
        $percentageChangeFormatted = number_format($percentageChange, 2);

        // Percentage Close Ticket
        $ticket_all = TicketMDC::whereNotIn('status_id', [11, 12])->count();
        $ticket_close = TicketMDC::whereIn('status_id', [6, 7])->count();
        if ($ticket_all > 0) {
            $percentageClosed = number_format(($ticket_close / $ticket_all) * 100, 2);
        } else {
            $percentageClosed = 0; // or handle it differently, e.g., set to 'N/A'
        }

        $data = [
            "title" => "Manager Dashboard",
            "ticket_all" => $ticket_all,
            "percentage" => $percentageChangeFormatted,
            "ticket_clarify" => TicketMDC::where([['status_id', $status_ticket['clarify']]])->count(),
            "ticket_resolve" => TicketMDC::where([['status_id', $status_ticket['resolve']]])->count(),
            "ticket_pending" => TicketMDC::whereNotIn('status_id', [6, 7, 11, 12])->count(),
            "ticket_close" => $ticket_close,
            "percentage_close" => $percentageClosed,
        ];
        return view('backend.dashboard_manager_mdc', compact('data'));
    }
    
    public function filterData(Request $request)
    {
        $year = $request->input('tahun');

        $output = array();
        try {
            // Grafik Bulan Tahun
            $monthly_data = array();
            for ($i = 1; $i <= 12; $i++) {
                $bulan = str_pad($i, 2, "0", STR_PAD_LEFT); // Pad month with leading zero if needed
                $monthly_data[] = [
                    'bulan' => date('M', mktime(0, 0, 0, $i, 1)),
                    'ticket_all' => $this->data_tiket_bulanan('all', $bulan, $year),
                    'ticket_closed' => $this->data_tiket_bulanan('close', $bulan, $year)
                ];
            }
            $monthly = [
                'data' => $monthly_data,
            ];

            // Grafik Category
            $category_data = Category::all()->pluck('name');
            $data_category = DB::select("SELECT
                                            c.name AS category_name,
                                            (SELECT COUNT(id) FROM ticket_mdc WHERE category_id = c.id AND status_id NOT IN (11,12) AND EXTRACT(YEAR FROM created_at) = :year) AS count_ticket,
                                            (SELECT COUNT(id) FROM ticket_mdc WHERE category_id = c.id AND status_id = (SELECT id FROM status WHERE name = 'Closed') AND EXTRACT(YEAR FROM created_at) = :year) AS count_close
                                        FROM category AS c", ['year' => $year]);
            $category = [
                'list_category' => $category_data,
                'data' => $data_category,
            ];

            // Grafik Department
            $dept_filter = [6, 2, 9, 18, 11, 25, 16]; // Example array of IDs
            $department_data = MasterDepartment::whereIn('hris_id', $dept_filter)->pluck('nama_departemen');
            $data_department = DB::select("SELECT
                                            md.nama_departemen AS department_name,
                                            (SELECT COUNT(id) FROM ticket_mdc WHERE department_id = md.hris_id AND status_id NOT IN (11,12) AND EXTRACT(YEAR FROM created_at) = :year) AS count_ticket,
                                            (SELECT COUNT(id) FROM ticket_mdc WHERE department_id = md.hris_id AND status_id = (SELECT id FROM status WHERE name = 'Closed') AND EXTRACT(YEAR FROM created_at) = :year) AS count_close
                                        FROM master_departments AS md WHERE md.hris_id IN (6, 2, 9, 18, 11, 25, 16)", ['year' => $year]);
            $department = [
                'list_department' => $department_data,
                'data' => $data_department,
            ];

            $data = [
                'error' => false,
                'message' => 'Data successfully filtered.',
                'category' => $category,
                'department' => $department,
                'monthly' => $monthly
            ];

            return $data;
        } catch (\Throwable $th) {
            $data = [
                'error' => true,
                'message' => 'Error filtering ticket: ' . $th->getMessage()
            ];
            return $data;
        }
    }

    private function data_tiket_bulanan($type, $bulan, $tahun)
    {
        try {
            if ($type == 'close') {
                $data = DB::select("
                SELECT COUNT(t.id) as jumlah
                FROM ticket_mdc t
                JOIN status s ON t.status_id = s.id
                WHERE EXTRACT(YEAR FROM t.created_at) = :year 
                AND EXTRACT(MONTH FROM t.created_at) = :month 
                AND s.name = 'Closed'
                ", ['year' => $tahun, 'month' => $bulan]);
            } else {
                $data = DB::select("SELECT COUNT(id) as jumlah FROM ticket_mdc WHERE EXTRACT(YEAR FROM created_at) = :year AND status_id NOT IN (11,12) AND EXTRACT(MONTH FROM created_at) = :month", ['year' => $tahun, 'month' => $bulan]);
            }
            return $data[0]->jumlah;
        } catch (\Throwable $th) {
            // Handle the exception here, e.g., log it or return an error message
            return 0;
        }
    }
}
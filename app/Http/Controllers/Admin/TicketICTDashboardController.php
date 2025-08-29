<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\ICTCategory;
use App\Models\TicketICT;
use App\Models\Status;
use Carbon\Carbon;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\DB;
use App\Models\HRIS\MasterDepartment;

class TicketICTDashboardController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_ticket_ict_dashboard'], ['only' => ['index', 'indexData']]);
    }

    public function index()
    {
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
        $ticketCountPreviousMonth = TicketICT::whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])
            ->count();

        // Count tickets from the current month
        $ticketCountCurrentMonth = TicketICT::whereBetween('created_at', [$currentMonthStart, $currentMonthEnd])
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
        $ticket_all = TicketICT::whereNotIn('status_id', [11, 12])->count();
        $ticket_close = TicketICT::whereIn('status_id', [6, 7])->count();
        if ($ticket_all > 0) {
            $percentageClosed = number_format(($ticket_close / $ticket_all) * 100, 2);
        } else {
            $percentageClosed = 0; // or handle it differently, e.g., set to 'N/A'
        }

        $data = [
            "title" => "Ticket ICT Dashboard",
            "ticket_all" => $ticket_all,
            "percentage" => $percentageChangeFormatted,
            "ticket_clarify" => TicketICT::where([['status_id', $status_ticket['clarify']]])->count(),
            "ticket_resolve" => TicketICT::where([['status_id', $status_ticket['resolve']]])->count(),
            "ticket_pending" => TicketICT::whereNotIn('status_id', [6, 7, 11, 12])->count(),
            "ticket_close" => $ticket_close,
            "percentage_close" => $percentageClosed,
        ];
        return view('backend.dashboard_ticket_ict', compact('data'));
    }

    public function indexData()
    {

    }

    public function filterDataTicket(Request $request)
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
                    'ticket_all' => $this->data_ict('all', $bulan, $year),
                    'ticket_closed' => $this->data_ict('close', $bulan, $year)
                ];
            }
            $monthly = [
                'data' => $monthly_data,
            ];

            // Grafik Category
            $category_data = ICTCategory::all()->pluck('name');
            $data_category = DB::select("SELECT
                                            c.name AS category_name,
                                            (SELECT COUNT(id) FROM ticket_ict WHERE category_id = c.id AND status_id NOT IN (11,12) AND EXTRACT(YEAR FROM created_at) = :year) AS count_ticket,
                                            (SELECT COUNT(id) FROM ticket_ict WHERE category_id = c.id AND status_id = (SELECT id FROM status WHERE name = 'Closed') AND EXTRACT(YEAR FROM created_at) = :year) AS count_close
                                        FROM category AS c", ['year' => $year]);
            $category = [
                'list_category' => $category_data,
                'data' => $data_category,
            ];

            $data = [
                'error' => false,
                'message' => 'Data successfully filtered.',
                'category' => $category,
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

    private function data_ict($type, $bulan, $tahun)
    {
        try {
            if ($type == 'close') {
                $data = DB::select("
                SELECT COUNT(t.id) as jumlah
                FROM ticket_ict t
                JOIN status s ON t.status_id = s.id
                WHERE EXTRACT(YEAR FROM t.created_at) = :year 
                AND EXTRACT(MONTH FROM t.created_at) = :month 
                AND (s.name = 'Resolve' OR s.name = 'Closed')
                ", ['year' => $tahun, 'month' => $bulan]);
            } else {
                $data = DB::select("SELECT COUNT(id) as jumlah FROM ticket_ict WHERE EXTRACT(YEAR FROM created_at) = :year AND status_id NOT IN (11,12) AND EXTRACT(MONTH FROM created_at) = :month", ['year' => $tahun, 'month' => $bulan]);
            }
            return $data[0]->jumlah;
        } catch (\Throwable $th) {
            // Handle the exception here, e.g., log it or return an error message
            return 0;
        }
    }
}

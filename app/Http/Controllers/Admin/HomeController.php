<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DateTime;

use App\Models\User;
use App\Models\HRIS\MasterEmployee;
use App\Models\TicketMDC;
use App\Models\Status;

class HomeController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_dashboard'], ['only' => ['index', 'filterData']]);
    }

    public function index()
    {
        // Header Menu
        $status_ticket = [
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
        $ticketCountPreviousMonth = TicketMDC::where('from', auth()->user()->nik)
            ->whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])
            ->count();

        // Count tickets from the current month
        $ticketCountCurrentMonth = TicketMDC::where('from', auth()->user()->nik)
            ->whereBetween('created_at', [$currentMonthStart, $currentMonthEnd])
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

        $data = [
            "title" => "Employee Dashboard",
            "ticket_all" => TicketMDC::where('from', auth()->user()->nik)->whereNotIn('status_id', [11, 12])->count(),
            "percentage" => $percentageChangeFormatted,
            "ticket_clarify" => TicketMDC::where([['from', auth()->user()->nik],['status_id', $status_ticket['clarify']]])->count(),
            "ticket_resolve" => TicketMDC::where([['from', auth()->user()->nik],['status_id', $status_ticket['resolve']]])->count(),
            "ticket_close" => TicketMDC::where([['from', auth()->user()->nik],['status_id', $status_ticket['close']]])->count(),
        ];
        return view('backend.dashboard', compact('data'));
    }

    public function filterData(Request $request)
    {
        
    }
}
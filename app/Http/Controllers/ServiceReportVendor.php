<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;
use PDF; // Import the facade

use App\Models\User;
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

class ServiceReportVendor extends Controller
{
    public function index($ticket_id)
    {
        try {
            $decryptedAppointmentID = decrypt($ticket_id);
        } catch (\Exception $e) {
            return back();
        }

        $ticket = TicketMDC::find($decryptedAppointmentID);

        $data = [
            "ticket" => $ticket,
            "service_report" => ServiceReportMDC::where('ticket_id', $ticket->id)->first(),
        ];
        return view('vendor.service_request', compact('data'));
    }

    public function print($id)
    {
        try {
            $decryptedAppointmentID = decrypt($id);
        } catch (\Exception $e) {
            return back();
        }

        $ticket = TicketMDC::find($decryptedAppointmentID);

        $data = [
            "title" => "Ticket User",
            "ticket" => $ticket,
            "employee" => MasterEmployee::where('nik_karyawan', $ticket->from)->get(),
            "severity" => MasterSeverity::find($ticket->severity_id),
            "departmet" => MasterDepartment::find($ticket->department_id),
            "category" => Category::find($ticket->category_id),
            "lokasi" => Lokasi::find($ticket->lokasi_id),
            "case" => CaseModel::find($ticket->case_id),
            "asset" => MasterAsset::find($ticket->id_alat),
            "status" => Status::find($ticket->status_id),
            "history" => HistoryTicket::where('ticket_id', $ticket->id)->orderBy('id', 'desc')->get(),
            "attachment" => TiketMDCAttachment::where('ticket_id', $ticket->id)->get(),
            "service_report" => ServiceReportMDC::where('ticket_id', $ticket->id)->first(),
        ];

        $pdf = PDF::loadView('backend.pdf_template.service_report_mdc', $data)->setPaper('a4', 'portrait');

        return $pdf->stream('service_report.pdf');
        // return view('backend.pdf_template.service_report_mdc', compact('data'));
    }

    public function confirm(Request $request, $id)
    {
        if ($request->ajax()) {
            try {
                try {
                    $decryptedAppointmentID = decrypt($id);
                } catch (\Exception $e) {
                    return back();
                }
                $ticket = TicketMDC::find($decryptedAppointmentID);

                // Service Report Update
                $service_report_id = ServiceReportMDC::where('ticket_id', $decryptedAppointmentID)->first()->id;
                $service_report = ServiceReportMDC::find($service_report_id);
                $service_report->vendor_name = $request->input('vendor_name');
                $service_report->vendor_ttd = $request->input('sign_url');
                $service_report->vendor_status = 'done';
                $service_report->save();
                
                $data = [
                    'error' => false,
                    'message' => 'Service report successfully confirmed.',
                ];

                return $data;
            } catch (\Throwable $th) {
                $data = [
                    'error' => true,
                    'message' => 'Error confirm service report: ' . $th->getMessage()
                ];
                return $data;
            }
        }
    }
}
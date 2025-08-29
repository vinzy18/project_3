<?php

namespace App\Http\Controllers\Admin;

use App\Exports\HocsExport;
use App\Http\Controllers\Controller;
use App\Models\Hoc;
use App\Models\Department;
use App\Models\HistoryHoc;
use App\Models\HocEmployeeEvidence;
use App\Models\HocEvidence;
use App\Models\HRIS\LokasiKerja;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use App\Models\HRIS\MasterHoliday;
use App\Models\MasterHseCategory;
use App\Models\MasterImpact;
use App\Models\MasterKondisi;
use App\Models\MasterProbability;
use App\Models\MasterQualityCategory;
use App\Models\MasterQualitySpecific;
use App\Models\MasterRiskLevel;
use App\Models\MasterTindakan;
use App\Models\MasterTipePelaporan;
use App\Models\WorkLocation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Carbon\Carbon;
use DataTables;
use Illuminate\Support\Facades\DB;
use App\Models\JobMailer;
use App\Models\Status;
use Spatie\Permission\Models\Role;

class HocController extends Controller
{
    public function index(Request $request)
    {
        $userid = auth()->user()->id;
        $nik = auth()->user()->nik;

        $dept_id = MasterEmployee::where('nik_karyawan', $nik)->first()->department_hris_id;
        $department_id = MasterDepartment::where('hris_id', $dept_id)->first()->id;
        $created_by = MasterEmployee::where('nik_karyawan', $nik)->first()->nama_karyawan;
        $work_location = MasterEmployee::where('nik_karyawan', $nik)->first()->lokasi_kerja;

        $tipe = MasterTipePelaporan::all();
        $department = MasterDepartment::get();
        $quality_category = MasterQualityCategory::get();
        $hse_category = MasterHseCategory::get();
        $impact = MasterImpact::get();
        $probability = MasterProbability::get();
        $tindakan = MasterTindakan::get();
        $kondisi = MasterKondisi::get();

        $data = [
            "title" => "Hazard Observation Card",
            "userid" => $userid,
            "nik" => $nik,
            "department_id" => $department_id,
            "created_by" => $created_by,
            "work_location" => $work_location,
            "tipe" => $tipe,
            "department" => $department,
            "quality_category" => $quality_category,
            "hse_category" => $hse_category,
            "impact" => $impact,
            "probability" => $probability,
            "tindakan" => $tindakan,
            "kondisi" => $kondisi,
        ];

        // Filter out null or empty values
        $data = array_filter($data, function($value) {
            return $value !== null;
        });

        return view('backend.qhse.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        // var_dump(1);die;
        $userid = auth()->user()->id;
        if ($request->ajax()) {
            try {
                $data = Hoc::with('user')
                        ->where('user_id', $userid)
                        ->orderBy('updated_at', 'desc')
                        ->get();


                // var_dump($data);die;
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment . '.';
                    })
                    ->addColumn('name', function ($row) {
                        return $row->user->name;
                    })
                    ->addColumn('area_kerja', function ($row) {
                        return $row->working_area;
                    })
                    ->addColumn('tanggal_dan_waktu_observasi', function ($row) {
                        return Carbon::parse($row->obs_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y') . ' ' . $row->obs_time ;
                        // return $row->obs_date;
                    })
                    // ->addColumn('waktu_observasi', function ($row) {
                    //     return $row->obs_time;
                    // })
                    ->addColumn('jenis_pelaporan', function ($row) {
                        return $row->tipe->name;
                    })
                    ->addColumn('progress', function ($row) {
                        if($row->progress > 0){
                            return "<div class='progress' style='height:20px;'>
                                        <div class='progress-bar progress-bar-striped bg-success progress-bar-animated' role='progressbar' aria-valuenow='$row->progress' aria-valuemin='0' aria-valuemax='100' style='width: $row->progress%;'>$row->progress%</div>
                                    </div>";
                        }
                        return "<div class='progress' style='height:20px;'>
                                        <div class='progress-bar progress-bar-striped bg-success progress-bar-animated' role='progressbar' aria-valuenow='0' aria-valuemin='0' aria-valuemax='100' style='width: 0%;'>0%</div>
                                    </div>";
                    })
                    ->addColumn('status_id', function ($row) {
                        if($row->status_id == 2){
                            return '<span class="badge badge-pill" style="background: #6c757d; color: #fff;">Assign</span>';
                        } else if($row->status_id == 3){
                            return '<span class="badge badge-pill badge-primary">On Progress</span>';
                        } else if($row->status_id == 6){
                            return '<span class="badge badge-pill badge-success">Resolve</span>';
                        } else if($row->status_id == 11){
                            return '<span class="badge badge-pill badge-danger">Rejected</span>';
                        }
                        return '<span class="badge badge-pill badge-warning">Not Assign</span>';
                    })
                    ->addColumn('assign_to', function ($row) {
                        if(!empty($row->assign_to)){
                            $employee = MasterEmployee::where('nik_karyawan', $row->assign_to)->first();
                            return $employee->nama_karyawan;
                        } else {
                            return null;
                        }
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="deleteForm' .$row->id. '" action="' . route('hoc.admin.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('hoc_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('hoc.show', $row->id) . '"> View</a>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action', 'progress', 'status_id'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function store(Request $request)
    {
        try {

            // Validasi
            $this->validate($request, [
                'attachment.*' => 'required|file|mimes:jpg,gif,png|max:2048',
            ]);

            if($request->type == 1){
                $this->validate($request, [
                    'probability' => 'required',
                    'impact' => 'required',
                    'escalation' => 'required',
                    'spesific_location' => 'required',
                    'quality_category' => 'required',
                    'quality_specific' => 'required',
                    'quality_detail' => 'required',
                    'quality_respond' => 'required',
                ]);
            } else {
                $this->validate($request, ['obs_action' => 'required']);

                if($request->obs_action == 1){
                    $this->validate($request, ['safe_detail' => 'required']);
                } else if ($request->obs_action == 2){
                    $this->validate($request, [
                        'probability' => 'required',
                        'impact' => 'required',
                        'escalation' => 'required',
                        'unsafe_detail' => 'required',
                        'unsafe_response' => 'required',
                        'tindakan_kondisi' => 'required',
                    ]);

                    if($request->tindakan_kondisi == 'tindakan'){
                        $this->validate($request, ['tindakan_risk' => 'required']);

                        if($request->tindakan_risk == 99){
                            $this->validate($request, ['others_risk' => 'required']);
                        }
                    } else if($request->tindakan_kondisi == 'kondisi'){
                        $this->validate($request, ['kondisi_risk' => 'required']);

                        if($request->kondisi_risk == 99){
                            $this->validate($request, ['others_risk' => 'required']);
                        }
                    }
                } else {
                    $this->validate($request, [
                        'nearmiss_detail' => 'required',
                        'accident_report' => 'required',
                        'nearmiss_response' => 'required',
                    ]);
                }
            }
            //End of Validasi

            $input = $request->all();

            // $maxId = Hoc::max('id');
            // DB::statement("SELECT setval('hocs_id_seq', ($maxId))");

            $hoc = Hoc::create($input);

            $hocId = $hoc->id; // Assume you have a hoc_id in the request

            // Upload Attachment file
            $uploadedFiles = $request->file('attachment');

            // Process each file
            if ($uploadedFiles != null) {
                foreach ($uploadedFiles as $file) {
                    // Convert file to base64
                    $base64String = base64_encode(file_get_contents($file->path()));

                    // Get the file extension
                    $extension = $file->getClientOriginalExtension();

                    HocEvidence::create([
                        'hoc_id' => $hocId,
                        'attachment_img' => $base64String,
                        'attachment_ext' => $extension,
                    ]);
                }
            }

            // Insert to History Table
            $history_hoc = HistoryHoc::create([
                'hoc_id' => $hocId,
                'subject' => 'HOC Created',
                'report_type' => $request->input('type'),
                'quality_report_type' => $request->input('quality_category') ?? null,
                'hse_report_type' => $request->input('obs_action') ?? null,
                'status_id' => $request->input('status_id') ?? null,
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
            ]);

            // Insert to job mail table
            // $manager_dept = MasterDepartment::where('nama_departemen', 'HSE')->first()->head_department_id;
            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => User::where('nik', $request->nik)->first()->email,
                'cc_to' => '',
                'subject_mail' => 'Terima kasih telah mengisi HOC',
                'description_mail' => '',
                'mail_type' => 'createHOC',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
                'ticket_id' => $hoc->id,
                'status_id' => 1,
                'ticket_type' => 'hse',
            ]);

            // toastr()->success('New HOC successfully added.');
            return redirect()->route('hoc.index')
            ->with('success','HOC created successfully');
        } catch (\Exception $e) {
            // Log or handle the error
            return redirect()->route('hoc.index')
                    ->with('error','Error Create Case: '.$e->getMessage());
        }
    }

    public function show($id, Request $request)
    {
        $hoc = Hoc::with('user')->find($id);
        $employee = MasterEmployee::where('nik_karyawan', $hoc->user->nik)->first();
        $department = MasterDepartment::where('hris_id', $hoc->escalation)->first() ?? null;
        $tipe_pelaporan = MasterTipePelaporan::where('id', $hoc->type)->first() ?? null;
        $hse_category = MasterHseCategory::where('id', $hoc->obs_action)->first() ?? null;
        $tindakan = MasterTindakan::where('id', $hoc->tindakan_risk)->first()->tindakan ?? $hoc->others_risk ?? null;
        $kondisi = MasterKondisi::where('id', $hoc->kondisi_risk)->first()->kondisi ?? $hoc->others_risk ?? null;
        $quality_category = MasterQualityCategory::where('id', $hoc->quality_category)->first() ?? null;
        $quality_specific = MasterQualitySpecific::where('id', $hoc->quality_specific)->first() ?? null;
        $impact = MasterImpact::where('id', $hoc->impact)->first() ?? null;
        $probability = MasterProbability::where('id', $hoc->probability)->first() ?? null;
        $risk_level = MasterRiskLevel::where('id', $hoc->risk_level)->first() ?? null;
        $department = MasterDepartment::where('id', $hoc->escalation)->first() ?? null;
        $impact_list = MasterImpact::all() ?? null;
        $probability_list = MasterProbability::all() ?? null;
        $risk_level_list = MasterRiskLevel::all() ?? null;
        $department_list = MasterDepartment::all() ?? null;
        $adminQhse = MasterEmployee::where('nik_karyawan', $hoc->assign_to)->first() ?? null;
        $history_hoc = HistoryHoc::where('hoc_id', $hoc->id)->orderBy('created_at', 'desc')->get() ?? null;
        $evidence = HocEvidence::where('hoc_id', $hoc->id)->get();
        $emp_evidence = HocEmployeeEvidence::where('hoc_id', $hoc->id)->get() ?? null;
        $status = Status::where('id', $hoc->status_id)->first();


        $data = [
            "title" => "Your HOC's Detail",
            "hoc" =>  $hoc,
            "employee" =>  $employee,
            "department" => $department,
            "tipe_pelaporan" => $tipe_pelaporan,
            "quality_category" => $quality_category,
            "quality_specific" => $quality_specific,
            "hse_category" => $hse_category,
            "tindakan" => $tindakan,
            "kondisi" => $kondisi,
            "impact" => $impact,
            "probability" => $probability,
            "risk_level" => $risk_level,
            "impact_list" => $impact_list,
            "probability_list" => $probability_list,
            "risk_level_list" => $risk_level_list,
            "department_list" => $department_list,
            "admin" => $adminQhse,
            "history" => $history_hoc,
            "evidence" => $evidence,
            "emp_evidence" => $emp_evidence,
            "status" => $status,
        ];

        // Filter out null or empty values
        // $data = array_filter($data, function($value) {
        //     return $value !== null;
        // });

        return view('backend.qhse.show', compact('data'));
    }

    public function adminIndex()
    {
        $adminQhse = MasterEmployee::whereIn('department_hris_id', [11, 31])
                    ->whereNotIn('status', [3, 4])
                    ->get();
        $data = [
                "title" => "HOC Master",
                "admin" => $adminQhse,
        ];
        return view('backend.qhse.admin.index', compact(('data')));
    }

    public function adminIndexData(Request $request)
    {

        if ($request->ajax()) {
            try {
                $data = Hoc::with('assign')
                        ->leftJoin('users', 'hocs.user_id', '=', 'users.id')
                        ->leftJoin('master_tipe_pelaporans as mtp', 'hocs.type', '=', 'mtp.id')
                        ->select('hocs.id', 'hocs.working_area', 'hocs.quality_report_type', 'hocs.created_at', 'hocs.end_date', 'hocs.resolve_time', 'hocs.obs_date', 'hocs.obs_time', 'hocs.progress', 'hocs.status_id', 'hocs.assign_to', 'users.name', 'mtp.name as tipe_pelaporan')
                        ->orderBy('hocs.status_id', 'asc')
                        ->orderBy('hocs.updated_at', 'desc')
                        ->get();

                // dd($data[0]);
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment . '.';
                    })
                    ->addColumn('name', function ($row) {
                        return $row->name;
                    })
                    ->addColumn('area_kerja', function ($row) {
                        return $row->working_area;
                    })
                    ->addColumn('quality_type', function ($row) {
                        return $row->quality_report_type ?? '-';
                    })
                    ->addColumn('jenis_pelaporan', function ($row) {
                        return $row->tipe_pelaporan;
                    })
                    ->addColumn('created_date', function ($row) {
                        $date = Carbon::parse($row->created_at);
                        $formattedDate = $date->format('j F Y');
                        return $formattedDate;
                    })
                    ->addColumn('end_date', function ($row) {
                        $today = strtotime(date('Y-m-d'));
                        $end_date = strtotime($row->end_date);
                        $resolve_time = strtotime($row->resolve_time);
                        $formated_date = Carbon::parse($row->end_date)->format('j F Y');
                        if($row->obs_action == 3 || $row->obs_action == 1){
                            return "-";
                        }
                        // if($end_date < $today){
                        // var_dump($end_date);
                        if((!$resolve_time && $end_date < $today)|| $resolve_time > $end_date){
                            return "<span>$formated_date <span class='text-danger'>(Delayed)</span></span>";
                        }
                        return "<span>$formated_date</span>";
                    })
                    ->addColumn('tanggal_dan_waktu_observasi', function ($row) {
                        return Carbon::parse($row->obs_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y') . ' ' . $row->obs_time ;
                        // return $row->obs_date;
                    })
                    ->addColumn('progress', function ($row) {
                        if($row->progress > 0){
                            return "<div class='progress' style='height:20px;'>
                                        <div class='progress-bar progress-bar-striped bg-success progress-bar-animated' role='progressbar' aria-valuenow='$row->progress' aria-valuemin='0' aria-valuemax='100' style='width: $row->progress%;'>$row->progress%</div>
                                    </div>";
                        }
                        return "<div class='progress' style='height:20px;'>
                                        <div class='progress-bar progress-bar-striped bg-success progress-bar-animated' role='progressbar' aria-valuenow='0' aria-valuemin='0' aria-valuemax='100' style='width: 0%;'>0%</div>
                                    </div>";
                    })
                    ->addColumn('status_id', function ($row) {
                        if($row->status_id == 2){
                            return '<span class="badge badge-pill" style="background: #6c757d; color: #fff;">Assign</span>';
                        } else if($row->status_id == 3){
                            return '<span class="badge badge-pill badge-primary">On Progress</span>';
                        } else if($row->status_id == 6){
                            return '<span class="badge badge-pill badge-success">Resolve</span>';
                        } else if($row->status_id == 11){
                            return '<span class="badge badge-pill badge-danger">Rejected</span>';
                        }
                        return '<span class="badge badge-pill badge-warning">Not Assign</span>';
                    })
                    ->addColumn('assign_to', function ($row) {
                        if(!empty($row->assign_to)){
                            $employee = MasterEmployee::where('nik_karyawan', $row->assign_to)->first();
                            return $employee->nama_karyawan;
                        } else {
                            return null;
                        }
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="deleteForm' .$row->id. '" action="' . route('hoc.admin.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('hoc_admin_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('hoc.admin.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('hoc_admin_edit') && ($row->status_id == 1) ? '<button type="button" class="btn btn-success btn-xs btn-square mdi mdi-account-check assignHoc" data-id="' . $row->id. '" > Update</button>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action', 'progress', 'status_id', 'end_date'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        } else {
            return response()->json(['error' => 'Error rendering DataTable'], 500);
        }
    }

    public function adminShow($id, Request $request)
    {
        $hoc = Hoc::with('user')->find($id);
        $employee = MasterEmployee::where('nik_karyawan', $hoc->user->nik)->first();
        $department = MasterDepartment::where('hris_id', $hoc->escalation)->first() ?? null;
        $tipe_pelaporan = MasterTipePelaporan::where('id', $hoc->type)->first() ?? null;
        $hse_category = MasterHseCategory::where('id', $hoc->obs_action)->first() ?? null;
        $tindakan = MasterTindakan::where('id', $hoc->tindakan_risk)->first()->tindakan ?? $hoc->others_risk ?? null;
        $kondisi = MasterKondisi::where('id', $hoc->kondisi_risk)->first()->kondisi ?? $hoc->others_risk ?? null;
        $quality_category = MasterQualityCategory::where('id', $hoc->quality_category)->first() ?? null;
        $quality_specific = MasterQualitySpecific::where('id', $hoc->quality_specific)->first() ?? null;
        $impact = MasterImpact::where('id', $hoc->impact)->first() ?? null;
        $probability = MasterProbability::where('id', $hoc->probability)->first() ?? null;
        $risk_level = MasterRiskLevel::where('id', $hoc->risk_level)->first() ?? null;
        $department = MasterDepartment::where('id', $hoc->escalation)->first() ?? null;
        $impact_list = MasterImpact::all() ?? null;
        $probability_list = MasterProbability::all() ?? null;
        $risk_level_list = MasterRiskLevel::all() ?? null;
        $department_list = MasterDepartment::all() ?? null;
        $adminQhse = MasterEmployee::where('nik_karyawan', $hoc->assign_to)->first() ?? null;
        $history_hoc = HistoryHoc::where('hoc_id', $hoc->id)->orderBy('created_at', 'desc')->get() ?? null;
        $evidence = HocEvidence::where('hoc_id', $hoc->id)->get();
        $emp_evidence = HocEmployeeEvidence::where('hoc_id', $hoc->id)->get() ?? null;
        $status = Status::where('id', $hoc->status_id)->first();

        // dd($status);
        $data = [
                "title" => "HOC Master",
                "hoc" =>  $hoc,
                "employee" =>  $employee,
                "department" => $department,
                "tipe_pelaporan" => $tipe_pelaporan,
                "quality_category" => $quality_category,
                "quality_specific" => $quality_specific,
                "hse_category" => $hse_category,
                "tindakan" => $tindakan,
                "kondisi" => $kondisi,
                "impact" => $impact,
                "probability" => $probability,
                "risk_level" => $risk_level,
                "impact_list" => $impact_list,
                "probability_list" => $probability_list,
                "risk_level_list" => $risk_level_list,
                "department_list" => $department_list,
                "admin" => $adminQhse,
                "history" => $history_hoc,
                "evidence" => $evidence,
                "emp_evidence" => $emp_evidence,
                "status" => $status,
            ];

        // Filter out null or empty values
        // $data = array_filter($data, function($value) {
        //     return $value !== null;
        // });

        // dd($data);

        return view('backend.qhse.admin.show', compact('data'));
    }

    public function adminEdit($id)
    {
        $hoc = Hoc::with('user')->find($id);
        $employee = MasterEmployee::where('nik_karyawan', $hoc->user->nik)->first();
        $department = MasterDepartment::where('hris_id', $hoc->escalation)->first() ?? null;
        $hse_category = MasterHseCategory::where('id', $hoc->obs_action)->first() ?? null;
        $tindakan = MasterTindakan::where('id', $hoc->tindakan_risk)->first()->tindakan ?? $hoc->others_risk ?? null;
        $kondisi = MasterKondisi::where('id', $hoc->kondisi_risk)->first()->kondisi ?? $hoc->others_risk ?? null;
        $quality_category = MasterQualityCategory::where('id', $hoc->quality_category)->first() ?? null;
        $quality_specific = MasterQualitySpecific::where('id', $hoc->quality_specific)->first() ?? null;
        $impact = MasterImpact::where('id', $hoc->impact)->first() ?? null;
        $probability = MasterProbability::where('id', $hoc->probability)->first() ?? null;
        $risk_level = MasterRiskLevel::where('id', $hoc->risk_level)->first() ?? null;
        $department = MasterDepartment::where('id', $hoc->escalation)->first() ?? null;
        $impact_list = MasterImpact::all() ?? null;
        $probability_list = MasterProbability::all() ?? null;
        $risk_level_list = MasterRiskLevel::all() ?? null;
        $department_list = MasterDepartment::all() ?? null;
        $adminQhse = MasterEmployee::where('nik_karyawan', $hoc->assign_to)->first() ?? null;
        $holidays = MasterHoliday::whereYear('date_from', '>', Carbon::now()->subMonths(18)->format('Y'))->get() ?? null;

        // dd($quality_category);
        $data = [
            "title" => "HOC Employee",
            "hoc" =>  $hoc,
            "employee" =>  $employee,
            "department" => $department,
            "quality_category" => $quality_category,
            "quality_specific" => $quality_specific,
            "hse_category" => $hse_category,
            "tindakan" => $tindakan,
            "kondisi" => $kondisi,
            "impact" => $impact,
            "probability" => $probability,
            "risk_level" => $risk_level,
            "impact_list" => $impact_list,
            "probability_list" => $probability_list,
            "risk_level_list" => $risk_level_list,
            "department_list" => $department_list,
            "admin" => $adminQhse,
            "holidays" => $holidays,
        ];
        // dd($data);

        // Filter out null or empty values
        $data = array_filter($data, function($value) {
            return $value !== null;
        });

        return json_encode($data);
    }

    public function adminUpdate(Request $request, $id)
    {
        // $this->validate($request, [
        //     'name' => 'required',
        //     'permission' => 'required',
        // ]);
        // $input = $request->all();
        $hoc = Hoc::find($id);
        $hoc->status_id = 2;
        $hoc->assign_time = now();
        $hoc->impact = $request->input('impact');
        $hoc->probability = $request->input('probability');
        $hoc->risk_level = $request->input('risk_level');
        $hoc->escalation = $request->input('escalation');
        $hoc->end_date = $request->input('end_date');
        $hoc->assign_to = $request->input('assign_to_id');
        $hoc->pic_detail = $request->input('pic_detail');
        $hoc->save();

        // Insert to job mail table
        $manager_dept = MasterDepartment::where('id', $hoc->escalation)->first()->head_department_id ?? null;
        $email_manager_dept = null;
        if($manager_dept){
            $email_manager_dept = MasterEmployee::where('hris_id', $manager_dept)->first()->corporate_mail;
        };
        $pic_qhse = array();
        $role_pic_qhse = Role::where('name', 'QHSE Manager')->first()->id;
        $user_id_qhse = DB::table('model_has_roles')->select('model_id')->where('role_id', $role_pic_qhse)->get();
        foreach($user_id_qhse as $userid){
           $email = User::where('id', $userid->model_id)->first()->email;
           $pic_qhse[] = $email;
        }
        $cc_qhse_emails = implode(';', $pic_qhse);
        $job_mailer = JobMailer::create([
            'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
            'mail_to' => User::where('nik', $request->assign_to_id)->first()->email ?? null.';'.$email_manager_dept,
            'cc_to' => User::where('nik', $hoc->nik)->first()->email.';'.auth()->user()->email.';'.$cc_qhse_emails,
            'subject_mail' => 'Assign HOC',
            'description_mail' => $hoc->pic_detail,
            'mail_type' => 'assignHOC',
            'user_id' => auth()->user()->id,
            'user_name' => auth()->user()->samaccountname,
            'ticket_id' => $hoc->id,
            'status_id' => $hoc->status_id,
            'ticket_type' => 'hse',
        ]);

        $history_hoc = HistoryHoc::create([
            'hoc_id' => $hoc->id,
            'subject' => 'HOC Assigned',
            'details' => $hoc->pic_detail,
            'status_id' => $hoc->status_id,
            'user_id' => auth()->user()->id,
            'user_name' => auth()->user()->samaccountname,
        ]);
        // dd($hoc);
        // $hoc->syncPermissions($request->input('permission'));

        return redirect()->route('hoc.admin.index')
            ->with('success', 'Hoc has been assigned successfully');
    }

    public function adminResolved(Request $request, $id)
    {
        try {
            $this->validate($request, [
                'pic_detail' => 'required',
            ]);


            // $input = $request->all();
            $hoc = Hoc::find($id);
            $hoc->impact = $request->input('impact');
            $hoc->probability = $request->input('probability');
            $hoc->risk_level = $request->input('risk_level');
            $hoc->escalation = $request->input('escalation');
            $hoc->status_id = 6;
            $hoc->pic_detail = $request->input('pic_detail');
            $hoc->progress = 100;

            $hoc->resolve_time = now();

            $resolveTime = Carbon::parse($hoc->resolve_time)->format('Y-m-d');
            $endTime = Carbon::parse($hoc->end_time)->format('Y-m-d');

            if($endTime >= $resolveTime){
                $hoc->status_resolve="Intime";
            } else {
                $hoc->status_resolve="Delay";
            }

            $hoc->save();

            $history_hoc = HistoryHoc::create([
                'hoc_id' => $hoc->id,
                'subject' => 'HOC Resolved',
                'details' => $hoc->pic_detail,
                'status_id' => $hoc->status_id,
                'last_progress' => $hoc->progress,
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
            ]);


            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => User::where('nik', $hoc->nik)->first()->email,
                'cc_to' => auth()->user()->email,
                'subject_mail' => 'HOC Resolved',
                'description_mail' => $hoc->pic_detail,
                'mail_type' => 'resolvedHOC',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
                'ticket_id' => $hoc->id,
                'status_id' => $hoc->status_id,
                'ticket_type' => 'hse',
            ]);

            // dd($hoc);
            // $hoc->syncPermissions($request->input('permission'));

            return redirect()->route('hoc.admin.index')
                ->with('success', 'Hoc has been Resolved');
        } catch (\Exception $e) {
            // Log or handle the error
            return redirect()->route('mdc.master.case.index')
                    ->with('error','Error Create Case: '.$e->getMessage());
        }
    }

    public function adminReject(Request $request, $id)
    {
        try {
            $this->validate($request, [
                'pic_detail' => 'required',
            ]);


            // $input = $request->all();
            $hoc = Hoc::find($id);
            $hoc->impact = $request->input('impact');
            $hoc->probability = $request->input('probability');
            $hoc->risk_level = $request->input('risk_level');
            $hoc->escalation = $request->input('escalation');
            $hoc->status_id = 11;
            $hoc->pic_detail = $request->input('pic_detail');
            $hoc->progress = 100;

            $hoc->resolve_time = now();

            $resolveTime = Carbon::parse($hoc->resolve_time)->format('Y-m-d');
            $endTime = Carbon::parse($hoc->end_time)->format('Y-m-d');

            if($endTime >= $resolveTime){
                $hoc->status_resolve="Intime";
            } else {
                $hoc->status_resolve="Delay";
            }

            $hoc->save();

            $history_hoc = HistoryHoc::create([
                'hoc_id' => $hoc->id,
                'subject' => 'HOC Rejected',
                'details' => $hoc->pic_detail,
                'status_id' => $hoc->status_id,
                'last_progress' => $hoc->progress,
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
            ]);


            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => User::where('nik', $hoc->nik)->first()->email,
                'cc_to' => auth()->user()->email,
                'subject_mail' => 'Reject HOC',
                'description_mail' => $hoc->pic_detail,
                'mail_type' => 'rejectHOC',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
                'ticket_id' => $hoc->id,
                'status_id' => $hoc->status_id,
                'ticket_type' => 'hse',
            ]);

            // dd($hoc);
            // $hoc->syncPermissions($request->input('permission'));

            return redirect()->route('hoc.admin.index')
                ->with('success', 'Hoc has been rejectred');
        } catch (\Exception $e) {
            // Log or handle the error
            return redirect()->route('mdc.master.case.index')
                    ->with('error','Error Create Case: '.$e->getMessage());
        }
    }

    public function karyawanIndex()
    {
        $adminQhse = MasterEmployee::where([
            ['department_hris_id', 11],
            ['status', '!=', 3],
            ['status', '!=', 4],
        ])
        ->get();
        $data = [
                "title" => "HOC Employee",
                "admin" => $adminQhse,
        ];
        return view('backend.qhse.karyawan.index', compact(('data')));
    }

    public function karyawanIndexData(Request $request)
    {

        $nik = auth()->user()->nik;
        if ($request->ajax()) {
            try {
                $data = Hoc::with('user')
                        ->where("assign_to", $nik)
                        ->orderBy('status_id', 'asc')
                        ->orderBy('updated_at', 'desc')
                        ->get();
                // dd($data);
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment . '.';
                    })
                    ->addColumn('name', function ($row) {
                        return $row->user->name;
                    })
                    ->addColumn('area_kerja', function ($row) {
                        return $row->working_area;
                    })
                    ->addColumn('tanggal_dan_waktu_observasi', function ($row) {
                        return Carbon::parse($row->obs_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y') . ' ' . $row->obs_time ;
                        // return $row->obs_date;
                    })
                    // ->addColumn('waktu_observasi', function ($row) {
                    //     return $row->obs_time;
                    // })
                    ->addColumn('jenis_pelaporan', function ($row) {
                        return $row->tipe->name;
                    })
                    ->addColumn('end_date', function ($row) {
                        $today = strtotime(date('Y-m-d'));
                        $end_date = strtotime($row->end_date);
                        $formated_date = Carbon::parse($row->end_date)->format('j F Y');
                        if($row->obs_action == 3){
                            return "-";
                        }
                        if($end_date < $today){
                            return "<span>$formated_date <span class='text-danger'>(Delayed)</span></span>";
                        }
                        return "<span>$formated_date</span>";
                    })
                    ->addColumn('progress', function ($row) {
                        if($row->progress > 0){
                            return "<div class='progress' style='height:20px;'>
                                        <div class='progress-bar progress-bar-striped bg-success progress-bar-animated' role='progressbar' aria-valuenow='$row->progress' aria-valuemin='0' aria-valuemax='100' style='width: $row->progress%;'>$row->progress%</div>
                                    </div>";
                        }
                        return "<div class='progress' style='height:20px;'>
                                        <div class='progress-bar progress-bar-striped bg-success progress-bar-animated' role='progressbar' aria-valuenow='0' aria-valuemin='0' aria-valuemax='100' style='width: 0%;'>0%</div>
                                    </div>";
                    })
                    ->addColumn('status_id', function ($row) {
                        if($row->status_id == 2){
                            return '<span class="badge badge-pill" style="background: #6c757d; color: #fff;">Assign</span>';
                        } else if($row->status_id == 3){
                            return '<span class="badge badge-pill badge-primary">On Progress</span>';
                        } else if($row->status_id == 6){
                            return '<span class="badge badge-pill badge-success">Resolve</span>';
                        } else if($row->status_id == 11){
                            return '<span class="badge badge-pill badge-danger">Rejected</span>';
                        }
                        return '<span class="badge badge-pill badge-warning">Not Assign</span>';
                    })
                    ->addColumn('assign_to', function ($row) {
                        if(!empty($row->assign_to)){
                            $employee = MasterEmployee::where('nik_karyawan', $row->assign_to)->first();
                            return $employee->nama_karyawan;
                        } else {
                            return null;
                        }
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="deleteForm' .$row->id. '" action="' . route('hoc.admin.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('hoc_karyawan_show') && ($row->status_id == 1) ? '<a class="btn btn-success btn-xs btn-square mdi mdi-account-check processHoc" href="' . route('hoc.karyawan.show', $row->id) . '"> Process</a>' : '') . '
                                ' . (auth()->user()->can('hoc_karyawan_show') && ($row->status_id == 2 || $row->status_id == 3) ? '<a class="btn btn-success btn-xs btn-square mdi mdi-account-check processHoc" href="' . route('hoc.karyawan.show', $row->id) . '"> Update</a>' : '') . '
                                ' . (auth()->user()->can('hoc_karyawan_show') && ($row->status_id == 6) ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('hoc.karyawan.show', $row->id) . '"> View</a>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action', 'progress', 'status_id', 'end_date'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function karyawanShow($id, Request $request)
    {
        $hoc = Hoc::with('user')->find($id);
        $employee = MasterEmployee::where('nik_karyawan', $hoc->user->nik)->first();
        $tipe_pelaporan = MasterTipePelaporan::where('id', $hoc->type)->first() ?? null;
        $hse_category = MasterHseCategory::where('id', $hoc->obs_action)->first() ?? null;
        $tindakan = MasterTindakan::where('id', $hoc->tindakan_risk)->first()->tindakan ?? $hoc->others_risk ?? null;
        $kondisi = MasterKondisi::where('id', $hoc->kondisi_risk)->first()->kondisi ?? $hoc->others_risk ?? null;
        $quality_category = MasterQualityCategory::where('id', $hoc->quality_category)->first() ?? null;
        $quality_specific = MasterQualitySpecific::where('id', $hoc->quality_specific)->first() ?? null;
        $impact = MasterImpact::where('id', $hoc->impact)->first() ?? null;
        $probability = MasterProbability::where('id', $hoc->probability)->first() ?? null;
        $risk_level = MasterRiskLevel::where('id', $hoc->risk_level)->first() ?? null;
        $department = MasterDepartment::where('id', $hoc->escalation)->first() ?? null;
        $impact_list = MasterImpact::all() ?? null;
        $probability_list = MasterProbability::all() ?? null;
        $risk_level_list = MasterRiskLevel::all() ?? null;
        $department_list = MasterDepartment::all() ?? null;
        $adminQhse = MasterEmployee::where('nik_karyawan', $hoc->assign_to)->first() ?? null;
        $history_hoc = HistoryHoc::where('hoc_id', $hoc->id)->orderBy('created_at', 'desc')->get() ?? null;
        $evidence = HocEvidence::where('hoc_id', $hoc->id)->get();
        $emp_evidence = HocEmployeeEvidence::where('hoc_id', $hoc->id)->get() ?? null;
        $status = Status::where('id', $hoc->status_id)->first();

        // dd($probability);
        $data = [
            "title" => "HOC Employee",
            "hoc" =>  $hoc,
            "employee" =>  $employee,
            "tipe_pelaporan" =>  $tipe_pelaporan,
            "department" => $department,
            "quality_category" => $quality_category,
            "quality_specific" => $quality_specific,
            "hse_category" => $hse_category,
            "tindakan" => $tindakan,
            "kondisi" => $kondisi,
            "impact" => $impact,
            "probability" => $probability,
            "risk_level" => $risk_level,
            "impact_list" => $impact_list,
            "probability_list" => $probability_list,
            "risk_level_list" => $risk_level_list,
            "department_list" => $department_list,
            "admin" => $adminQhse,
            "history" => $history_hoc,
            "evidence" => $evidence,
            "emp_evidence" => $emp_evidence,
            "status" => $status,
        ];

        // Filter out null or empty values
        $data = array_filter($data, function($value) {
            return $value !== null;
        });

        return view('backend.qhse.karyawan.show', compact('data'));
    }

    public function karyawanUpdate(Request $request, $id)
    {
        // $this->validate($request, [
        //     'name' => 'required',
        //     'permission' => 'required',
        // ]);


        // $input = $request->all();
        $hoc = Hoc::find($id);
        if($hoc->status_id == 2){
            $hoc->status_id = 3;

            $job_mailer = JobMailer::create([
            'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
            'mail_to' => User::where('nik', $hoc->nik)->first()->email,
            'cc_to' => auth()->user()->email,
            'subject_mail' => 'Progress HOC',
            'description_mail' => $request->input('employee_detail'),
            'mail_type' => 'progressHOC',
            'user_id' => auth()->user()->id,
            'user_name' => auth()->user()->samaccountname,
            'ticket_id' => $hoc->id,
            'status_id' => $hoc->status_id,
            'ticket_type' => 'hse',
            ]);

        } else if($hoc->status_id == 3 && $request->input('progress') == 100){

            $this->validate($request, [
                'emp_evidence.*' => 'file|mimes:jpg,gif,png|max:2048',
            ]);

            $hocId = $hoc->id; // Assume you have a hoc_id in the request

            // Upload Attachment file
            $uploadedFiles = $request->file('emp_evidence');

            // Process each file
            if ($uploadedFiles != null) {
                foreach ($uploadedFiles as $file) {
                    // Convert file to base64
                    $base64String = base64_encode(file_get_contents($file->path()));

                    // Get the file extension
                    $extension = $file->getClientOriginalExtension();

                    HocEmployeeEvidence::create([
                        'hoc_id' => $hocId,
                        'attachment_img' => $base64String,
                        'attachment_ext' => $extension,
                    ]);
                }
            }

            $end_time = $hoc->end_time;
            $today_date = now();

            $hoc->status_id = 6;

            $job_mailer = JobMailer::create([
            'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
            'mail_to' => User::where('nik', $hoc->nik)->first()->email,
            'cc_to' => auth()->user()->email,
            'subject_mail' => 'Resolve HOC',
            'description_mail' => $request->input('employee_detail'),
            'mail_type' => 'resolveHOC',
            'user_id' => auth()->user()->id,
            'user_name' => auth()->user()->samaccountname,
            'ticket_id' => $hoc->id,
            'status_id' => $hoc->status_id,
            'ticket_type' => 'hse',
            ]);

            $hoc->resolve_time = $today_date ?? null;

            $resolve_date = $hoc->resolve_time->format('Y-m-d');

            if($end_time >= $resolve_date){
                $status_resolving="Intime";
            } else {
                $status_resolving="Delay";
            }

            $hoc->status_resolve = $status_resolving ?? null;
        }

        $hoc->employee_detail = $request->input('employee_detail');
        $hoc->progress = $request->input('progress');
        $hoc->save();

        if($hoc->progress == 100){
            $hocSubject = 'HOC Resolved';
        } else {
            $hocSubject = 'HOC On Progress';
        }

        $history_hoc = HistoryHoc::create([
            'hoc_id' => $hoc->id,
            'subject' => $hocSubject,
            'details' => $hoc->employee_detail,
            'status_id' => $hoc->status_id,
            'last_progress' => $request->input('progress') ?? '0',
            'user_id' => auth()->user()->id,
            'user_name' => auth()->user()->samaccountname,
        ]);
        // dd($hoc);

        return redirect()->route('hoc.karyawan.index')
            ->with('success', 'Hoc has been updated');
    }

    public function departmentIndex()
    {
        $nik = auth()->user()->nik;
        $department = DB::table('master_departments AS md')
                        ->select(['md.nama_departemen AS name', 'md.id AS id'])
                        ->leftJoin('master_employees AS me', 'me.department_hris_id', '=', 'md.hris_id')
                        ->where('me.nik_karyawan', $nik)
                        ->first();

        $data = [
                "title" => "HOC Department",
                "department" => $department,
        ];
        return view('backend.qhse.department.index', compact(('data')));
    }

    public function departmentIndexData(Request $request)
    {
        $nik = auth()->user()->nik;
        $department = DB::table('master_departments AS md')
                        ->select('md.id AS id')
                        ->leftJoin('master_employees AS me', 'me.department_hris_id', '=', 'md.hris_id')
                        ->where('me.nik_karyawan', $nik)
                        ->first();

        if ($request->ajax()) {
            try {

                $data = Hoc::with('user')
                        ->where('escalation', $department->id)
                        ->whereNotIn('status_id', [1, 11])
                        ->orderBy('updated_at', 'desc')
                        ->get();


                // var_dump($data);die;
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment . '.';
                    })
                    ->addColumn('name', function ($row) {
                        return $row->user->name;
                    })
                    ->addColumn('area_kerja', function ($row) {
                        return $row->working_area;
                    })
                    ->addColumn('tanggal_dan_waktu_observasi', function ($row) {
                        return Carbon::parse($row->obs_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y') . ' ' . $row->obs_time ;
                    })
                    ->addColumn('jenis_pelaporan', function ($row) {
                        return $row->tipe->name;
                    })
                    ->addColumn('department', function ($row) {
                        $department = MasterDepartment::where('id', $row->department_id)->first()->nama_departemen;
                        return $department;
                    })
                    ->addColumn('progress', function ($row) {
                        if($row->progress > 0){
                            return "<div class='progress' style='height:20px;'>
                                        <div class='progress-bar progress-bar-striped bg-success progress-bar-animated' role='progressbar' aria-valuenow='$row->progress' aria-valuemin='0' aria-valuemax='100' style='width: $row->progress%;'>$row->progress%</div>
                                    </div>";
                        }
                        return "<div class='progress' style='height:20px;'>
                                        <div class='progress-bar progress-bar-striped bg-success progress-bar-animated' role='progressbar' aria-valuenow='0' aria-valuemin='0' aria-valuemax='100' style='width: 0%;'>0%</div>
                                    </div>";
                    })
                    ->addColumn('status_id', function ($row) {
                        if($row->status_id == 2){
                            return '<span class="badge badge-pill" style="background: #6c757d; color: #fff;">Assign</span>';
                        } else if($row->status_id == 3){
                            return '<span class="badge badge-pill badge-primary">On Progress</span>';
                        } else if($row->status_id == 6){
                            return '<span class="badge badge-pill badge-success">Resolve</span>';
                        } else if($row->status_id == 11){
                            return '<span class="badge badge-pill badge-danger">Rejected</span>';
                        }
                        return '<span class="badge badge-pill badge-warning">Not Assign</span>';
                    })
                    ->addColumn('assign_to', function ($row) {
                        if(!empty($row->assign_to)){
                            $employee = MasterEmployee::where('nik_karyawan', $row->assign_to)->first();
                            return $employee->nama_karyawan;
                        } else {
                            return null;
                        }
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="deleteForm' .$row->id. '" action="' . route('hoc.admin.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('hoc_department_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('hoc.department.show', $row->id) . '"> View</a>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['progress', 'status_id', 'action'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function departmentShow($id, Request $request)
    {
        $hoc = Hoc::with('user')->find($id);
        $employee = MasterEmployee::where('nik_karyawan', $hoc->user->nik)->first();
        $department = MasterDepartment::where('id', $hoc->escalation)->first() ?? null;
        $tipe_pelaporan = MasterTipePelaporan::where('id', $hoc->type)->first() ?? null;
        $hse_category = MasterHseCategory::where('id', $hoc->obs_action)->first() ?? null;
        $tindakan = MasterTindakan::where('id', $hoc->tindakan_risk)->first()->tindakan ?? $hoc->others_risk ?? null;
        $kondisi = MasterKondisi::where('id', $hoc->kondisi_risk)->first()->kondisi ?? $hoc->others_risk ?? null;
        $quality_category = MasterQualityCategory::where('id', $hoc->quality_category)->first() ?? null;
        $quality_specific = MasterQualitySpecific::where('id', $hoc->quality_specific)->first() ?? null;
        $impact = MasterImpact::where('id', $hoc->impact)->first() ?? null;
        $probability = MasterProbability::where('id', $hoc->probability)->first() ?? null;
        $risk_level = MasterRiskLevel::where('id', $hoc->risk_level)->first() ?? null;
        $department = MasterDepartment::where('id', $hoc->escalation)->first() ?? null;
        $impact_list = MasterImpact::all() ?? null;
        $probability_list = MasterProbability::all() ?? null;
        $risk_level_list = MasterRiskLevel::all() ?? null;
        $department_list = MasterDepartment::all() ?? null;
        $adminQhse = MasterEmployee::where('nik_karyawan', $hoc->assign_to)->first() ?? null;
        $history_hoc = HistoryHoc::where('hoc_id', $hoc->id)->orderBy('created_at', 'desc')->get() ?? null;
        $evidence = HocEvidence::where('hoc_id', $hoc->id)->get();
        $emp_evidence = HocEmployeeEvidence::where('hoc_id', $hoc->id)->get() ?? null;
        $status = Status::where('id', $hoc->status_id)->first();

        // dd($tipe_pelaporan);
        $data = [
            "title" => "HOC's Detail",
            "hoc" =>  $hoc,
            "employee" =>  $employee,
            "tipe_pelaporan" =>  $tipe_pelaporan,
            "department" => $department,
            "quality_category" => $quality_category,
            "quality_specific" => $quality_specific,
            "hse_category" => $hse_category,
            "tindakan" => $tindakan,
            "kondisi" => $kondisi,
            "impact" => $impact,
            "probability" => $probability,
            "risk_level" => $risk_level,
            "impact_list" => $impact_list,
            "probability_list" => $probability_list,
            "risk_level_list" => $risk_level_list,
            "department_list" => $department_list,
            "admin" => $adminQhse,
            "history" => $history_hoc,
            "evidence" => $evidence,
            "emp_evidence" => $emp_evidence,
            "status" => $status,
        ];

        // Filter out null or empty values
        // $data = array_filter($data, function($value) {
        //     return $value !== null;
        // });

        return view('backend.qhse.department.show', compact('data'));
    }

    public function getQualitySpecific(Request $request)
    {
        $qualitySpecific = MasterQualitySpecific::where('quality_category_id', $request->input('quality_category_id'))->get();

        return response()->json($qualitySpecific);
    }

    public function getDataHoc($id)
    {
        $hoc = Hoc::with('user')->find($id);
        $employee = MasterEmployee::where('nik_karyawan', $hoc->user->nik)->first();
        $department = MasterDepartment::where('hris_id', $hoc->escalation)->first() ?? null;
        $tipe_pelaporan = MasterTipePelaporan::where('id', $hoc->type)->first() ?? null;
        $hse_category = MasterHseCategory::where('id', $hoc->obs_action)->first() ?? null;
        $tindakan = MasterTindakan::where('id', $hoc->tindakan_risk)->first()->tindakan ?? $hoc->others_risk ?? null;
        $kondisi = MasterKondisi::where('id', $hoc->kondisi_risk)->first()->kondisi ?? $hoc->others_risk ?? null;
        $quality_category = MasterQualityCategory::where('id', $hoc->quality_category)->first() ?? null;
        $quality_specific = MasterQualitySpecific::where('id', $hoc->quality_specific)->first() ?? null;
        $impact = MasterImpact::where('id', $hoc->impact)->first() ?? null;
        $probability = MasterProbability::where('id', $hoc->probability)->first() ?? null;
        $risk_level = MasterRiskLevel::where('id', $hoc->risk_level)->first() ?? null;
        $department = MasterDepartment::where('id', $hoc->escalation)->first() ?? null;
        $impact_list = MasterImpact::all() ?? null;
        $probability_list = MasterProbability::all() ?? null;
        $risk_level_list = MasterRiskLevel::all() ?? null;
        $department_list = MasterDepartment::all() ?? null;
        $adminQhse = MasterEmployee::where('nik_karyawan', $hoc->assign_to)->first() ?? null;
        $history_hoc = HistoryHoc::where('hoc_id', $hoc->id)->orderBy('created_at', 'desc')->get() ?? null;
        $evidence = HocEvidence::where('hoc_id', $hoc->id)->get();
        $emp_evidence = HocEmployeeEvidence::where('hoc_id', $hoc->id)->get() ?? null;
        $status = Status::where('id', $hoc->status_id)->first();

        $data = [
            "title" => "HOC Employee Detail",
            "hoc" =>  $hoc,
            "employee" =>  $employee,
            "department" => $department,
            "tipe_pelaporan" => $tipe_pelaporan,
            "quality_category" => $quality_category,
            "quality_specific" => $quality_specific,
            "hse_category" => $hse_category,
            "tindakan" => $tindakan,
            "kondisi" => $kondisi,
            "impact" => $impact,
            "probability" => $probability,
            "risk_level" => $risk_level,
            "impact_list" => $impact_list,
            "probability_list" => $probability_list,
            "risk_level_list" => $risk_level_list,
            "department_list" => $department_list,
            "admin" => $adminQhse,
            "history" => $history_hoc,
            "evidence" => $evidence,
            "emp_evidence" => $emp_evidence,
            "status" => $status,
        ];

        return json_encode($data);
    }
}

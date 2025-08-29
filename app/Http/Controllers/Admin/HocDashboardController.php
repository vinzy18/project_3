<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use DataTables;

use App\Models\Hoc;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use App\Models\MasterHseCategory;
use App\Models\MasterQualityCategory;
use App\Models\MasterRiskLevel;
use App\Models\MasterTipePelaporan;
use App\Models\Status;

class HocDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function indexManager()
    {
        // Header Menu
        $status_ticket = [
            'reject' => Status::where('name', 'Rejected')->first()->id ?? null,
            'resolve' => Status::where('name', 'Resolve')->first()->id ?? null,
            'assign' => Status::where('name', 'Assign')->first()->id ?? null,
            'close' => Status::where('name', 'Closed')->first()->id ?? null,
            // Add other permissions here if needed
        ];
        // dd($status_ticket);

        // Data HOC (Current month)
        $currentMonth = Carbon::now()->month;
        $count_emp = MasterEmployee::where('status', '!=', 3)->count();
        $hoc_all = Hoc::whereMonth('created_at', $currentMonth)->count();
        $quality_report = Hoc::where('type', 1)->whereMonth('created_at', $currentMonth)->count();
        $hse_report = Hoc::where('type', 2)->whereMonth('created_at', $currentMonth)->count();
        if($hoc_all > 0){
            $quality_percentage = round(($quality_report/$hoc_all) * 100, 2);
            $hse_percentage = round(($hse_report/$hoc_all) * 100, 2);
        } else {
            $quality_percentage = 0;
            $hse_percentage = 0;
        }

        $submitted_employee = Hoc::distinct('nik')->whereMonth('created_at', $currentMonth)->count();
        $submitted_ho = DB::table('hocs')
                        ->leftJoin('master_employees', 'master_employees.nik_karyawan', '=', 'hocs.nik')
                        ->distinct('hocs.nik')
                        ->where('master_employees.lokasi_kerja', 'Head Office')
                        ->whereMonth('hocs.created_at', $currentMonth)
                        ->count();
        $submitted_site = DB::table('hocs')
                        ->leftJoin('master_employees', 'master_employees.nik_karyawan', '=', 'hocs.nik')
                        ->distinct('hocs.nik')
                        ->where('master_employees.lokasi_kerja', 'Site')
                        ->whereMonth('hocs.created_at', $currentMonth)
                        ->count();
        $submitted_clinic = DB::table('hocs')
                        ->leftJoin('master_employees', 'master_employees.nik_karyawan', '=', 'hocs.nik')
                        ->distinct('hocs.nik')
                        ->where('master_employees.lokasi_kerja', 'EMPI Wellness Center')
                        ->where('master_employees.lokasi_kerja', 'like', '%Clinic%')
                        ->whereMonth('hocs.created_at', $currentMonth)
                        ->count();

        $percentageEmployee = round(($submitted_employee/$count_emp) * 100, 2);
        if($submitted_employee > 0){
            $percentageHo = round(($submitted_ho/$submitted_employee) * 100, 2);
            $percentageClinic = round(($submitted_clinic/$submitted_employee) * 100, 2);
            $percentageSite = round(($submitted_site/$submitted_employee) * 100, 2);
        } else {
            $percentageHo = 0;
            $percentageClinic = 0;
            $percentageSite = 0;
        }
        // dd($precentageClinic);

        // For previous month
        $today = Carbon::today();

        // Calculate the start and end of the previous month
        $previousMonthStart = $today->subMonth()->startOfMonth()->toDateTimeString();
        $previousMonthEnd = $today->endOfMonth()->toDateTimeString();

        // Calculate the start and end of the current month
        $currentMonthStart = Carbon::now()->startOfMonth()->toDateTimeString();
        $currentMonthEnd = Carbon::now()->endOfMonth()->toDateTimeString();

        // Count tickets from the previous month
        $ticketCountPreviousMonth = Hoc::whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])
            ->count();

        // Count tickets from the current month
        $ticketCountCurrentMonth = Hoc::whereBetween('created_at', [$currentMonthStart, $currentMonthEnd])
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
            "title" => "HOC Manager Dashboard",
            "hoc_all" => $hoc_all,
            "quality_report" => $quality_report,
            "hse_report" => $hse_report,
            "quality_percentage" => $quality_percentage,
            "hse_percentage" => $hse_percentage,
            "count_emp" => $count_emp,
            "submitted_employee" => $submitted_employee,
            "submitted_ho" => $submitted_ho,
            "submitted_clinic" => $submitted_clinic,
            "submitted_site" => $submitted_site,
            "percentageEmployee" => $percentageEmployee,
            "percentageHo" => $percentageHo,
            "percentageClinic" => $percentageClinic,
            "percentageSite" => $percentageSite,
            "percentage" => $percentageChangeFormatted,
            "hoc_reject" => Hoc::where('status_id', $status_ticket['reject'])->count(),
            "hoc_resolve" => Hoc::where('status_id', $status_ticket['resolve'])->count(),
            "hoc_assign" => Hoc::where('status_id', $status_ticket['assign'])->count(),
            "hoc_close" => Hoc::where('status_id', $status_ticket['close'])->count(),
        ];
        // dd($status_ticket['reject']);
        return view('backend.dashboard_manager_hoc', compact('data'));
    }

    public function filterDataManager(Request $request)
    {
        $year = $request->input('tahun');
        $month = $request->input('bulan');

        $output = array();
        try {
            // Grafik Bulan Tahun
            $monthly_data = array();
            for ($i = 1; $i <= 12; $i++) {
                $semua_bulan = str_pad($i, 2, "0", STR_PAD_LEFT); // Looping semua bulan
                $monthly_data[] = [
                    'bulan' => date('M', mktime(0, 0, 0, $i, 1)),
                    'hoc_all_yearly' => $this->data_hoc('all', $semua_bulan, $year),
                    'hoc_quality_yearly' => $this->data_hoc('quality_yearly', $semua_bulan, $year),
                    'hoc_hse_yearly' => $this->data_hoc('hse_yearly', $semua_bulan, $year),
                ];
            }

            $monthly = [
                'data' => $monthly_data,
            ];

            // Counting data (month)
            $month_data[] = [
                'hoc_all_monthly' => $this->data_hoc('all', $month, $year),
                'hoc_quality_monthly' => $this->data_hoc('quality', $month, $year),
                'hoc_hse_monthly' => $this->data_hoc('hse', $month, $year),
                'hoc_employee' => $this->data_hoc('employee', $month, $year),
                'hoc_ho' => $this->data_hoc('ho', $month, $year),
                'hoc_site' => $this->data_hoc('site', $month, $year),
                'hoc_clinic' => $this->data_hoc('clinic', $month, $year),
                'count_emp' => MasterEmployee::where('status', '!=', 3)->count(),
            ];

            $filtered_month = [
                'data' => $month_data,
            ];

            // Counting Hoc Category
            $currentMonth = Carbon::now()->month;
            $hoc_quality = MasterQualityCategory::all()->pluck('name');
            $queryQuality = MasterQualityCategory::select([
                'master_quality_categories.name as name',
                DB::raw("(SELECT COUNT(DISTINCT nik) FROM (
                SELECT h1.*
                FROM hocs h1
                JOIN (
                    SELECT nik, MIN(created_at) AS created_at
                    FROM hocs
                    WHERE EXTRACT(MONTH FROM created_at) = $month
                       AND EXTRACT(YEAR FROM created_at) = $year
                       AND quality_report_type != 'Reguler'
                    GROUP BY nik
                ) h2 ON h1.created_at = h2.created_at
                ) as h WHERE quality_category = master_quality_categories.id AND EXTRACT(MONTH FROM created_at) = $month) as total")
            ])->get();

            $quality = [
                'hoc_quality' => $hoc_quality,
                'data' => $queryQuality,
            ];

            $hoc_hse = MasterHseCategory::all()->pluck('name');
            $queryHse = MasterHseCategory::select([
                'master_hse_categories.name as name',
                DB::raw("(SELECT COUNT(DISTINCT nik) FROM (
                SELECT h1.*
                FROM hocs h1
                JOIN (
                    SELECT nik, MIN(created_at) AS created_at
                    FROM hocs
                    WHERE EXTRACT(MONTH FROM created_at) = $month
                       AND EXTRACT(YEAR FROM created_at) = $year
                    GROUP BY nik
                ) h2 ON h1.created_at = h2.created_at
                ) as h WHERE obs_action = master_hse_categories.id AND EXTRACT(MONTH FROM created_at) = $month) as total")
            ])->get();

            $hse = [
                'hoc_hse' => $hoc_hse,
                'data' => $queryHse,
            ];

            $hoc_status = Status::all()->pluck('name');
            $queryStatus = Status::select([
                                'status.name as name',
                                DB::raw("(SELECT COUNT(id)
                                        FROM hocs
                                        WHERE (quality_report_type != 'Reguler' or quality_report_type isnull)
                                        AND status_id = status.id
                                        AND EXTRACT(MONTH FROM created_at) = $month
                                        AND EXTRACT(YEAR FROM created_at) = $year) as total")
                            ])
                            ->whereIn('status.id', [1, 2, 3, 6, 11])
                            ->get();

            $status = [
                'hoc_status' => $hoc_status,
                'data' => $queryStatus,
            ];

            $hoc_risk_level = MasterRiskLevel::all()->pluck('name');
            $queryRiskLevel = MasterRiskLevel::select([
                'master_risk_levels.name as name',
                DB::raw("(SELECT COUNT(id)
                        FROM hocs
                        WHERE (quality_report_type != 'Reguler' or quality_report_type isnull)
                        AND risk_level = master_risk_levels.id
                        AND status_id != 11
                        AND EXTRACT(MONTH FROM created_at) = $month
                        AND EXTRACT(YEAR FROM created_at) = $year) as total")
            ])->get();

            $risk_level = [
                'hoc_risk_level' => $hoc_risk_level,
                'data' => $queryRiskLevel,
            ];

            $hoc_all_dept = MasterDepartment::all()->pluck('name');
            $totalEmpPerDept = DB::table('master_employees')
                            ->leftJoin('master_departments', 'master_employees.department_hris_id', '=', 'master_departments.hris_id')
                            ->select('master_departments.nama_departemen', 'master_departments.id', DB::raw('COUNT(*) as jumlah_karyawan'))
                            ->where('master_employees.status_desc', 'Active')
                            ->groupBy('master_departments.nama_departemen')
                            ->groupBy('master_departments.id')
                            ->get();
            $queryAllDept = MasterDepartment::select([
                'master_departments.nama_departemen as name',
                'master_departments.id as id',
                DB::raw("(SELECT COUNT(h.id) FROM (
                SELECT h1.*
                FROM hocs h1
                JOIN (
                    SELECT nik, MIN(created_at) AS created_at
                    FROM hocs
                    WHERE EXTRACT(MONTH FROM created_at) = $month
                       AND EXTRACT(YEAR FROM created_at) = $year
                       AND quality_report_type != 'Reguler'
                    GROUP BY nik
                ) h2 ON h1.created_at = h2.created_at
                ) as h JOIN master_employees AS me ON h.nik = me.nik_karyawan WHERE me.department_hris_id = master_departments.hris_id AND EXTRACT(MONTH FROM h.created_at) = $month AND h.type = 1) as total_quality"),
                DB::raw("(SELECT COUNT(h.id) FROM (
                SELECT h1.*
                FROM hocs h1
                JOIN (
                    SELECT nik, MIN(created_at) AS created_at
                    FROM hocs
                    WHERE EXTRACT(MONTH FROM created_at) = $month
                       AND EXTRACT(YEAR FROM created_at) = $year
                    GROUP BY nik
                ) h2 ON h1.created_at = h2.created_at
                ) as h JOIN master_employees AS me ON h.nik = me.nik_karyawan WHERE me.department_hris_id = master_departments.hris_id AND EXTRACT(MONTH FROM h.created_at) = $month AND h.type = 2) as total_hse"),
            ])->get();

            $result = $queryAllDept->map(function($dept) use ($totalEmpPerDept) {
                $totalEmp = $totalEmpPerDept->firstWhere('id', $dept->id);
                if ($totalEmp) {
                    $dept->jumlah_karyawan = $totalEmp->jumlah_karyawan;
                    $dept->percentage_quality = ($totalEmp->jumlah_karyawan > 0) ? round(($dept->total_quality / $totalEmp->jumlah_karyawan) * 100, 2) : 0;
                    $dept->percentage_hse = ($totalEmp->jumlah_karyawan > 0) ? round(($dept->total_hse / $totalEmp->jumlah_karyawan) * 100, 2) : 0;
                } else {
                    $dept->jumlah_karyawan = 0;
                    $dept->percentage_quality = 0;
                    $dept->percentage_hse = 0;
                }
                return $dept;
            });

            $all_dept = [
                'totalEmpPerDept' => $totalEmpPerDept,
                'hoc_all_dept' => $hoc_all_dept,
                'result' => $result,
                'data' => $queryAllDept,
            ];

            $data = [
                'error' => false,
                'message' => 'Data successfully filtered.',
                'quality' => $quality,
                'hse' => $hse,
                // 'department' => $department,
                'monthly' => $monthly,
                'filtered_month' => $filtered_month,
                'status' => $status,
                'risk_level' => $risk_level,
                'all_dept' => $all_dept,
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

    private function data_hoc($type, $bulan, $tahun)
    {
        try {
            if ($type == 'quality') {
                $data = DB::table('hocs as h')
                        ->select(DB::raw('COUNT(DISTINCT h.nik) as total'))
                        ->where('h.type', 1)
                        ->whereMonth('h.created_at', $bulan)
                        ->whereYear('h.created_at', $tahun)
                        ->join(
                            DB::raw("(SELECT nik, MIN(created_at) as min_created_at
                                    FROM hocs
                                    WHERE EXTRACT(MONTH FROM created_at) = {$bulan}
                                    AND EXTRACT(YEAR FROM created_at) = {$tahun}
                                    GROUP BY nik) as sub"),
                            function($join) {
                                $join->on('h.nik', '=', 'sub.nik')
                                    ->on('h.created_at', '=', 'sub.min_created_at');
                            }
                        )
                        ->count();

            } else if ($type == 'quality_yearly') {
                $data = DB::table('hocs')
                        ->where('type', 1)
                        ->where('quality_report_type', '!=', 'Reguler')
                        ->whereMonth('created_at', $bulan)
                        ->whereYear('created_at', $tahun)
                        ->count();
            } else if ($type == 'hse') {
                $data = DB::table('hocs as h')
                        ->select(DB::raw('COUNT(DISTINCT h.nik) as total'))
                        ->where('h.type', 2)
                        ->whereMonth('h.created_at', $bulan)
                        ->whereYear('h.created_at', $tahun)
                        ->join(
                            DB::raw('(SELECT nik, MIN(created_at) as min_created_at
                                    FROM hocs
                                    WHERE EXTRACT(MONTH FROM created_at) = '.$bulan.'
                                       AND EXTRACT(YEAR FROM created_at) = '.$tahun.'
                                    GROUP BY nik) as sub'),
                            function($join) {
                                $join->on('h.nik', '=', 'sub.nik')
                                    ->on('h.created_at', '=', 'sub.min_created_at');
                            }
                        )
                        ->count();
            } else if ($type == 'hse_yearly') {
                $data = DB::table('hocs')
                        ->where('type', 2)
                        ->whereMonth('created_at', $bulan)
                        ->whereYear('created_at', $tahun)
                        ->count();
            } else if ($type == 'employee') {
                $data = DB::table('hocs')
                        ->distinct('nik')
                        ->where(function($query) {
                            $query->where('quality_report_type', '!=', 'Reguler')
                                  ->orWhereNull('quality_report_type');
                        })
                        ->whereMonth('created_at', $bulan)
                        ->whereYear('created_at', $tahun)
                        ->count();
            } else if ($type == 'ho') {
                $data = DB::table('hocs')
                        ->leftJoin('master_employees', 'master_employees.nik_karyawan', '=', 'hocs.nik')
                        ->distinct('hocs.nik')
                        ->where(function($query) {
                            $query->where('quality_report_type', '!=', 'Reguler')
                                  ->orWhereNull('quality_report_type');
                        })
                        ->where('master_employees.lokasi_kerja', 'Head Office')
                        ->whereMonth('hocs.created_at', $bulan)
                        ->whereYear('hocs.created_at', $tahun)
                        ->count();
            } else if ($type == 'site') {
                $data = DB::table('hocs')
                        ->leftJoin('master_employees', 'master_employees.nik_karyawan', '=', 'hocs.nik')
                        ->distinct('hocs.nik')
                        ->where(function($query) {
                            $query->where('quality_report_type', '!=', 'Reguler')
                                  ->orWhereNull('quality_report_type');
                        })
                        ->where('master_employees.lokasi_kerja', 'Site')
                        ->whereMonth('hocs.created_at', $bulan)
                        ->whereYear('hocs.created_at', $tahun)
                        ->count();
            } else if ($type == 'clinic') {
                $data = DB::table('hocs')
                        ->leftJoin('master_employees', 'master_employees.nik_karyawan', '=', 'hocs.nik')
                        ->distinct('hocs.nik')
                        ->where(function($query) {
                            $query->where('quality_report_type', '!=', 'Reguler')
                                  ->orWhereNull('quality_report_type');
                        })
                        ->where('master_employees.work_location_id', '!=', 1)
                        ->where('master_employees.work_location_id', '!=', 4)
                        ->whereMonth('hocs.created_at', $bulan)
                        ->whereYear('hocs.created_at', $tahun)
                        ->count();
            } else {
                $data = DB::table('hocs')
                        ->where(function($query) {
                            $query->where('quality_report_type', '!=', 'Reguler')
                                ->orWhereNull('quality_report_type');
                        })
                        ->whereMonth('created_at', $bulan)
                        ->whereYear('created_at', $tahun)
                        ->count();
            }
            return $data;
        } catch (\Throwable $th) {
            // Handle the exception here, e.g., log it or return an error message
            return 0;
        }
    }

    public function indexUser()
    {
        $nik = auth()->user()->nik;
        $department = DB::table('master_departments AS md')
                        ->select(['md.nama_departemen AS name', 'md.id AS id'])
                        ->leftJoin('master_employees AS me', 'me.department_hris_id', '=', 'md.hris_id')
                        ->where('me.nik_karyawan', $nik)
                        ->first();
        $data = [
            "title" => "HOC Employee Department",
            "department" => $department,
        ];
        return view('backend.dashboard_user_hoc', compact('data'));
    }

    public function userIndexData(Request $request)
    {

        $year = $request->input('year');
        $month = $request->input('month');
        $currentMonth = Carbon::now()->month;
        $nik = auth()->user()->nik;

        if ($request->ajax()) {
            try {
                $department_id = MasterEmployee::where('nik_karyawan', $nik)->first()->department_hris_id;
                $data = DB::table('master_employees AS me')
                        ->select(
                            'me.nama_karyawan AS name',
                            'me.mobile_number AS mobile_number',
                            'me.nik_karyawan AS nik',
                            'h.type AS type',
                            'h.created_at AS created_date',
                            )
                        ->leftJoin(DB::raw("
                            (
                                SELECT * FROM hocs AS h1
                                WHERE h1.created_at = (
                                    SELECT MIN(h2.created_at)
                                    FROM hocs AS h2
                                    WHERE (quality_report_type != 'Reguler' OR quality_report_type IS NULL)
                                    AND h2.nik = h1.nik
                                    AND EXTRACT(MONTH FROM h2.created_at) = $month
                                    AND EXTRACT(YEAR FROM h2.created_at) = $year
                                )
                            ) AS h
                        "), 'h.nik', '=', 'me.nik_karyawan')
                        ->where('me.department_hris_id', $department_id)
                        ->where('me.status', 1)
                        ->orderBy('me.nama_karyawan',)
                        ->get();

                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment . '.';
                    })
                    ->addColumn('name', function ($row) {
                        return "<div>
                                    <a href='#' class='h5'>$row->name</a>
                                </div>
                                <small class='fs-12 text-muted'> <span class='font-weight-normal1'>$row->mobile_number</span></small>";
                    })
                    ->addColumn('type', function ($row) {
                        if($row->type == 1){
                            return 'Quality';
                        } else if($row->type == 2){
                            return 'Health, Safety, and Environment';
                        }
                        return '-';
                    })
                    ->addColumn('created_date', function ($row) {
                        if($row->created_date){
                            return Carbon::parse($row->created_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y');
                        }
                        return '-';
                        // return $row->obs_date;
                    })
                    // ->addColumn('waktu_observasi', function ($row) {
                    //     return $row->obs_time;
                    // })
                    ->addColumn('submitted', function ($row) {
                        if($row->created_date){
                            return '<span class="badge badge-pill badge-success">Submitted</span>';
                        }
                        return '<span class="badge badge-pill badge-danger">Not Yet</span>';
                    })
                    ->addColumn('detail', function ($row) {
                        $nik = $row->nik;
                        $hoc = Hoc::where('nik', $nik)
                                ->whereMonth('created_at', Carbon::now()->month)
                                ->whereYear('created_at', Carbon::now()->year)
                                ->orderBy('created_at', 'asc')
                                ->first() ?? null;

                        if($hoc){
                            return '<a class="btn btn-xs btn-primary openModalDetail" data-id=' . $hoc->id . '><span class="mdi mdi-information"></span> Detail</a>';
                        }
                        return '<a class="btn btn-xs disabled"><span class="mdi mdi-information"></span> Detail</a>';
                    })
                    ->rawColumns(['name', 'submitted', 'detail'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function filterDataUser(Request $request)
    {
        $year = $request->input('tahun');
        $month = $request->input('bulan');

        $nik = auth()->user()->nik;
        $currentMonth = Carbon::now()->month;
        $dept_id = MasterEmployee::where('nik_karyawan', $nik)->first()->department_hris_id;
        $department_id = MasterDepartment::where('hris_id', $dept_id)->first()->id;

        $queryHoc = MasterTipePelaporan::select([
        'master_tipe_pelaporans.name as name',
        DB::raw("(SELECT COUNT(DISTINCT nik) FROM (
            SELECT h1.*
            FROM hocs h1
            JOIN (
                SELECT nik, MIN(id) AS id
                FROM hocs
                WHERE EXTRACT(MONTH FROM created_at) = $month
                AND EXTRACT(YEAR FROM created_at) = $year
                AND department_id = $department_id
                GROUP BY nik
            ) h2 ON h1.id = h2.id
            ) as h WHERE h.type = master_tipe_pelaporans.id) as total")
            ])->get();

        // $queryHoc = MasterTipePelaporan::select([
        //     'master_tipe_pelaporans.name as name',
        //     DB::raw("(SELECT COUNT(DISTINCT nik) FROM (
        //         SELECT h1.*
        //         FROM hocs h1
        //         JOIN (
        //             SELECT nik, MIN(id) AS id
        //             FROM hocs
        //             WHERE (quality_report_type != 'Reguler' OR quality_report_type ISNULL)
        //             GROUP BY nik
        //         ) h2 ON h1.id = h2.id
        //         ) as h WHERE h.type = master_tipe_pelaporans.id
        //          AND EXTRACT(MONTH FROM h.created_at) = $currentMonth
        //          AND h.department_id = $department_id) as total")
        // ])->get();

        // $queryHoc = MasterTipePelaporan::select([
        //     'master_tipe_pelaporans.name as name',
        //     DB::raw("(SELECT COUNT(DISTINCT nik) FROM (
        //         SELECT h1.*
        //         FROM hocs h1
        //         JOIN (
        //             SELECT nik, MIN(id) AS id
        //             FROM hocs
        //             WHERE (quality_report_type != 'Reguler' OR quality_report_type ISNULL)
        //             GROUP BY nik
        //         ) h2 ON h1.id = h2.id
        //         ) as h WHERE h.type = master_tipe_pelaporans.id
        //          AND EXTRACT(MONTH FROM h.created_at) = $currentMonth
        //          AND h.department_id = $department_id) as total")
        // ])->get();

        $subquery = Hoc::select('nik as nik', DB::raw('MIN(created_at) as created_at'))
                    ->whereRaw("EXTRACT(MONTH FROM created_at) = $month AND EXTRACT(YEAR FROM created_at) = $year")
                    ->where('department_id', $department_id)
                    ->where(function($query) {
                        $query->where('quality_report_type', '!=', 'Reguler')
                            ->orWhereNull('quality_report_type');
                    })
                    ->groupBy('nik')
                    ->pluck('nik');

        $notSubmittedCount = DB::table('master_employees')
            ->leftJoin('hocs', function($join) use ($month, $year, $department_id) {
                $join->on('master_employees.nik_karyawan', '=', 'hocs.nik')
                    ->whereRaw("EXTRACT(MONTH FROM hocs.created_at) = $month AND EXTRACT(YEAR FROM hocs.created_at) = $year")
                    ->where('hocs.department_id', '=', $department_id);
            })
            ->where('master_employees.department_hris_id', $dept_id)
            ->where('master_employees.status', 1)
            ->whereNotIn('master_employees.nik_karyawan', $subquery)
            // ->whereNull('hocs.id')
            ->count();

        $queryHoc->push((object)[
            'name' => 'Not Submitted',
            'total' => $notSubmittedCount
        ]);

        $data = DB::table('master_employees AS me')
                ->select(
                    DB::raw('COUNT(*) as total_emp'),
                    DB::raw('COUNT(DISTINCT h.nik) AS total_submitted')
                    )
                ->leftJoin(DB::raw("(SELECT * FROM hocs AS h1 WHERE h1.created_at = (SELECT MAX(h2.created_at) FROM hocs AS h2 WHERE h2.nik = h1.nik
                AND (quality_report_type != 'Reguler' or quality_report_type isnull)
                AND EXTRACT(MONTH FROM h2.created_at) = $month
                AND EXTRACT(YEAR FROM h2.created_at) = $year)) AS h "), 'h.nik', '=', 'me.nik_karyawan')
                ->where('me.department_hris_id', $dept_id)
                ->where('me.status', 1)
                ->get();

        $percentageDept = $data->map(function($dept) {
            $totalEmp = $dept->total_emp;
            $totalHocs = $dept->total_submitted;

            $percentage = ($totalEmp > 0) ? round(($totalHocs / $totalEmp) * 100) : 0;
            $dept->percentage_dept = $percentage;

            return $dept;
        });

        $data = [
            "hocDept" => $queryHoc,
            "percentageDept" => $percentageDept
        ];

        return $data;
    }
}

@extends('backend.layout.app-master')
@section('css')
<link href="{!! url('assets/vendor/lightgallery/css/lightgallery.min.css') !!}" rel="stylesheet">
<link href="{!! url('assets/vendor/owl-carousel/owl.carousel.css') !!}" rel="stylesheet">
@endsection
@section('content')
@php
use Carbon\Carbon;
use App\Models\HRIS\LokasiKerja;
use App\Models\SAP\SAPProjectCode;
use App\Models\SAP\SAPWarehouse;
use App\Models\AssetManagement\ConfigurationAssetDepartment;

$warranty_start_date = $data['fix_assets']->warranty_start_date ? Carbon::parse($data['fix_assets']->warranty_start_date)->format('d/m/Y') : '-';
$warranty_end_date = $data['fix_assets']->warranty_end_date ? Carbon::parse($data['fix_assets']->warranty_end_date)->format('d/m/Y') : '-';

$purchase_date = $data['fix_assets']->purchase_date ? Carbon::parse($data['fix_assets']->purchase_date)->format('d/m/Y') : '-';
$last_calibration_date = $data['fix_assets']->last_calibration_date ? Carbon::parse($data['fix_assets']->last_calibration_date)->format('d/m/Y') : '-';
$next_calibration_date = $data['fix_assets']->next_calibration_date ? Carbon::parse($data['fix_assets']->next_calibration_date)->format('d/m/Y') : '-';
@endphp
<div class="page-titles">
    <div class="row">
        <div class="col-md-6">
            @can('access_master_assets')
                <a href="{{ route('master.assets.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
            @endcan
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('master.assets.print_qrcode', $data['fix_assets']->id) }}" target="_blank" class="btn btn-primary btn-xs mdi mdi-printer"> Print QR Code</a>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Asset Master Show</h4>
                </div>
                <div class="col-auto">
                    @if ($data['fix_assets']->asset_status == 'used')
                        <span class="badge bg-warning">Used</span>
                    @elseif ($data['fix_assets']->asset_status == 'available')
                        <span class="badge bg-success">Available</span>
                    @elseif ($data['fix_assets']->asset_status == 'destroy')
                        <span class="badge bg-danger">Destroyed</span>
                    @endif

                    @if ($data['fix_assets']->asset_condition == 'new')
                        <span class="badge bg-success">New</span>
                    @elseif ($data['fix_assets']->asset_condition == 'destroy')
                        <span class="badge bg-danger">Destroyed</span>
                    @elseif ($data['fix_assets']->asset_condition == 'sold')
                        <span class="badge bg-danger">Sold</span>
                    @else
                        <span class="badge bg-warning">{{ $data['fix_assets']->asset_condition }}</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="table-responsive">
                            <table class="table header-border table-responsive-sm">
                                <tbody>
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Fix Asset Number</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->fix_asset_number }}</td>
                                    </tr>
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Fix Asset Name</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->fix_asset_name }}</td>
                                    </tr>
                                    @if ($data['fix_assets']->asset_department_id != 16)
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Asset Category</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->category_item_name }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Manufacture Name</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->manufacture_name }}</td>
                                    </tr>
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Merk</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->merk }}</td>
                                    </tr>
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Type</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->type }}</td>
                                    </tr>
                                    @if ($data['fix_assets']->asset_department_id != 16)
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Model</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->model }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Asset Department</th>
                                        <td style="width: 70%;">{{ ConfigurationAssetDepartment::where('department_hris_id', $data['fix_assets']->asset_department_id)->first()->department_name ?? '-' }}</td>
                                    </tr>
                                    @if ($data['fix_assets']->asset_department_id == 3)
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Asset Location</th>
                                        <td style="width: 70%;">{{ LokasiKerja::where('hris_id', $data['fix_assets']->asset_location_id)->first()->nama_lokasi ?? '-' }}</td>
                                    </tr>
                                    @if (!empty($data['fix_assets']->project_code))
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Site Name</th>
                                        <td style="width: 70%;">{{ SAPProjectCode::where('PrjCode', $data['fix_assets']->project_code)->first()->PrjName ?? '-' }}</td>
                                    </tr>
                                    @endif
                                    @endif
                                    @if ($data['fix_assets']->asset_department_id == 16)
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Asset Location</th>
                                        <td style="width: 70%;">{{ SAPWarehouse::where('WhsCode', $data['fix_assets']->warehouse_code)->first()->WhsName ?? '-' }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Warranty Period</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->warranty_period }} <span class="badge bg-success">month</span></td>
                                    </tr>
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Warranty Start Date</th>
                                        <td style="width: 70%;">{{ $warranty_start_date }}</td>
                                    </tr>
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Warranty End Date</th>
                                        <td style="width: 70%;">{{ $warranty_end_date }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="table-responsive">
                            <table class="table header-border table-responsive-sm">
                                <tbody>
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Inventory No</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->inventory_number }}</td>
                                    </tr>
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Serial Number</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->serial_number }}</td>
                                    </tr>
                                    @if ($data['fix_assets']->asset_department_id == 3)
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Service Tag</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->service_tag }}</td>
                                    </tr>
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Hostname</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->hostname }}</td>
                                    </tr>
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Processor Name</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->processor_name }}</td>
                                    </tr>
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">RAM</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->ram }}</td>
                                    </tr>
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">OS Name</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->os_name }}</td>
                                    </tr>
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">OS Version</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->os_version }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Purchase Date</th>
                                        <td style="width: 70%;">{{ $purchase_date }}</td>
                                    </tr>
                                    @if ($data['fix_assets']->asset_department_id == 16)
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Need Calibration?</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->calibration }}</td>
                                    </tr>
                                    @if ($data['fix_assets']->calibration == 'yes')
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Certificate Number</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->last_certificate_no }}</td>
                                    </tr>
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Last Calibration Date</th>
                                        <td style="width: 70%;">{{ $last_calibration_date }}</td>
                                    </tr>
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Next Calibration Date</th>
                                        <td style="width: 70%;">{{ $next_calibration_date }}</td>
                                    </tr>
                                    @endif
                                    @endif
                                    <tr>
                                        <th style="width: 30%;" class="text-dark">Supplier Name</th>
                                        <td style="width: 70%;">{{ $data['fix_assets']->supplier_name }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="col-xl-12 col-md-6 mb-4">
                                <h4 class="fs-20 mb-4">Attachment</h4>
                                <div class="testimonial-one owl-carousel  p-0 rounded overflow-hidden">
                                    @foreach ($data['attachments'] as $item)
                                    <div class="items">
                                        <div class="position-relative image">
                                            <div id="lightgallery" class="row" style="margin-bottom: -45px;">
                                                <a href="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}" data-exthumbimage="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}" data-src="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}" class="col-sm-12 col-md-12 mb-4">
                                                    <img src="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}" class="w-100 rounded" alt="">
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('backend/asset_management/master_assets/tab_detail')
@endsection

@section('script')
@parent
<script src="{!! url('assets/vendor/lightgallery/js/lightgallery-all.min.js') !!}"></script>
<script src="{!! url('assets/vendor/owl-carousel/owl.carousel.js') !!}"></script>
<script>
    function carouselReview(){
        /*  testimonial one function by = owl.carousel.js */
        jQuery('.testimonial-one').owlCarousel({
            loop:true,
            autoplay:true,
            margin:0,
            nav:true,
            dots: false,
            navText: ['<i class="fa fa-caret-left"></i>', '<i class="fa fa-caret-right"></i>'],
            responsive:{
                0:{
                    items:1
                },
                
                480:{
                    items:1
                },			
                
                767:{
                    items:1
                },
                1000:{
                    items:1
                }
            }
        })		
        /*Custom Navigation work*/
        jQuery('#next-slide').on('click', function(){
            $('.testimonial-one').trigger('next.owl.carousel');
        });

        jQuery('#prev-slide').on('click', function(){
            $('.testimonial-one').trigger('prev.owl.carousel');
        });
        /*Custom Navigation work*/
    }

    $(document).ready(function(){
        var table_acc = $('#datatable-acc').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('master.assets.acc_data') }}",
                data: function (d) {
                    d.asset_id = `{{ $data['fix_assets']->id }}`;
                }
            },
            columns: [
                { data: 'item_code' },
                { data: 'item_name' },
                { data: 'qty_show', class:'text-center' },
            ]
        });
    });
    
    jQuery(window).on('load',function(){
        setTimeout(function(){
            carouselReview();
        }, 1000); 
    });

    $('#lightgallery').lightGallery({
			loop:true,
			thumbnail:true,
			exThumbImage: 'data-exthumbimage'
		});
</script>
@endsection

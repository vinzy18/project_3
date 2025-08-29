@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-4">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Item Master Form</h4>
                </div>
            </div>
            <div class="card-body">
                <form action="#" method="POST" id="formMasterItem" autocomplete="off">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modal_item"> Select Item Master From SAP</button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <input type="hidden" id="item_id" name="id" value="">
                            <div class="form-group">
                                <label><b>Item Code<span class="text-danger">*</span></b></label>
                                <input type="text" name="kode_item" id="kode_item" class="form-control form-control-sm" placeholder="If Null Value Then Item Code Generate Automatically">
                            </div>
                            <div class="form-group">
                                <label><b>Item Name<span class="text-danger">*</span></b></label>
                                <input type="text" name="nama_item" id="nama_item" class="form-control form-control-sm text-uppercase required" required placeholder="Item Name">
                            </div>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="search"><b>Item Group<span class="text-danger">*</span></b></label>
                                    <select name="item_group" id="item_group" class="form-control form-control-sm required select2">
                                        <option value="">Item Group</option>
                                        @foreach ($data['item_groups'] as $row)
                                        <option value="{{ $row->ItmsGrpCod }}">{{ $row->ItmsGrpCod . ' - ' .$row->ItmsGrpNam }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <!-- <div class="col-md-6">
                                    <div class="form-group">
                                        <label><b>Purc. UOM<span class="text-danger">*</span></b></label>
                                        <input type="text" name="purc_uom" id="purc_uom" class="form-control form-control-sm text-uppercase" required placeholder="Purc. UOM">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><b>Sell UOM<span class="text-danger">*</span></b></label>
                                        <input type="text" name="sell_uom" id="sell_uom" class="form-control form-control-sm text-uppercase" required placeholder="Sell UOM">
                                    </div>
                                </div> -->
                            </div>
                            {{-- <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><b>Min. Stock<span class="text-danger">*</span></b></label>
                                        <input type="number" name="min_stock" class="form-control form-control-sm" required placeholder="Min Stock">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><b>Max. Stock<span class="text-danger">*</span></b></label>
                                        <input type="number" name="max_stock" class="form-control form-control-sm" required placeholder="Max Stock">
                                    </div>
                                </div>
                            </div> --}}
                            <div class="form-group">
                                <label><b>Item Type<span class="text-danger">*</span></b></label>
                                <select class="multi-select form-control form-control-sm select2" id="item_type" name="item_type">
                                    <option value="item">ITEM</option>
                                    <option value="assets">ASSET</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label><b>Status<span class="text-danger">*</span></b></label>
                                <select class="multi-select form-control form-control-sm select2" id="status" name="status">
                                    <option value="ACTIVE">ACTIVE</option>
                                    <option value="INACTIVE">INACTIVE</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xs-12 mb-3 text-end">
                            <button type="submit" id="btn_save" class="btn btn-primary btn-sm mdi mdi-content-save"> Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Item Master Data</h4>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="datatable" class="display table table-auto table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Item Code</th>
                                <th style="width: 350px;">Item Name</th>
                                {{-- <th>Min/Max Stock</th> --}}
                                <th>Stock</th>
                                <th>Item Type</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal_kartu_stock" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Kartu Stock - <span id="text_nama_item"></span> [<span id="text_kode_item"></span>]</h5>
                <button type="button" class="btn-close" id="btn-close_modal_kartu_stock" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive p-2">
                    <table id="datatable_kartu_stock" class="display table table-stripped table-hover dtKartuStock">
                        <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>User</th>
                            <th style="width: 300px;">Relasi</th>
                            <th>Keterangan</th>
                            <th>Qty</th>
                            <th>In</th>
                            <th>Out</th>
                            <th>Stock</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div id="modal_asset" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">List Asset - <span id="text_nama_item2"></span> [<span id="text_kode_item2"></span>]</h5>
                <button type="button" class="btn-close" id="btn-close_modal_datatable_assets" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive p-2">
                    <table id="datatable_assets" class="display table table-stripped table-hover dtAssets">
                        <thead>
                        <tr>
                            <th style="width: 300px;">Asset Number</th>
                            <th style="width: 300px;">Asset Name</th>
                            <th style="width: 200px;">Category</th>
                            <th style="width: 200px;">Serial Number</th>
                            <th style="width: 200px;">Location</th>
                            <th style="width: 130px;">Status</th>
                            <th style="width: 100px;">Condition</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div id="modal_item" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Item Product</h5>
                <button type="button" class="btn-close" id="btn-close_modal_alat" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <fieldset class="form-group border p-3">
                    <h4 class="text-primary mb-2">List Item Product SAP</h4>
                    <div class="row">
                        <div class="col-md-6 p-4">
                            <label for="search">Search</label>
                            <select name="item_group_search" id="item_group_search" class="form-control">
                                <option value="">Item Group</option>
                                @foreach ($data['item_groups'] as $row)
                                <option value="{{ $row->ItmsGrpCod }}">{{ $row->ItmsGrpCod . ' - ' .$row->ItmsGrpNam }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="datatable_item" class="display table table-auto table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 30px;">No</th>
                                    <th style="width: 50px;">Action</th>
                                    <th style="width: 100px;">Item Code</th>
                                    <th style="width: 300px;">Item Name</th>
                                    <th style="width: 100px;">Item Group</th>
                                    <!-- <th style="width: 300px;">Purc UOM</th>
                                    <th style="width: 100px;">Sell UOM</th> -->
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </fieldset>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div id="modal_generate" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Generate Fix Asset Master - <span id="text_nama_item3"></span> [<span id="text_kode_item3"></span>]</h5>
                <button type="button" class="btn-close" id="btn-close_modal_alat" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <input type="hidden" name="item_id_generate" id="item_id_generate" value="">
                    <input type="hidden" name="kode_item_generate" id="kode_item_generate" value="">
                    <input type="hidden" name="department_id_generate" id="department_id_generate" value="">
                    <label><b>Number of Fixed Assets you want to generate<span class="text-danger">*</span></b></label>
                    <input type="number" min="1" name="jumlah_asset" id="jumlah_asset" class="form-control form-control-sm text-uppercase required" required placeholder="Jumlah Asset">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-sm light" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-sm" id="btn_generate" data-id="" data-kode_item="" data-department_id="">Generate</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
@parent
<script>
    function confirmDelete(id) {
        console.log('Confirm delete function called with id:', id);

        const isConfirmed = confirm('Are you sure?');
        
        if (isConfirmed) {
            console.log('Confirmation is confirmed. Proceeding with form submission...');
            // Submit the form
            document.getElementById('deleteForm' + id).submit();
        } else {
            console.log('User canceled the confirmation.');
        }

        // Prevent default form submission
        console.log('Preventing default form submission.');
        return false;
    }
</script>
<script>
    function table_kartu_stock(myData = {tanggal: '', relasi: '', keterangan:'', qty:'', in:'', out:'', saldo:''}) {
        $(".dtKartuStock").DataTable().clear().destroy();
        $('.dtKartuStock').DataTable({
            data: myData,
            dom: 'lrftip',
            columns: [ 
                { data: 'tanggal' },
                { data: 'created_by' },
                { data: 'relasi' },
                { data: 'keterangan' },
                { data: 'qty' },
                { data: 'in' },
                { data: 'out' },
                { data: 'saldo' },
            ],
            orderCellsTop: true,
            order: false,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        });
    }
    function table_assets(myData = {fix_asset_number: '', fix_asset_name: '', category_item_name:'', serial_number:'', asset_location_name:'', asset_status:'', asset_condition:''}) {
        $(".dtAssets").DataTable().clear().destroy();
        $('.dtAssets').DataTable({
            data: myData,
            dom: 'lrftip',
            columns: [ 
                { data: 'fix_asset_number' },
                { data: 'fix_asset_name' },
                { data: 'category_item_name' },
                { data: 'serial_number' },
                { data: 'asset_location_name' },
                { data: 'asset_status' },
                { data: 'asset_condition' },
            ],
            orderCellsTop: true,
            order: [[ 0, 'asc' ]],
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        });
    }
</script>
<script>
    $(document).ready(function() {
        // $(".select2").select2({
        //     theme: "bootstrap-5",
        // });
        $(".select2").selectpicker('refresh');

        var table = $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('ict.item.master.data') }}",
            columns: [
                {
                    data: 'action',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'kode_item'
                },
                {
                    data: 'nama_item'
                },
                // {
                //     data: 'min_max_stock'
                // },
                {
                    data: 'stock'
                },
                {
                    data: 'item_type'
                },
                {
                    data: 'status'
                },
            ]
        });

        $('#datatable').on('click', '.btn_update', function() {
            let id = $(this).data('id');
            let kode_item = $(this).data('kode_item');
            let nama_item = $(this).data('nama_item');
            let item_group = $(this).data('item_group');
            // let purc_uom = $(this).data('purc_uom');
            // let sell_uom = $(this).data('sell_uom');
            let min_stock = $(this).data('min_stock');
            let max_stock = $(this).data('max_stock');
            let item_type = $(this).data('item_type');
            let status = $(this).data('status');

            $('[name="id"]').val(id);
            $('[name="kode_item"]').val(kode_item);
            $('[name="nama_item"]').val(nama_item);
            $('[name="item_group"]').val(item_group);
            // $('[name="purc_uom"]').val(purc_uom);
            // $('[name="sell_uom"]').val(sell_uom);
            $('[name="min_stock"]').val(min_stock);
            $('[name="max_stock"]').val(max_stock);
            $('[name="item_type"]').val(item_type);
            $('[name="status"]').val(status);

            $(".select2").selectpicker('refresh');
        });

        table.on('click', 'tbody td', function(){
            var cellIndex = table.cell(this).index().column;
            if (cellIndex !== 0) {
                let data =  table.row( $(this).parents('tr') ).data();
                let name = data.nama_item;
                let kode = data.kode_item;
                // alert(data.id)
                // console.log("ID: " +id);
                $.ajax({
                    type: 'POST',
                    url: '{{ route('ict.item.master.kartu.stock') }}',
                    headers: {'x-csrf-token': "{{ csrf_token() }}" },
                    data: data,
                    dataType: 'JSON',
                    beforeSend: function(){
                    LoadingOverlay.show();
                    },              
                    success:function(data){
                        LoadingOverlay.hide();
                        let result = data.data
                        // console.log(JSON.stringify(result));
                        table_kartu_stock(result)
                    },
                    error: function (data) {
                        LoadingOverlay.hide();
                        swal.fire({
                            title: "Failed!",
                            text: data.responseJSON.message,
                            icon: "error",
                        });
                    }
                });
                $('#modal_kartu_stock').modal('toggle');
                $('#text_nama_item').html(name);
                $('#text_kode_item').html(kode);
            }
        });

        $('#datatable').on('click', '.btn_assets', function(){
            let item_id = $(this).data('id');
            let kode_item = $(this).data('kode_item');
            let department_id = $(this).data('department_id');
            let nama_item = $(this).data('nama_item');
            
            $.ajax({
                type: 'POST',
                url: '{{ route('ict.item.master.view_assets') }}',
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    kode_item: kode_item,
                    department_id: department_id
                },
                dataType: 'JSON',
                beforeSend: function(){
                    LoadingOverlay.show();
                },              
                success:function(data){
                    LoadingOverlay.hide();
                    let result = data.data
                    // console.log(JSON.stringify(result));
                    table_assets(result)
                },
                error: function (data) {
                    LoadingOverlay.hide();
                    swal.fire({
                        title: "Failed!",
                        text: data.responseJSON.message,
                        icon: "error",
                    });
                }
            });
            $('#modal_asset').modal('toggle');
            $('#text_nama_item2').html(nama_item);
            $('#text_kode_item2').html(kode_item);
        });

        var table2 = $('#datatable_item').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route('sap.item.product.data') }}',
                data: function(d) {
                    d.item_group = $('#item_group_search').val();
                }
            },
            scrollX: true,
            columns: [
                { data: 'no', width: '30px' },
                { data: 'action', width: '50px' },
                { data: 'ItemCode', width: '100px' },
                { data: 'ItemName', width: '300px' },
                { data: 'ItmsGrpCod', width: '100px' },
            ],
        });

        $('#modal_item').on('shown.bs.modal', function () {
            table2.columns.adjust().draw();     //auto adjust lebar kolom
        });

        $('#item_group_search').change(function() {
            table2.ajax.reload();
        });

        $('#datatable_item').on('click', '.btn_add', function() {
            let item_code = $(this).data('item_code');
            let item_name = $(this).data('item_name');
            let item_group = $(this).data('item_group');
            // let purc_uom = $(this).data('purc_uom');
            // let sell_uom = $(this).data('sell_uom');
            
            $('#kode_item').val(item_code);
            $('#nama_item').val(item_name);
            $('#item_group').val(item_group);
            // $('#purc_uom').val(purc_uom);
            // $('#sell_uom').val(sell_uom);

            $('#item_group').selectpicker('refresh');
            $('#modal_item').modal('hide');
        });

        $('#datatable').on('click', '.btn_generate', function(){
            let item_id = $(this).data('id');
            let kode_item = $(this).data('kode_item');
            let department_id = $(this).data('department_id');
            let nama_item = $(this).data('nama_item');
            
            $('#modal_generate').modal('toggle');
            $('#text_nama_item3').html(nama_item);
            $('#text_kode_item3').html(kode_item);
            $('#item_id_generate').val(item_id);
            $('#kode_item_generate').val(kode_item);
            $('#department_id_generate').val(department_id);
        });

        $('#btn_generate').click(function() {
            let item_id = $('#item_id_generate').val();
            let kode_item = $('#kode_item_generate').val();
            let department_id = $('#department_id_generate').val();
            let jumlah_asset = $('#jumlah_asset').val();

            if (jumlah_asset == '') {
                swal.fire({
                    title: "Failed!",
                    text: 'Jumlah Asset Harus Diisi',
                    icon: "error",
                });
                return false;
            }

            $.ajax({
                type: 'POST',
                url: '{{ route('ict.item.master.generate.fix.asset') }}',
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    item_id: item_id,
                    kode_item: kode_item,
                    department_id: department_id,
                    jumlah_asset: jumlah_asset
                },
                dataType: 'JSON',
                beforeSend: function(){
                    LoadingOverlay.show();
                },              
                success:function(data){
                    LoadingOverlay.hide();
                    swal.fire({
                        title: "Success!",
                        text: data.message,
                        icon: "success",
                        timer: 2000,
                        showConfirmButton: false,
                    });
                    table.ajax.reload();
                    $('#modal_generate').modal('hide');
                },
                error: function (data) {
                    LoadingOverlay.hide();
                    swal.fire({
                        title: "Failed!",
                        text: data.responseJSON.message,
                        icon: "error",
                    });
                }
            });
        })

        $('#formMasterItem').submit(function (e) {
            e.preventDefault();
            var formData = new FormData($("#formMasterItem")[0]);
            
            Swal.fire({
                title: 'Save Item Master?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ok',
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('ict.item.master.store') }}",   
                        method: "POST",  
                        data: formData,  
                        contentType: false,  
                        cache: false,  
                        processData:false,  
                        dataType: "json",
                        beforeSend :function() {
                            Swal.fire('Please wait')
                            Swal.showLoading()  
                        },
                        success:function(res)  
                        {
                            swal.fire({
                                title: "Success!",
                                text: res.success,
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false,
                            });
                            table.ajax.reload();
                            $('#item_id').val('');
                            $('#formMasterItem')[0].reset();
                            $('#item_group').selectpicker('refresh');
                        },
                        error:function(res)  
                        { 
                            swal.fire({
                                title: "Failed!",
                                text: res.responseJSON.message,
                                icon: "error",
                            });
                        }
                    });
                }
            })
        });
    });
</script>
@endsection
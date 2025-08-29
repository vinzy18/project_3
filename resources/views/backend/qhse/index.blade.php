@extends('backend.layout.app-master')

@section('css')
<link href="{!! url('assets/vendor/fileinput/fileinput.min.css') !!}" rel="stylesheet">
@endsection

@section('content')


<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">HOC History</h4>
                @can('hoc_show')
                <button id="openModalBtn" class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#createModal1">+ Create HOC</button>
                @endcan
            </div>
            @include('backend.qhse.create')
            <div class="card-body">
                <div class="table-responsive ticket-table">
                    <table id="datatable"
                        class="display table table-auto table-hover dataTablesCard table-responsive-xl"
                        style="min-width: 845px">
                        <thead>
                            <tr>
                                {{-- <th>
                                <div class="form-check custom-checkbox ms-2">
                                    <input type="checkbox" class="form-check-input" id="customCheckBox2" required="">
                                    <label class="form-check-label" for="customCheckBox2"></label>
                                </div>
                            </th> --}}

                                <th>No</th>
                                <th>Status</th>
                                <th>Progress</th>
                                <th>Area Kerja</th>
                                <th>Waktu Observasi</th>
                                <th>Tipe Pelaporan</th>
                                <th>From</th>
                                <th>Assign To</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>
                        </tbody>

                    </table>
                </div>
            </div>
            {{-- @include('backend.qhse.admin.assignment') --}}
        </div>
    </div>
</div>

@endsection

@section('script')
@parent
<script src="{!! url('assets/vendor/fileinput/fileinput.min.js') !!}"></script>
<script src="{!! url('assets/vendor/fileinput/sortable.min.js') !!}"></script>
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
$(document).ready(function() {
    $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('hoc.data') }}',
        columns: [{
                data: 'no'
            },
            {
                data: 'status_id'
            },
            {
                data: 'progress'
            },
            {
                data: 'area_kerja'
            },
            {
                data: 'tanggal_dan_waktu_observasi'
            },
            // { data: 'waktu_observasi'},
            {
                data: 'jenis_pelaporan'
            },
            {
                data: 'name'
            },
            {
                data: 'assign_to'
            },
            // Add more columns if needed
            {
                data: 'action',
                orderable: false,
                searchable: false
            }
        ]
    });


});
</script>

<script>
$(document).ready(function() {

    $("#multiplefileupload").fileinput({
        'theme': 'fa',
        'uploadUrl': '#',
        showRemove: false,
        showUpload: false,
        showZoom: false,
        showCaption: false,
        browseClass: "btn btn-danger",
        browseLabel: "",
        browseIcon: "<i class='fa fa-plus'></i>",
        overwriteInitial: false,
        initialPreviewAsData: true,
        fileActionSettings: {
            showUpload: false,
            showZoom: false,
            removeIcon: "<i class='fa fa-times'></i>",
        },
        dropZoneEnabled: false,
        maxFileSize: 2048,
    })

    $("#multiplefileupload").on('click', function() {
        $('#multiplefileupload').fileinput('clear');
    })

    $('#hse').hide();
    $('#quality').hide();
    $('#evidence').hide()
    $('#type').on('change', function() {
        if ($(this).val() == "1") {
            $('#quality').show();
            $('#hse').hide();
            $('#evidence').show();
            $('#hse').find('input, textarea').val('');
        } else if ($(this).val() == "2") {
            $('#hse').show();
            $('#quality').hide();
            $('#evidence').hide();
            $('#quality').find('input, textarea').val('');
        } else {
            $('#hse').hide();
            $('#quality').hide();
            $('#evidence').hide();
            $('#quality').find('input, textarea').val('');
        }
    })

    $('#safe').hide()
    $('#unsafe').hide()
    $('#nearmiss').hide()
    $('#obs_action').on('change', function() {
        if ($(this).val() == '1') {
            $('#safe').show()
            $('#unsafe').hide()
            $('#nearmiss').hide()
            $('#evidence').show()
        } else if ($(this).val() == '2') {
            $('#safe').hide()
            $('#unsafe').show()
            $('#nearmiss').hide()
            $('#evidence').show()
        } else if ($(this).val() == '3') {
            $('#safe').hide()
            $('#unsafe').hide()
            $('#nearmiss').show()
            $('#evidence').show()
        } else {
            $('#safe').hide()
            $('#unsafe').hide()
            $('#nearmiss').hide()
            $('#evidence').hide()
        }
    })

    $('#tindakan_input').hide();
    $('#kondisi_input').hide();
    $('#others_input').hide();
    $('#tindakan_kondisi').on('change', function() {
        $('#others_input').hide()
        $('#tindakan_risk').val('').trigger('change');
        $('#kondisi_risk').val('').trigger('change');
        if ($(this).val() == "tindakan") {
            $('#tindakan_input').show();
            $('#kondisi_input').hide();
        } else if ($(this).val() == "kondisi") {
            $('#kondisi_input').show();
            $('#tindakan_input').hide();
        } else {
            $('#tindakan_input').hide();
            $('#kondisi_input').hide();
        }
    })

    $('#tindakan_risk, #kondisi_risk').on('change', function() {
        console.log($(this).val())
        var value = Number($(this).val());
        if (value == 99) {
            $('#others_input').show()
            $('#others_risk').prop('disabled', false);
            $('#others_risk').prop('required', true);
            $('#others_risk').addClass('required');
        } else {
            $('#others_input').hide()
            $('#others_risk').prop('disabled', true);
            $('#others_risk').prop('required', false);
            $('#others_risk').removeClass('required');
        }
        $('#tindakan_risk, #kondisi_risk').selectpicker('refresh');
    })


    $('#quality_department').hide();
    $('#quality_site').hide();
    $('#quality_location').on('change', function() {
        if ($(this).val() == "ho") {
            $('#quality_department').show();
            $('#quality_site').hide();
        } else if ($(this).val() == "site") {
            $('#quality_site').show();
            $('#quality_department').hide();
        } else {
            $('#quality_department').hide();
            $('#quality_site').hide();
        }
    })

    $('#quality_category').on('change', function() {
        var qualityCategoryId = $(this).val();
        // console.log($(this).val())
        if (!qualityCategoryId) {
            $('.quality_specific').prop('disabled', true)
        } else {
            $.ajax({
                url: "{{ route('hoc.getQualitySpecific') }}",
                type: 'GET',
                data: {
                    'quality_category_id': qualityCategoryId,
                },
                success: function(data) {
                    $('.quality_specific').prop('disabled', false).find('option').not(
                        ':first').remove();

                    $.each(data, function(index, value) {
                        $('#quality_specific').append('<option value="' + value.id +
                            '">' + value.name + '</option>');
                    });

                    $('#quality_specific').selectpicker('refresh');
                }
            });
        }
    })

    $('#next-page').on('click', function() {
        let error = false;

        $('#createModal1').find('.required').each(function() {
            if (!$(this).val()) {
                error = true;
                return false
            }
        })
        $('#createModal1').find('select').each(function() {
            if (!$(this).val()) {
                error = true;
                return false
            }
        })
        if (error) {
            $('#createModal1').find('.required').each(function() {
                if (!$(this).val()) {
                    console.log($(this));
                    console.log('Error required')
                    Swal.fire({
                        title: "Error!",
                        icon: "error",
                        text: "Fill all inputs!",
                        confirmButtonText: "Close",
                    });
                } else {
                    error = false
                }
            })
            $('#createModal1').find('select').each(function() {
                if (!$(this).val()) {
                    console.log($(this));
                    console.log('Error select')
                    $(this).css("border-color", "red");
                    Swal.fire({
                        title: "Error!",
                        icon: "error",
                        text: "Fill all inputs!",
                        confirmButtonText: "Close",
                    });
                } else {
                    error = false
                    $(this).css("border-color", "green");
                }
            })
            console.log('Masih Kosong')
        } else {
            $('#createModal1').modal('hide');
            $('#createModal2').modal('show');
        }
    })

    $('#submit-form').on('click', function(e) {
        // e.preventDefault()
        let error = false;

        let inputFiles = document.getElementById('multiplefileupload');
        let files = inputFiles.files
        let totalSize = 0;
        let maxSize = 2097152;

        for (var i = 0; i < files.length; i++) {
            totalSize += files[i].size;
        }
        console.log(totalSize);

        if (totalSize > maxSize) {
            Swal.fire({
                title: "IMG too large or not input yet!",
                icon: "error",
                text: "Restricted to 2MB Total File Size!",
                confirmButtonText: "Close",
            });
        } else {

            if ($('#impact').val()) {
                var dampak = $('#impact').val()
            } else if ($('#quality_impact').val()) {
                var dampak = $('#quality_impact').val()
            }

            if ($('#probability').val()) {
                var kemungkinan = $('#probability').val()
            } else if ($('#quality_probability').val()) {
                var kemungkinan = $('#quality_probability').val()
            }

            var result = dampak * kemungkinan;
            console.log(dampak)
            console.log(kemungkinan)
            console.log(result)

            function changeDate(resolveDay) {
                // Mendapatkan tanggal hari ini
                var endDate = new Date();

                // Menambahkan (resolveDay) hari ke tanggal hari ini
                endDate.setDate(endDate.getDate() + resolveDay);

                // Format tanggal ke yyyy-mm-dd
                var dd = String(endDate.getDate()).padStart(2, '0');
                var mm = String(endDate.getMonth() + 1).padStart(2, '0'); // Januari adalah 0
                var yyyy = endDate.getFullYear();

                var resultEndDate = yyyy + '-' + mm + '-' + dd;

                console.log(resultEndDate);

                // Mengatur nilai input tanggal
                $('#end_date').val(resultEndDate);
            }

            if (result < 7) {
                $('#risk_level').val(1);
                changeDate(14);
            } else if (result > 7 && result <= 15) {
                $('#risk_level').val(2);
                changeDate(7);
            } else {
                $('#risk_level').val(3);
                changeDate(3);
            }

            console.log($('#risk_level').val());

            if ($('#type').val() == "2") {
                if ($('#obs_action').val() == "1") {

                    $('#safe').find('select, .required').each(function() {
                        if (!$(this).val()) {
                            error = true;
                            return false
                        }
                    })

                } else if ($('#obs_action').val() == "2") {

                    $('#unsafe').find('select, .required').each(function() {
                        if (!$(this).is(':visible')) {
                            return;
                        }

                        if (!$(this).val()) {
                            error = true;
                            console.log('error')
                            return false
                        }
                    })

                } else if ($('#obs_action').val() == "3") {

                    $('#nearmiss').find('select, .required').each(function() {
                        if (!$(this).val()) {
                            error = true;
                            console.log('error')
                            return false
                        }
                    })

                }
            } else {
                $('#quality').find('select, .required').each(function() {
                    if (!$(this).val()) {
                        error = true;
                        return false
                    }
                })
            }

            if (files.length === 0){
                error = true;
            }

            // $('#createModal2').find('.required').each(function() {
            //     if (!$(this).val()) {
            //         error = true;
            //         return false
            //     }
            // })
            // $('#createModal2').find('select').each(function() {
            //     if (!$(this).val()) {
            //         error = true;
            //         return false
            //     }
            // })

            if (error) {
                Swal.fire({
                    title: "Error!",
                    icon: "error",
                    text: "Fill all inputs!",
                    confirmButtonText: "Close",
                });

            } else {
                Swal.fire({
                    title: "Your response will be save. Are you sure?",
                    text: "You still have chance to check your response",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Pretty sure!"
                }).then((result) => {

                    if ($('#obs_action').val() == 1) {
                        $('#status_id').val(6);
                        $('#progress').val(100);
                    }

                    if (result.isConfirmed) {

                        if ($('#type').val() == "2") {
                            $('#quality').remove();
                            if ($('#obs_action').val() == "1") {
                                $('#unsafe').remove();
                                $('#nearmiss').remove();
                                $('#risk_level').remove();
                                $('#end_date').remove();
                            } else if ($('#obs_action').val() == "2") {
                                $('#safe').remove();
                                $('#nearmiss').remove();
                            } else if ($('#obs_action').val() == "3") {
                                $('#unsafe').remove();
                                $('#safe').remove();
                                $('#risk_level').remove();
                                $('#end_date').remove();
                            }
                        } else {
                            $('#hse').remove();
                        }

                        Swal.fire({
                            title: "Data inserted!",
                            text: "Your data has been recorded.",
                            type: "success"
                        });
                        $('#form_hoc').submit();
                    }
                    console.log('submitted')
                });

            }
        }

    })

});
</script>

<script>
document.getElementById('multiplefileupload').addEventListener('change', function(event) {
    const files = event.target.files;
    let invalidFileFound = false;

    for (const file of files) {
        if (!file.type.startsWith('image/')) {
            invalidFileFound = true;
            break;
        }
    }

    if (invalidFileFound) {
        // Tampilkan pesan error menggunakan SweetAlert
        Swal.fire({
            icon: 'error',
            title: 'Invalid File',
            text: 'Only Picture File allowed!',
        });
        // Kosongkan input file
        event.target.value = '';
    }
});
</script>

@endsection

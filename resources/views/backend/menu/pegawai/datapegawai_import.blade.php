@extends('template.app_layouts')

@section('content')
    <div class="row justify-content-center"> </div>
        <div class="col-md-12">
            <div class="card">
                <h5 class="card-header">
                   Import Data Pegawai
                </h5>
                <hr class="m-0">
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-6 mb-xl-0 mb-3">
                            <div class="demo-inline-spacing">
                                @csrf
                                <form id="upload-csv-file" enctype="multipart/form-data">
                                    <div class="btn-group" role="group" aria-label="First group">
                                        <div class="input-group">
                                            <input type="file" name="files" class="form-control" id="inputGroupFile">
                                        </div>
                                        <button type="submit" class="input-group-text btn-success" id="upload-csv">Upload</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="col-xl-6 mb-xl-0 mb-3">
                            <div class="demo-inline-spacing">
                                <button type="button" class="btn btn-primary" id="btn-prosess">
                                  <span class="tf-icons bx bxs-file-export me-1"></span>Import
                                </button>
                                <button type="button" class="btn btn-secondary" id="btn-cancel">
                                  <span class="tf-icons bx bxs-eject me-1"></span>Cancel
                                </button>
                              </div>
                        </div>
                    </div>
                </div>
                <hr class="m-0 mt-2 mb-2">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-sm" id="table-import-pegawai" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>NIP</th>
                                    <th>NAMA</th>
                                    <th>PENDIDIKAN</th>
                                    <th>JURUSAN</th>
                                    <th>STATUS PEGAWAI</th>
                                    <th>JABATAN</th>
                                    <th>JENJANG FUNGSIONAL</th>
                                    <th>GOLONGAN</th>
                                </tr>
                            </thead>
                        </table>
                        {{--  {!! $models->links('pagination::bootstrap-5') !!}  --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var objSimpan = {
            tables:null,
        }
        $(document).ready(function() {

            $("#table-import-pegawai").dataTable();
            $tables = $("#table-import-pegawai");
            $("#upload-csv-file").submit(function (e) {
                e.preventDefault();
                if ($('#inputGroupFile').val().length > 0 ){
                    var formData = new FormData($('#upload-csv-file')[0]);
                    Swal.fire({
                        title: 'Upload Data Pegawai..',
                        confirmButtonText: 'Prosess..',
                        showLoaderOnConfirm: true,
                        showCancelButton: true,
                        preConfirm: function () {
                            return new Promise(function (resolve) {
                            $.ajax({
                                headers: {
                                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                                    },
                                url: "{{ route('pegawai.import.upload') }}",
                                data: formData,
                                type: 'POST',
                                contentType: false,
                                processData: false,
                                success: function(msg) {
                                    if (msg.error == false) {
                                        for (var i = 1; i < msg.data.length; i++) {
                                            $tables.dataTable().fnAddData(
                                                [
                                                    $tables.dataTable()
                                                    .fnGetData()
                                                    .length + 1,
                                                    msg.data[i][2],//nip
                                                    msg.data[i][1],//nama
                                                    msg.data[i][5],//pendidikan
                                                    msg.data[i][6],//jurusan
                                                    msg.data[i][3],//status_pegawai
                                                    msg.data[i][7],//Jabatan
                                                    msg.data[i][8],//Jenjang
                                                    msg.data[i][9],//Golongan
                                                ]
                                            );
                                        }
                                    } else {
                                        alert(msg.message);
                                    }
                                }
                            }) .done(function (data) {
                                resolve();
                            })
                        })
                        },
                        allowOutsideClick: () => !Swal.isLoading()
                    });
                }else{
                    alert("Lengkapi data untuk di simpan");
                }
            });
            $("#btn-cancel").click(function() {
                objSimpan.tables=null;
                $tables.dataTable().fnClearTable();
            });
            $("#btn-prosess").click(function() {
                if($tables.dataTable().fnGetData().length > 0){
                    objSimpan.tables = $tables.dataTable().fnGetData();
                    var data = $.base64.encode(JSON.stringify(objSimpan));
                    data = data.replaceAll(".", "^");
                    data = data.replaceAll("+", "-");
                    data = data.replaceAll("/", "_");
                    Swal.fire({
                        title: 'Import Data Pegawai..',
                        confirmButtonText: 'Prosess..',
                        showLoaderOnConfirm: true,
                        showCancelButton: true,
                        preConfirm: function () {
                            return new Promise(function (resolve) {
                    $.ajax({
                        type: "POST",
                        dataType: 'json',
                        url: "{{ route('pegawai.import.prosess') }}",
                        data: {
                            'data': data,
                            "_token": "{{ csrf_token() }}",
                        },
                        success: function(msg) {
                            if (msg.error == false) {
                                alert(msg.message);
                                window.location.reload();
                            } else {
                                alert(msg.message);
                                window.location.reload();
                            }
                        }
                    }).done(function (data) {
                        resolve();
                    })
                })
                },
                    allowOutsideClick: () => !Swal.isLoading()
                });
                }else{
                    alert("Tabel masih kosong..");
                }
            });
        });

    </script>
@endsection()

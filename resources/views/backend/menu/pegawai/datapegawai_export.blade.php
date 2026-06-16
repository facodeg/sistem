@extends('template.app_layouts')

@section('content')
    <div class="row justify-content-center"> </div>
        <div class="col-md-12">
            <div class="card">
                <h5 class="card-header">
                   Export Data Pegawai
                </h5>
                <hr class="m-0">
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-6 mb-xl-0 mb-3">
                            <div class="demo-inline-spacing">
                                <div class="btn-group" role="group" aria-label="First group">
                                    <div class="input-group">
                                        <input type="file" class="form-control" id="inputGroupFile">
                                        <label class="input-group-text" for="inputGroupFile">Upload</label>
                                    </div>
                                </div>
                                </div>
                        </div>
                        <div class="col-xl-6 mb-xl-0 mb-3">
                            <div class="demo-inline-spacing">
                                <button type="button" class="btn btn-primary">
                                  <span class="tf-icons bx bxs-file-export me-1"></span>Prosess
                                </button>
                                <button type="button" class="btn btn-secondary">
                                  <span class="tf-icons bx bxs-eject me-1"></span>Cancel
                                </button>
                              </div>
                        </div>
                    </div>
                </div>
                <hr class="m-0 mt-2 mb-2">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-sm" id="table-export-pegawai" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>NIP</th>
                                    <th>NAMA</th>
                                    <th>KELAMIN</th>
                                    <th>STATUS PEGAWAI</th>
                                    <th>PENDIDIKAN</th>
                                    <th>JABATAN</th>
                                    <th>JENJANG FUNGSIONAL</th>
                                    <th>GOLONGAN</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                        {{--  {!! $models->links() !!}  --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#table-export-pegawai").DataTable();
        });
    </script>
@endsection()

@extends('template.app_layouts')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-12">
            @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
            @endif
            {!! Form::model($model, [
                'route' => $route,
                'method' => $method,
                'files' => true,
                'enctype' => 'multipart/form-data',
            ]) !!}
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            {{ $title }}
                        </div>
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label for="roles">Hak Aksess</label>
                                {!! Form::select('roles', $roles, null, ['class' => 'form-control select2', 'required']) !!}
                                <span class="text-danger">{{ $errors->first('roles') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="units">Unit Pengguna</label>
                                {!! Form::select('units',$units, null, ['class' => 'form-control select2' ,'required','id' => 'units']) !!}
                                <span class="text-danger">{{ $errors->first('units') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="mainmenu">Main Menu</label>
                                <select name="mainmenu" id="mainmenu" class="form-control select2" required></select>
                                <span class="text-danger">{{ $errors->first('mainmenu') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="listsmenu">List Menu</label>
                                {!! Form::select('listsmenu', $lists, null, ['class' => 'form-control select2', 'required']) !!}
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="urutan">Urutan Menu</label>
                                <div class="input-group">
                                    <span class="input-group-text">No</span>
                                    {!! Form::select(
                                        'urutan',
                                        [
                                            '' => 'Pilih...',
                                            '1' => 'Satu',
                                            '2' => 'Dua',
                                            '3' => 'Tiga',
                                            '4' => 'Empat',
                                            '5' => 'Lima',
                                            '6' => 'Enam',
                                            '7' => 'Tujuh',
                                            '8' => 'Delapan',
                                            '9' => 'Sembilan',
                                            '10' => 'Sepuluh',
                                        ],
                                        null,
                                        ['class' => 'form-control', 'required', 'id' => 'urutan'],
                                    ) !!}
                                </div>
                                <span class="text-danger">{{ $errors->first('urutan') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="rdi-status" class="fw-medium d-block mb-3">Status Previlage</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input " type="radio" name="rdi-status" id="rdiNonaktive"
                                        value="N" required>
                                    <label class="form-check-label" for="rdi-jenis">Non Aktive</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="rdi-status" id="rdiAktive"
                                        value="Y" required>
                                    <label class="form-check-label" for="rdi-status">Aktive</label>
                                </div>
                                <span class="text-danger">{{ $errors->first('rdi-status') }}</span>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="text-right">
                                {!! Form::submit($button, ['class' => 'btn btn-primary mt-3']) !!}
                                {!! Form::close() !!}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card mb-4">
                        <h5 class="card-header">

                        </h5>
                        <div class="card-body">

                        </div>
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
        $(document).ready(function() {
            var status = "{{ $model->status }}";
            if (status == '' || status == 'N') {
                $('#rdiNonaktive').attr("checked", "checked");
            } else if (status == 'Y') {
                $('#rdiAktive').attr("checked", "checked");
            }
            $("#table-listmenu").DataTable();
            $('#icons').on('change', function() {
                if ($(this, 'option:selected').val() == "") {
                    $('.icons-label').text('icons');
                } else {
                    $('.icons-label').text('');
                    $('.icons-label').append('<i class="' + $(this, 'option:selected').val() + '"></i>');
                }
            });
            $('#units').on('change', function() {
                $id = $(this, 'option:selected').val();
                $.ajax({
                    type: 'POST',
                    url: "{{ route('selected.menu') }}",
                    dataType: 'json',
                    data: {
                        'id': $id,
                        "_token": "{{ csrf_token() }}",
                    },
                    success: function(data) {
                        $('#mainmenu').empty();
                        if (data.error == false) {
                            $('#mainmenu').append('<option value="">-- pilih --</option>');
                            for (var i = 0; i < data.data.length; i++) {
                                $('#mainmenu').append('<option value="' + data.data[i].id + '">' +
                                    data.data[i].name + '</option>');
                            }
                        }
                    }
                });
            });
            /*$('#mainmenu').on('change', function() {
                $id = $(this, 'option:selected').val();
                $.ajax({
                    type: 'POST',
                    url: "{{ route('selected.submenu') }}",
                    dataType: 'json',
                    data: {
                        'id': $id,
                        "_token": "{{ csrf_token() }}",
                    },
                    success: function(data) {
                        $('#name').empty();
                        if (data.error == false) {
                            $('#name').val(data.data.name);
                        } else {

                        }
                    }
                });
            });*/
            $('#tambah-data-listmenus').button().click(function() {
                $('#modal-add-listmenus').modal('show');
            });
        });
    </script>
@endsection()

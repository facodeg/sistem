@extends('template.app_layouts')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-12">
            {!! Form::model($model, ['route' => $route, 'method' => $method,'files'=>true,'enctype' => 'multipart/form-data']) !!}
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            {{ $title }}
                        </div>
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label for="units">Unit Pengguna</label>
                                {!! Form::select('units',$units, null, ['class' => 'form-control select2' ,'required']) !!}
                                <span class="text-danger">{{ $errors->first('units') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="name">Nama Modul</label>
                                {!! Form::text('name', null, ['class' => 'form-control', 'autofocus','required']) !!}
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="urutan">Urutan Menu</label>
                                <div class="input-group">
                                    <span class="input-group-text">No</span>
                                    {!! Form::select('urutan',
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
                                    ]
                                    , null, ['class' => 'form-control','required','id'=>'urutan']) !!}
                                </div>
                                <span class="text-danger">{{ $errors->first('urutan') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="routes">Route Controller</label>
                                {!! Form::text('routes','javascript:void(0);',['class' => 'form-control','required']) !!}
                                <span class="text-danger">{{ $errors->first('routes') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="icons">Icon styles</label>
                                <div class="input-group">
                                    <span class="input-group-text icons-label">Icons</span>
                                    {!! Form::select('icons',
                                        [
                                        '' => 'Pilih...',
                                        'tf-icons bx bx-dock-top' => 'tf-icons bx bx-dock-top',
                                        'tf-icons bx bx-spreadsheet' => 'tf-icons bx bx-spreadsheet',
                                        'tf-icons bx bx-book-open' => 'tf-icons bx bx-book-open',
                                        'tf-icons bx bx-cog' => 'tf-icons bx bx-cog',
                                        'tf-icons bx bx-world' => 'tf-icons bx bx-world',
                                        'tf-icons bx bx-server' => 'tf-icons bx bx-server',
                                        'tf-icons bx bx-qr-scan' => 'tf-icons bx bx-qr-scan',
                                        'tf-icons bx bx bxs-report' => 'tf-icons bx bxs-report',
                                        'tf-icons bx bx-user-pin' => 'tf-icons bx bx-user-pin',
                                        'tf-icons bx bx-user-voice' => 'tf-icons bx bx-user-voice',
                                        'tf-icons bx bxs-user-x' => 'tf-icons bx bxs-user-x',
                                        'tf-icons bx bxs-user-check' => 'tf-icons bx bxs-user-check',
                                        'tf-icons bx bxs-user-circle' => 'tf-icons bx bxs-user-circle',
                                        'tf-icons bx bxs-user-detail' => 'tf-icons bx bxs-user-detail',
                                        'tf-icons bx bx-microchip' => 'tf-icons bx bx-microchip',
                                        'tf-icons fa fa-microscope' => 'tf-icons fa fa-microscope',
                                        'tf-icons bx bxs-truck' => 'tf-icons bx bxs-truck',
                                        ]
                                        ,null, ['class' => 'form-control','required','id'=>'icons']) !!}
                                </div>
                                <span class="text-danger">{{ $errors->first('icons') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="rdi-status" class="fw-medium d-block mb-3">Status Previlage</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input " type="radio" name="rdi-status" id="rdiNonaktive" value="N" required>
                                    <label class="form-check-label" for="rdi-jenis">Non Aktive</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="rdi-status" id="rdiAktive" value="Y" required>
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
            $('#icons').on('change', function() {
                if($(this,'option:selected').val() ==""){
                    $('.icons-label').text('icons');
                }else {
                    $('.icons-label').text('');
                    $('.icons-label').append('<i class="'+$(this,'option:selected').val()+'"></i>');
                }
              });
        });
    </script>
@endsection()

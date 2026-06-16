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
                                <label for="name">Nama Menu</label>
                                {!! Form::text('name', null, ['class' => 'form-control', 'autofocus', 'required' => 'required']) !!}
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="routes">Route Controller</label>
                                {!! Form::text('routes', null, ['class' => 'form-control', 'required' => 'required']) !!}
                                <span class="text-danger">{{ $errors->first('routes') }}</span>
                            </div>
                            <div class="form-group mb-2">
                                <label for="deskripsi">Deskripsi</label>
                                {!! Form::textarea('deskripsi', $model->keterangan, [
                                    'class' => 'form-control',
                                    'rows' => '5',
                                    'cols' => '5',
                                    'placeholder' => 'Isi description',
                                    'required' => 'required',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('deskripsi') }}</span>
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
                                {!! Form::submit($button, ['class' => 'btn btn-primary']) !!}
                                <button type="button" onclick="window.location='{{ route('listmenu.index') }}'"class="btn btn-warning">Batal</button>
                                {!! Form::close() !!}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card mb-4">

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
            $('#routes').val('{{ $model->routes }}');
            var status = "{{ $model->status }}";
            if (status == '' || status == 'N') {
                $('#rdiNonaktive').attr("checked", "checked");
            } else if (status == 'Y') {
                $('#rdiAktive').attr("checked", "checked");
            }
        });
    </script>
@endsection()

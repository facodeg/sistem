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
                                <label for="struktur">Struktur Organisasi</label>
                                {!! Form::select('struktur', $struktur,$model->struktur_id, ['class'=>'form-control select2','required','autofocus'] ) !!}
                                <span class="text-danger">{{ $errors->first('struktur') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="name">Nama Unit / Instalasi</label>
                                {!! Form::text('name', null, ['class'=>'form-control','required','autofocus'] ) !!}
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="text-right">
                                {!! Form::submit($button, ['class' => 'btn btn-primary']) !!}
                                <button type="button" onclick="window.location='{{ route('struktur.index') }}'"class="btn btn-warning">Batal</button>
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
            $('#tambah-data-listmenus').button().click(function() {
                $('#modal-add-listmenus').modal('show');
            });
        });
    </script>
@endsection()

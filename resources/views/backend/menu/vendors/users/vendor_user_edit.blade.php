@extends('template.app_layouts')

@section('content')
    <div class="row justify-content-center">

        <div class="col-lg-12">
            @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
             @endif
            {!! Form::model($model, ['route' => $route, 'method' => $method,'files'=>true,
            'enctype' => 'multipart/form-data']) !!}
            <div class="row">
                <div class="col-lg-4">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="user-avatar-section">
                                <div class=" d-flex align-items-center flex-column">
                                    @if (!empty($model->foto))
                                    <img src="{{ Storage::url($model->foto) }}" alt="{{ $model->nama }}" class="img-fluid rounded my-4" height="110" width="110" id="uploadedAvatar"/>
                                    @else
                                    <img src="{{ asset('backend') }}/assets/img/avatars/1.png" alt="User Avatar" class="img-fluid rounded my-4" height="110" width="110" id="uploadedAvatar"/>
                                    @endif
                                    <div class="user-info text-center">
                                        <h4 class="mb-2">{{ $model->nama }}</h4>
                                        <span class="badge bg-label-secondary">{{ $model->role->name ?? "" }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-around flex-wrap my-4 py-3">
                                <div class="button-wrapper">
                                    <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                                      <span class="d-none d-sm-block">Upload new photo</span>
                                      <i class="bx bx-upload d-block d-sm-none"></i>
                                      {!! Form::file('image', ['class' => 'account-file-input', 'accept' => 'image/png, image/jpeg','id'=>'upload','hidden']) !!}
                                    </label>
                                    <button type="button" class="btn btn-label-secondary account-image-reset mb-4">
                                      <i class="bx bx-reset d-block d-sm-none"></i>
                                      <span class="d-none d-sm-block">Reset</span>
                                    </button>

                                    <p class="text-muted mb-0">Allowed JPG, GIF or PNG. Max size of 800K</p>
                                  </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            {{ $title }}
                        </div>
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label for="nama">Nama</label>
                                {!! Form::text('nama', null, ['class' => 'form-control', 'autofocus']) !!}
                                <span class="text-danger">{{ $errors->first('nama') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="email ">Email</label>
                                {!! Form::email('email', null, ['class' => 'form-control']) !!}
                                <span class="text-danger">{{ $errors->first('email') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="unit" class="form-label">Unit / Instalasi</label>
                                {!! Form::select('unit',$unit, $model->unit_id, ['class' => 'form-control select2','required'=>'required' ]) !!}
                                <span class="text-danger">{{ $errors->first('unit') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="roles">Hak Akses (Role)</label>
                                {!! Form::select('role',$role, $model->role_id, ['class' => 'form-control select2', ]) !!}
                                <span class="text-danger">{{ $errors->first('role') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="password ">Password</label>
                            {!! Form::password('password', ['class'=>'form-control']) !!}
                                <span class="text-danger">{{ $errors->first('password') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="Kegiatan" class="fw-medium d-block mb-3">Status User</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input " type="radio" name="rdi-status" id="rdiNonaktive" value="N" required>
                                    <label class="form-check-label" for="rdi-status">Non Aktive</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="rdi-status" id="rdiAktive" value="Y" required>
                                    <label class="form-check-label" for="rdi-status">Aktive</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 mt-3">
                <div class="card">
                    <div class="card-body">
                    {!! Form::submit($button, ['class' => 'btn btn-primary mt-3']) !!}
                    {!! Form::close() !!}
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
            let e = document.getElementById("uploadedAvatar");
            const l = document.querySelector(".account-file-input"), c = document.querySelector(".account-image-reset");
        if (e) {
            const r = e.src;
            l.onchange = ()=>{
                l.files[0] && (e.src = window.URL.createObjectURL(l.files[0]))
            }
            ,
            c.onclick = ()=>{
                l.value = "",
                e.src = r
            }
            }
            var status = "{{ $model->status }}";
            if (status == '' || status == 'N') {
                $('#rdiNonaktive').attr("checked", "checked");
            } else if (status == 'Y') {
                $('#rdiAktive').attr("checked", "checked");
            }
        });

    </script>
@endsection()

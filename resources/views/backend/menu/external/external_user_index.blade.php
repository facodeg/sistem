@extends('template.app_layouts')

@section('content')
    <div class="row justify-content-center"> </div>
        <div class="col-md-12">
            <div class="card">
                <h5 class="card-header">
                    Data User
                </h5>
                <div class="card-body">
                    <a href="{{ route('user.create') }}" class="btn btn-primary btn-sm mb-2">Tambah Data</a>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover" id="table-user" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th class="text-center">Foto</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Ipaddress</th>
                                    <th>Device</th>
                                    <th>Bergabung</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($models as $item)
                                <tr>
                                    <td >{{ $loop->iteration }}</td>
                                    <td class="text-center">
                                        @if(!empty($item->foto))
                                        <img src="{{ Storage::url($item->foto) }}" alt="{{ $item->nama }}" class="w-px-40 h-auto rounded-circle" width="45" height="45">
                                        @else
                                        <img src="{{ asset('backend') }}/assets/img/avatars/1.png" alt class="w-px-40 h-auto rounded-circle">
                                        @endif
                                    </td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td>{{ $item->ipaddress }}</td>
                                    <td>{{ $item->device }}</td>
                                    <td>
                                        {{ $item->created_at }}
                                    </td>
                                    <td class="text-center">
                                            <div class="btn-group">
                                            <a href="{{ route('user.edit', $item->id) }}" class="btn btn-warning
                                            btn-sm">
                                            <i class="fa fa-edit"></i>
                                            </a>
                                            </div>
                                    </td>
                                </tr>
                                @endforeach ()
                                @if (empty($models))
                                <tr>
                                    <td> </td>
                                    <td> </td>
                                    <td> </td>
                                    <td> </td>
                                    <td> </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#table-user").DataTable();
        });
    </script>
@endsection

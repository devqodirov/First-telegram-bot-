@extends('admin.layout')
@section('title', 'Xabarlar')
@section('content')

<div class="card">
    <div class="card-body">
        <h5 class="fw-bold mb-3">💬 Xabarlar tarixi</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Foydalanuvchi</th>
                        <th>Xabar</th>
                        <th>Sana</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $msg)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ $msg->first_name }}
                            @if($msg->username)
                                <small class="text-muted">@{{ $msg->username }}</small>
                            @endif
                        </td>
                        <td>{{ $msg->message }}</td>
                        <td>{{ \Carbon\Carbon::parse($msg->created_at)->format('d.m.Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $messages->links() }}
    </div>
</div>

@endsection

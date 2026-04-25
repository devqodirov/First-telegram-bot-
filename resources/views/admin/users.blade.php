@extends('admin.layout')
@section('title', 'Foydalanuvchilar')
@section('content')

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-3">
            <h5 class="fw-bold">👥 Foydalanuvchilar ({{ $users->total() }})</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Telegram ID</th>
                        <th>Ism</th>
                        <th>Username</th>
                        <th>Telefon</th>
                        <th>Sana</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><code>{{ $user->telegram_id }}</code></td>
                        <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                        <td>{{ $user->username ? '@'.$user->username : '—' }}</td>
                        <td>{{ $user->phone  ? '+998'.$user->phone : '_' }} </td>
                        <td>{{ \Carbon\Carbon::parse($user->created_at)->format('d.m.Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </div>
</div>

@endsection

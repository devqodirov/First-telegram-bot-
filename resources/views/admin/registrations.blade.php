@extends('admin.layout')
@section('title', 'Arizalar')
@section('content')

<div class="card">
    <div class="card-body">
        <h5 class="fw-bold mb-3">📋 Arizalar ({{ $registrations->total() }})</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Ism</th>
                        <th>Telefon</th>
                        <th>Kurs</th>
                        <th>Status</th>
                        <th>Sana</th>
                        <th>Amal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($registrations as $reg)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $reg->name }}</td>
                        <td>{{ $reg->phone }}</td>
                        <td>{{ $reg->course }}</td>
                        <td>
                            <span class="badge badge-{{ $reg->status }}">
                                @if($reg->status === 'new') 🔔 Yangi
                                @elseif($reg->status === 'contacted') 📞 Bog'lanildi
                                @elseif($reg->status === 'enrolled') ✅ Yozildi
                                @else ❌ Rad etildi
                                @endif
                            </span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($reg->created_at)->format('d.m.Y H:i') }}</td>
                        <td>
                            <form action="{{ route('admin.registrations.update', $reg->id) }}" method="POST" class="d-flex gap-1">
                                @csrf
                                <select name="status" class="form-select form-select-sm">
                                    <option value="new" {{ $reg->status==='new'?'selected':'' }}>Yangi</option>
                                    <option value="contacted" {{ $reg->status==='contacted'?'selected':'' }}>Bog'lanildi</option>
                                    <option value="enrolled" {{ $reg->status==='enrolled'?'selected':'' }}>Yozildi</option>
                                    <option value="rejected" {{ $reg->status==='rejected'?'selected':'' }}>Rad etildi</option>
                                </select>
                                <button class="btn btn-sm btn-primary">✓</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $registrations->links() }}
    </div>
</div>

@endsection

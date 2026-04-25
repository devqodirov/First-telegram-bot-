@extends('admin.layout')
@section('title', 'Jadval')
@section('content')

<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="fw-bold mb-3">➕ Yangi vaqt</h5>
                <form action="{{ route('admin.schedules.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <input name="time_slot" class="form-control" placeholder="Vaqt (masalan: 08:00 - 10:00)" required>
                    </div>
                    <div class="mb-3">
                        <input name="description" class="form-control" placeholder="Tavsif (masalan: Ertalab)">
                    </div>
                    <button class="btn btn-primary w-100">
                        <i class="fas fa-plus me-1"></i> Qo'shish
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5 class="fw-bold mb-3">📅 Jadval</h5>
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Vaqt</th>
                            <th>Tavsif</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($schedules as $s)
                        <tr>
                            <td><strong>🕐 {{ $s->time_slot }}</strong></td>
                            <td>{{ $s->description }}</td>
                            <td>
                                <form action="{{ route('admin.schedules.delete', $s->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('o`chirasizmi')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

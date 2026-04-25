@extends('admin.layout')
@section('title', 'Kurslar')
@section('content')

<div class="row g-4">
    <!-- Kurs qo'shish -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="fw-bold mb-3">➕ Yangi kurs</h5>
                <form action="{{ route('admin.courses.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <input name="emoji" class="form-control" placeholder="Emoji (masalan: 💻)" value="📚" required>
                    </div>
                    <div class="mb-2">
                        <input name="name" class="form-control" placeholder="Kurs nomi" required>
                    </div>
                    <div class="mb-2">
                        <textarea name="description" class="form-control" rows="2" placeholder="Tavsif"></textarea>
                    </div>
                    <div class="mb-2">
                        <input name="duration" class="form-control" placeholder="Muddat (masalan: 6 oy)">
                    </div>
                    <div class="mb-3">
                        <input name="price" class="form-control" placeholder="Narx (masalan: 800,000)">
                    </div>
                    <button class="btn btn-primary w-100">
                        <i class="fas fa-plus me-1"></i> Qo'shish
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kurslar ro'yxati -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5 class="fw-bold mb-3">📚 Kurslar ro'yxati</h5>
                <div class="row g-3">
                    @foreach($courses as $course)
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 position-relative">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="fw-bold mb-1">{{ $course->emoji }} {{ $course->name }}</h6>
                                    <small class="text-muted">{{ $course->description }}</small><br>
                                    <span class="badge bg-primary mt-1">{{ $course->duration }}</span>
                                    <span class="badge bg-success mt-1">{{ $course->price }} so'm</span>
                                </div>
                                <form action="{{ route('admin.courses.delete', $course->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('O`chirasizmi?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

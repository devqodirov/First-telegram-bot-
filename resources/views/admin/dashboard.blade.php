@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#4f8ef7,#1a73e8)">
            <div style="font-size:32px">👥</div>
            <h2 class="fw-bold my-1">{{ $stats['users'] }}</h2>
            <div>Foydalanuvchilar</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#2ed573,#1abc9c)">
            <div style="font-size:32px">💬</div>
            <h2 class="fw-bold my-1">{{ $stats['messages'] }}</h2>
            <div>Xabarlar</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#ff6b81,#ff4757)">
            <div style="font-size:32px">📝</div>
            <h2 class="fw-bold my-1">{{ $stats['registrations'] }}</h2>
            <div>Arizalar</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#ffa502,#ff7f50)">
            <div style="font-size:32px">🔔</div>
            <h2 class="fw-bold my-1">{{ $stats['new_reg'] }}</h2>
            <div>Yangi arizalar</div>
        </div>
    </div>
</div>

<!-- Broadcast -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">📢 Barcha foydalanuvchilarga xabar yuborish</h5>
        <form action="{{ route('admin.broadcast') }}" method="POST">
            @csrf
            <div class="mb-3">
                <textarea name="message" class="form-control" rows="4"
                    placeholder="Xabar yozing... (*bold*, _italic_ ishlatish mumkin)" required></textarea>
            </div>
            <button class="btn btn-primary">
                <i class="fas fa-paper-plane me-2"></i>Yuborish
            </button>
        </form>
    </div>
</div>

@endsection

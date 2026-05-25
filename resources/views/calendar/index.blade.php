@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Kalender Guru</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active">Kalender</li>
    </ol>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
            <div><i class="fas fa-calendar-alt me-1"></i> Jadwal & Catatan</div>
            <small class="text-muted">💡 Klik pada tanggal untuk menambah catatan</small>
        </div>
        <div class="card-body">
            <div id="calendar"></div>
        </div>
    </div>
</div>

<div class="modal fade" id="addNoteModal" tabindex="-1" aria-labelledby="addNoteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('calendar.store') }}" method="POST">
          @csrf
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title" id="addNoteModalLabel">Tambah Catatan Baru</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label fw-bold">Tanggal</label>
                  <input type="date" class="form-control" name="date" id="noteDate" readonly>
              </div>
              <div class="mb-3">
                  <label class="form-label fw-bold">Isi Catatan / Acara</label>
                  <input type="text" class="form-control" name="title" placeholder="Contoh: Rapat Wali Murid" required>
              </div>
              <div class="mb-3">
                  <label class="form-label fw-bold">Pilih Warna Label</label>
                  <input type="color" class="form-control form-control-color w-100" name="color" value="#0d6efd" title="Pilih Warna">
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Catatan</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="deleteNoteModal" tabindex="-1" aria-labelledby="deleteNoteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <form id="deleteNoteForm" method="POST">
          @csrf
          @method('DELETE')
          <div class="modal-header bg-danger text-white">
            <h5 class="modal-title" id="deleteNoteModalLabel">Hapus Catatan?</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center">
              <p>Yakin ingin menghapus catatan ini?</p>
              <h5 id="deleteNoteTitle" class="fw-bold text-danger mt-2"></h5>
          </div>
          <div class="modal-footer justify-content-center">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Hapus</button>
          </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var eventsData = {!! json_encode($events) !!}; // Data catatan dari database

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'id',
            contentHeight: 'auto',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek'
            },
            buttonText: {
                today: 'Hari Ini',
                month: 'Bulan',
                week: 'Minggu'
            },
            events: eventsData, // Memuat catatan ke kalender
            
            // FUNGSI SAAT TANGGAL DIKLIK (Tambah Catatan)
            dateClick: function(info) {
                document.getElementById('noteDate').value = info.dateStr; // Isi otomatis input tanggal
                var addModal = new bootstrap.Modal(document.getElementById('addNoteModal'));
                addModal.show();
            },

            // FUNGSI SAAT CATATAN DIKLIK (Hapus Catatan)
            eventClick: function(info) {
                // Ambil properti kustom is_mine dari event
                var isMine = info.event.extendedProps.is_mine;
                var userRole = "{{ Auth::user()->role }}";

                // Admin bisa hapus semua, Guru hanya bisa hapus miliknya sendiri
                if (userRole === 'admin' || isMine) {
                    document.getElementById('deleteNoteTitle').innerText = info.event.title;
                    document.getElementById('deleteNoteForm').action = '/calendar/' + info.event.id; 
                    var deleteModal = new bootstrap.Modal(document.getElementById('deleteNoteModal'));
                    deleteModal.show();
                } else {
                    alert('Anda tidak memiliki izin untuk menghapus catatan global dari Admin.');
                }
            }
        });
        calendar.render();
    });
</script>
@endsection
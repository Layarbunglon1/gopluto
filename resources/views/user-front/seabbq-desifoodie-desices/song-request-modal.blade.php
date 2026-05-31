<div class="modal fade" id="songRequestModal" tabindex="-1" aria-labelledby="songRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="songRequestModalLabel">Request Lagu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="songRequestForm" action="{{ route('user.front.song.request', getParam()) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <input type="text" class="form-control" name="customer_name" placeholder="Nama Anda" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" class="form-control" name="singer_name" placeholder="Nama penyanyi (opsional)">
                    </div>
                    <div class="mb-3">
                        <input type="text" class="form-control" name="song_title" placeholder="Judul lagu" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" class="form-control" value="Meja {{ session('table') }}" readonly>
                    </div>
                    <div class="mb-0">
                        <textarea class="form-control" name="message" rows="4" placeholder="Pesan tambahan untuk penyanyi (opsional)"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" form="songRequestForm" class="btn thm-btn">Kirim Request</button>
            </div>
        </div>
    </div>
</div>
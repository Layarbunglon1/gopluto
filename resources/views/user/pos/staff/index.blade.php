@extends('user.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">Staf POS</h4>
    <ul class="breadcrumbs">
      <li class="nav-home">
        <a href="{{ route('user.dashboard') }}">
          <i class="flaticon-home"></i>
        </a>
      </li>
      <li class="separator">
        <i class="flaticon-right-arrow"></i>
      </li>
      <li class="nav-item">
        <a href="#">POS</a>
      </li>
      <li class="separator">
        <i class="flaticon-right-arrow"></i>
      </li>
      <li class="nav-item">
        <a href="#">Staf POS</a>
      </li>
    </ul>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <div class="row align-items-center">
            <div class="col-lg-7">
              <div class="card-title d-inline-block">Akun Kasir / Staf POS</div>
              <p class="mb-0 mt-2 text-muted">Kelola akun khusus staf kasir. Akun di halaman ini otomatis dibatasi hanya ke menu POS.</p>
            </div>
            <div class="col-lg-5 text-lg-right mt-3 mt-lg-0">
              <button class="btn btn-primary" data-toggle="modal" data-target="#createModal">Tambah Staf POS</button>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="alert alert-info mb-4">
            Password awal yang disarankan: <strong>{{ $defaultPassword }}</strong>. Anda bisa langsung menggantinya saat membuat akun atau nanti dari form edit.
          </div>

          @if ($staffMembers->count() === 0)
            <h4 class="text-center mb-0">Belum ada staf POS.</h4>
          @else
            <div class="table-responsive">
              <table class="table table-striped mt-3" id="basic-datatables">
                <thead>
                  <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($staffMembers as $staff)
                    <tr>
                      <td>{{ trim($staff->first_name . ' ' . $staff->last_name) !== '' ? trim($staff->first_name . ' ' . $staff->last_name) : '-' }}</td>
                      <td>{{ $staff->username }}</td>
                      <td>{{ $staff->email }}</td>
                      <td>
                        @if ((int) $staff->status === 1)
                          <span class="badge badge-success">Aktif</span>
                        @else
                          <span class="badge badge-danger">Nonaktif</span>
                        @endif
                      </td>
                      <td>
                        <button
                          class="btn btn-secondary btn-sm editbtn"
                          data-toggle="modal"
                          data-target="#editModal"
                          data-staff_id="{{ $staff->id }}"
                          data-first_name="{{ $staff->first_name }}"
                          data-last_name="{{ $staff->last_name }}"
                          data-username="{{ $staff->username }}"
                          data-email="{{ $staff->email }}"
                          data-status="{{ $staff->status }}"
                        >
                          <span class="btn-label"><i class="fas fa-edit"></i></span>
                          Edit
                        </button>
                        <form class="deleteform d-inline-block" action="{{ route('user.pos.staff.delete') }}" method="post">
                          @csrf
                          <input type="hidden" name="staff_id" value="{{ $staff->id }}">
                          <button type="submit" class="btn btn-danger btn-sm deletebtn">
                            <span class="btn-label"><i class="fas fa-trash"></i></span>
                            Hapus
                          </button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Staf POS</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form id="ajaxForm" class="modal-form create" action="{{ route('user.pos.staff.store') }}" method="POST">
            @csrf
            <div class="form-group">
              <label>Nama Depan **</label>
              <input type="text" class="form-control" name="first_name" placeholder="Masukkan nama depan">
              <p id="errfirst_name" class="mb-0 text-danger em"></p>
            </div>
            <div class="form-group">
              <label>Nama Belakang</label>
              <input type="text" class="form-control" name="last_name" placeholder="Masukkan nama belakang">
              <p id="errlast_name" class="mb-0 text-danger em"></p>
            </div>
            <div class="form-group">
              <label>Username **</label>
              <input type="text" class="form-control" name="username" placeholder="Masukkan username login">
              <p id="errusername" class="mb-0 text-danger em"></p>
            </div>
            <div class="form-group">
              <label>Email **</label>
              <input type="email" class="form-control" name="email" placeholder="Masukkan email login">
              <p id="erremail" class="mb-0 text-danger em"></p>
            </div>
            <div class="form-group">
              <label>Password **</label>
              <input type="text" class="form-control" name="password" value="{{ $defaultPassword }}">
              <p id="errpassword" class="mb-0 text-danger em"></p>
            </div>
            <div class="form-group">
              <label>Status **</label>
              <select name="status" class="form-control">
                <option value="1" selected>Aktif</option>
                <option value="0">Nonaktif</option>
              </select>
              <p id="errstatus" class="mb-0 text-danger em"></p>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          <button id="submitBtn" type="button" class="btn btn-primary">Simpan</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Staf POS</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form id="ajaxEditForm" action="{{ route('user.pos.staff.update') }}" method="POST">
            @csrf
            <input id="instaff_id" type="hidden" name="staff_id">
            <div class="form-group">
              <label>Nama Depan **</label>
              <input id="infirst_name" type="text" class="form-control" name="first_name">
              <p id="eerrfirst_name" class="mb-0 text-danger em"></p>
            </div>
            <div class="form-group">
              <label>Nama Belakang</label>
              <input id="inlast_name" type="text" class="form-control" name="last_name">
              <p id="eerrlast_name" class="mb-0 text-danger em"></p>
            </div>
            <div class="form-group">
              <label>Username **</label>
              <input id="inusername" type="text" class="form-control" name="username">
              <p id="eerrusername" class="mb-0 text-danger em"></p>
            </div>
            <div class="form-group">
              <label>Email **</label>
              <input id="inemail" type="email" class="form-control" name="email">
              <p id="eerremail" class="mb-0 text-danger em"></p>
            </div>
            <div class="form-group">
              <label>Password Baru</label>
              <input id="inpassword" type="text" class="form-control" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
              <p id="eerrpassword" class="mb-0 text-danger em"></p>
            </div>
            <div class="form-group">
              <label>Status **</label>
              <select id="instatus" name="status" class="form-control">
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
              </select>
              <p id="eerrstatus" class="mb-0 text-danger em"></p>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          <button id="updateBtn" type="button" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('scripts')
  <script>
    'use strict';

    $(document).on('click', '.editbtn', function () {
      $('#instaff_id').val($(this).data('staff_id'));
      $('#infirst_name').val($(this).data('first_name'));
      $('#inlast_name').val($(this).data('last_name'));
      $('#inusername').val($(this).data('username'));
      $('#inemail').val($(this).data('email'));
      $('#instatus').val($(this).data('status'));
      $('#inpassword').val('');
    });
  </script>
@endsection
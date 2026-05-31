<footer class="footer footer-pro">
  <div class="container-fluid">
    <div class="footer-grid">
      <div class="footer-brand">
        <span class="footer-pill">Workspace Profesional</span>
        <h5>{{ $bs->website_title }}</h5>
        <p>Dashboard operasional yang lebih rapi dan nyaman dipakai untuk kasir maupun tim operasional di desktop dan mobile.</p>
      </div>

      <div class="footer-links">
        <div class="footer-link-list">
          <a href="{{ route('user.dashboard') }}">Dashboard</a>
          <a href="{{ route('user.pos') }}">Kasir POS</a>
          <a href="{{ route('user.pos.payments') }}">Pembayaran POS</a>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <div>&copy; {{ date('Y') }} {{ $bs->website_title }}. Semua hak pengelolaan tampilan disiapkan untuk operasional harian.</div>
      <div>{!! $bs->copyright_text !!}</div>
    </div>
  </div>
</footer>

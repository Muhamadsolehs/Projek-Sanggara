@php
  $activeUser = auth()->user();
  $displayName = $activeUser ? $activeUser->nama_lengkap : 'Amanah Solusi';
  $displayRole = $activeUser ? ucfirst($activeUser->role ?? 'Kasir') : 'Admin';
  $words = preg_split('/\s+/', trim($displayName));
  $initials = '';
  foreach (array_slice($words, 0, 2) as $w) {
    $initials .= strtoupper(substr($w, 0, 1));
  }
  $initials = $initials ?: 'AS';
@endphp
<div class="user-profile">
  <div class="user-avatar">{{ $initials }}</div>
  <div class="user-info">
    <span class="user-name">{{ $displayName }}</span>
    <span class="user-role">{{ $displayRole }}</span>
  </div>
  <a href="{{ url('/logout') }}" class="btn-user-more" title="Keluar / Ganti Akun" aria-label="Logout" style="display: inline-flex; align-items: center; justify-content: center; text-decoration: none;">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
  </a>
</div>

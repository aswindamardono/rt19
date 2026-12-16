<!-- ============================================================
     STAT CARDS
     ============================================================ -->
<style>
  @media (min-width: 992px) {
    .col-lg-20 {
      flex: 0 0 20%;
      max-width: 20%;
    }
  }
  .visitor-stat-card {
    background: #ffffff;
    border-radius: 1rem;
    border: 1px solid rgba(16, 185, 129, 0.14);
    box-shadow: 0 4px 12px rgba(6, 78, 59, 0.06);
    padding: 1.15rem 1.35rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    height: 100%;
  }
  .visitor-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(6, 78, 59, 0.1);
  }
  .visitor-stat-icon {
    width: 54px;
    height: 54px;
    border-radius: 0.9rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.45rem;
    flex-shrink: 0;
  }
  .visitor-stat-icon.guest {
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.15), rgba(56, 189, 248, 0.25));
    color: #0284c7;
  }
  .visitor-stat-icon.login {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(20, 184, 166, 0.25));
    color: #059669;
  }
  .visitor-stat-label {
    font-size: 0.82rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    margin-bottom: 0.2rem;
  }
  .visitor-stat-value {
    font-size: 1.75rem;
    font-weight: 800;
    color: #064e3b;
    line-height: 1.15;
    margin-bottom: 0.35rem;
  }
  .visitor-stat-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.45rem;
    font-size: 0.76rem;
    color: #475569;
  }
  .visitor-stat-pill {
    background: #f1f5f9;
    padding: 0.18rem 0.55rem;
    border-radius: 999px;
    font-weight: 600;
  }
</style>

<div class="row">
  <div class="col-lg-20 col-md-6 col-6 mb-3" data-aos="fade-up" data-aos-delay="100">
    <div class="small-box bg-primary">
      <div class="inner">
        <h3><?= number_format($total_warga) ?></h3>
        <p>Total Warga</p>
      </div>
      <div class="icon"><i class="fas fa-users"></i></div>
      <a href="<?= base_url('warga') ?>" class="small-box-footer">
        Lebih Lanjut <i class="fas fa-arrow-circle-right ml-1"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-20 col-md-6 col-6 mb-3" data-aos="fade-up" data-aos-delay="200">
    <div class="small-box bg-success">
      <div class="inner">
        <h3 style="font-size:1.4rem;">Rp <?= number_format($total_kas, 0, ',', '.') ?></h3>
        <p>Saldo Kas RT</p>
      </div>
      <div class="icon"><i class="fas fa-wallet"></i></div>
      <a href="<?= base_url('keuangan/laporan') ?>" class="small-box-footer">
        Lebih Lanjut <i class="fas fa-arrow-circle-right ml-1"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-20 col-md-6 col-6 mb-3" data-aos="fade-up" data-aos-delay="300">
    <div class="small-box bg-info">
      <div class="inner">
        <h3 style="font-size:1.4rem;">Rp <?= number_format($total_pemasukan, 0, ',', '.') ?></h3>
        <p>Pemasukan Kas</p>
      </div>
      <div class="icon"><i class="fas fa-hand-holding-usd"></i></div>
      <a href="<?= base_url('keuangan/pemasukan') ?>" class="small-box-footer">
        Lebih Lanjut <i class="fas fa-arrow-circle-right ml-1"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-20 col-md-6 col-6 mb-3" data-aos="fade-up" data-aos-delay="400">
    <div class="small-box bg-warning">
      <div class="inner">
        <h3 style="font-size:1.4rem;">Rp <?= number_format($total_pengeluaran, 0, ',', '.') ?></h3>
        <p>Pengeluaran Kas</p>
      </div>
      <div class="icon"><i class="fas fa-file-invoice-dollar"></i></div>
      <a href="<?= base_url('keuangan/pengeluaran') ?>" class="small-box-footer">
        Lebih Lanjut <i class="fas fa-arrow-circle-right ml-1"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-20 col-md-6 col-6 mb-3" data-aos="fade-up" data-aos-delay="500">
    <div class="small-box bg-danger">
      <div class="inner">
        <h3 style="font-size:1.4rem;">Rp <?= number_format($total_tunggakan, 0, ',', '.') ?></h3>
        <p>Total Tunggakan</p>
      </div>
      <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
      <a href="<?= base_url('iuran/tunggakan') ?>" class="small-box-footer">
        Lebih Lanjut <i class="fas fa-arrow-circle-right ml-1"></i>
      </a>
    </div>
  </div>
</div>

<!-- ============================================================
     STATISTIK PENGUNJUNG WEB (SEBELUM LOGIN & SUDAH LOGIN)
     ============================================================ -->
<?php
  $v_guest_total = isset($visitor_stats['guest_total']) ? (int) $visitor_stats['guest_total'] : 0;
  $v_guest_today = isset($visitor_stats['guest_today']) ? (int) $visitor_stats['guest_today'] : 0;
  $v_guest_month = isset($visitor_stats['guest_month']) ? (int) $visitor_stats['guest_month'] : 0;
  $v_login_total = isset($visitor_stats['login_total']) ? (int) $visitor_stats['login_total'] : 0;
  $v_login_today = isset($visitor_stats['login_today']) ? (int) $visitor_stats['login_today'] : 0;
  $v_login_month = isset($visitor_stats['login_month']) ? (int) $visitor_stats['login_month'] : 0;
?>
<div class="row">
  <div class="col-md-6 col-12 mb-3" data-aos="fade-up" data-aos-delay="520">
    <div class="visitor-stat-card">
      <div class="d-flex align-items-center" style="gap: 1rem; min-width: 0;">
        <div class="visitor-stat-icon guest">
          <i class="fas fa-globe"></i>
        </div>
        <div style="min-width: 0;">
          <div class="visitor-stat-label">Pengunjung Halaman Awal (Sebelum Login)</div>
          <div class="visitor-stat-value"><?= number_format($v_guest_total, 0, ',', '.') ?></div>
          <div class="visitor-stat-meta">
            <span class="visitor-stat-pill">Hari ini: <?= number_format($v_guest_today, 0, ',', '.') ?></span>
            <span class="visitor-stat-pill">Bulan ini: <?= number_format($v_guest_month, 0, ',', '.') ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-6 col-12 mb-3" data-aos="fade-up" data-aos-delay="560">
    <div class="visitor-stat-card">
      <div class="d-flex align-items-center" style="gap: 1rem; min-width: 0;">
        <div class="visitor-stat-icon login">
          <i class="fas fa-user-check"></i>
        </div>
        <div style="min-width: 0;">
          <div class="visitor-stat-label">Pengunjung Sudah Login</div>
          <div class="visitor-stat-value"><?= number_format($v_login_total, 0, ',', '.') ?></div>
          <div class="visitor-stat-meta">
            <span class="visitor-stat-pill">Hari ini: <?= number_format($v_login_today, 0, ',', '.') ?></span>
            <span class="visitor-stat-pill">Bulan ini: <?= number_format($v_login_month, 0, ',', '.') ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ============================================================
     CHART + TUNGGAKAN LIST
     ============================================================ -->
<div class="row">
  <div class="col-lg-8 mb-3" data-aos="fade-right" data-aos-delay="500">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-chart-bar mr-2 text-success"></i>Grafik Keuangan (6 Bulan Terakhir)</h3>
      </div>
      <div class="card-body">
        <canvas id="keuanganChart" height="110"></canvas>
      </div>
    </div>
  </div>

  <div class="col-lg-4 mb-3" data-aos="fade-left" data-aos-delay="600">
    <div class="card card-danger">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-exclamation-circle mr-2"></i>Warga Menunggak</h3>
      </div>
      <div class="card-body p-0">
        <ul class="list-unstyled m-0" style="max-height: 360px; overflow-y: auto;">
          <?php if (!empty($warga_menunggak)): ?>
            <?php foreach (array_slice($warga_menunggak, 0, 5) as $w): ?>
              <li style="padding: 0.85rem 1.1rem; border-bottom: 1px solid #f1f5f9;">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:0.5rem;">
                  <div style="min-width:0;">
                    <div
                      style="font-weight:600; color:var(--emerald-900); font-size:0.92rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                      <?= htmlspecialchars($w->nama_lengkap, ENT_QUOTES) ?>
                    </div>
                    <div style="font-size:0.78rem; color:#64748b; margin-top:2px;">
                      Total: <strong style="color:#dc2626;">Rp
                        <?= number_format($w->total_tunggakan, 0, ',', '.') ?></strong>
                    </div>
                  </div>
                  <span class="badge badge-warning"><?= (int) $w->bulan_menunggak ?> Bln</span>
                </div>
              </li>
            <?php endforeach; ?>
          <?php else: ?>
            <li style="padding: 2rem 1rem; text-align:center; color:#64748b;">
              <i class="fas fa-check-circle text-success"
                style="font-size:2rem; margin-bottom:0.5rem; display:block;"></i>
              Tidak ada warga menunggak
            </li>
          <?php endif; ?>
        </ul>
      </div>
      <div class="card-footer text-center" style="background: rgba(239,68,68,0.05);">
        <a href="<?= base_url('iuran/tunggakan') ?>"
          style="color:#dc2626; font-weight:600; font-size:0.85rem; text-decoration:none;">
          Lihat Semua Tunggakan <i class="fas fa-arrow-right ml-1"></i>
        </a>
      </div>
    </div>
  </div>
</div>
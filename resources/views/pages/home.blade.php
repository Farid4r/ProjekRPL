@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    {{-- ═══ HERO SECTION ═══ --}}
    <section class="hero">
        <div class="hero-shapes">
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
        </div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">🎓 Sekolah Unggulan Terakreditasi A</div>
                <h1>Selamat Datang di <span class="highlight">SMA Negeri 1</span></h1>
                <p class="hero-description">
                    Mencetak generasi unggul, berkarakter, dan berprestasi.
                    Bergabunglah bersama kami untuk meraih masa depan gemilang.
                </p>
                <div class="hero-buttons">
                    <a href="{{ route('berita.index') }}" class="btn btn-primary btn-lg">📰 Lihat Berita</a>
                    <a href="{{ route('ppdb') }}" class="btn btn-outline btn-lg">📋 Info PPDB</a>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══ SAMBUTAN KEPALA SEKOLAH ═══ --}}
    <section class="section welcome-section">
        <div class="container">
            <div class="welcome-grid animate-on-scroll">
                <div class="welcome-image">
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=500&h=400&fit=crop" alt="Kepala Sekolah">
                </div>
                <div class="welcome-content">
                    <h2>Sambutan Kepala Sekolah</h2>
                    <p>
                        Assalamu'alaikum Wr. Wb. Puji syukur kita panjatkan ke hadirat Allah SWT atas segala rahmat dan karunia-Nya.
                        Selamat datang di website resmi SMA Negeri 1.
                    </p>
                    <p>
                        Website ini kami hadirkan sebagai media informasi dan komunikasi antara sekolah dengan seluruh stakeholder pendidikan.
                        Melalui website ini, kami berharap dapat memberikan layanan informasi yang cepat, akurat, dan transparan kepada
                        siswa, orang tua, dan masyarakat umum.
                    </p>
                    <div class="welcome-name">Dr. Ahmad Suryadi, M.Pd.</div>
                    <div class="welcome-title">Kepala SMA Negeri 1</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══ STATS SECTION ═══ --}}
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card animate-on-scroll">
                    <div class="stat-icon">🎓</div>
                    <span class="stat-number" data-count="1250">0</span>
                    <div class="stat-label">Siswa Aktif</div>
                </div>
                <div class="stat-card animate-on-scroll">
                    <div class="stat-icon">👨‍🏫</div>
                    <span class="stat-number" data-count="85">0</span>
                    <div class="stat-label">Tenaga Pengajar</div>
                </div>
                <div class="stat-card animate-on-scroll">
                    <div class="stat-icon">🏆</div>
                    <span class="stat-number" data-count="150">0</span>
                    <div class="stat-label">Prestasi</div>
                </div>
                <div class="stat-card animate-on-scroll">
                    <div class="stat-icon">📚</div>
                    <span class="stat-number" data-count="12">0</span>
                    <div class="stat-label">Ekstrakurikuler</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══ BERITA TERBARU ═══ --}}
    <section class="section">
        <div class="container">
            <div class="section-header animate-on-scroll">
                <h2>Berita Terbaru</h2>
                <p>Informasi dan kegiatan terkini seputar SMA Negeri 1</p>
            </div>
            <div class="articles-grid">
                @forelse($articles as $article)
                    <div class="article-card animate-on-scroll">
                        <div class="article-card-thumb">
                            @if($article->thumbnail)
                                <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}">
                            @else
                                <img src="https://images.unsplash.com/photo-1523050854058-8df90110c476?w=400&h=250&fit=crop" alt="{{ $article->title }}">
                            @endif
                            <span class="article-card-category">{{ $article->category }}</span>
                        </div>
                        <div class="article-card-body">
                            <h3 class="article-card-title">
                                <a href="{{ route('berita.show', $article->slug) }}">{{ $article->title }}</a>
                            </h3>
                            <p class="article-card-excerpt">{{ $article->excerpt }}</p>
                            <div class="article-card-meta">
                                <span class="date">📅 {{ $article->created_at->format('d M Y') }}</span>
                                <a href="{{ route('berita.show', $article->slug) }}" class="read-more">Baca →</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p style="text-align: center; color: var(--text-muted); grid-column: 1 / -1;">Belum ada berita tersedia.</p>
                @endforelse
            </div>
            @if($articles->count() > 0)
                <div style="text-align: center; margin-top: 2.5rem;">
                    <a href="{{ route('berita.index') }}" class="btn btn-secondary">Lihat Semua Berita →</a>
                </div>
            @endif
        </div>
    </section>

    {{-- ═══ CTA PPDB ═══ --}}
    <section class="cta-section animate-on-scroll">
        <div class="container">
            <h2>📋 Pendaftaran Peserta Didik Baru</h2>
            <p>Pendaftaran PPDB Tahun Ajaran 2026/2027 sudah dibuka! Segera daftarkan putra-putri Anda.</p>
            <a href="{{ route('ppdb') }}" class="btn btn-lg">Informasi PPDB →</a>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Counter animation
    function animateCounters() {
        const counters = document.querySelectorAll('.stat-number[data-count]');
        counters.forEach(counter => {
            const target = parseInt(counter.dataset.count);
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;

            const update = () => {
                current += step;
                if (current < target) {
                    counter.textContent = Math.ceil(current);
                    requestAnimationFrame(update);
                } else {
                    counter.textContent = target + '+';
                }
            };
            update();
        });
    }

    // Trigger counter when stats section in view
    const statsSection = document.querySelector('.stats-section');
    let counterStarted = false;
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !counterStarted) {
                counterStarted = true;
                animateCounters();
            }
        });
    }, { threshold: 0.3 });
    if (statsSection) counterObserver.observe(statsSection);
</script>
@endpush

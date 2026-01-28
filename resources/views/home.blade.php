@extends('layouts.app')

@section('title', 'Home')

@section('content')

{{-- ================= HERO ================= --}}
<section class="hero">
  <div class="hero-inner">
    <span class="hero-label">Personal Trading Archive</span>

    <h1>
      Trading is a long-term discipline,<br>
      not a shortcut.
    </h1>

    <p class="hero-subtitle">
      This platform documents decisions, mistakes, and improvements —
      built to reflect a real trading process, not promises.
    </p>
  </div>
</section>

{{-- ================= MILESTONE ================= --}}
<section class="section">
  <div class="container">
    <h2 class="section-title">Trading Milestones</h2>
    <p class="section-desc">
      Progress measured through consistency, documentation, and reflection —
      not isolated results.
    </p>

    <div class="milestones">
      <div class="milestone">
        <span class="milestone-year">2023</span>
        <h3>First Live Account</h3>
        <p>Transition from demo to real risk exposure.</p>
      </div>

      <div class="milestone">
        <span class="milestone-year">2024</span>
        <h3>100+ Trades Journaled</h3>
        <p>Structured journaling to identify recurring patterns.</p>
      </div>

      <div class="milestone">
        <span class="milestone-year">2025</span>
        <h3>Risk Consistency Phase</h3>
        <p>Focus on execution quality over outcomes.</p>
      </div>
    </div>
  </div>
</section>

{{-- ================= WHY RESEARCH ================= --}}
<section class="section section-muted" id="why-section">

  {{-- decorative parallax text --}}
  <span class="bg-word left parallax" data-speed="0.2">RESEARCH</span>
  <span class="bg-word right parallax" data-speed="0.3">JOURNAL</span>

  <div class="container">
    <h2 class="section-title">Why Research & Journal Exist</h2>

    <div class="why-grid">
      <div class="why-card">
        <h3>Research</h3>
        <p>
          Research exists to slow down decision-making.
          Hypotheses are tested away from execution,
          reducing impulsive behavior in live markets.
        </p>
      </div>

      <div class="why-card">
        <h3>Journal</h3>
        <p>
          Journaling exists to remove emotion from memory.
          Every trade is recorded to objectively review
          decisions — both good and bad.
        </p>
      </div>
    </div>
  </div>
</section>

{{-- ================= TEAM ================= --}}
<section class="section">
  <div class="container">
    <h2 class="section-title">Research Team</h2>
    <p class="section-desc">
      A small team focused on process, execution, and continuous improvement.
    </p>

    <div class="team">
      <div class="team-card">
        <img
          src="{{ asset('images/team/karis.jpeg') }}"
          alt="Charisma Bayu Majestyno"
          class="avatar"
        >
        <h4>Charisma Bayu Majestyno</h4>
        <span>Trader & Research Lead</span>
        <p>Market structure, execution review, and journaling.</p>
      </div>

      <div class="team-card">
        <img
          src="{{ asset('images/team/farhan.jpeg') }}"
          alt="Farhan Nurfadjar"
          class="avatar"
        >
        <h4>Farhan Nurfadjar</h4>
        <span>Trader & Analyst</span>
        <p>Validating hypotheses and reviewing trade logic.</p>
      </div>
    </div>
  </div>
</section>

<!-- MINIMAL GATEWAY CTA -->

<section class="section gateway">
  <div class="container">

    <!-- GATEWAY GRID -->
    <div class="gateway-grid">

      <a href="{{ route('research.index') }}" class="gateway-item">
        <span class="gateway-label">Research</span>
        <h3>
          Test the idea<br>
          before risking capital
        </h3>
        <p>Hypothesis validation away from live execution</p>
        <span class="gateway-arrow">→</span>
      </a>

      <a href="{{ route('journal.index') }}" class="gateway-item">
        <span class="gateway-label">Journal</span>
        <h3>
          Review decisions<br>
          after the trade
        </h3>
        <p>Objective post-trade analysis for consistency</p>
        <span class="gateway-arrow">→</span>
      </a>

    </div>
  </div>
</section>


<script>
document.querySelectorAll('.gateway-item').forEach(item => {
  item.addEventListener('mousedown', () => {
    item.style.transform = 'scale(0.97)';
  });

  item.addEventListener('mouseup', () => {
    item.style.transform = '';
  });
});
</script>


{{-- ================= PARALLAX SCRIPT ================= --}}
<script>
(function () {
  // Global parallax handler for any element with .parallax
  const items = document.querySelectorAll('.parallax');

  if (items.length === 0) return;

  // CONFIG
  const disableOnMobile = true;
  const mobileWidth = 768;
  const fadeOffset = 150;

  if (disableOnMobile && window.innerWidth < mobileWidth) return;

  let ticking = false;

  function updateParallax() {
    const windowHeight = window.innerHeight;

    items.forEach(el => {
      const rect = el.getBoundingClientRect();
      const speed = parseFloat(el.dataset.speed) || 0.2;
      const visible = rect.top < windowHeight && rect.bottom > 0;

      if (visible) {
        const offset = (windowHeight - rect.top) * speed;
        el.style.transform = `translateY(${offset}px)`;

        // fade in when element is well into view
        if (rect.top < windowHeight - fadeOffset) {
          el.style.opacity = 1;
        } else {
          // gentle progressive opacity while entering
          const progress = Math.max(0, Math.min(1, (windowHeight - rect.top) / fadeOffset));
          el.style.opacity = progress;
        }
      } else {
        el.style.opacity = 0;
      }
    });

    ticking = false;
  }

  function onScroll() {
    if (!ticking) {
      requestAnimationFrame(updateParallax);
      ticking = true;
    }
  }

  window.addEventListener('scroll', onScroll);
  // run once to set initial positions
  updateParallax();
})();
</script>

@endsection

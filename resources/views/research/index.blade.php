@extends('layouts.app')

@section('title', 'Research')

@section('content')
<style>
  .research-header {
    text-align: center;
    margin-bottom: 64px;
    animation: fadeInDown 0.8s ease-out;
  }

  .research-header .breadcrumb {
    font-size: 14px;
    color: #6b7280;
    margin-bottom: 16px;
    text-transform: uppercase;
    letter-spacing: 1px;
  }

  .research-header h1 {
    font-size: 48px;
    font-weight: 700;
    background: linear-gradient(135deg, #1f2937, #374151);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 16px;
  }

  .research-header .desc {
    font-size: 18px;
    color: #6b7280;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
  }

  .filter-controls {
    display: flex;
    justify-content: center;
    gap: 12px;
    margin-bottom: 48px;
    flex-wrap: wrap;
    animation: fadeInUp 0.8s ease-out 0.2s both;
  }

  .filter-btn {
    padding: 8px 20px;
    border: 2px solid #e5e7eb;
    background: white;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    color: #6b7280;
    transition: all 0.3s ease;
  }

  .filter-btn:hover,
  .filter-btn.active {
    border-color: #ef4444;
    color: #ef4444;
    background: rgba(239, 68, 68, 0.05);
  }

  .research-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 24px;
    margin-bottom: 48px;
  }

  .research-card {
    position: relative;
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.320, 1);
    cursor: pointer;
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    animation: cardEntrance 0.6s ease-out both;
  }

  .research-card:nth-child(1) { animation-delay: 0.1s; }
  .research-card:nth-child(2) { animation-delay: 0.2s; }
  .research-card:nth-child(3) { animation-delay: 0.3s; }
  .research-card:nth-child(n+4) { animation-delay: 0.4s; }

  .research-card:hover {
    border-color: #ef4444;
    box-shadow: 0 20px 40px rgba(239, 68, 68, 0.15);
    transform: translateY(-8px);
  }

  .research-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #ef4444, #f97316, #eab308);
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .research-card:hover::before {
    opacity: 1;
  }

  .research-thumbnail {
    width: 100%;
    height: 200px;
    background: linear-gradient(135deg, #1f2937, #111827);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 64px;
    position: relative;
    overflow: hidden;
  }

  .research-thumbnail::after {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 30% 30%, rgba(239, 68, 68, 0.1), transparent);
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .research-card:hover .research-thumbnail::after {
    opacity: 1;
  }

  .research-content {
    padding: 24px;
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  .research-badge {
    display: inline-block;
    width: fit-content;
    padding: 6px 12px;
    background: linear-gradient(135deg, #fef2f2, #fee2e2);
    color: #ef4444;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 12px;
  }

  .research-card h3 {
    font-size: 18px;
    font-weight: 600;
    color: #111827;
    margin-bottom: 8px;
    line-height: 1.4;
  }

  .research-card p {
    font-size: 14px;
    color: #6b7280;
    line-height: 1.6;
    margin-bottom: 16px;
    flex: 1;
  }

  .research-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 16px;
    border-top: 1px solid #f3f4f6;
  }

  .research-meta {
    font-size: 12px;
    color: #9ca3af;
  }

  .download-btn {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: linear-gradient(135deg, #ef4444, #f97316);
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
  }

  .download-btn:hover {
    transform: translateX(4px);
    box-shadow: 0 8px 16px rgba(239, 68, 68, 0.3);
  }

  .empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 80px 40px;
  }

  .empty-state-icon {
    font-size: 80px;
    margin-bottom: 24px;
    opacity: 0.5;
  }

  .empty-state-text {
    font-size: 18px;
    color: #6b7280;
    margin-bottom: 24px;
  }

  .admin-section {
    margin-top: 64px;
    padding-top: 32px;
    border-top: 2px solid #f3f4f6;
    text-align: center;
  }

  .admin-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 28px;
    background: linear-gradient(135deg, #1f2937, #111827);
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
  }

  .admin-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
  }

  @keyframes fadeInDown {
    from {
      opacity: 0;
      transform: translateY(-20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes cardEntrance {
    from {
      opacity: 0;
      transform: translateY(30px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @media (max-width: 768px) {
    .research-header h1 {
      font-size: 32px;
    }

    .research-header .desc {
      font-size: 16px;
    }

    .research-grid {
      grid-template-columns: 1fr;
      gap: 20px;
    }

    .filter-controls {
      gap: 8px;
    }

    .filter-btn {
      padding: 6px 16px;
      font-size: 13px;
    }
  }
</style>

<div class="container">
  <div class="research-header">
    <div class="breadcrumb">Documents › Research</div>
    <h1>Research Methods</h1>
    <p class="desc">
      Discover our comprehensive collection of trading research, analysis, and methodologies designed to enhance your market understanding.
    </p>
  </div>

  <div class="filter-controls">
    <button class="filter-btn active" onclick="filterResearch('all')">All Research</button>
    <button class="filter-btn" onclick="filterResearch('pdf')">PDF Documents</button>
    <button class="filter-btn" onclick="filterResearch('trading')">Trading Analysis</button>
  </div>

  <div class="research-grid">
    @forelse ($researches as $research)
      <a href="{{ asset('storage/' . $research->file_path) }}" target="_blank" class="research-card" data-badge="{{ $research->badge }}">
        <div class="research-thumbnail">
          📄
        </div>
        <div class="research-content">
          <span class="research-badge">{{ $research->badge }}</span>
          <h3>{{ $research->title }}</h3>
          <p>{{ $research->description }}</p>
          <div class="research-footer">
            <span class="research-meta">PDF Document</span>
            <button class="download-btn" onclick="event.preventDefault(); window.open('{{ asset('storage/' . $research->file_path) }}', '_blank');">
              <span>↓</span> Download
            </button>
          </div>
        </div>
      </a>
    @empty
      <div class="empty-state">
        <div class="empty-state-icon">📭</div>
        <div class="empty-state-text">No research PDFs available yet.</div>
        <p style="color: #9ca3af; font-size: 14px;">Check back soon for new trading research and analysis.</p>
      </div>
    @endforelse
  </div>

  @if(auth()->check())
    <div class="admin-section">
      <a href="{{ route('admin.research.index') }}" class="admin-btn">
        <span>⚙️</span> Manage Research PDFs
      </a>
    </div>
  @endif
</div>

<script>
  function filterResearch(category) {
    const cards = document.querySelectorAll('.research-card');
    const buttons = document.querySelectorAll('.filter-btn');

    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');

    if (category === 'all') {
      cards.forEach(card => {
        card.style.display = '';
      });
    } else {
      cards.forEach(card => {
        if (card.dataset.badge.toLowerCase().includes(category)) {
          card.style.display = '';
        }
      });
    }
  }
</script>
@endsection

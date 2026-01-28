@extends('layouts.app')

@section('title', 'Manage Research')

@section('content')
<div class="container">
  <div class="breadcrumb">Admin › Research</div>

  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
    <h1>Manage Research PDFs</h1>
    <a href="{{ route('admin.research.create') }}" style="padding: 12px 24px; background: #111827; color: white; border-radius: 8px; text-decoration: none;">
      + Upload New
    </a>
  </div>

  @if (session('success'))
    <div style="padding: 12px 16px; background: #dcfce7; color: #166534; border-radius: 8px; margin-bottom: 24px;">
      {{ session('success') }}
    </div>
  @endif

  <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse;">
      <thead>
        <tr style="background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
          <th style="padding: 12px 16px; text-align: left; font-weight: 600; color: #6b7280;">Title</th>
          <th style="padding: 12px 16px; text-align: left; font-weight: 600; color: #6b7280;">Badge</th>
          <th style="padding: 12px 16px; text-align: left; font-weight: 600; color: #6b7280;">Order</th>
          <th style="padding: 12px 16px; text-align: left; font-weight: 600; color: #6b7280;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($researches as $research)
          <tr style="border-bottom: 1px solid #e5e7eb;">
            <td style="padding: 12px 16px; color: #111827;">{{ $research->title }}</td>
            <td style="padding: 12px 16px; color: #6b7280;">{{ $research->badge }}</td>
            <td style="padding: 12px 16px; color: #6b7280;">{{ $research->sort_order }}</td>
            <td style="padding: 12px 16px;">
              <a href="{{ route('admin.research.edit', $research) }}" style="color: #2563eb; text-decoration: none; margin-right: 12px;">Edit</a>
              <form action="{{ route('admin.research.destroy', $research) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Delete this research?')" style="color: #dc2626; background: none; border: none; cursor: pointer; text-decoration: none;">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4" style="padding: 32px 16px; text-align: center; color: #6b7280;">No research PDFs uploaded yet.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if ($researches->hasPages())
    <div style="margin-top: 24px;">
      {{ $researches->links() }}
    </div>
  @endif
</div>
@endsection

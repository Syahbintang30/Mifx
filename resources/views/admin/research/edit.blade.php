@extends('layouts.app')

@section('title', 'Edit Research PDF')

@section('content')
<div class="container" style="max-width: 600px; margin-top: 40px; margin-bottom: 40px;">
  <div class="breadcrumb">Admin › Research › Edit</div>

  <h1>Edit Research PDF</h1>

  <form action="{{ route('admin.research.update', $research) }}" method="POST" enctype="multipart/form-data" style="margin-top: 32px;">
    @csrf
    @method('PATCH')

    <div style="margin-bottom: 24px;">
      <label for="title" style="display: block; font-weight: 600; margin-bottom: 8px; color: #111827;">Title *</label>
      <input type="text" id="title" name="title" required style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px;" value="{{ old('title', $research->title) }}" placeholder="e.g., Market Structure">
      @error('title')
        <span style="color: #dc2626; font-size: 14px;">{{ $message }}</span>
      @enderror
    </div>

    <div style="margin-bottom: 24px;">
      <label for="description" style="display: block; font-weight: 600; margin-bottom: 8px; color: #111827;">Description</label>
      <textarea id="description" name="description" rows="4" style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px; resize: vertical;" placeholder="Brief description...">{{ old('description', $research->description) }}</textarea>
      @error('description')
        <span style="color: #dc2626; font-size: 14px;">{{ $message }}</span>
      @enderror
    </div>

    <div style="margin-bottom: 24px;">
      <label for="file" style="display: block; font-weight: 600; margin-bottom: 8px; color: #111827;">PDF File (Optional)</label>
      <input type="file" id="file" name="file" accept=".pdf" style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px;">
      <p style="font-size: 13px; color: #6b7280; margin-top: 8px;">Max 50MB. PDF only. Leave blank to keep current file.</p>
      @if($research->file_path)
        <p style="font-size: 13px; color: #059669; margin-top: 8px;">Current file: {{ basename($research->file_path) }}</p>
      @endif
      @error('file')
        <span style="color: #dc2626; font-size: 14px;">{{ $message }}</span>
      @enderror
    </div>

    <div style="margin-bottom: 24px;">
      <label for="badge" style="display: block; font-weight: 600; margin-bottom: 8px; color: #111827;">Badge</label>
      <input type="text" id="badge" name="badge" style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px;" value="{{ old('badge', $research->badge) }}" placeholder="e.g., PDF, RESEARCH">
      @error('badge')
        <span style="color: #dc2626; font-size: 14px;">{{ $message }}</span>
      @enderror
    </div>

    <div style="margin-bottom: 24px;">
      <label for="sort_order" style="display: block; font-weight: 600; margin-bottom: 8px; color: #111827;">Sort Order</label>
      <input type="number" id="sort_order" name="sort_order" style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px;" value="{{ old('sort_order', $research->sort_order) }}" placeholder="0">
      <p style="font-size: 13px; color: #6b7280; margin-top: 8px;">Lower numbers appear first.</p>
      @error('sort_order')
        <span style="color: #dc2626; font-size: 14px;">{{ $message }}</span>
      @enderror
    </div>

    <div style="display: flex; gap: 12px;">
      <button type="submit" style="flex: 1; padding: 12px 24px; background: #111827; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">Save Changes</button>
      <a href="{{ route('admin.research.index') }}" style="flex: 1; padding: 12px 24px; background: #e5e7eb; color: #111827; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; text-align: center; text-decoration: none;">Cancel</a>
    </div>
  </form>
</div>
@endsection

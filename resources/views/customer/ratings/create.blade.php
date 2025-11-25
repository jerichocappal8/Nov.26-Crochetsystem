@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/customer/ratings/rate-order.css') }}">
@endpush

@section('content')
<div class="rating-page">
    <div class="rating-card">
        <h2>Rate Order #{{ $order->id }}</h2>
        <p class="subtitle">We value your feedback! Please rate your experience below.</p>

        <form id="ratingForm"
              action="{{ route('customer.ratings.store', $order) }}"
              method="POST"
              enctype="multipart/form-data"
              class="rating-form">
            @csrf

            {{-- Rating --}}
            <div class="form-group">
                <label for="rating">Rating</label>
                <select id="rating" name="rating" class="form-select" required>
                    <option value="">Select Rating</option>
                    @for($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}">{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                    @endfor
                </select>
                @error('rating') <small class="error">{{ $message }}</small> @enderror
            </div>

            {{-- Comment --}}
            <div class="form-group">
                <label for="comment">Comment (optional)</label>
                <textarea name="comment" id="comment" rows="5"
                          placeholder="Share your experience..."
                          maxlength="800">{{ old('comment') }}</textarea>
            </div>

            {{-- ✅ Photo Upload --}}
            <div class="form-group">
                <label for="photos">Add photos (optional)</label>
                <input type="file"
                       id="photos"
                       name="photos[]"
                       accept="image/*"
                       multiple>

                <p class="hint">
                    You can upload multiple images (JPG, PNG, WEBP). Max 2MB each.
                </p>

                {{-- Preview Area --}}
                <div id="photoPreview" style="display:flex;gap:10px;flex-wrap:wrap;margin-top:10px;"></div>
            </div>

            <div class="form-buttons">
                <a href="{{ route('customer.ratings.index') }}" class="btn-cancel">Cancel</a>
                <button type="submit" class="btn-submit">Submit Rating</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Preview selected images
document.getElementById('photos').addEventListener('change', function(e) {
    const preview = document.getElementById('photoPreview');
    preview.innerHTML = '';

    Array.from(e.target.files).forEach(file => {
        const reader = new FileReader();
        reader.onload = function(evt) {
            const img = document.createElement('img');
            img.src = evt.target.result;
            img.style.width = '100px';
            img.style.height = '100px';
            img.style.objectFit = 'cover';
            img.style.borderRadius = '8px';
            img.style.border = '1px solid #ddd';
            preview.appendChild(img);
        }
        reader.readAsDataURL(file);
    });
});
</script>
@endpush

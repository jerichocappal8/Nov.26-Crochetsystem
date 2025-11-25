@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/customer/orders/chat.css') }}">
@endpush

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
<div class="chat-page container">
    <h3 class="chat-title">Chat about Order #{{ $order->id }}</h3>

    <div id="chat-wrap" class="chat-wrap"
        data-fetch-url="{{ route('orders.chat.messages', $order) }}"
        data-post-url="{{ route('orders.chat.store', $order) }}"
        data-csrf-token="{{ csrf_token() }}">

        <div id="chat-box" class="chat-box" role="log" aria-live="polite" aria-atomic="false">
            @foreach($order->messages as $msg)
                <div class="chat-message {{ $msg->from_admin ? 'from-admin' : 'from-user' }}" data-msg-id="{{ $msg->id }}">
                    <div class="chat-meta">
                        <span class="chat-who">{{ $msg->from_admin ? 'Admin' : 'You' }}</span>
                        <time class="chat-time">{{ $msg->created_at->format('M j, H:i') }}</time>
                    </div>
                    <div class="chat-body">
                        {{ $msg->body }}

                        @foreach($msg->images as $image)
                            @php $url = Storage::url($image->path); @endphp
                            <div class="chat-attachment">
                                {{-- NO <a> wrapper, we’ll use lightbox instead --}}
                                <img src="{{ $url }}" alt="Attachment" class="chat-image">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <form id="chat-form"
            class="chat-form"
            method="POST"
            action="{{ route('orders.chat.store', $order) }}"
            enctype="multipart/form-data"
            novalidate>
            @csrf
            <div class="chat-input-row">
                <button type="button" class="chat-attach-btn" onclick="document.getElementById('attachment-input').click()">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M21.44 11.05l-9.19 9.19a6 6 0 01-8.49-8.49l10.6-10.6a4 4 0 015.66 5.66l-9.19 9.19a2 2 0 01-2.83-2.83l8.49-8.49"/>
    </svg>
</button>
                </button>
                <input id="attachment-input"
                    type="file"
                    name="attachment"
                    accept="image/*"
                    class="chat-attach-input"
                    style="display:none">

                <textarea id="message-input" name="body" class="chat-input" placeholder="Write a message..." autocomplete="off" maxlength="2000" rows="1" aria-label="Message"></textarea>
                <button id="send-btn" class="chat-send" type="submit" aria-label="Send message">Send</button>
            </div>

            {{-- file preview under the typing box --}}
            <div id="attachment-preview" class="chat-attachment-preview" style="display:none;">
                <span class="chat-attachment-name"></span>
                <button type="button" class="chat-attachment-remove" aria-label="Remove attachment">✕</button>
            </div>

            <div id="typing-indicator" class="typing-indicator" aria-hidden="true"></div>
        </form>
    </div>
</div>

{{-- 👉 LIGHTBOX HTML (this was missing) --}}
<div id="image-lightbox" class="lightbox hidden">
    <div class="lightbox-overlay"></div>
    <div class="lightbox-content">
        <span class="lightbox-close">&times;</span>
        <img id="lightbox-img" src="" alt="Preview">
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="{{ asset('js/customerchat.js') }}"></script>
<script src="{{ asset('js/chat-lightbox.js') }}"></script>
@endpush

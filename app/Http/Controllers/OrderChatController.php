<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Message;
use App\Models\MessageImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OrderChatController extends Controller
{
    /**
     * Show the chat UI for a customer's order.
     */
    public function show(Request $request, Order $order)
    {
        $isAdmin  = Auth::guard('admin')->check();
        $customer = $request->user();

        if (! $isAdmin && ($order->customer_id !== optional($customer)->id)) {
            abort(403, 'Unauthorized');
        }

        // Eager-load messages + images
        $order->load(['messages.images']);

        return view('orders.chat', compact('order'));
    }

    /**
     * Return JSON list of messages for the given order (used by polling).
     */
    public function messages(Request $request, Order $order)
    {
        $isAdmin  = Auth::guard('admin')->check();
        $customer = $request->user();

        if (! $isAdmin && ($order->customer_id !== optional($customer)->id)) {
            return response()->json([], 403);
        }

        $messages = $order->messages()
            ->with('images')
            ->orderBy('created_at')
            ->get()
            ->map(function ($m) {
                return [
                    'id'         => $m->id,
                    'order_id'   => $m->order_id,
                    'from_admin' => (bool) $m->from_admin,
                    'body'       => $m->body,
                    'images'     => $m->images->map(fn($img) => Storage::url($img->path))->all(),
                    'created_at' => $m->created_at->toDateTimeString(),
                ];
            });

        return response()->json($messages);
    }

    /**
     * Store a new message and optional image.
     */
    public function store(Request $request, Order $order)
    {
        $isAdmin  = Auth::guard('admin')->check();
        $customer = $request->user();

        if (! $isAdmin && ($order->customer_id !== optional($customer)->id)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'body'       => 'nullable|string|max:2000',
            'attachment' => 'nullable|image|max:4096', // 4MB
        ]);

        if (empty($data['body']) && ! $request->hasFile('attachment')) {
            return back()->withErrors(['body' => 'Please type a message or attach an image.']);
        }

        $message = $order->messages()->create([
            'from_admin' => false,
            'body'       => $data['body'] ?? '',
        ]);

        $imageUrl = null;

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('chat_images', 'public');

            $img = MessageImage::create([
                'message_id' => $message->id,
                'path'       => $path,
            ]);

            $imageUrl = Storage::url($img->path);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'id'         => $message->id,
                'order_id'   => $message->order_id,
                'from_admin' => (bool) $message->from_admin,
                'body'       => $message->body,
                'images'     => $imageUrl ? [$imageUrl] : [],
                'created_at' => $message->created_at->toDateTimeString(),
            ], 201);
        }

        return redirect()->route('orders.chat.show', $order);
    }
}

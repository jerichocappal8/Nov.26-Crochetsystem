<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\MessageImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class AdminOrderChatController extends Controller
{
    public function show(Order $order)
    {
        // we just redirect to the order show page (chat is inside there)
        return redirect()->route('admin.orders.show', $order);
    }

    /**
     * JSON list of messages for polling.
     */
    public function messages(Order $order)
    {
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
                    'created_at' => $m->created_at?->toDateTimeString(),
                ];
            });

        return response()->json($messages);
    }

    /**
     * Store a new message from the admin (with optional image).
     */
    public function store(Request $request, Order $order)
    {
        $data = $request->validate([
            'body'       => 'nullable|string|max:2000',
            'attachment' => 'nullable|image|max:4096', // 4MB
        ]);

        if (empty($data['body']) && ! $request->hasFile('attachment')) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['error' => 'Message or image required'], 422);
            }
            return back()->withErrors(['body' => 'Please type a message or attach an image.']);
        }

        $message = $order->messages()->create([
            'from_admin' => true,
            'body'       => $data['body'] ?? '',
        ]);

        $imageUrls = [];

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('chat_images', 'public');

            $img = MessageImage::create([
                'message_id' => $message->id,
                'path'       => $path,
            ]);

            $imageUrls[] = Storage::url($img->path);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'id'         => $message->id,
                'order_id'   => $message->order_id,
                'from_admin' => (bool) $message->from_admin,
                'body'       => $message->body,
                'images'     => $imageUrls,
                'created_at' => $message->created_at?->toDateTimeString(),
            ], 201);
        }

        // fallback for non-AJAX
        return redirect()->route('admin.orders.show', $order);
    }
}

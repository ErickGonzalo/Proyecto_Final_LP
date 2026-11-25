<?php

namespace App\Livewire\Marketplace;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.marketplace')]
class Messages extends Component
{
    public ?int $selectedConversationId = null;

    public string $newMessage = '';

    public function mount(?int $conversation = null): void
    {
        $userId = Auth::id();

        if ($conversation) {
            $conv = Conversation::where(function ($q) use ($userId) {
                $q->where('buyer_id', $userId)->orWhere('seller_id', $userId);
            })->find($conversation);

            if ($conv) {
                $this->selectedConversationId = $conv->id;
            }
        }

        if (! $this->selectedConversationId) {
            $first = Conversation::where('buyer_id', $userId)
                ->orWhere('seller_id', $userId)
                ->latest()
                ->first();

            $this->selectedConversationId = $first?->id;
        }

        $this->markAsRead();
    }

    public function selectConversation(int $id): void
    {
        $this->selectedConversationId = $id;
        $this->markAsRead();
    }

    public function markAsRead(): void
    {
        if ($this->selectedConversationId) {
            Message::where('conversation_id', $this->selectedConversationId)
                ->where('sender_id', '!=', Auth::id())
                ->update(['is_read' => true]);
        }
    }

    public function send(): void
    {
        $this->validate([
            'newMessage' => 'required|min:1|max:1500',
        ]);

        if (! $this->selectedConversationId) {
            return;
        }

        Message::create([
            'conversation_id' => $this->selectedConversationId,
            'sender_id' => Auth::id(),
            'message' => $this->newMessage,
            'is_read' => false,
        ]);

        $this->newMessage = '';
    }

    public function render()
    {
        $userId = Auth::id();

        $conversations = Conversation::where('buyer_id', $userId)
            ->orWhere('seller_id', $userId)
            ->with(['buyer', 'seller.store', 'product', 'latestMessage'])
            ->latest('updated_at')
            ->get();

        $activeConversation = $this->selectedConversationId
            ? Conversation::with(['messages.sender', 'buyer', 'seller.store', 'product'])
                ->find($this->selectedConversationId)
            : null;

        return view('livewire.marketplace.messages', [
            'conversations' => $conversations,
            'activeConversation' => $activeConversation,
        ]);
    }
}

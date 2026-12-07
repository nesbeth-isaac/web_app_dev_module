<?php

use Livewire\Component;

use App\Models\Notification;
use App\Models\Like;
use App\Models\Comment;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;


new class extends Component
{
    public function markReceived($id)
    {
        Notification::where('id', $id)->update(['received' => 1]);
    }


    /** 
     * NOTE TO SELF 
     * 
     * Computed - tells Livewire to cache the result. 
     * 
     * Query checks notification table and checks whether there is a like/ comment associatd to the table id. 
     * 
     * Checks each post associated with each like/ comment and compares the author of the post agsnt the authenticated
     * user. 
     * 
     */
    #[Computed]
    public function notifications()
    {
        $notifications = Notification::whereHasMorph(
            'likesOrComments',
            [Like::class, Comment::class],
            fn ($query) => $query->whereHas('post', fn ($q) => $q->where('user_id', Auth::id()))
        )
        ->with('likesOrComments.user', 'likesOrComments.post')
        ->latest()
        ->get();

        return $notifications;

        
    }
};
?>

<div wire:poll>
    @forelse($this->notifications as $notification)
        @if($notification->received == 0)
            <div class="bg-gray-100 border bg-emerald-300 text-slate-800 font-bold rounded-lg p-3 mb-2 rounded-lg mb-2">
                <div class="flex items-center gap-2">
                    <span>{{ $notification->like_or_comments->user->name }}</span>

                    @if ($notification->like_or_comments_type === 'App\Models\Like')
                        <p>Liked Your Post</p>
                    @else
                        <p>Commented on your Post</p>
                    @endif

                    @if(!$notification->received)
                        <button wire:click="markReceived({{ $notification->id }})">Read</button>
                    @endif
                </div>
            </div>
        @endif
    @empty
    @endforelse
</div>
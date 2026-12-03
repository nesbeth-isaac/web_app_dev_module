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
    <h1>Notifications</h1>
    <ul>
        @forelse($this->notifications as $notification)
            @if($notification->received == 0)
                <li>
                    {{ $notification -> like_or_comments->user->name }}

                    @if ($notification->like_or_comments_type === 'App\Models\Like')
                        <p>Liked Your Post</p>
                    @else
                        <p>Commented on your Post</p>
                    @endif

                    @if(!$notification->received)
                        <button wire:click="markReceived({{ $notification->id }})">Read</button>
                    @endif
                </li>

            @else
            @endif

            
        @empty
        @endforelse
    </ul>
</div>

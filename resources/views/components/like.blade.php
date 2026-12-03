<?php

use Livewire\Component;
use App\Models\Post; 
use App\Models\Notification; 
use App\Models\Like; 


new class extends Component
{
    public Post $post;

    public function like()
    {
        if (!$this->post->likes()->where('user_id', auth()->id())->exists()) {
            $like = $this->post->likes()->create([
                'user_id' => auth()->id(),
            ]);

            $this->dispatch('post-liked');

            $like->likesOrComments()->create([
                'received' => false,]);
            
        }



       
    }
};
?>

<div>
    <style>
        .floating-heart {
            position: fixed;
            top: 50%;
            left: 50%;
            font-size: 120px;
        }
    </style>



    <p>Total number of likes: {{ $post -> likes()->count() }}</p>

    @auth
        @if ($post->likes()->where('user_id', auth()->id())->exists())
            <p class="text-red-500 font-semibold">You've already liked this post!</p>
        @else
            <button wire:click="like" type="button" class="btn btn-primary px-4 py-2 bg-red-500 text-white rounded hover:bg-blue">
                ❤️ Like
            </button>
        @endif
    @endauth

    <div id="floating-heart-container" class="fixed inset-0 pointer-events-none flex items-center justify-center z-50"></div>
</div>
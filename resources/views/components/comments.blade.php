<?php

use Livewire\Component;
use App\Models\Comment;
use App\Models\Post;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Computed;


new class extends Component
{
    public Comment $comment;
    public bool $isEditing = false;

    public Post $post;

    #[Validate('required|min:2|max:245')]
    public string $content = '';

    public function addComment(): void
    {
        $this->validateOnly('content');

        $comment = $this->post->comments()->create([
            'user_id' => auth()->id(),
            'content' => $this->content,
            'post_id' => $this -> post -> id, 
        ]);


        $this->reset('content');

         $comment->likesOrComments()->create([
                'received' => false,]);
    }

    #[Computed]
    public function comments() {
        return $this->post->comments()
            ->with('user')
            ->latest()
            ->get();
    }

    public function deleteComment(int $commentId) {
    $comment = $this->post->comments()->findOrFail($commentId);

     $comment->delete();
    
}

};
?>

<div>
    {{-- Let all your things have their places; let each part of your business have its time. - Benjamin Franklin --}}

    <h1 class = "pb-3" > Post a Comment </h1>

    <form wire:submit="addComment">
        @csrf


        <div>
                <label for="content"></label>
                <textarea class = "p-3 border rounded bg-gray-50"
                    id="content" 
                    wire:model="content" 
                    cols="50" 
                    placeholder="Write your comment..."
                ></textarea>
                
                @error('content') 
                    <span class="text-red-600 text-sm">{{ $message }}</span> 
                @enderror
            </div>

            <button type="submit">Post
                
            </button>
</form> 


@foreach ($this -> comments as $comment)

<div class="mt-4 max-w-sm">
  <div class="flex justify-between items-center mb-1">
    <h2 class="font-bold underline"><a  href="{{ route('users.show', ['id' => $comment->user_id]) }}">{{$comment -> user -> name}}</a></h2>
    <div class="flex gap-2 text-sm">
    @if ($comment -> user -> id == auth() -> id() || $comment->post->group->users()
    ->where('users.id', auth()->id())
    ->wherePivot('group_access_level_id', 1)
    ->exists() )
      <a class="text-blue-600 hover:underline" href = "{{route('comments.edit', ['id' => $comment -> id])}}">Edit</a>
      <button wire:click="deleteComment({{ $comment->id}})"
                        wire:confirm="Are you sure you want to delete this comment?"
                        class="text-red-600 hover:underline" class="text-red-600 hover:underline">Delete</button>
    @endif
    </div>
  </div>
  
  <!-- Comment Content -->
  <div class="p-3 border rounded bg-gray-50">
    {{$comment -> content}}
</div>

</div>

@endforeach
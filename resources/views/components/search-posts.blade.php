<?php

use Livewire\Component;
use App\Models\Post; 
use Livewire\WithPagination;

new class extends Component
{
    public string $search = ""; 

            use WithPagination;


    public function updatedSearch(): void
    {
        $this->resetPage();

    }

    public function render()
    {
        $posts = Post::query()
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('content', 'like', '%' . $this->search . '%');

            })
            ->latest()
            ->paginate(10);

        return view('components.search-posts', [
            'posts' => $posts,
        ]);
    }
};
?>

<div>
    <div>
    <input 
        type="text" 
        wire:model.live.debounce.300ms="search" 
        placeholder="Search posts..." 
        class="border rounded p-2 w-full mb-4"
    >
    @forelse ($posts as $post)
        <div class="mb-4 p-4 border rounded">
            <h2 class="font-bold text-lg flex items-center  gap-2"><a  href="{{ route('posts.show', ['id' => $post->id]) }}">{{ $post->title }}</a>
        <span class="text-xs px-2 py-0.5 rounded bg-emerald-100 text-emerald-900"><a  href="{{ route('groups.show', ['id' => $post->group->id]) }}">{{ $post->group->group_name }}</a></span></h2>
            
            <p class = "pt-2 underline" ><a  href="{{ route('users.show', ['id' => $post->user -> id]) }}">By {{ $post->user -> name }}</a></p>
        </div>
    @empty
        <p>No posts found.</p>
    @endforelse
</div>
</div>
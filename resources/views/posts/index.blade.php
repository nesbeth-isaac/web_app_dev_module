@extends('layouts.app')

@section('next_to_button')
                <a href="{{route('posts.create')}}" class="inline-block bg-black text-white px-4 py-4 rounded">Create Post</a>
@endsection
@section('content')


<section>
    
    <div class = "mb-3"> <livewire:search-posts /></div>


    <div class="mt-3" style="max-width: 550px;">
    {{ $posts->links() }}
</div>
</section>
@endsection
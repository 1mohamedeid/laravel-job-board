<x-layout :title='$pageTitle'>
    @foreach ($posts as $post)
        <h1 class="text-2xl">{{ $post->title}}</h1>
        <p>{{$post->body}}</p>
        <p>{{$post->author}}</p>
    @endforeach
</x-layout>
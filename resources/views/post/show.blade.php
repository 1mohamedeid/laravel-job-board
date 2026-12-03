<x-layout :title='$pageTitle'>
        <h1>{{ $post->title}}</h1>
        <p>{{$post->body}}</p>
        <p>{{$post->author}}</p>
</x-layout>
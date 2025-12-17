<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Edit Post
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">

                <form method="POST" action="{{ route('posts.update', $post) }}">
                    @csrf
                    @method('PUT')

                    <label>Title</label>
                    <input type="text" name="title" value="{{ $post->title }}" class="w-full border mb-3">

                    <label>Content</label>
                    <textarea name="content" class="w-full border mb-3">{{ $post->content }}</textarea>

                    <button class="btn btn-primary">Update</button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>

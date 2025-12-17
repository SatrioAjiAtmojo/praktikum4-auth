<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Create Post
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">

                <form method="POST" action="{{ route('posts.store') }}">
                    @csrf

                    <label>Title</label>
                    <input type="text" name="title" class="w-full border mb-3">

                    <label>Content</label>
                    <textarea name="content" class="w-full border mb-3"></textarea>

                    <button class="btn btn-primary">Save</button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>

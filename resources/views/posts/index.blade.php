<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Posts List
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- BUTTON CREATE POST --}}
                @can('create', App\Models\Post::class)
                    <a href="{{ route('posts.create') }}" 
                       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Create Post
                    </a>
                @endcan

                <table class="w-full mt-6 border">
                    <thead>
                        <tr>
                            <th class="border px-4 py-2">Title</th>
                            <th class="border px-4 py-2">Content</th>
                            <th class="border px-4 py-2">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($posts as $post)
                            <tr>
                                <td class="border px-4 py-2">{{ $post->title }}</td>
                                <td class="border px-4 py-2">{{ $post->content }}</td>

                                <td class="border px-4 py-2">

                                    {{-- EDIT --}}
                                    @can('update', $post)
                                        <a href="{{ route('posts.edit', $post) }}" 
                                           class="bg-yellow-500 text-white px-3 py-1 rounded">
                                            Edit
                                        </a>
                                    @endcan

                                    {{-- DELETE --}}
                                    @can('delete', $post)
                                        <form action="{{ route('posts.destroy', $post) }}" method="POST"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="bg-red-600 text-white px-3 py-1 rounded"
                                                    onclick="return confirm('Delete this post?')">
                                                Delete
                                            </button>
                                        </form>
                                    @endcan

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4">
                                    No posts yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>

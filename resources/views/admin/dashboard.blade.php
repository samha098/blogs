<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <a href="{{ route('admin.blogs.index') }}" class="block p-6 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100">
                            <h3 class="text-lg font-semibold text-blue-900">Manage Blogs</h3>
                            <p class="text-blue-700">View and manage all blog posts</p>
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="block p-6 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100">
                            <h3 class="text-lg font-semibold text-green-900">Manage Users</h3>
                            <p class="text-green-700">View and manage all users</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
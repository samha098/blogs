<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('All Blogs') }}
            </h2>
         
            
        </div>
        
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Author</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($blogs as $blog)
                                <tr>
                                    <td class="px-6 py-4">{{ $blog->title }}</td>
                                    <td class="px-6 py-4">{{ $blog->user->name }}</td>
                                   <td class="px-6 py-4">
    <select class="status-dropdown border rounded  text-sm"
            data-id="{{ $blog->id }}"
          data-url="{{ route('admin.blogs.updateStatus', $blog) }}"
            data-prev="{{ $blog->status }}">
        <option value="pending" {{ $blog->status === 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="published" {{ $blog->status === 'published' ? 'selected' : '' }}>Published</option>
        <option value="rejected" {{ $blog->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
    </select>
    </select>
</td>

                                    <td class="px-6 py-4">{{ $blog->created_at->format('M d, Y') }}</td>
                                     
                                    <td class="px-6 py-4">
                                        @if( $blog->status === 'pending' || $blog->status === 'rejected' )
                                        <a href="{{ route('admin.blogs.edit', $blog) }}" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                        <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                         @endif
                                          <a href="{{ route('admin.blogs.show', $blog) }}" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                                    </td>
                                   
                                     
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No blogs found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $blogs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function () {
    // Attach CSRF header for all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    });

    $(document).on('focus', '.status-dropdown', function () {
        $(this).data('prev', $(this).val());
    });

    $(document).on('change', '.status-dropdown', function () {
        let $select = $(this);
        let url = $select.data('url'); 
        let newStatus = $select.val();
        let prevStatus = $select.data('prev') || '';

       
        $select.prop('disabled', true);

        $.ajax({
            url: url,
            method: 'POST',           
            data: {
                _method: 'PATCH',     
                status: newStatus
            },
            success: function (res) {
                
                const $msg = $('<div class="inline-block ml-3 text-sm text-green-600">Updated</div>');
                $select.closest('td').find('.ajax-status-msg').remove();
                $select.after($msg.addClass('ajax-status-msg'));
                setTimeout(() => $msg.fadeOut(200, () => $msg.remove()), 1500);

                // update data-prev to new value for future edits
                $select.data('prev', newStatus);
            },
            error: function (xhr) {
                console.error('Status update failed:', xhr);
                // revert to previous value
                $select.val(prevStatus);

                // show error message
                let message = 'Something went wrong';
                if (xhr.status === 419) {
                    message = 'CSRF error — please refresh the page and try again.';
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                } else if (xhr.responseText) {
                    message = xhr.responseText;
                }

                alert(message); 
            },
            complete: function () {
                $select.prop('disabled', false);
            }
        });
    });
});
</script>


</x-app-layout>
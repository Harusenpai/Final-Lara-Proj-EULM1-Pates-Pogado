@if(auth()->user()->role === 'admin')
<form method="POST" action="{{ $action }}" class="inline-form js-delete">@csrf @method('DELETE')<button type="submit" class="text-action delete-action">Delete</button></form>
@endif

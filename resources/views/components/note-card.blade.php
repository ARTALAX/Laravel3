{{--<li class="list-group-item d-flex justify-content-between align-items-center">--}}
{{--    <a href="{{ route('notes.show', $notes) }}">{{ $notes->title }}</a>--}}
{{--    <div>--}}
{{--        <a href="{{ route('notes.edit', $notes) }}" class="btn btn-sm btn-secondary">Редактировать</a>--}}
{{--        <form action="{{ route('notes.destroy', $notes) }}" method="POST" style="display:inline;">--}}
{{--            @csrf--}}
{{--            @method('DELETE')--}}
{{--            <button class="btn btn-sm btn-danger">Удалить</button>--}}
{{--        </form>--}}
{{--    </div>--}}
{{--</li>--}}

<ul class="list-group mt-3">
    @foreach($notes as $note)
        <livewire:note.note :note="$note" :key="$note->id" />
    @endforeach
</ul>

<?php

namespace App\Livewire\Note;

use Livewire\Component;

class Note extends Component
{
    public $note;

    public function render()
    {
        return view('livewire.note.note', [
            'note' => $this->note,
        ]);

    }
    public function mount($note)
    {
        $this->note = $note;

    }
}

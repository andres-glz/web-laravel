<?php

use Livewire\Component;
use Illuminate\Database\Eloquent\Model;

new class extends Component {
    public Model $commentable;
    public bool $showForm = false;
    public string $content = '';

    public function toggle()
    {
        $this->showForm = !$this->showForm;
    }

    public function add()
    {
        $this->validate([
            'content' => 'required|string|max:255',
        ]);

        $this->commentable->comments()->create([
            'user_id' => 20,
            'content' => $this->content,
        ]);

        $this->reset('content', 'showForm');
    }

    public function render()
    {
        $comments = $this->commentable->comments;

        return view('components.⚡comment', [
            'comments' => $comments,
        ]);
    }
};
?>

<div>
    <ul class="my-4 space-y-2">

        @foreach ($comments as $comment)
            <li class="flex items-center gap-2">
                <p class="text-xs bg-white/10 p-4 rounded-md">
                    <span class="text-gray-500">
                        {{ $comment->user->name }} |
                        {{ $comment->created_at->diffForHumans() }}
                    </span>
                    <span class="text-gray-300">
                        {{ $comment->content }}
                    </span>
                </p>

                <livewire:heart :hearteable="$comment" />
            </li>
        @endforeach

    </ul>

    @if (!$showForm)
        <p class="text-gray-500">
            <a wire:click="toggle" class="rounded-md text-xs hover:underline cursor-pointer">
                Agregar comentario
            </a>
        </p>
    @else
        <form wire:submit="add">
            <div class="flex gap-2">
                <input type="text" wire:model="content" class="w-full text-xs outline-none" placeholder="Escribe tu comentario aquí..."
                    required autofocus>

                <button type="button" wire:click="toggle" class="text-xs text-gray-300 hover:underline cursor-pointer">Cancelar</button>
                <button type="submit"
                    class="text-xs text-white bg-blue-600 hover:bg-blue-500 rounded-md px-2 py-1 cursor-pointer">
                    Comentar
                </button>
            </div>
            @error('content')
                <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
        </form>
    @endif

</div>

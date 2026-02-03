<?php

use Livewire\Component;
use Illuminate\Database\Eloquent\Model;

new class extends Component {
    public Model $commentable;
    public bool $showForm = false;

    public function toggle()
    {
        $this->showForm = !$this->showForm;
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

                <div>&hearts;</div>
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
    Formulario de comentarios
    @endif

</div>

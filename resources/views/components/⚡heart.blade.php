<?php

use Livewire\Component;
use Illuminate\Database\Eloquent\Model;

new class extends Component {
    public Model $hearteable;

    public function toggle()
    {
        if ($this->hearteable->isHearted()) {
            $this->hearteable->unheart();
        } else {
            $this->hearteable->heart();
        }
    }
};
?>

<div>
    <a wire:click="toggle" class="cursor-pointer">
        @if ($hearteable->isHearted())
            <span class="text-red-600">&hearts;</span>
        @else
            <span class="text-gray-600">&hearts;</span>
        @endif
    </a>
</div>

<?php

namespace App\Livewire\Dashboard;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class Settings extends Component
{
    public $questions = [];
    public $newQuestion = '';

    public function addQuestion()
    {
        if (trim($this->newQuestion) !== '') {
            $this->questions[] = $this->newQuestion;
            $this->newQuestion = '';
        }
    }

    public function removeQuestion($index)
    {
        unset($this->questions[$index]);
        $this->questions = array_values($this->questions); // reindex
    }

    public function generateQuestions()
    {
        // Example static questions; you can replace this with AI logic
        $this->questions = [
            'Ceritakan tentang diri Anda.',
            'Apa motivasi Anda melamar pekerjaan ini?',
            'Apa kelebihan dan kekurangan Anda?',
            'Bagaimana cara Anda bekerja dalam tim?',
            'Ceritakan pengalaman kerja terakhir Anda.'
        ];
    }

    public function render()
    {
        return view('livewire.dashboard.settings');
    }
}

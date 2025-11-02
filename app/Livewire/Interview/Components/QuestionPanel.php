<?php

namespace App\Livewire\Interview\Components;

use Livewire\Component;

class QuestionPanel extends Component
{
    public $time = 23;
    public $currentQuestion = 3;
    public $totalQuestions = 10;
    public $question = [
        'APA SAJA PENGALAMAN ANDA SELAMA INI DAN CERITAKAN APA SAJA YANG BISA ANDA LAKUKAN',
        'MENGAPA ANDA TERTARIK PADA POSISI INI DAN APA YANG MEMBUAT ANDA MERASA COCOK UNTUK PEKERJAAN INI?',
        'CERITAKAN TENTANG SITUASI DI MANA ANDA MENGHADAPI KESULITAN DALAM PEKERJAAN. BAGAIMANA ANDA MENANGANINYA?',
        'BAGAIMANA ANDA MENGELOLA PRIORITAS KETIKA DIHADAPKAN PADA BANYAK TUGAS DENGAN TENGGAT WAKTU YANG KETAT?',
        'APA YANG MENJADI KEKUATAN TERBESAR ANDA, DAN SEBUTKAN SATU AREA YANG INGIN ANDA KEMBANGKAN?',
        'DI MANA ANDA MELIHAT DIRI ANDA DALAM LIMA TAHUN KE DEPAN?'
    ];
    public $transcript = 'Baik terima kasih Bapak atau Ibu atas waktunya, pengalaman saya terakhir kali adalah seorang manager di perusahaan xxx...';

    public function mount()
    {
        $this->startTimer();
    }

    public function startTimer()
    {
        $this->dispatch('start-timer');
    }

    public function render()
    {
        return view('livewire.interview.components.question-panel');
    }
}

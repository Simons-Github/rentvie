<?php

namespace App\Livewire;

use App\Actions\Application\SubmitApplicationAction;
use App\Enums\DocumentType;
use App\Models\Application;
use App\Models\Room;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class ApplicationWizard extends Component
{
    use WithFileUploads;

    #[Locked]
    public Room $room;

    public int $step = 1;

    #[Validate('required|date|after_or_equal:today')]
    public string $desired_move_in = '';

    #[Validate('required|integer|min:3|max:12')]
    public int $desired_duration_months = 6;

    #[Validate('required|string|min:20|max:2000')]
    public string $motivation = '';

    #[Validate('required|file|mimes:pdf,jpg,jpeg,png|mimetypes:application/pdf,image/jpeg,image/png|max:5120')]
    public mixed $passport = null;

    #[Validate('required|file|mimes:pdf,jpg,jpeg,png|mimetypes:application/pdf,image/jpeg,image/png|max:5120')]
    public mixed $student_certificate = null;

    public function mount(Room $room): void
    {
        $this->room = $room->load(['property.district']);
        $this->desired_move_in = max(now()->toDateString(), $room->available_from->toDateString());
        $this->authorize('apply', $room);
    }

    public function nextStep(): void
    {
        if ($this->step === 1) {
            $this->validateOnly('desired_move_in');
            $this->validateOnly('desired_duration_months');
            $this->validateOnly('motivation');
        }

        if ($this->step === 2) {
            $this->validateOnly('passport');
            $this->validateOnly('student_certificate');
        }

        $this->step = min(3, $this->step + 1);
    }

    public function previousStep(): void
    {
        $this->step = max(1, $this->step - 1);
    }

    public function updatedPassport(): void
    {
        $this->hitUploadLimiter();
    }

    public function updatedStudentCertificate(): void
    {
        $this->hitUploadLimiter();
    }

    public function submit(SubmitApplicationAction $action): void
    {
        $this->validate();
        $this->authorize('apply', $this->room);
        $this->authorize('create', Application::class);

        $submitKey = 'applications:'.auth()->id();
        if (RateLimiter::tooManyAttempts($submitKey, 5)) {
            throw ValidationException::withMessages([
                'motivation' => 'Please wait a minute before sending another application.',
            ]);
        }
        RateLimiter::hit($submitKey, 60);

        /** @var TemporaryUploadedFile $passport */
        $passport = $this->passport;
        /** @var TemporaryUploadedFile $certificate */
        $certificate = $this->student_certificate;

        $action->handle(auth()->user(), $this->room, [
            'desired_move_in' => $this->desired_move_in,
            'desired_duration_months' => $this->desired_duration_months,
            'motivation' => $this->motivation,
            'documents' => [
                ['type' => DocumentType::PassportId, 'file' => $passport],
                ['type' => DocumentType::StudentCertificate, 'file' => $certificate],
            ],
        ]);

        session()->flash('status', 'Application sent for '.$this->room->title.'.');

        $this->redirectRoute('dashboard');
    }

    public function render(): View
    {
        return view('livewire.application-wizard');
    }

    private function hitUploadLimiter(): void
    {
        $key = 'uploads:'.auth()->id();

        if (RateLimiter::tooManyAttempts($key, 10)) {
            throw ValidationException::withMessages([
                'passport' => 'Too many uploads. Please wait a minute and try again.',
            ]);
        }

        RateLimiter::hit($key, 60);
    }
}

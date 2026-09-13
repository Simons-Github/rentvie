<?php

namespace App\Livewire;

use App\Actions\Application\SubmitApplicationAction;
use App\Enums\DocumentType;
use App\Models\Application;
use App\Models\Room;
use App\Support\PortfolioDemo;
use App\Support\SampleApplicationDocument;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Renderless;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Throwable;

class ApplicationWizard extends Component
{
    use WithFileUploads {
        _startUpload as startLivewireUpload;
    }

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

        if ($this->step === 2 && ! PortfolioDemo::usesSampleDocuments()) {
            $this->validateOnly('passport');
            $this->validateOnly('student_certificate');
        }

        $this->step = min(3, $this->step + 1);
    }

    public function previousStep(): void
    {
        $this->step = max(1, $this->step - 1);
    }

    #[Renderless]
    public function _startUpload($name, $fileInfo, $isMultiple): void
    {
        $this->guardAgainstIdentityUploads();

        $this->startLivewireUpload($name, $fileInfo, $isMultiple);
    }

    public function updatingPassport(): void
    {
        $this->guardAgainstIdentityUploads();
    }

    public function updatingStudentCertificate(): void
    {
        $this->guardAgainstIdentityUploads();
    }

    public function updatedPassport(): void
    {
        $this->hitUploadLimiter();
    }

    public function updatedStudentCertificate(): void
    {
        $this->hitUploadLimiter();
    }

    public function _uploadErrored($name, $errorsInJson, $isMultiple): void
    {
        $this->dispatch('upload:errored', name: $name)->self();

        $field = in_array($name, ['passport', 'student_certificate'], true)
            ? $name
            : 'form';

        throw ValidationException::withMessages([
            $field => $this->uploadErrorMessage($errorsInJson),
        ]);
    }

    public function submit(SubmitApplicationAction $action): void
    {
        if (PortfolioDemo::usesSampleDocuments()) {
            $this->validateOnly('desired_move_in');
            $this->validateOnly('desired_duration_months');
            $this->validateOnly('motivation');
        } else {
            $this->validate();
        }
        $this->authorize('apply', $this->room);
        $this->authorize('create', Application::class);

        $submitKey = 'applications:'.auth()->id();
        if (RateLimiter::tooManyAttempts($submitKey, 5)) {
            throw ValidationException::withMessages([
                'form' => __('application.rate_limited'),
            ]);
        }
        RateLimiter::hit($submitKey, 60);

        if (PortfolioDemo::usesSampleDocuments()) {
            $passport = SampleApplicationDocument::passport();
            $certificate = SampleApplicationDocument::studentCertificate();
        } else {
            /** @var TemporaryUploadedFile $passport */
            $passport = $this->passport;
            /** @var TemporaryUploadedFile $certificate */
            $certificate = $this->student_certificate;
        }

        try {
            $action->handle(auth()->user(), $this->room, [
                'desired_move_in' => $this->desired_move_in,
                'desired_duration_months' => $this->desired_duration_months,
                'motivation' => $this->motivation,
                'documents' => [
                    ['type' => DocumentType::PassportId, 'file' => $passport],
                    ['type' => DocumentType::StudentCertificate, 'file' => $certificate],
                ],
            ]);
        } catch (ValidationException $exception) {
            $this->rethrowVisibleValidation($exception);
        } catch (QueryException $exception) {
            report($exception);

            throw ValidationException::withMessages([
                'form' => $exception->getCode() === '23000'
                    ? __('application.errors.duplicate')
                    : __('application.errors.generic'),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            throw ValidationException::withMessages([
                'form' => __('application.errors.generic'),
            ]);
        }

        session()->flash('status', __('application.flash_sent', ['title' => $this->room->title]));

        $this->redirectRoute('dashboard');
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'desired_move_in' => __('application.desired_move_in'),
            'desired_duration_months' => __('application.duration'),
            'motivation' => __('application.motivation'),
            'passport' => __('application.document_types.passport_id'),
            'student_certificate' => __('application.document_types.student_certificate'),
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'desired_move_in.required' => __('application.validation.desired_move_in_required'),
            'desired_move_in.date' => __('application.validation.desired_move_in_date'),
            'desired_move_in.after_or_equal' => __('application.validation.desired_move_in_future'),
            'desired_duration_months.required' => __('application.validation.duration_required'),
            'desired_duration_months.integer' => __('application.validation.duration_range'),
            'desired_duration_months.min' => __('application.validation.duration_range'),
            'desired_duration_months.max' => __('application.validation.duration_range'),
            'motivation.required' => __('application.validation.motivation_required'),
            'motivation.min' => __('application.validation.motivation_min'),
            'motivation.max' => __('application.validation.motivation_max'),
            'passport.required' => __('application.validation.passport_required'),
            'passport.file' => __('application.validation.document_file'),
            'passport.mimes' => __('application.validation.document_mimes'),
            'passport.mimetypes' => __('application.validation.document_mimes'),
            'passport.max' => __('application.validation.document_max'),
            'passport.uploaded' => __('application.validation.document_upload_failed'),
            'student_certificate.required' => __('application.validation.certificate_required'),
            'student_certificate.file' => __('application.validation.document_file'),
            'student_certificate.mimes' => __('application.validation.document_mimes'),
            'student_certificate.mimetypes' => __('application.validation.document_mimes'),
            'student_certificate.max' => __('application.validation.document_max'),
            'student_certificate.uploaded' => __('application.validation.document_upload_failed'),
        ];
    }

    public function render(): View
    {
        return view('livewire.application-wizard');
    }

    private function uploadErrorMessage(mixed $errorsInJson): string
    {
        $payload = is_string($errorsInJson) ? strtolower($errorsInJson) : '';

        if (str_contains($payload, '"max"') || str_contains($payload, 'kilobyte')) {
            return __('application.validation.document_max');
        }

        if (str_contains($payload, 'mimes') || str_contains($payload, 'mimetypes')) {
            return __('application.validation.document_mimes');
        }

        return __('application.validation.document_upload_failed');
    }

    private function guardAgainstIdentityUploads(): void
    {
        if (! PortfolioDemo::usesSampleDocuments()) {
            return;
        }

        throw ValidationException::withMessages([
            'form' => __('application.documents_sample_help'),
        ]);
    }

    private function hitUploadLimiter(): void
    {
        $key = 'uploads:'.auth()->id();

        if (RateLimiter::tooManyAttempts($key, 10)) {
            throw ValidationException::withMessages([
                'passport' => __('application.upload_rate_limited'),
            ]);
        }

        RateLimiter::hit($key, 60);
    }

    private function rethrowVisibleValidation(ValidationException $exception): never
    {
        $visible = [];

        foreach ($exception->errors() as $field => $messages) {
            $target = in_array($field, [
                'desired_move_in',
                'desired_duration_months',
                'motivation',
                'passport',
                'student_certificate',
                'form',
            ], true) ? $field : 'form';

            $visible[$target] = array_merge($visible[$target] ?? [], $messages);
        }

        throw ValidationException::withMessages($visible !== [] ? $visible : [
            'form' => __('application.errors.generic'),
        ]);
    }
}

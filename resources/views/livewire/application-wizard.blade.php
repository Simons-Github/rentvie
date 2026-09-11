<div class="mt-8 border border-ink/10 bg-white p-6">
    <ol class="mb-6 flex gap-3 text-sm font-semibold">
        <li class="{{ $step === 1 ? 'text-pine' : 'text-ink/50' }}">{{ __('application.steps.stay') }}</li>
        <li class="{{ $step === 2 ? 'text-pine' : 'text-ink/50' }}">{{ __('application.steps.documents') }}</li>
        <li class="{{ $step === 3 ? 'text-pine' : 'text-ink/50' }}">{{ __('application.steps.review') }}</li>
    </ol>

    @if ($errors->any())
        <div role="alert" class="mb-4 border border-brick/20 bg-brick/10 px-4 py-3 text-sm text-brick">
            <p class="font-semibold">{{ __('application.errors.heading') }}</p>
            <ul class="mt-2 list-disc space-y-1 ps-5">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form wire:submit="submit">
        @if ($step === 1)
            <div class="space-y-4">
                <label class="block text-sm">
                    {{ __('application.desired_move_in') }}
                    <input type="date" wire:model="desired_move_in" class="mt-1 w-full border-ink/20">
                    @error('desired_move_in') <span class="text-brick">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    {{ __('application.duration') }}
                    <input type="number" min="3" max="12" wire:model="desired_duration_months" class="mt-1 w-full border-ink/20">
                    @error('desired_duration_months') <span class="text-brick">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    {{ __('application.motivation') }}
                    <textarea wire:model="motivation" rows="5" class="mt-1 w-full border-ink/20"></textarea>
                    @error('motivation') <span class="text-brick">{{ $message }}</span> @enderror
                </label>
            </div>
        @endif

        @if ($step === 2)
            <div class="space-y-4">
                <p class="text-sm text-ink/70">{{ __('application.documents_help') }}</p>
                <label class="block text-sm">
                    {{ __('application.document_types.passport_id') }}
                    <input type="file" wire:model="passport" class="mt-1 block w-full text-sm">
                    @error('passport') <span class="text-brick">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    {{ __('application.document_types.student_certificate') }}
                    <input type="file" wire:model="student_certificate" class="mt-1 block w-full text-sm">
                    @error('student_certificate') <span class="text-brick">{{ $message }}</span> @enderror
                </label>
            </div>
        @endif

        @if ($step === 3)
            <dl class="space-y-3 text-sm">
                <div><dt class="font-semibold">{{ __('application.review_move_in') }}</dt><dd>{{ __('application.review_stay', ['date' => $desired_move_in, 'months' => $desired_duration_months]) }}</dd></div>
                <div><dt class="font-semibold">{{ __('application.review_motivation') }}</dt><dd>{{ $motivation }}</dd></div>
                <div><dt class="font-semibold">{{ __('application.review_documents') }}</dt><dd>{{ $passport?->getClientOriginalName() }} · {{ $student_certificate?->getClientOriginalName() }}</dd></div>
            </dl>
            @error('form') <p class="mt-3 text-sm text-brick">{{ $message }}</p> @enderror
        @endif

        <div class="mt-6 flex justify-between gap-3">
            @if ($step > 1)
                <button type="button" wire:click="previousStep" class="rounded-full border border-ink/20 px-4 py-2">{{ __('application.back') }}</button>
            @else
                <span></span>
            @endif

            @if ($step < 3)
                <button type="button" wire:click="nextStep" class="rounded-full bg-pine px-5 py-2 text-white">{{ __('application.continue') }}</button>
            @else
                <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="rounded-full bg-pine px-5 py-2 text-white disabled:opacity-60">
                    <span wire:loading.remove wire:target="submit">{{ __('application.send') }}</span>
                    <span wire:loading wire:target="submit">{{ __('application.sending') }}</span>
                </button>
            @endif
        </div>
    </form>
</div>

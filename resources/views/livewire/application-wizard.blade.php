<div class="mt-8 rounded-xl border border-border bg-white p-6 shadow-card">
    <ol class="mb-6 flex gap-3 text-sm font-semibold">
        <li class="{{ $step === 1 ? 'text-pine' : 'text-muted-foreground' }}">{{ __('application.steps.stay') }}</li>
        <li class="{{ $step === 2 ? 'text-pine' : 'text-muted-foreground' }}">{{ __('application.steps.documents') }}</li>
        <li class="{{ $step === 3 ? 'text-pine' : 'text-muted-foreground' }}">{{ __('application.steps.review') }}</li>
    </ol>

    @if ($errors->any())
        <div role="alert" class="mb-4 rounded-xl bg-brick/10 px-4 py-3 text-sm text-brick">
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
                <label class="block text-sm font-medium">
                    {{ __('application.desired_move_in') }}
                    <input type="date" wire:model="desired_move_in" class="mt-1 w-full rounded-lg border-border focus:border-pine focus:ring-pine">
                    @error('desired_move_in') <span class="text-brick">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm font-medium">
                    {{ __('application.duration') }}
                    <input type="number" min="3" max="12" wire:model="desired_duration_months" class="mt-1 w-full rounded-lg border-border focus:border-pine focus:ring-pine">
                    @error('desired_duration_months') <span class="text-brick">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm font-medium">
                    {{ __('application.motivation') }}
                    <textarea wire:model="motivation" rows="5" class="mt-1 w-full rounded-lg border-border focus:border-pine focus:ring-pine"></textarea>
                    @error('motivation') <span class="text-brick">{{ $message }}</span> @enderror
                </label>
            </div>
        @endif

        @if ($step === 2)
            <div class="space-y-4">
                @if (\App\Support\PortfolioDemo::usesSampleDocuments())
                    <p class="text-sm text-muted-foreground">{{ __('application.documents_sample_help') }}</p>
                    <p class="rounded-lg bg-muted px-4 py-3 text-sm">{{ __('application.documents_sample_files') }}</p>
                @else
                    <p class="text-sm text-muted-foreground">{{ __('application.documents_help') }}</p>
                    <p class="text-sm font-medium text-brick">{{ __('application.documents_no_real_ids') }}</p>
                    <label class="block text-sm font-medium">
                        {{ __('application.document_types.passport_id') }}
                        <input type="file" wire:model="passport" class="mt-1 block w-full text-sm">
                        @error('passport') <span class="text-brick">{{ $message }}</span> @enderror
                    </label>
                    <label class="block text-sm font-medium">
                        {{ __('application.document_types.student_certificate') }}
                        <input type="file" wire:model="student_certificate" class="mt-1 block w-full text-sm">
                        @error('student_certificate') <span class="text-brick">{{ $message }}</span> @enderror
                    </label>
                @endif
            </div>
        @endif

        @if ($step === 3)
            <dl class="space-y-3 text-sm">
                <div><dt class="font-semibold">{{ __('application.review_move_in') }}</dt><dd class="text-muted-foreground">{{ __('application.review_stay', ['date' => $desired_move_in, 'months' => $desired_duration_months]) }}</dd></div>
                <div><dt class="font-semibold">{{ __('application.review_motivation') }}</dt><dd class="text-muted-foreground">{{ $motivation }}</dd></div>
                <div><dt class="font-semibold">{{ __('application.review_documents') }}</dt><dd class="text-muted-foreground">{{ \App\Support\PortfolioDemo::usesSampleDocuments() ? __('application.documents_sample_files') : ($passport?->getClientOriginalName().' · '.$student_certificate?->getClientOriginalName()) }}</dd></div>
            </dl>
            @error('form') <p class="mt-3 text-sm text-brick">{{ $message }}</p> @enderror
        @endif

        <div class="mt-6 flex justify-between gap-3">
            @if ($step > 1)
                <button type="button" wire:click="previousStep" class="inline-flex min-h-11 items-center rounded-full border border-border px-4 font-medium">{{ __('application.back') }}</button>
            @else
                <span></span>
            @endif

            @if ($step < 3)
                <button type="button" wire:click="nextStep" class="inline-flex min-h-11 items-center rounded-full bg-pine px-5 font-semibold text-white hover:bg-pine-dark">{{ __('application.continue') }}</button>
            @else
                <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="inline-flex min-h-11 items-center rounded-full bg-pine px-5 font-semibold text-white disabled:opacity-60">
                    <span wire:loading.remove wire:target="submit">{{ __('application.send') }}</span>
                    <span wire:loading wire:target="submit">{{ __('application.sending') }}</span>
                </button>
            @endif
        </div>
    </form>
</div>

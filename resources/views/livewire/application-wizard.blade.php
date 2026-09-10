<div class="mt-8 border border-ink/10 bg-white p-6">
    <ol class="mb-6 flex gap-3 text-sm font-semibold">
        <li class="{{ $step === 1 ? 'text-pine' : 'text-ink/50' }}">1. Stay</li>
        <li class="{{ $step === 2 ? 'text-pine' : 'text-ink/50' }}">2. Documents</li>
        <li class="{{ $step === 3 ? 'text-pine' : 'text-ink/50' }}">3. Review</li>
    </ol>

    @if ($step === 1)
        <div class="space-y-4">
            <label class="block text-sm">
                Desired move-in
                <input type="date" wire:model="desired_move_in" class="mt-1 w-full border-ink/20">
                @error('desired_move_in') <span class="text-brick">{{ $message }}</span> @enderror
            </label>
            <label class="block text-sm">
                Length of stay (months)
                <input type="number" min="3" max="12" wire:model="desired_duration_months" class="mt-1 w-full border-ink/20">
                @error('desired_duration_months') <span class="text-brick">{{ $message }}</span> @enderror
            </label>
            <label class="block text-sm">
                Why this room?
                <textarea wire:model="motivation" rows="5" class="mt-1 w-full border-ink/20"></textarea>
                @error('motivation') <span class="text-brick">{{ $message }}</span> @enderror
            </label>
        </div>
    @endif

    @if ($step === 2)
        <div class="space-y-4">
            <p class="text-sm text-ink/70">PDF, JPG or PNG, max 5 MB. Files stay private and are only visible to you and the landlord.</p>
            <label class="block text-sm">
                Passport or national ID
                <input type="file" wire:model="passport" class="mt-1 block w-full text-sm">
                @error('passport') <span class="text-brick">{{ $message }}</span> @enderror
            </label>
            <label class="block text-sm">
                Student certificate
                <input type="file" wire:model="student_certificate" class="mt-1 block w-full text-sm">
                @error('student_certificate') <span class="text-brick">{{ $message }}</span> @enderror
            </label>
        </div>
    @endif

    @if ($step === 3)
        <dl class="space-y-3 text-sm">
            <div><dt class="font-semibold">Move-in</dt><dd>{{ $desired_move_in }} for {{ $desired_duration_months }} months</dd></div>
            <div><dt class="font-semibold">Motivation</dt><dd>{{ $motivation }}</dd></div>
            <div><dt class="font-semibold">Documents</dt><dd>{{ $passport?->getClientOriginalName() }} · {{ $student_certificate?->getClientOriginalName() }}</dd></div>
        </dl>
    @endif

    <div class="mt-6 flex justify-between gap-3">
        @if ($step > 1)
            <button type="button" wire:click="previousStep" class="rounded-full border border-ink/20 px-4 py-2">Back</button>
        @else
            <span></span>
        @endif

        @if ($step < 3)
            <button type="button" wire:click="nextStep" class="rounded-full bg-pine px-5 py-2 text-white">Continue</button>
        @else
            <button type="button" wire:click="submit" class="rounded-full bg-pine px-5 py-2 text-white">Send application</button>
        @endif
    </div>
</div>

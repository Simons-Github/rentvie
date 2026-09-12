<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex min-h-11 items-center justify-center rounded-full bg-brick px-5 text-sm font-semibold text-white transition duration-200 hover:bg-brick-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brick disabled:opacity-60']) }}>
    {{ $slot }}
</button>

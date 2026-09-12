<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex min-h-11 items-center justify-center rounded-full bg-pine px-5 text-sm font-semibold text-white transition duration-200 hover:bg-pine-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pine disabled:opacity-60']) }}>
    {{ $slot }}
</button>

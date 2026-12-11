<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => 'inline-flex items-center px-4 py-2 bg-amber-900 border border-transparent rounded-md font-semibold text-xs text-amber-50 uppercase tracking-widest hover:bg-amber-800 focus:bg-amber-800 active:bg-amber-950 focus:outline-none focus:ring-2 focus:ring-amber-800 focus:ring-offset-2 transition ease-in-out duration-150'
]) }}>
    {{ $slot }}
</button>

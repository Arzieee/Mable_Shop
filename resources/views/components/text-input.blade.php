@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge([
    'class' => 'bg-[#FAF8F5] border-amber-900/25 text-amber-950 placeholder:text-amber-900/40 focus:border-amber-800 focus:ring-amber-800 rounded-md shadow-sm [&:-webkit-autofill]:shadow-[inset_0_0_0px_1000px_#FAF8F5] [&:-webkit-autofill]:[-webkit-text-fill-color:#451a03]'
]) }}>

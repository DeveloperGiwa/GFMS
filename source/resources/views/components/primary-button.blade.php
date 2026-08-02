<button {{ $attributes->merge([
'class' => 'inline-flex items-center px-5 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800 transition ease-in-out duration-150'
]) }}>
    {{ $slot }}
</button>

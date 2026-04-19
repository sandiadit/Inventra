<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex justify-center items-center px-4 py-2.5 bg-[#4f46e5] border border-transparent rounded-xl font-semibold text-sm text-white tracking-wide hover:bg-[#4338ca] focus:bg-[#4338ca] active:bg-[#3730a3] focus:outline-none focus:ring-2 focus:ring-[#6366f1] focus:ring-offset-2 transition ease-in-out duration-150 shadow-md shadow-indigo-500/20']) }}>
    {{ $slot }}
</button>

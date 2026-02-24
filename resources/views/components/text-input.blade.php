@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'pl-1 border-gray-300 dark:border-gray-800 light:bg-gray-900 dark:text-gray-800 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm']) }}>

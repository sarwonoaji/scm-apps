<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Mata Uang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('currencies.update', $currency) }}" method="POST">
                        @csrf
                        @method('PUT')
                        

                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $currency->name) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @error('name') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                        </div>

                       <div class="mb-4">
                            <label for="code" class="block text-sm font-medium text-gray-700">Code</label>
                            <input type="text" name="code" id="code" value="{{ old('code', $currency->code) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @error('code') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="symbol" class="block text-sm font-medium text-gray-700">Symbol</label>
                            <input type="text" name="symbol" id="symbol" value="{{ old('symbol', $currency->symbol) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @error('symbol') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="rate" class="block text-sm font-medium text-gray-700">Rate</label>
                            <input type="number" name="rate" id="rate" value="{{ old('rate', $currency->rate) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @error('rate') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                        </div>
                        

                        <div class="flex items-center justify-end">
                            <a href="{{ route('currencies.index') }}" class="mr-4 text-gray-600 hover:text-gray-900">Cancel</a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

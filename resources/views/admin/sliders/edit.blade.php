<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Slider') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <x-input-label for="title" :value="__('Judul')" />
                            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $slider->title)" required />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="description" :value="__('Deskripsi')" />
                            <textarea id="description" name="description" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $slider->description) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <x-input-label for="image" :value="__('URL Gambar')" />
                            <x-text-input id="image" class="block mt-1 w-full" type="text" name="image" :value="old('image', $slider->image)" />
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="mb-4">
                                <x-input-label for="button_primary_text" :value="__('Teks Tombol Utama')" />
                                <x-text-input id="button_primary_text" class="block mt-1 w-full" type="text" name="button_primary_text" :value="old('button_primary_text', $slider->button_primary_text)" />
                            </div>
                            <div class="mb-4">
                                <x-input-label for="button_primary_url" :value="__('URL Tombol Utama')" />
                                <x-text-input id="button_primary_url" class="block mt-1 w-full" type="text" name="button_primary_url" :value="old('button_primary_url', $slider->button_primary_url)" />
                            </div>
                        </div>

                        <div class="mb-4">
                            <x-input-label for="order" :value="__('Urutan')" />
                            <x-text-input id="order" class="block mt-1 w-full" type="number" name="order" :value="old('order', $slider->order)" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ml-4">
                                {{ __('Simpan Perubahan') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

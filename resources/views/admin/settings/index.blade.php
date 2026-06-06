<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pengaturan Umum') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        @foreach($settings as $setting)
                        <div class="mb-4">
                            <x-input-label for="setting_{{ $setting->key }}" :value="ucwords(str_replace('_', ' ', str_replace('site_', '', $setting->key)))" />
                            @if($setting->type == 'textarea')
                                <textarea name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ $setting->value }}</textarea>
                            @else
                                <x-text-input id="setting_{{ $setting->key }}" class="block mt-1 w-full" type="text" name="settings[{{ $setting->key }}]" :value="$setting->value" />
                            @endif
                        </div>
                        @endforeach

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Simpan Pengaturan') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

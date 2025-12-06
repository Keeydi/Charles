@props([
    'name' => 'time',
    'id' => null,
    'label' => 'Preferred Time',
    'availableTimes' => [],
    'value' => '',
    'required' => true,
    'showAvailableInfo' => true,
    'placeholder' => null,
    'helpText' => null,
    'error' => null,
    'wireModel' => null,
    'wireModelModifier' => '',
    'disabled' => false,
])

<div class="md:col-span-2">
    {{-- Label --}}
    <label class="block text-sm font-semibold text-gray-700 mb-3">
        {{ $label }}
        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>

    {{-- Time Select Dropdown --}}
    <select
        @if($id) id="{{ $id }}" @endif
        @if($wireModel)
            wire:model{{ $wireModelModifier }}="{{ $wireModel }}"
        @else
            name="{{ $name }}"
        @endif
        @if($disabled) disabled @endif
        class="w-full appearance-none border-2 rounded-xl px-4 py-3 transition-all duration-200 bg-white text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 hover:border-gray-300 {{ $error ? 'border-red-500' : 'border-gray-200' }}"
    >
        <option value="">{{ $placeholder ?? ($wireModel ? '--- Select ' . strtolower($label) . ' ---' : '--- Select a time ---') }}</option>

        @if(!empty($availableTimes))
            @foreach($availableTimes as $timeSlot)
                @if($timeSlot['is_available'] ?? true)
                    <option value="{{ \Carbon\Carbon::parse($timeSlot['time'])->format('g:i A') }}">
                        {{ \Carbon\Carbon::parse($timeSlot['time'])->format('g:i A') }}{{ !empty($timeSlot['label']) ? ' - ' . $timeSlot['label'] : '' }}
                    </option>
                @endif
            @endforeach
        @endif
    </select>

    {{-- Help Text --}}
    @if($helpText)
        <p class="mt-2 text-sm text-gray-500 italic">{{ $helpText }}</p>
    @endif

    {{-- Available Times Info Box --}}
    @if($showAvailableInfo && !empty($availableTimes))
        <div class="mt-3 text-sm text-green-600 bg-green-50 border border-green-200 rounded-lg p-3">
            <div class="flex items-center mb-2">
                <svg class="w-4 h-4 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-semibold">Available Times:</span>
            </div>
            <div class="grid grid-cols-2 gap-2">
                @foreach($availableTimes as $timeSlot)
                    @if($timeSlot['is_available'] ?? true)
                        <div class="flex items-center text-xs">
                            <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                            <span>{{ \Carbon\Carbon::parse($timeSlot['time'])->format('g:i A') }}{{ !empty($timeSlot['label']) ? ' (' . $timeSlot['label'] . ')' : '' }}</span>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @elseif($showAvailableInfo && empty($availableTimes))
        <p class="mt-2 text-sm text-gray-400 italic">{{ $helpText ?? 'Select a sacrament type to see available time options' }}</p>
    @endif

    {{-- Error Message --}}
    @if($error)
        <p class="mt-2 text-sm text-red-600">{{ $error }}</p>
    @elseif($wireModel)
        @error($wireModel)
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    @endif
</div>

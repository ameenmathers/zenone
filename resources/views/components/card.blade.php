@props(['title' => null, 'subtitle' => null, 'padded' => true, 'hoverable' => false])

<div {{ $attributes->merge([
    'class' => 'bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden' . ($hoverable ? ' hover:shadow-md transition-shadow duration-200' : '')
]) }}>
    @if($title || isset($header))
        <div class="px-6 py-4 border-b border-gray-100">
            @if(isset($header))
                {{ $header }}
            @else
                <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
                @if($subtitle)
                    <p class="mt-1 text-sm text-gray-500">{{ $subtitle }}</p>
                @endif
            @endif
        </div>
    @endif

    <div @class(['px-6 py-4' => $padded])>
        {{ $slot }}
    </div>

    @if(isset($footer))
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
            {{ $footer }}
        </div>
    @endif
</div>

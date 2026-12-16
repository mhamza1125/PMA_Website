@foreach (['success' => 'border-leaf', 'error' => 'border-danger'] as $type => $border)
    @if (session($type))
        <p role="status" class="mb-6 flex items-start gap-3 rounded-xl border-s-4 bg-white p-4 shadow-sm {{ $border }}">
            <x-admin.icon :name="$type === 'success' ? 'check' : 'warning'" class="mt-0.5 {{ $type === 'success' ? 'text-leaf' : 'text-danger' }}" />
            {{ session($type) }}
        </p>
    @endif
@endforeach
@if (session('page_expired'))
    <p role="status" class="mb-6 rounded-xl border-s-4 border-danger bg-white p-4 shadow-sm">The page was open for too long. Please send the form again.</p>
@endif

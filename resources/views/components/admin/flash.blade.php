@if (session('status'))
    <div role="status" class="flex items-start gap-2 rounded border border-success-container bg-success-container px-4 py-3 font-body text-body-md text-on-success-container">
        <x-public.icon name="check" class="mt-0.5 h-4 w-4 shrink-0" />
        <span>{{ session('status') }}</span>
    </div>
@endif

@if ($errors->any())
    <div role="alert" class="flex items-start gap-2 rounded border border-light-error-container bg-light-error-container px-4 py-3 font-body text-body-md text-light-on-error-container">
        <x-public.icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />
        <div class="flex flex-col gap-1">
            <span class="font-label text-label-lg">Periksa kembali isian berikut:</span>
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

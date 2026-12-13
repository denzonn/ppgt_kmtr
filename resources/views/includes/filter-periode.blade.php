{{-- Saringan periode untuk admin yang melihat data semua periode. --}}
@if ($periodes->isNotEmpty())
    <select id="{{ $id }}" aria-label="Saring periode"
        class="rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-4 pr-10 text-sm text-slate-700 outline-none transition focus:border-primary focus:bg-white focus:ring-4 focus:ring-primary/10">
        <option value="">Semua periode</option>
        @foreach ($periodes as $periode)
            <option value="{{ $periode->id }}">Periode {{ $periode->nama }}</option>
        @endforeach
    </select>
@endif

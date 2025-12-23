@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-4">

    <h1 class="text-2xl font-semibold mb-4">Upload Submission</h1>

    @if(session('status'))
        <div class="mb-3 p-3 bg-green-100 text-green-800 rounded">
            {{ session('status') }}
        </div>
    @endif

    <form action="{{ route('submissions.store') }}" 
            method="POST" enctype="multipart/form-data" 
            class="bg-white p-4 rounded shadow-sm">
        @csrf

        <label class="block mb-2">
            <span class="text-sm">Judul (opsional)</span>
            <input type="text" name="title"
                class="mt-1 block w-full border rounded p-2"
                placeholder="Judul tugas atau filename">
        </label>

        <label class="block mb-2">
            <span class="text-sm">Pilih file (.txt, .pdf, .docx)</span>
            <input type="file" name="file"
                class="mt-1 block w-full" required>
        </label>

        <!-- Progress Bar -->
        <div class="w-full bg-gray-200 rounded-full h-2 mt-3 hidden" id="progressWrapper">
            <div id="progressBar" class="bg-blue-600 h-2 rounded-full transition-all hidden" style="width: 0%"></div>
        </div>

        <button class="mt-3 px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 transition">
            Upload dan Proses
        </button>
    </form>

    <h2 class="mt-6 text-xl font-medium">Submission Saya</h2>
    <div class="mt-2">
        @forelse($subs as $s)
            <div class="p-3 mb-2 border rounded hover:shadow transition flex justify-between items-center">
                <div>
                    <div class="font-semibold">{{ $s->title }}</div>
                    <div class="text-xs text-gray-500">
                        Status: {{ $s->status }}
                        • Skor tertinggi: {{ $s->max_similarity ?? 0 }}%
                    </div>
                </div>

                <a href="{{ route('submissions.report', $s->id) }}"
                    class="text-sm text-blue-600 hover:underline">
                    Lihat Laporan
                </a>
            </div>
        @empty
            <div class="p-3 text-gray-500">Belum ada submission.</div>
        @endforelse
    </div>

</div>

<script>
document.querySelector("form").addEventListener("submit", function() {
    document.getElementById("progressWrapper").classList.remove("hidden");
    document.getElementById("progressBar").classList.remove("hidden");

    let width = 5;
    const bar = document.getElementById("progressBar");

    const loading = setInterval(() => {
        if (width >= 95) return;
        width += 1;
        bar.style.width = width + "%";
    }, 50);
});
</script>
@endsection

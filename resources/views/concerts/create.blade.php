@extends('layouts.app')

@section('title', 'Tambah Konser')

@section('content')
    <div class="max-w-4xl mx-auto rounded-2xl border border-blue-800/50 bg-navy-900/90 p-6 sm:p-8 shadow-xl">
        <h1 class="text-2xl font-bold text-white mb-6">Tambah Konser Baru</h1>

        <form action="{{ route('concerts.store') }}" method="POST">
            @csrf
            @include('concerts._form')

            <div class="flex items-center gap-3">
                <button type="submit"
                    class="rounded-xl bg-blue-600 hover:bg-blue-500 px-5 py-2.5 text-sm font-semibold text-white transition">
                    Simpan Konser
                </button>
                <a href="{{ route('concerts.index') }}"
                    class="rounded-xl border border-slate-700 hover:bg-navy-800 px-4 py-2.5 text-sm font-medium text-slate-300 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('breadcrumb_title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header Dashboard -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-[#1E293B] tracking-tight">Dashboard</h1>
        
        <a href="{{ route('admin.books.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#1A43BF] hover:bg-[#15379e] text-white text-xs font-semibold transition cursor-pointer self-start sm:self-auto">
            <span class="material-symbols-rounded text-base">add</span>
            <span>Tambah Buku</span>
        </a>
    </div>

    <!-- 4 Kartu Statistik Ringkas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.books.index') }}" class="card-system p-5 flex items-end justify-between hover:border-slate-300 transition group">
            <div>
                <p class="text-xs font-medium text-[#64748B]">Total Buku</p>
                <p class="text-2xl font-bold text-[#1E293B] mt-1 tabular-nums">{{ $totalBooks }}</p>
            </div>
            <span class="text-xs font-medium text-[#1A43BF] inline-flex items-center gap-0.5 group-hover:translate-x-0.5 transition-transform">
                <span>Kelola</span>
                <span class="material-symbols-rounded text-sm">arrow_forward</span>
            </span>
        </a>

        <a href="{{ route('admin.articles.index') }}" class="card-system p-5 flex items-end justify-between hover:border-slate-300 transition group">
            <div>
                <p class="text-xs font-medium text-[#64748B]">Total Artikel</p>
                <p class="text-2xl font-bold text-[#1E293B] mt-1 tabular-nums">{{ $totalArticles }}</p>
            </div>
            <span class="text-xs font-medium text-[#1A43BF] inline-flex items-center gap-0.5 group-hover:translate-x-0.5 transition-transform">
                <span>Kelola</span>
                <span class="material-symbols-rounded text-sm">arrow_forward</span>
            </span>
        </a>

        <a href="{{ route('admin.banners.index') }}" class="card-system p-5 flex items-end justify-between hover:border-slate-300 transition group">
            <div>
                <p class="text-xs font-medium text-[#64748B]">Banner Aktif</p>
                <p class="text-2xl font-bold text-[#1E293B] mt-1 tabular-nums">{{ $totalBanners }}</p>
            </div>
            <span class="text-xs font-medium text-[#1A43BF] inline-flex items-center gap-0.5 group-hover:translate-x-0.5 transition-transform">
                <span>Kelola</span>
                <span class="material-symbols-rounded text-sm">arrow_forward</span>
            </span>
        </a>

        <a href="{{ route('admin.reviews.index') }}" class="card-system p-5 flex items-end justify-between hover:border-slate-300 transition group">
            <div>
                <p class="text-xs font-medium text-[#64748B]">Total Ulasan</p>
                <p class="text-2xl font-bold text-[#1E293B] mt-1 tabular-nums">{{ $totalReviews }}</p>
            </div>
            <span class="text-xs font-medium text-[#1A43BF] inline-flex items-center gap-0.5 group-hover:translate-x-0.5 transition-transform">
                <span>Kelola</span>
                <span class="material-symbols-rounded text-sm">arrow_forward</span>
            </span>
        </a>
    </div>

    <!-- 2 Widget Bawah: Buku Populer & Ulasan Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Widget 1: Buku Populer -->
        <div class="card-system p-5 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h2 class="text-sm font-semibold text-[#1E293B]">Buku Populer Dibaca</h2>
                <a href="{{ route('admin.books.index') }}" class="text-xs font-medium text-[#1A43BF] hover:underline inline-flex items-center gap-1">
                    <span>Lihat semua</span>
                    <span class="material-symbols-rounded text-sm">arrow_forward</span>
                </a>
            </div>

            <div class="space-y-2.5">
                @forelse($popularBooks as $book)
                    <div class="flex items-center justify-between p-3 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($book->cover_image && !Str::contains($book->cover_image, 'placeholder'))
                                <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" 
                                     class="w-10 h-13 object-cover rounded-md border border-slate-200 shrink-0"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="hidden w-10 h-12 rounded-md bg-[#EFF6FF] text-[#1A43BF] font-bold text-xs items-center justify-center shrink-0">
                                    {{ strtoupper(substr($book->title, 0, 1)) }}
                                </div>
                            @else
                                <div class="w-10 h-12 rounded-md bg-[#EFF6FF] text-[#1A43BF] font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($book->title, 0, 1)) }}
                                </div>
                            @endif
                            <div class="min-w-0">
                                <h4 class="text-xs font-semibold text-[#1E293B] truncate">{{ $book->title }}</h4>
                                <p class="text-[11px] text-[#64748B] mt-0.5">{{ $book->author }} • {{ $book->category->name ?? 'Umum' }}</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.books.edit', $book->id) }}" class="px-3 py-1.5 rounded-lg border border-slate-200 text-[#1E293B] hover:border-[#1A43BF] hover:text-[#1A43BF] text-xs font-medium transition shrink-0 cursor-pointer inline-flex items-center gap-1">
                            <span class="material-symbols-rounded text-xs">edit</span>
                            <span>Edit</span>
                        </a>
                    </div>
                @empty
                    <div class="py-5 text-center space-y-2.5">
                        <p class="text-xs text-[#64748B]">Belum ada data buku.</p>
                        <a href="{{ route('admin.books.create') }}" class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-[#1A43BF] hover:bg-slate-50 transition">
                            <span class="material-symbols-rounded text-sm">add</span>
                            <span>Tambah Buku</span>
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Widget 2: Ulasan Pembaca Terbaru -->
        <div class="card-system p-5 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h2 class="text-sm font-semibold text-[#1E293B]">Ulasan Pembaca Terbaru</h2>
                <a href="{{ route('admin.reviews.index') }}" class="text-xs font-medium text-[#1A43BF] hover:underline inline-flex items-center gap-1">
                    <span>Kelola semua</span>
                    <span class="material-symbols-rounded text-sm">arrow_forward</span>
                </a>
            </div>

            <div class="space-y-2.5">
                @forelse($recentReviews as $rev)
                    <div class="p-3 rounded-lg border border-slate-200 hover:bg-slate-50 transition space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-[#1E293B]">{{ $rev->user->name ?? 'Pembaca' }}</span>
                            <span class="inline-flex items-center gap-1 font-semibold text-amber-600 bg-amber-50 px-2 py-0.5 rounded text-[11px]">
                                ★ {{ $rev->rating }}
                            </span>
                        </div>
                        <p class="text-xs text-[#1E293B] italic line-clamp-1">"{{ $rev->comment ?? 'Tidak ada komentar.' }}"</p>
                        <div class="flex items-center justify-between text-[11px] text-[#64748B] pt-1 border-t border-slate-100">
                            <span>Buku: {{ $rev->book ? $rev->book->title : 'Aplikasi' }}</span>
                            <a href="{{ route('admin.reviews.index') }}" class="font-semibold text-[#1A43BF] hover:underline inline-flex items-center gap-0.5">
                                <span>Balas</span>
                                <span class="material-symbols-rounded text-sm">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="py-5 text-center">
                        <p class="text-xs text-[#64748B]">Belum ada ulasan yang masuk.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

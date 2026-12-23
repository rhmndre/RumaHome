@extends('layouts.admin')

@section('title', 'Log Audit - RumaHome Admin')
@section('header', 'Log Audit')

@section('content')
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-5 py-3">Waktu</th>
                    <th class="px-5 py-3">Aktor</th>
                    <th class="px-5 py-3">Aktivitas</th>
                    <th class="px-5 py-3">Objek</th>
                    <th class="px-5 py-3">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($logs as $log)
                    <tr class="align-top">
                        <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td class="px-5 py-4 text-slate-700">{{ $log->user?->name ?? 'Sistem' }}</td>
                        <td class="px-5 py-4 font-medium text-slate-800">{{ $log->action }}</td>
                        <td class="px-5 py-4 text-slate-600">{{ class_basename($log->subject_type) }} #{{ $log->subject_id }}</td>
                        <td class="px-5 py-4 text-xs text-slate-600"><pre class="whitespace-pre-wrap">{{ json_encode($log->metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada aktivitas tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $logs->links() }}</div>
@endsection

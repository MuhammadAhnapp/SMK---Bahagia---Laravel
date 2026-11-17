@extends('layouts.admin')

@section('title', 'Pesan dari ' . $m->nama)

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">{{ $m->subjek }}</h1>
    <a class="btn btn-light" href="{{ route('admin.messages.index') }}">&larr; Kembali</a>
  </div>
  <div class="card"><div class="card-body">
    <dl class="row">
      <dt class="col-sm-2">Dari</dt><dd class="col-sm-10">{{ $m->nama }} &lt;{{ $m->email }}&gt;</dd>
      <dt class="col-sm-2">Tanggal</dt><dd class="col-sm-10">{{ $m->created_at->translatedFormat('d F Y, H:i') }}</dd>
    </dl>
    <div class="border rounded-3 p-3 bg-white mb-3">{!! nl2br(e($m->pesan)) !!}</div>
    <a class="btn btn-navy" href="mailto:{{ $m->email }}?subject={{ rawurlencode('Re: ' . $m->subjek) }}"><i class="bi bi-reply"></i> Balas lewat email</a>
  </div></div>
@endsection

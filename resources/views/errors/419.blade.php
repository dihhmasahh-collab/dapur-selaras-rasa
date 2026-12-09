@extends('layouts.error')

@section('title', 'Sesi Berakhir')
@section('code', '419')
@section('heading', 'Sesi Telah Berakhir')
@section('message', 'Halaman ini kedaluwarsa karena tidak ada aktivitas. Muat ulang halaman lalu coba lagi.')
@section('secondary')
    <a href="javascript:location.reload()" class="btn btn-outline">Muat Ulang Halaman</a>
@endsection

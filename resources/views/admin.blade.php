@extends('layouts.app')

@section('title', 'Admin Panel - Shree Jalaram Electronics')

@section('content')
<h2 class="section-header">Admin Panel Access</h2>
<p>The admin panel has been refactored to use server-side Laravel logic. Please visit <a href="{{ route('admin.login') }}">Admin Login</a> to access the panel.</p>
@endsection

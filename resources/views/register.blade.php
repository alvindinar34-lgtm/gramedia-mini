@extends('layouts.app')

@section('content')
    <form method="POST" action="{{-- route('register.store') --}}" class="form-fieldset w-50 d-block mx-auto mt-5">
        {{-- token: kunci agar data di form bisa di ambil controller --}}
        @csrf
        <legend class="form-label text-center">REGISTER</legend>
        <div class="mb-3">
            <label class="form-label required" for="fieldset-name">Nama Lengkap</label>
            <input type="text" id="fieldset-name" class="form-control @error('name') is-invalid @enderror"
                autocomplete="name" required name="name" />
            {{-- munculin error validasi : @error('name_input') --}}
            @error('name')
                {{-- $message : munculin tulisan errornya --}}
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label required" for="fieldset-email">Email</label>
            <input type="email" id="fieldset-email" class="form-control @error('email') is-invalid @enderror"
                autocomplete="email" required name="email" />
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="fieldset-phone">Password</label>
            <input type="password" id="fieldset-phone" class="form-control @error('password') is-invalid @enderror"
                autocomplete="tel" required name="password" />
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Kirim</button>
    </form>
@endsection

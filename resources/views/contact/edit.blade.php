@extends('contact.layout')
    
@section('content')

<div class="card mt-5">
    <h2 class="card-header">Edit Product</h2>
    <div class="card-body">

    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <a class="btn btn-primary btn-sm" href="{{ route('contact.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
    </div>

    <form action="{{ route('contact.update',$contact->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="inputNama" class="form-label"><strong>Nama:</strong></label>
            <input 
                type="text" 
                name="nama" 
                class="form-control @error('nama') is-invalid @enderror" 
                id="inputNama" 
                placeholder="Nama">
            @error('nama')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="inputEmail" class="form-label"><strong>Email:</strong></label>
            <textarea 
                class="form-control @error('email') is-invalid @enderror" 
                style="height:150px" 
                name="email" 
                id="inputEmail" 
                placeholder="Email"></textarea>
            @error('email')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="inputAngkatan" class="form-label"><strong>Angkatan:</strong></label>
            <textarea 
                class="form-control @error('angkatan') is-invalid @enderror" 
                style="height:150px" 
                name="angkatan" 
                id="inputAngkatan" 
                placeholder="Angkatan"></textarea>
            @error('angkatan')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="inputProdi" class="form-label"><strong>Prodi:</strong></label>
            <textarea 
                class="form-control @error('prodi') is-invalid @enderror" 
                style="height:150px" 
                name="prodi" 
                id="inputProdi" 
                placeholder="Prodi"></textarea>
            @error('prodi')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="inputAsal" class="form-label"><strong>Asal:</strong></label>
            <textarea 
                class="form-control @error('asal') is-invalid @enderror" 
                style="height:150px" 
                name="asal" 
                id="inputAsal" 
                placeholder="Asal"></textarea>
            @error('asal')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="inputDetail" class="form-label"><strong>Detail:</strong></label>
            <textarea 
                class="form-control @error('detail') is-invalid @enderror" 
                style="height:150px" 
                name="detail" 
                id="inputDetail" 
                placeholder="Detail"></textarea>
            @error('detail')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-success"><i class="fa-solid fa-floppy-disk"></i> Update</button>
    </form>
    </div>
</div>
@endsection
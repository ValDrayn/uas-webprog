@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="container text-center">
        <h1 class="display-4 mb-4">Welcome to Photo Gallery</h1>
        <p class="lead">Manage your photos easily with our simple gallery application.</p>
        <hr class="my-4">

        <div class="row mt-5">
            @forelse($photos as $photo)
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm">
                        <img src="{{ asset('gambar/' . $photo->image_path) }}" class="card-img-top" alt="{{ $photo->title }}">
                        <div class="card-body">
                            <p class="card-text fw-bold">{{ $photo->title }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <p>No photos found. Please run seeder.</p>
            @endforelse
        </div>
    </div>
@endsection

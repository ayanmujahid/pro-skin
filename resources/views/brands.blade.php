@extends('layouts.main')

@section('content')

    <section class="collection-banner text-center py-4">
        <h2>BRANDS</h2>
        <p>
            <a href="{{ route('index') }}" style="color:#000; text-decoration:none;">
                Home
            </a>
            / Brands
        </p>
    </section>

    <section class="brands-section py-5">
        <div class="container">

            <div class="row">

                @forelse ($brands as $brand)

                    @php
                        $brandImage = $brand->file?->url;

                        $brandImageUrl = $brandImage
                            ? asset('storage/' . ltrim($brandImage, '/'))
                            : asset('images/placeholder-brand.jpg');
                    @endphp

                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">

                        <a href="{{ route('shop', ['brand' => $brand->slug]) }}"
                           class="brand-card">

                            <div class="brand-image-wrapper">

                                <img
                                    src="{{ $brandImageUrl }}"
                                    alt="{{ $brand->name }}"
                                    class="img-fluid brand-image"
                                    loading="lazy"
                                    onerror="this.onerror=null; this.src='{{ asset('images/placeholder-brand.jpg') }}';"
                                >

                            </div>

                            <div class="brand-title">
                                {{ $brand->name }}
                            </div>

                        </a>

                    </div>

                @empty

                    <div class="col-12 text-center py-5">
                        <h4>No Brands Found</h4>
                    </div>

                @endforelse

            </div>

        </div>
    </section>

@endsection


@section('css')

<style>

    .brands-section {
        background: #fbf5ec;
    }

    .brand-card {
        display: block;
        text-decoration: none;
        border: 1px solid #e5e5e5;
        border-radius: 10px;
        overflow: hidden;
        transition: all 0.3s ease;
        background: #fbf5ec;
        height: 100%;
    }

    .brand-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .brand-image-wrapper {
        width: 100%;
        height: 250px;
        overflow: hidden;
        background: #f8f8f8;

        display: flex;
        align-items: center;
        justify-content: center;
    }

    .brand-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 20px;
        transition: transform 0.3s ease;
    }

    .brand-card:hover .brand-image {
        transform: scale(1.04);
    }

    .brand-title {
        text-align: center;
        padding: 15px 10px;
        font-size: 18px;
        font-weight: 600;
        color: #000;
        background: #fbf5ec;
    }

    @media (max-width: 767.98px) {

        .brand-image-wrapper {
            height: 200px;
        }

        .brand-title {
            font-size: 16px;
            padding: 12px 8px;
        }

    }

    @media (max-width: 575.98px) {

        .brand-image-wrapper {
            height: 180px;
        }

        .brand-image {
            padding: 15px;
        }

    }

</style>

@endsection


@section('js')

<script>
    // Brand page JavaScript
</script>

@endsection
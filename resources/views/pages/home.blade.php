@extends('layouts.app')
@section('content')
    <section class="relative pt-22 min-h-[calc(100vh-88px)] bg-cover bg-center bg-no-repeat"
        style="background-image: url('{{ asset('images/background/bg-home.webp') }}');">
        <div
            class="absolute inset-0 z-10 bg-[linear-gradient(to_top,rgba(0,58,108,0.8)_0%,rgba(0,58,108,0.2)_60%,rgba(0,58,108,0.1)_100%)]">
        </div>
        <div class="relative mx-auto flex min-h-[calc(100vh-88px)] w-8/12 items-center z-20">
            <div class="w-3xl h-max">
                <h1 class="mb-6 max-w-2xl text-5xl font-extrabold leading-normal font-jakarta text-white">
                    Jelajahi
                    <span class="text-peach-light">Keindahan Alam,</span>
                    Sejarah & Kuliner Khas Tulungagung
                </h1>

                <p class="text-xl font-semibold leading-normal text-white mb-6">
                    Temukan petualangan tak terlupakan di antara pantai pasir putih,
                    pegunungan hijau, sejarah, budaya, dan kuliner khas Tulungagung.
                </p>

                <x-tour-navigation></x-tour-navigation>

            </div>
            <div>

            </div>
        </div>
    </section>
@endsection

@extends('layouts.app')
@section('title', __('home.hero.title'))

@section('content')

<!-- HERO -->
<section class="bg-background py-24">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

        <!-- Texte -->
        <div>
            <h1 class="text-4xl md:text-5xl font-semibold leading-tight mb-6 text-primary">
                {{ __('home.hero.title') }}
            </h1>

            <p class="text-lg text-gray-700 mb-8">
                {{ __('home.hero.description') }}
            </p>

            <div class="flex space-x-4">
                <a href="{{ route('download') }}" class="bg-primary text-white px-6 py-3 rounded-xl hover:bg-primaryHover transition">
                    {{ __('home.hero.download') }}
                </a>

                <a href="#demo" class="border border-primary text-primary px-6 py-3 rounded-xl hover:bg-primary hover:text-white transition">
                    {{ __('home.hero.demo') }}
                </a>
            </div>
        </div>

        <!-- Illustration -->
        <div>
            <div class="bg-white h-96 rounded-2xl shadow-lg flex items-center justify-center border border-gray-200">
                <span class="text-gray-400">{{ __('home.hero.preview') }}</span>
            </div>
        </div>

    </div>
</section>

<!-- POURQUOI KALANNI -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-semibold mb-6 text-primary">{{ __('home.why.title') }}</h2>
        <p class="text-gray-700 max-w-3xl mx-auto mb-12">{{ __('home.why.description') }}</p>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="font-semibold text-xl mb-2">{{ __('home.why.professional') }}</h3>
                <p class="text-gray-600">{{ __('home.why.professional_desc') }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="font-semibold text-xl mb-2">{{ __('home.why.secure') }}</h3>
                <p class="text-gray-600">{{ __('home.why.secure_desc') }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="font-semibold text-xl mb-2">{{ __('home.why.easy') }}</h3>
                <p class="text-gray-600">{{ __('home.why.easy_desc') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- MODULES -->
<section class="bg-background py-20">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-semibold mb-12 text-primary">{{ __('home.modules.title') }}</h2>

        <div class="grid md:grid-cols-3 gap-8 text-left">
            <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start">
                <div class="text-3xl mb-4">👩‍🎓</div>
                <h3 class="font-semibold text-xl mb-2">{{ __('home.modules.students') }}</h3>
                <p class="text-gray-600">{{ __('home.modules.students_desc') }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start">
                <div class="text-3xl mb-4">💰</div>
                <h3 class="font-semibold text-xl mb-2">{{ __('home.modules.accounting') }}</h3>
                <p class="text-gray-600">{{ __('home.modules.accounting_desc') }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start">
                <div class="text-3xl mb-4">📊</div>
                <h3 class="font-semibold text-xl mb-2">{{ __('home.modules.reports') }}</h3>
                <p class="text-gray-600">{{ __('home.modules.reports_desc') }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start">
                <div class="text-3xl mb-4">📢</div>
                <h3 class="font-semibold text-xl mb-2">{{ __('home.modules.communication') }}</h3>
                <p class="text-gray-600">{{ __('home.modules.communication_desc') }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start">
                <div class="text-3xl mb-4">📚</div>
                <h3 class="font-semibold text-xl mb-2">{{ __('home.modules.academic') }}</h3>
                <p class="text-gray-600">{{ __('home.modules.academic_desc') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-semibold mb-12 text-primary">{{ __('home.testimonials.title') }}</h2>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <p class="text-gray-600 mb-4">"{{ __('home.testimonials.user1') }}"</p>
                <h4 class="font-semibold">– {{ __('home.testimonials.name1') }}</h4>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <p class="text-gray-600 mb-4">"{{ __('home.testimonials.user2') }}"</p>
                <h4 class="font-semibold">– {{ __('home.testimonials.name2') }}</h4>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <p class="text-gray-600 mb-4">"{{ __('home.testimonials.user3') }}"</p>
                <h4 class="font-semibold">– {{ __('home.testimonials.name3') }}</h4>
            </div>
        </div>
    </div>
</section>

<!-- CALL TO ACTION -->
<section class="bg-primary py-20">
    <div class="max-w-7xl mx-auto px-6 text-center text-white">
        <h2 class="text-3xl md:text-4xl font-semibold mb-6">{{ __('home.cta.title') }}</h2>
        <p class="mb-8">{{ __('home.cta.description') }}</p>
        <a href="{{ route('download') }}" class="bg-white text-primary px-8 py-4 rounded-xl font-semibold hover:bg-gray-100 transition">
            {{ __('home.cta.button') }}
        </a>
    </div>
</section>

@endsection

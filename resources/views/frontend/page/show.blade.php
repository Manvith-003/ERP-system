@extends('frontend.layouts.app')

@section('content')
<div class="w-full px-4 md:px-8 py-10">
    <div class="max-w-4xl mx-auto w-full bg-white rounded-2xl p-8 md:p-12 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)] border border-gray-100">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-8">{{ $page->title }}</h1>
        <div class="prose prose-blue max-w-none text-gray-600">
            {!! $page->content !!}
        </div>
    </div>
</div>
@endsection

@extends('layouts.admin')
@section('content')
@php
    $content = \App\Support\HomeFaqContent::fromSetting($setting);
    $items = old('items', $content['items']);
@endphp
<div class="content-header"><div class="container-fluid"><h1>FAQ Section</h1><p>Edit the homepage questions and answers.</p></div></div>
<section class="content"><div class="container-fluid">
    @include('admin.partials.flash')
    <form method="POST" action="{{ route('admin.front.faq-section.update') }}">
        @csrf @method('PUT')
        <div class="card"><div class="card-header"><h3 class="card-title">Section heading</h3></div><div class="card-body row">
            @foreach(['heading' => 'Heading', 'highlight' => 'Highlighted heading text', 'intro' => 'Introduction'] as $key => $label)
                <div class="form-group col-md-{{ $key === 'intro' ? '12' : '6' }}">
                    <label for="{{ $key }}">{{ $label }}</label>
                    <input class="form-control" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $content[$key]) }}" required>
                </div>
            @endforeach
        </div></div>
        <div id="faq-items">
            @foreach($items as $index => $item)
                <div class="card faq-editor-item"><div class="card-header d-flex justify-content-between"><h3 class="card-title">Question</h3><button type="button" class="btn btn-outline-danger btn-sm remove-faq">Remove</button></div><div class="card-body">
                    <div class="form-group"><label for="question-{{ $index }}">Question</label><input class="form-control" id="question-{{ $index }}" name="items[{{ $index }}][question]" value="{{ $item['question'] ?? '' }}" maxlength="500" required></div>
                    <div class="form-group"><label for="answer-{{ $index }}">Answer</label><textarea class="form-control" id="answer-{{ $index }}" name="items[{{ $index }}][answer]" rows="5" maxlength="5000" required>{{ $item['answer'] ?? '' }}</textarea></div>
                </div></div>
            @endforeach
        </div>
        <button type="button" class="btn btn-outline-info mb-4" id="add-faq">Add question</button>
        <button class="btn btn-info mb-4" type="submit">Save section</button>
    </form>
</div></section>
<template id="faq-template"><div class="card faq-editor-item"><div class="card-header d-flex justify-content-between"><h3 class="card-title">Question</h3><button type="button" class="btn btn-outline-danger btn-sm remove-faq">Remove</button></div><div class="card-body"><div class="form-group"><label for="question-__INDEX__">Question</label><input class="form-control" id="question-__INDEX__" name="items[__INDEX__][question]" maxlength="500" required></div><div class="form-group"><label for="answer-__INDEX__">Answer</label><textarea class="form-control" id="answer-__INDEX__" name="items[__INDEX__][answer]" rows="5" maxlength="5000" required></textarea></div></div></div></template>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const items = document.getElementById('faq-items');
    let nextIndex = {{ count($items) ? max(array_map('intval', array_keys($items))) + 1 : 0 }};
    document.getElementById('add-faq').addEventListener('click', function () {
        if (items.querySelectorAll('.faq-editor-item').length >= 30) return;
        items.insertAdjacentHTML('beforeend', document.getElementById('faq-template').innerHTML.replaceAll('__INDEX__', nextIndex++));
    });
    items.addEventListener('click', function (event) {
        if (!event.target.classList.contains('remove-faq')) return;
        if (items.querySelectorAll('.faq-editor-item').length > 1) event.target.closest('.faq-editor-item').remove();
    });
});
</script>
@endsection

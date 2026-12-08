@props(['html', 'field' => null])

{{--
    Running text of a RichText field: paragraphs, lists, sub-headings and
    tables, styled through .rt. A table gets the white frame of the design
    (.tabelwrap), which also lets a wide table scroll on a phone. The field
    cleans the HTML, so a table has no attributes of its own.
--}}
@if (filled($html))
    <div {{ $attributes->class('rt') }} @if ($field) data-cms-field="{{ $field }}" @endif>
        {!! str_replace(['<table>', '</table>'], ['<div class="tabelwrap"><table class="tab">', '</table></div>'], $html) !!}
    </div>
@endif

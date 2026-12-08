@props(['codes'])

{{-- The pill of a label: the codes of a group, such as MA and DE, with an amber slash between them. --}}
<span {{ $attributes->class('label-pil') }} aria-hidden="true">@foreach ($codes as $code)@if (! $loop->first)<i>/</i>@endif{{ $code }}@endforeach</span>

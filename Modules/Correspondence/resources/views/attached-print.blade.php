<!doctype html><html><head><meta charset="utf-8"><title>{{ $letter->reference_number }}</title>
@include('partials.favicon')
<style>@page{size:A4;margin:10mm}body{margin:0;text-align:center}img{max-width:100%;max-height:277mm;object-fit:contain}</style></head><body><img src="{{ route('official-correspondence.file', $letter) }}" alt="Attached Letter">@unless($embedded)<script>window.addEventListener('load',()=>window.print())</script>@endunless</body></html>

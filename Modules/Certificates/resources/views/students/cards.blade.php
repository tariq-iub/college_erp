<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Student ID Cards</title>
@include('partials.favicon')
<style>
@page { size: A4; margin: 10mm }
* { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact }
body { margin: 0; color: #222; font-family: Arial, sans-serif; font-size: 7.5pt; line-height: 1.35 }
.toolbar { padding: 12px; background: #f4f6f9; margin-bottom: 12px }
.toolbar button { padding: 8px 12px; border: 1px solid #4149a0; background: #4149a0; color: #fff; cursor: pointer }
.cards { display: flex; flex-wrap: wrap; gap: 6mm }
.card { width: 86mm; height: 54mm; border: 1px solid #888; border-radius: 3mm; overflow: hidden; break-inside: avoid; position: relative }
.top { display: flex; align-items: center; gap: 2mm; height: 12mm; padding: 1.5mm 3mm; background: #4149a0; color: #fff }
.top img { height: 9mm; max-width: 12mm; background: #fff; border-radius: 1mm; padding: .5mm }
.top strong { font-size: 9pt; line-height: 1.15 }
.middle { display: flex; gap: 3mm; padding: 2mm 3mm }
.photo { width: 21mm; height: 26mm; border: 1px solid #999; object-fit: cover; flex: none; display: flex; align-items: center; justify-content: center; color: #777 }
.middle strong { font-size: 9.5pt; display: block }
.middle td { padding: 0 1.5mm 0 0; vertical-align: top }
.middle td:first-child { color: #555; white-space: nowrap }
.bottom { position: absolute; bottom: 1.5mm; left: 3mm; right: 3mm; display: flex; justify-content: space-between; font-size: 6.5pt; color: #555 }
.bottom span:last-child { border-top: 1px solid #555; padding-top: .5mm }
@media print { .toolbar { display: none !important } }
</style></head><body>
<div class="toolbar"><button type="button" onclick="window.print()">Print</button> {{ $people->count() }} {{ Str::plural('card', $people->count()) }}</div>
<div class="cards">
@forelse ($people as $person)
    <div class="card">
        <div class="top">@if ($logo)<img src="{{ $logo }}" alt="">@endif<strong>{{ $institution?->name ?: 'Institute' }}</strong></div>
        <div class="middle">
            @if ($person->student?->photo_url)<img class="photo" src="{{ $person->student->photo_url }}" alt="Photo">@else<div class="photo">Photo</div>@endif
            <div><strong>{{ $person->student?->name }}</strong><table>
                @foreach (['Father' => $person->student?->father_name, 'Roll No.' => $person->registration->college_roll_number, 'Program' => $person->program?->program, 'Session' => $person->program?->session, 'CNIC' => $person->student?->cnic, 'Phone' => $person->student?->contact_no] as $label => $value)<tr><td>{{ $label }}</td><td>{{ Str::limit($value ?: '—', 45) }}</td></tr>@endforeach
            </table></div>
        </div>
        <div class="bottom"><span>{{ Str::limit($institution?->address, 45) }}</span><span>Principal</span></div>
    </div>
@empty
    <p>This program has no active students.</p>
@endforelse
</div>
</body></html>

@extends('layouts.app')
@section('title', 'Semester Curriculum')
@section('page-title', 'Semester Curriculum')
@section('content')
<div class="content">
 <x-page-header title="Semester Curriculum" :subtitle="$version->program->name . ' — ' . $version->title . ' (version ' . $version->version . ')'">
  <x-slot:actions><a class="btn btn-outline-secondary" href="{{ route('affiliation-programs.index') }}">Back to Programs</a></x-slot:actions>
 </x-page-header>
 @include('partials.alerts')
 @if($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
 @if($version->published_at)
 <div class="alert alert-info">Published curriculum: read-only.</div>
 @foreach($version->semesters as $semester)
 <section class="card mb-3"><h2 class="card-header">Semester {{ $semester->number }}: {{ $semester->name }}</h2><div class="card-body">
 @foreach($semester->courses as $course)<div class="border-top py-2"><h3 class="fs-6">{{ $course->code }} — {{ $course->title }}</h3><p>{{ $course->credit_hours }} credits; {{ $course->type }}; pass {{ $course->pass_percentage }}%</p><ul>@foreach($course->assessments as $a)<li>{{ $a->name }}: {{ $a->max_marks }} marks @if($a->pass_marks !== null)(minimum {{ $a->pass_marks }})@endif</li>@endforeach</ul></div>@endforeach
 </div></section>@endforeach
 <section class="card"><h2 class="card-header">Grade Thresholds</h2><div class="card-body"><ul>@foreach($version->gradeBands as $band)<li>{{ $band->grade }}: from {{ $band->min_percentage }}%, {{ $band->grade_points }} points, <x-status-badge :active="$band->is_passing" :label="$band->is_passing ? 'Pass' : 'Fail'" /></li>@endforeach</ul><p>Each threshold applies up to the next higher threshold.</p></div></section>
 @else
 <p>Define all {{ $version->term_count }} semesters. Total course credits must equal {{ $version->credit_hours }} before publishing. Each course needs an assessment; grade thresholds must include 0%. Save replaces the draft curriculum.</p>
 <noscript><div class="alert alert-warning">JavaScript is required to edit this curriculum.</div></noscript>
 <form id="curriculum-form" method="POST" action="{{ route('affiliation-programs.curriculum.update',$version) }}">@csrf @method('PUT')
 <div id="semesters"></div><button type="button" id="add-semester" class="btn btn-outline-primary mb-3">Add Semester</button>
 <section class="card mb-3"><h2 class="card-header">Grade Thresholds</h2><div class="card-body"><p>Each threshold applies up to the next higher threshold; include 0%.</p><div id="grades"></div></div><div class="card-footer"><button type="button" id="add-grade" class="btn btn-outline-primary">Add Grade</button></div></section>
 <input type="hidden" name="curriculum_complete" value="1"><button type="submit" class="btn btn-primary">Save Curriculum</button></form>
 <script>
 (() => {
  @php($curriculumInitial = ['semesters' => old('semesters', $version->semesters->toArray()), 'grade_bands' => old('grade_bands', $version->gradeBands->toArray())])
  const initial = @json($curriculumInitial);
  const semesters = document.getElementById('semesters'), grades = document.getElementById('grades');
  const el = (tag, cls, text) => { const n = document.createElement(tag); if (cls) n.className = cls; if (text !== undefined) n.textContent = text; return n; };
  const field = (parent, label, key, value, type = 'text', options = {}) => {
   const wrap=el('label','d-block mb-2'); wrap.append(el('span','form-label',label)); const input=el('input','form-control'); input.type=type; input.dataset.key=key; input.value=value ?? ''; if(options.required !== false) input.required=true; if(options.min !== undefined) input.min=options.min; if(options.max !== undefined) input.max=options.max; if(type==='number') input.step=options.step ?? '1'; wrap.append(input); parent.append(wrap);
  };
  const choice = (parent,label,key,value,values) => { const wrap=el('label','d-block mb-2'); wrap.append(el('span','form-label',label)); const select=el('select','form-select'); select.dataset.key=key; for(const [v,t] of values) { const option=el('option','',t); option.value=v; option.selected=String(value ?? values[0][0])===String(v); select.append(option); } wrap.append(select); parent.append(wrap); };
  const button = (parent,label,action) => { const b=el('button','btn btn-sm btn-outline-secondary me-2 mb-2',label); b.type='button'; b.addEventListener('click',action); parent.append(b); };
  function assessment(parent, a={}) { const box=el('div','assessment border rounded p-2 mb-2'); field(box,'Assessment name','name',a.name); field(box,'Maximum marks','max_marks',a.max_marks,'number',{min:'0.01',max:'99999.99',step:'0.01'}); field(box,'Minimum marks (optional)','pass_marks',a.pass_marks,'number',{required:false,min:'0',max:'99999.99',step:'0.01'}); button(box,'Remove Assessment',()=>box.remove()); parent.append(box); }
  function course(parent, c={}) { const box=el('div','course border rounded p-3 mb-3'); box.append(el('h4','fs-6','Course')); field(box,'Course code','code',c.code); field(box,'Course title','title',c.title); field(box,'Credit hours','credit_hours',c.credit_hours,'number',{min:'0.01',max:'999.99',step:'0.01'}); choice(box,'Type','type',c.type,[['theory','Theory'],['practical','Practical'],['combined','Combined'],['other','Other']]); field(box,'Course pass percentage','pass_percentage',c.pass_percentage,'number',{min:'0',max:'100',step:'0.01'}); const list=el('div','assessments'); box.append(list); (c.assessments ?? []).forEach(a=>assessment(list,a)); button(box,'Add Assessment',()=>assessment(list)); button(box,'Remove Course',()=>box.remove()); parent.append(box); }
  function semester(s={}) { const box=el('section','semester card mb-3'), body=el('div','card-body'); box.append(el('h2','card-header','Semester'), body); field(body,'Semester number','number',s.number,'number',{min:'1',max:'{{ $version->term_count }}'}); field(body,'Semester name','name',s.name); const list=el('div','courses'); body.append(list); (s.courses ?? []).forEach(c=>course(list,c)); const footer=el('div','card-footer'); box.append(footer); button(footer,'Add Course',()=>course(list)); button(footer,'Remove Semester',()=>box.remove()); semesters.append(box); }
  function grade(g={}) { const box=el('div','grade border rounded p-2 mb-2'); field(box,'Grade label','grade',g.grade); field(box,'Minimum percentage','min_percentage',g.min_percentage,'number',{min:'0',max:'100',step:'0.01'}); field(box,'Grade points','grade_points',g.grade_points,'number',{min:'0',max:'99.99',step:'0.01'}); choice(box,'Outcome','is_passing',String(g.is_passing) === '1' || g.is_passing === true ? '1' : '0',[['1','Pass'],['0','Fail']]); button(box,'Remove Grade',()=>box.remove()); grades.append(box); }
  (initial.semesters ?? []).forEach(semester); (initial.grade_bands ?? []).forEach(grade);
  document.getElementById('add-semester').addEventListener('click',()=>semester()); document.getElementById('add-grade').addEventListener('click',()=>grade());
  document.getElementById('curriculum-form').addEventListener('submit',()=>{
   const assign=(node,prefix)=>node.querySelectorAll(':scope > label > [data-key]').forEach(input=>input.name=prefix+'['+input.dataset.key+']');
   [...semesters.querySelectorAll(':scope > .semester')].forEach((s,si)=>{ const body=s.querySelector(':scope > .card-body'); assign(body,`semesters[${si}]`); [...body.querySelectorAll(':scope > .courses > .course')].forEach((c,ci)=>{ const cp=`semesters[${si}][courses][${ci}]`; assign(c,cp); [...c.querySelectorAll(':scope > .assessments > .assessment')].forEach((a,ai)=>assign(a,`${cp}[assessments][${ai}]`)); }); });
   [...grades.querySelectorAll(':scope > .grade')].forEach((g,i)=>assign(g,`grade_bands[${i}]`));
  });
 })();
 </script>
 @endif
</div>
@endsection




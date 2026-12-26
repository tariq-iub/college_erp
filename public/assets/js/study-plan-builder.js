(() => {
    'use strict';
    const config = window.studyPlanConfig;
    if (!config) return;
    let state = config.state, filter = 'all', grid = true, busy = false, sortables = [];
    const pool = document.getElementById('course-pool'), workspace = document.getElementById('semester-workspace');
    const search = document.getElementById('pool-search'), status = document.getElementById('study-plan-status');
    const categories = {core:'Core', general:'General', elective:'Elective', supporting:'Supporting'};
    const colors = {core:'bg-primary-subtle text-primary-emphasis',general:'bg-info-subtle text-info-emphasis',elective:'bg-warning-subtle text-warning-emphasis',supporting:'bg-success-subtle text-success-emphasis'};
    const node = (tag, classes = '', text = null) => { const element = document.createElement(tag); if (classes) element.className = classes; if (text !== null) element.textContent = text; return element; };
    const countLabel = (count, singular, plural) => `${count} ${count === 1 ? singular : plural}`;
    const url = (key, id) => config.routes[key].replace('__ID__', encodeURIComponent(id));
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const toast = message => { if (window.Swal) Swal.fire({toast:true,position:'top-end',icon:'success',titleText:message,showConfirmButton:false,timer:1800,timerProgressBar:true}); };
    async function mutate(endpoint, method, body, success) {
        if (busy) { render(); return; }
        busy = true; status.textContent = 'Saving changes…'; sortables.forEach(sortable => sortable.option('disabled', true));
        try {
            const options = {method,headers:{'Accept':'application/json','X-CSRF-TOKEN':csrf,'X-Requested-With':'XMLHttpRequest'}};
            if (body instanceof FormData) options.body = body;
            else if (body !== undefined) { options.headers['Content-Type'] = 'application/json'; options.body = JSON.stringify(body); }
            const response = await fetch(endpoint, options);
            const data = await response.json().catch(() => ({}));
            if (!response.ok) throw new Error(Object.values(data.errors || {}).flat()[0] || data.message || 'The change could not be saved.');
            state = data; status.textContent = 'Changes saved.'; toast(success);
        } catch (error) {
            status.textContent = error.message;
            if (window.Swal) Swal.fire({icon:'error',titleText:'Unable to Save',text:error.message});
            try { const current = await fetch(config.routes.state,{headers:{'Accept':'application/json'}}); if (current.ok) state = await current.json(); } catch (_) { /* Preserve the last known state. */ }
        } finally { busy = false; render(); }
    }
    function selectSemester(selected, label) {
        const select = node('select','form-select form-select-sm'); select.setAttribute('aria-label',label);
        for (let n=1; n<=config.semesters; n++) { const option=node('option','',`Semester ${n}`); option.value=n; option.selected=n===selected; select.append(option); }
        return select;
    }
    function renderSummary() {
        const sums = state.mapped.reduce((v,item)=>{ v.theory+=item.course.theory; v.lab+=item.course.lab; v.categories[item.category]=(v.categories[item.category] || 0)+1; return v; },{theory:0,lab:0,categories:{}});
        document.getElementById('summary-semesters').textContent = countLabel(config.semesters, 'Semester', 'Semesters');
        document.getElementById('summary-courses').textContent = countLabel(state.mapped.length, 'Course', 'Courses');
        document.getElementById('summary-credits').textContent = `${sums.theory+sums.lab} Credit Hours (${sums.theory} Theory + ${sums.lab} Lab)`;
        const box=document.getElementById('summary-categories'); box.replaceChildren();
        Object.entries(categories).forEach(([key,label])=>box.append(node('span',`badge ${colors[key]}`,`${label}: ${sums.categories[key] || 0}`)));
    }
    function renderPool() {
        pool.replaceChildren();
        const term=search.value.trim().toLocaleLowerCase();
        const items=state.available.filter(course => `${course.code} ${course.title}`.toLocaleLowerCase().includes(term) && (filter==='all' || (filter==='lab' ? course.lab>0 : course.lab===0)));
        document.getElementById('pool-empty').hidden=items.length>0;
        items.forEach(course=>{
            const card=node('div','border rounded p-2 mb-2 bg-white'); card.dataset.poolCourse=course.id;
            const row=node('div','d-flex align-items-start gap-2');
            const handle=node('span','drag-handle text-secondary fs-18','⋮⋮'); handle.setAttribute('aria-hidden','true'); row.append(handle);
            const info=node('div','flex-grow-1'); const top=node('div','d-flex justify-content-between align-items-center gap-2'); top.append(node('div','fw-bold',course.code),node('span','badge bg-light text-dark border',course.formatted)); info.append(top,node('div','small',course.title)); row.append(info); card.append(row);
            const controls=node('div','d-flex align-items-center gap-2 mt-2'); const semester=selectSemester(1,`Semester for ${course.code}`);
            const add=node('button','btn btn-sm btn-outline-primary text-nowrap','+'); add.type='button'; add.title='Add Course'; add.setAttribute('aria-label',`Add ${course.code}`);
            add.addEventListener('click',()=>mutate(config.routes.add,'POST',{course_id:course.id,semester_number:Number(semester.value)},'Course assigned.'));
            semester.disabled=add.disabled=state.locked; controls.append(semester,add); card.append(controls); pool.append(card);
        });
    }
    function currentOrder() {
        return Array.from(workspace.querySelectorAll('[data-semester-list]')).flatMap(list=>Array.from(list.children).filter(item=>item.dataset.mappingId).map(item=>({id:Number(item.dataset.mappingId),semester:Number(list.dataset.semesterList)})));
    }
    function reorderTo(mapping, semester) {
        const items=state.mapped.filter(item=>item.id!==mapping.id).map(item=>({id:item.id,semester:item.semester}));
        items.push({id:mapping.id,semester}); mutate(config.routes.order,'PUT',{items},'Course moved.');
    }
    function cardFor(mapping) {
        const card=node('div','border rounded p-3 mb-2 bg-white'); card.dataset.mappingId=mapping.id;
        const heading=node('div','d-flex align-items-start gap-2 mb-2');
        const handle=node('span','drag-handle text-secondary fs-18','⋮⋮'); handle.setAttribute('aria-hidden','true'); heading.append(handle);
        const title=node('div','flex-grow-1'); title.style.minWidth='0'; title.append(node('div','fw-bold',mapping.course.code),node('div','small',mapping.course.title));
        if (mapping.course.deleted) title.append(node('span','badge bg-secondary','Deleted Course'));
        const badges=node('div','d-flex align-items-center justify-content-end flex-nowrap gap-1'); badges.append(node('span','badge bg-light text-dark border',mapping.course.formatted),node('span',`badge ${colors[mapping.category]}`,categories[mapping.category]));
        heading.append(title,badges); card.append(heading);
        const gridRow=node('div','row g-2');
        const catBox=node('div','col-md-6'), catLabel=node('label','form-label small','Category'), cat=node('select','form-select form-select-sm');
        cat.id=`category-${mapping.id}`; catLabel.htmlFor=cat.id;
        Object.entries(categories).forEach(([value,label])=>{ const option=node('option','',label); option.value=value; option.selected=value===mapping.category; cat.append(option); });
        cat.addEventListener('change',()=>mutate(url('update',mapping.id),'PUT',{course_category:cat.value,is_mandatory:mapping.mandatory,remarks:mapping.remarks},'Course updated.')); catBox.append(catLabel,cat);
        const moveBox=node('div','col-md-6'), moveLabel=node('label','form-label small','Semester'), move=selectSemester(mapping.semester,`Semester for ${mapping.course.code}`); move.id=`semester-${mapping.id}`; moveLabel.htmlFor=move.id; move.addEventListener('change',()=>reorderTo(mapping,Number(move.value))); moveBox.append(moveLabel,move); gridRow.append(catBox,moveBox); card.append(gridRow);
        const checkBox=node('div','form-check form-switch mt-2'); const check=node('input','form-check-input'); check.type='checkbox'; check.id=`mandatory-${mapping.id}`; check.checked=mapping.mandatory; check.setAttribute('role','switch');
        const checkLabel=node('label','form-check-label',mapping.mandatory ? 'Mandatory' : 'Optional'); checkLabel.htmlFor=check.id;
        check.addEventListener('change',()=>mutate(url('update',mapping.id),'PUT',{course_category:mapping.category,is_mandatory:check.checked,remarks:mapping.remarks},'Course updated.')); checkBox.append(check,checkLabel); card.append(checkBox);
        const noteLabel=node('label','form-label small mt-2','Remarks'); noteLabel.htmlFor=`remarks-${mapping.id}`; const note=node('textarea','form-control form-control-sm'); note.id=noteLabel.htmlFor; note.rows=2; note.maxLength=5000; note.value=mapping.remarks || '';
        const save=node('button','btn btn-sm btn-outline-secondary mt-2','Save Remarks'); save.type='button'; save.addEventListener('click',()=>mutate(url('update',mapping.id),'PUT',{course_category:mapping.category,is_mandatory:mapping.mandatory,remarks:note.value},'Remarks saved.')); card.append(noteLabel,note,save);
        const attachment=node('div','border-top mt-3 pt-2'); const label=node('label','form-label small','Course Outline'); label.htmlFor=`outline-${mapping.id}`;
        const input=node('input','form-control form-control-sm'); input.type='file'; input.id=label.htmlFor; input.accept='.pdf,.jpg,.jpeg,.png,.webp';
        input.addEventListener('change',()=>{if (!input.files.length) return; const data=new FormData(); data.append('outline',input.files[0]); mutate(url('upload',mapping.id),'POST',data,'Outline uploaded.');});
        attachment.append(label,input,node('div','form-text','PDF or image, up to 10 MB.'));
        if (mapping.outline_url) {
            const files=node('div','d-flex align-items-center flex-wrap gap-2 mt-2');
            if (mapping.outline_is_image) { const img=node('img','rounded border'); img.src=mapping.outline_url; img.alt='Outline Preview'; img.width=48; img.height=48; img.style.objectFit='cover'; files.append(img); }
            const preview=node('a','small',mapping.outline_name || 'View Outline'); preview.href=mapping.outline_url; preview.target='_blank'; preview.rel='noopener';
            const download=node('a','btn btn-sm btn-outline-secondary','Download'); download.href=mapping.download_url;
            const remove=node('button','btn btn-sm btn-outline-danger','Remove Outline'); remove.type='button'; remove.addEventListener('click',async()=>{const result=await Swal.fire({titleText:'Remove Outline?',text:'The uploaded outline will be removed.',icon:'warning',showCancelButton:true,confirmButtonText:'Remove Outline',cancelButtonText:'Cancel'});if(result.isConfirmed)mutate(url('removeOutline',mapping.id),'DELETE',undefined,'Outline removed.');});
            files.append(preview,download,remove); attachment.append(files);
        }
        card.append(attachment);
        const remove=node('button','btn btn-sm btn-outline-danger mt-3','Remove Course'); remove.type='button'; [cat,move,check,note,save,remove].forEach(control=>{control.disabled=state.locked;}); remove.addEventListener('click',async()=>{const result=await Swal.fire({titleText:'Remove Course?',text:'The course and its uploaded outline will be removed from this study plan.',icon:'warning',showCancelButton:true,confirmButtonText:'Remove Course',cancelButtonText:'Cancel'});if(result.isConfirmed)mutate(url('remove',mapping.id),'DELETE',undefined,'Course removed.');}); card.append(remove);
        return card;
    }
    function renderWorkspace() {
        workspace.replaceChildren();
        for(let semester=1;semester<=config.semesters;semester++) {
            const items=state.mapped.filter(item=>item.semester===semester), theory=items.reduce((n,item)=>n+item.course.theory,0), lab=items.reduce((n,item)=>n+item.course.lab,0);
            const column=node('div',grid ? 'col-xl-6' : 'col-12'); const panel=node('section','card h-100 mb-0');
            const header=node('div','card-header d-flex justify-content-between align-items-center gap-2'); const heading=node('h3','fs-17 mb-0',`Semester ${semester}`);
            const toggle=node('button','btn btn-sm btn-outline-secondary','Collapse'); toggle.type='button'; toggle.dataset.bsToggle='collapse'; toggle.dataset.bsTarget=`#semester-body-${semester}`; toggle.setAttribute('aria-controls',`semester-body-${semester}`); toggle.setAttribute('aria-expanded','true'); header.append(heading,toggle);
            const body=node('div','collapse show'); body.id=`semester-body-${semester}`; const inner=node('div','card-body'); inner.append(node('p','small text-secondary',`${countLabel(items.length, 'Course', 'Courses')} · ${countLabel(theory+lab, 'Credit', 'Credits')} (${theory} Theory + ${lab} Lab)`));
            const list=node('div','rounded bg-light p-2'); list.dataset.semesterList=semester; list.setAttribute('aria-label',`Semester ${semester} Courses`); list.style.minHeight='64px'; items.forEach(item=>list.append(cardFor(item))); inner.append(list); body.append(inner); panel.append(header,body); column.append(panel); workspace.append(column);
            if (window.Sortable) sortables.push(Sortable.create(list,{group:{name:'study-courses',pull:true,put:true},animation:150,disabled:state.locked,handle:'.drag-handle',onAdd:event=>{if(event.item.dataset.poolCourse)mutate(config.routes.add,'POST',{course_id:Number(event.item.dataset.poolCourse),semester_number:semester},'Course assigned.');},onEnd:event=>{if(event.item.dataset.mappingId)mutate(config.routes.order,'PUT',{items:currentOrder()},'Course order saved.');}}));
        }
    }
    function render() {
        sortables.forEach(sortable=>sortable.destroy()); sortables=[];
        renderSummary(); renderPool(); renderWorkspace();
        if(window.Sortable) sortables.push(Sortable.create(pool,{group:{name:'study-courses',pull:'clone',put:false},sort:false,disabled:state.locked,animation:150,handle:'.drag-handle'}));
    }
    search.addEventListener('input',()=>{sortables.forEach(sortable=>sortable.destroy());sortables=[];render();});
    document.querySelectorAll('[data-pool-filter]').forEach(button=>button.addEventListener('click',()=>{filter=button.dataset.poolFilter; document.querySelectorAll('[data-pool-filter]').forEach(item=>{const active=item===button; item.classList.toggle('btn-primary',active); item.classList.toggle('btn-outline-primary',!active); item.setAttribute('aria-pressed',String(active));});render();}));
    ['grid','stack'].forEach(mode=>document.getElementById(`layout-${mode}`).addEventListener('click',()=>{grid=mode==='grid'; ['grid','stack'].forEach(m=>{const item=document.getElementById(`layout-${m}`);item.classList.toggle('active',m===mode);item.setAttribute('aria-pressed',String(m===mode));});render();}));
    render();
})();

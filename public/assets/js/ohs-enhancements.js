/* OHS Frontend enhancements - demo persistence only (localStorage); no database changes */
(() => {
  const $ = (s, r=document) => r.querySelector(s);
  const arNum = value => String(value).replace(/[0-9]/g, d => '٠١٢٣٤٥٦٧٨٩'[Number(d)]);
  const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const read = (k, fallback) => { try { return JSON.parse(localStorage.getItem(k)) ?? fallback; } catch { return fallback; } };
  const write = (k,v) => localStorage.setItem(k, JSON.stringify(v));
  const nowLocal = () => { const d=new Date(); d.setMinutes(d.getMinutes()-d.getTimezoneOffset()); return d.toISOString().slice(0,16); };
  const style = document.createElement('style');
  style.textContent = `
  .ohs-extra{font-family:Cairo,Arial,sans-serif;direction:rtl;color:#0b1d2b}
  .ohs-card{background:#fff;border:1px solid #d8e5ef;border-radius:14px;padding:18px;margin:18px 0;box-shadow:0 2px 9px #00253d0b}
  .ohs-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px}
  .ohs-extra input,.ohs-extra select,.ohs-extra textarea{width:100%;border:1px solid #c8d8e5;border-radius:8px;padding:9px;background:#f8fbff;font:14px Cairo;box-sizing:border-box}
  .ohs-btn{border:0;border-radius:8px;padding:9px 13px;background:#005f88;color:#fff;font:600 13px Cairo;cursor:pointer}
  .ohs-btn.alt{background:#e8f3fa;color:#003b5c}.ohs-btn.danger{background:#a52828}
  .ohs-muted{color:#607080;font-size:12px}.ohs-item{padding:10px;border:1px solid #e0eaf1;border-radius:9px;margin-top:8px;background:#fbfdff}
  .ohs-row{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.ohs-row>*{flex:1}
  .ohs-stat{background:#edf6fc;border-radius:10px;padding:12px}
  @media(max-width:640px){.ohs-card{padding:13px}.ohs-row>*{min-width:100%}}
  `;
  document.head.appendChild(style);

  // Safety administrator dashboard: emergency contact management + response KPI
  if (location.pathname.endsWith('/safety-admin-dashboard')) {
    const main = $('main');
    if (main) {
      const section = document.createElement('section');
      section.className='ohs-extra ohs-card';
      section.innerHTML=`
        <div class="ohs-row" style="justify-content:space-between">
          <div><h2 style="font-size:20px;font-weight:700;color:#00253d">إدارة أرقام الطوارئ</h2><p class="ohs-muted">إضافة الأرقام المعتمدة وتعديلها أو حذفها. تحفظ التغييرات محليًا للعرض التجريبي.</p></div>
          <button class="ohs-btn" id="ohs-add-contact">+ إضافة رقم طوارئ</button>
        </div>
        <div class="ohs-grid" style="margin-top:14px">
          <div><label>اسم الجهة / المسؤول</label><input id="ohs-contact-name" placeholder="مثال: الإسعاف"/></div>
          <div><label>رقم الهاتف</label><input id="ohs-contact-phone" type="tel" placeholder="١٢٣ أو ٠١xxxxxxxxx"/></div>
          <div><label>نوع الطوارئ</label><select id="ohs-contact-type"><option>إسعاف</option><option>مطافئ / حريق</option><option>شرطة</option><option>مسؤول السلامة</option><option>الصيانة والطوارئ الفنية</option><option>أخرى</option></select></div>
        </div>
        <div id="ohs-contacts" class="ohs-grid" style="margin-top:12px"></div>
        <div class="ohs-muted" style="margin-top:8px">تنبيه: الأرقام الافتراضية أمثلة توضيحية، راجع الأرقام الرسمية المعتمدة للمصنع قبل التشغيل الفعلي.</div>
      `;
      const kpi=document.createElement('section');
      kpi.className='ohs-extra ohs-card';
      kpi.innerHTML=`<h2 style="font-size:20px;font-weight:700;color:#00253d">مؤشرات سرعة الاستجابة</h2>
        <p class="ohs-muted">متوسط زمن الاستجابة = مجموع مدد الاستجابة المسجلة ÷ عدد البلاغات التي تم تسجيل استجابتها.</p>
        <div class="ohs-grid" style="margin-top:12px">
          <div class="ohs-stat"><div class="ohs-muted">عدد البلاغات المسجل لها استجابة</div><strong id="ohs-response-count" style="font-size:25px">٠</strong></div>
          <div class="ohs-stat"><div class="ohs-muted">متوسط زمن الاستجابة</div><strong id="ohs-response-average" style="font-size:25px">—</strong></div>
        </div>`;
      main.append(section,kpi);
      const contacts=read('ohsEmergencyContacts',[
        {name:'الإسعاف',phone:'123',type:'إسعاف'},
        {name:'الحماية المدنية',phone:'180',type:'مطافئ / حريق'},
        {name:'الشرطة',phone:'122',type:'شرطة'}
      ]);
      const renderContacts=()=>{
        $('#ohs-contacts').innerHTML=contacts.map((c,i)=>`<div class="ohs-item"><div class="ohs-row"><div><strong>${esc(c.name)}</strong><div class="ohs-muted">${esc(c.type)}</div><a href="tel:${esc(c.phone)}" style="color:#006590;font-weight:700">${arNum(esc(c.phone))}</a></div><div class="ohs-row"><button class="ohs-btn alt" data-edit-contact="${i}">تعديل</button><button class="ohs-btn danger" data-delete-contact="${i}">حذف</button></div></div></div>`).join('');
        write('ohsEmergencyContacts',contacts);
      };
      renderContacts();
      $('#ohs-add-contact').addEventListener('click',()=>{
        const name=$('#ohs-contact-name').value.trim(),phone=$('#ohs-contact-phone').value.trim().replace(/[٠-٩]/g,d=>'٠١٢٣٤٥٦٧٨٩'.indexOf(d)).replace(/[۰-۹]/g,d=>'۰۱۲۳۴۵۶۷۸۹'.indexOf(d)),type=$('#ohs-contact-type').value;
        if(!name||!phone){alert('اكتب اسم الجهة ورقم الهاتف أولاً.');return;}
        contacts.push({name,phone,type});$('#ohs-contact-name').value='';$('#ohs-contact-phone').value='';renderContacts();
      });
      $('#ohs-contacts').addEventListener('click',e=>{
        const edit=e.target.closest('[data-edit-contact]'),del=e.target.closest('[data-delete-contact]');
        if(edit){const i=+edit.dataset.editContact;const n=prompt('اسم الجهة',contacts[i].name);if(n===null)return;const p=prompt('رقم الهاتف',arNum(contacts[i].phone));if(p===null)return;const t=prompt('نوع الطوارئ',contacts[i].type);if(t===null)return;contacts[i]={name:n.trim(),phone:p.trim().replace(/[٠-٩]/g,d=>'٠١٢٣٤٥٦٧٨٩'.indexOf(d)).replace(/[۰-۹]/g,d=>'۰۱۲۳۴۵۶۷۸۹'.indexOf(d)),type:t.trim()};renderContacts();}
        if(del){const i=+del.dataset.deleteContact;if(confirm('تأكيد حذف رقم الطوارئ؟')){contacts.splice(i,1);renderContacts();}}
      });
      const records=read('ohsResponseRecords',{});
      const vals=Object.values(records).map(x=>x.minutes).filter(Number.isFinite);
      $('#ohs-response-count').textContent=arNum(vals.length);
      $('#ohs-response-average').textContent=vals.length?arNum((vals.reduce((a,b)=>a+b,0)/vals.length).toFixed(1))+' دقيقة':'لا توجد بيانات كافية';
    }
  }

  // Incident register: allow entering incident and response timestamps for each sample row
  if (location.pathname.endsWith('/incident-register')) {
    const table=$('main table');
    if(table){
      const rows=[...table.querySelectorAll('tbody tr')];
      rows.forEach((tr,index)=>{
        const id=(tr.cells[0]?.innerText||`بلاغ-${index+1}`).trim().replace(/\s+/g,' ');
        const title=(tr.cells[1]?.innerText||'بلاغ').trim().split('\n')[0];
        const td=tr.cells[tr.cells.length-1]; if(!td)return;
        const box=document.createElement('div');box.className='ohs-extra';box.style.minWidth='210px';box.style.marginTop='8px';
        box.innerHTML=`<div class="ohs-muted" style="margin-bottom:4px">توقيتات الاستجابة</div>
          <label class="ohs-muted">وقت حدوث المشكلة</label><input type="datetime-local" data-occurrence="${index}">
          <button class="ohs-btn" style="width:100%;margin:5px 0" data-response="${index}">تسجيل وقت الاستجابة الآن</button>
          <div class="ohs-muted" data-result="${index}">لم يتم تسجيل زمن الاستجابة</div>`;
        td.appendChild(box);
        const saved=read('ohsResponseRecords',{});
        const occurrence=box.querySelector('input');
        if(saved[id]?.occurredAt)occurrence.value=saved[id].occurredAt;
        if(saved[id]?.respondedAt)box.querySelector(`[data-result="${index}"]`).textContent=`زمن الاستجابة: ${arNum(saved[id].minutes.toFixed(1))} دقيقة`;
        box.querySelector('button').addEventListener('click',()=>{
          if(!occurrence.value){alert('حدد وقت حدوث المشكلة أولاً حتى يتم حساب زمن الاستجابة بدقة.');occurrence.focus();return;}
          const start=new Date(occurrence.value),end=new Date();
          const minutes=(end-start)/60000;
          if(!Number.isFinite(minutes)||minutes<0){alert('وقت حدوث المشكلة غير صحيح.');return;}
          const data=read('ohsResponseRecords',{});
          data[id]={id,title,occurredAt:occurrence.value,respondedAt:nowLocal(),minutes};
          write('ohsResponseRecords',data);
          box.querySelector(`[data-result="${index}"]`).textContent=`زمن الاستجابة: ${arNum(minutes.toFixed(1))} دقيقة`;
          alert(`تم تسجيل الاستجابة. زمن الاستجابة: ${arNum(minutes.toFixed(1))} دقيقة.`);
        });
      });
      const info=document.createElement('div');info.className='ohs-extra ohs-card';
      info.innerHTML='<strong style="color:#00253d">طريقة الحساب</strong><p class="ohs-muted">زمن الاستجابة لكل بلاغ = وقت تسجيل الاستجابة − وقت حدوث المشكلة. متوسط زمن الاستجابة = مجموع أزمنة الاستجابة ÷ عدد البلاغات ذات التوقيتين المسجلين.</p>';
      table.closest('.bg-surface-container-lowest')?.after(info);
    }
  }

  // Procedure guidance per hazard type on safety operations page
  if (location.pathname.endsWith('/safety-operations')) {
    const main=$('main');
    if(main){
      const procedures=[
        ['غبار ونشارة الخشب','إيقاف مصدر الانبعاث إن أمكن بأمان، عزل المنطقة، تشغيل/فحص نظام شفط الغبار، منع مصادر الاشتعال، استخدام حماية التنفس المناسبة، ثم توثيق السبب والإجراء.'],
        ['حريق أو دخان','إطلاق الإنذار، إيقاف المعدات والطاقة إذا كان ذلك آمنًا، إخلاء العاملين إلى نقطة التجمع، الاتصال بالطوارئ، وعدم محاولة الإطفاء إلا بواسطة مدرب وبمعدات مناسبة.'],
        ['إصابة عامل','تأمين موقع الحادث وإيقاف المعدة، طلب الإسعاف عند الحاجة، تقديم الإسعافات الأولية بواسطة شخص مؤهل، عدم تحريك المصاب عند الاشتباه بإصابة خطيرة، وتسجيل تفاصيل الواقعة.'],
        ['تعطل آلة أو معدة','إيقاف المعدة وعزل مصدر الطاقة وتطبيق إجراءات القفل ووضع بطاقة التحذير بواسطة المختص، منع إعادة التشغيل، وإبلاغ الصيانة ومسؤول السلامة.'],
        ['تسرب دهانات أو مواد لاصقة','عزل المكان وتهويته، إبعاد مصادر الاشتعال، الرجوع إلى صحيفة بيانات السلامة للمادة، استخدام معدات الوقاية المناسبة، واحتواء التسرب بواسطة فريق مدرب.'],
        ['خطر وشيك أو سلوك غير آمن','إيقاف العمل عند وجود خطر مباشر، تحذير العاملين، تأمين المنطقة، إزالة السبب بواسطة المختص، ثم إعادة تقييم المخاطر قبل استئناف العمل.']
      ];
      const section=document.createElement('section');section.className='ohs-extra ohs-card';
      section.innerHTML=`<h2 style="font-size:20px;font-weight:700;color:#00253d">الإجراءات المتبعة حسب نوع المشكلة</h2><p class="ohs-muted">دليل إرشادي أولي خاص بمصنع الأخشاب؛ تُراجع الإجراءات وتعتمد من مسؤول السلامة وفق تقييم المخاطر وخطة الطوارئ المعتمدة بالمصنع.</p><div class="ohs-grid" id="ohs-procedure-list" style="margin-top:12px"></div>`;
      main.append(section);
      $('#ohs-procedure-list',section).innerHTML=procedures.map(([name,steps])=>`<article class="ohs-item"><strong style="color:#005f88">${esc(name)}</strong><p style="font-size:13px;line-height:1.9;margin:7px 0">${esc(steps)}</p></article>`).join('');
    }
  }
})();
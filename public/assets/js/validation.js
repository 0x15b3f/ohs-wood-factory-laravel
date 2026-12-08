/* Authentication form validation and navigation for frontend flow. No accounts are stored. */
(() => {
 const file = location.pathname.split('/').pop() || 'index.html';
 const routes = {'register.html': 'login.html', 'worker-register-portal.html': 'worker-login-portal.html', 'login.html': 'safety-admin-dashboard.html', 'worker-login-portal.html': 'worker-home.html'};
 const isRegister = /register/i.test(file);
 const isLogin = /login/i.test(file);
 const isAuth = isRegister || isLogin;
 const passwordStrong = value => value.length >= 8 && /[A-Z]/.test(value) && /[a-z]/.test(value) && /\d/.test(value) && /[^A-Za-z0-9]/.test(value);
 const showError = (el, message) => {
   let box = el.parentElement.querySelector('.flow-validation-error');
   if (!box) { box=document.createElement('small'); box.className='flow-validation-error'; box.style.cssText='display:block;color:#b42318;font:12px Cairo,sans-serif;margin-top:5px'; el.parentElement.appendChild(box); }
   box.textContent=message;
 };
 const clearErrors = form => form.querySelectorAll('.flow-validation-error').forEach(x=>x.remove());
 const validate = form => {
   clearErrors(form); let first=null, ok=true;
   const fields=[...form.querySelectorAll('input,select,textarea')].filter(x=>!['hidden','checkbox','radio','file','button','submit'].includes(x.type));
   fields.forEach(el=>{
     if (isAuth && (el.type==='password' || el.type==='tel' || el.type==='text' || el.type==='email')) el.required=true;
     let error=''; const v=(el.value||'').trim();
     if(el.required && !v) error='هذا الحقل مطلوب.';
     else if(el.type==='email' && v && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) error='أدخل بريدًا إلكترونيًا صحيحًا.';
     else if(el.type==='tel' && v && !/^01[0125][0-9]{8}$/.test(v.replace(/[\s-]/g,''))) error='أدخل رقم هاتف مصري صحيحًا مكونًا من 11 رقمًا ويبدأ بـ 010 أو 011 أو 012 أو 015.';
     else if(isRegister && el.type==='password' && !/confirm/i.test((el.name||'')+' '+(el.id||'')) && !passwordStrong(el.value)) error='كلمة المرور يجب أن تكون 8 أحرف على الأقل، وبها حرف كبير وصغير ورقم ورمز خاص.';
     if(error){showError(el,error);ok=false;if(!first)first=el;}
   });
   if(isRegister){
     const pass=form.querySelector('input[type=password]');
     const confirm=form.querySelector('input[name*=confirm i],input[id*=confirm i]');
     if(pass && confirm && pass.value!==confirm.value){showError(confirm,'تأكيد كلمة المرور غير مطابق.');ok=false;if(!first)first=confirm;}
   }
   if(!ok) first?.focus();
   return ok;
 };
 const proceed = () => {
   const target=routes[file]; if(!target) return;
   const note=document.createElement('div'); note.textContent=isRegister?'تم التحقق من البيانات بنجاح. الانتقال إلى تسجيل الدخول...':'تم التحقق المبدئي بنجاح. الانتقال إلى الصفحة الرئيسية...';
   note.style.cssText='position:fixed;bottom:22px;left:50%;transform:translateX(-50%);z-index:99999;background:#123b35;color:white;padding:13px 20px;border-radius:12px;font:14px Cairo,sans-serif;box-shadow:0 8px 30px #0003;text-align:center;max-width:90vw'; document.body.appendChild(note);
   setTimeout(()=>location.href=target,850);
 };
 document.addEventListener('submit', e=>{
   const form=e.target; if(!(form instanceof HTMLFormElement)) return;
   if(isAuth){e.preventDefault();if(validate(form))proceed();return;}
   // Non-authentication forms are handled by their page-specific workflow handlers.
   // Do not intercept them here: this previously caused valid submissions to appear
   // successful while the actual page handler never completed the intended workflow.
 }, true);
 // Dawaa patient login uses a custom type=button rather than form submit.
 if(file==='patient-login.html'){
   const btn=document.getElementById('submit-btn');
   if(btn) btn.addEventListener('click', e=>{
     const form=btn.closest('form'); if(!form)return;
     const phone=form.querySelector('input[type=tel]'), pass=form.querySelector('input[type=password]');
     let ok=true; clearErrors(form);
     if(phone && !phone.value.trim()){showError(phone,'يرجى إدخال رقم الهاتف.');ok=false;}
     if(pass && !pass.value){showError(pass,'يرجى إدخال كلمة المرور.');ok=false;}
     if(ok){e.stopImmediatePropagation();proceed();}
   }, true);
 }
})();

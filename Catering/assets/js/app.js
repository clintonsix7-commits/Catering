document.addEventListener('DOMContentLoaded',()=>{
  document.querySelectorAll('.password-toggle').forEach(button=>button.addEventListener('click',()=>{
    const input=button.closest('.password-wrap')?.querySelector('input'); if(!input)return;
    input.type=input.type==='password'?'text':'password';
    button.setAttribute('aria-pressed',input.type==='text'?'true':'false');
  }));

  document.querySelectorAll('[data-confirm]').forEach(button=>button.addEventListener('click',event=>{
    if(!window.confirm(button.dataset.confirm)){event.preventDefault();return false;} 
  }));

  document.querySelectorAll('form').forEach(form=>form.addEventListener('submit',()=>{
    const submit=form.querySelector('[type="submit"]');
    if(submit&&!submit.disabled){submit.disabled=true;submit.dataset.originalText=submit.textContent;submit.innerHTML='<span class="button-spinner"></span> Processing...';}
  }));

  document.querySelectorAll('[data-search-table]').forEach(input=>{
    const table=document.querySelector(input.dataset.searchTable); if(!table)return;
    input.addEventListener('input',()=>{
      const term=input.value.toLowerCase().trim();
      table.querySelectorAll('tbody tr').forEach(row=>{row.hidden=!row.textContent.toLowerCase().includes(term)});
    });
  });

  document.querySelectorAll('th[data-sort]').forEach(th=>{
    th.style.cursor='pointer';
    th.addEventListener('click',()=>{
      const table=th.closest('table'),index=th.cellIndex,body=table.tBodies[0];
      if(!body)return; const rows=[...body.rows];
      const direction=th.dataset.direction==='asc'?'desc':'asc'; th.dataset.direction=direction;
      rows.sort((a,b)=>a.cells[index].textContent.trim().localeCompare(b.cells[index].textContent.trim(),undefined,{numeric:true})*(direction==='asc'?1:-1));
      rows.forEach(row=>body.appendChild(row));
    });
  });

  document.querySelectorAll('[data-phone]').forEach(input=>input.addEventListener('input',()=>{
    const digits=input.value.replace(/\D/g,'').slice(0,11);
    input.value=digits.length>4?(digits.slice(0,4)+'-'+digits.slice(4)):(digits);
  }));

  document.querySelectorAll('input[min],input[max]').forEach(input=>{
    input.addEventListener('change',()=>{input.setAttribute('aria-invalid',input.checkValidity()?'false':'true')});
  });

  document.querySelectorAll('.toggle-switch input').forEach(input=>input.addEventListener('change',()=>{
    const form=input.closest('form'); if(form)form.requestSubmit();
  }));
});

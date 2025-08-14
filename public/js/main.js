// Funções utilitárias para Ajax e UI
const q = (s, el=document) => el.querySelector(s);
const qa = (s, el=document) => Array.from(el.querySelectorAll(s));

async function ajax(url, data, method='POST') {
  const resp = await fetch(url, {
    method,
    headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
    body: new URLSearchParams(data)
  });
  if (!resp.ok) throw new Error('Erro de rede');
  return await resp.json();
}

function toast(msg, type='success') {
  const el = document.createElement('div');
  el.className = 'notice ' + (type==='error'?'error':'success');
  el.textContent = msg;
  Object.assign(el.style, { position:'fixed', right:'16px', bottom:'16px', zIndex:9999 });
  document.body.appendChild(el);
  setTimeout(()=> el.remove(), 4000);
}

// Form helpers
function bindAjaxForm(formSel, opts) {
  const form = q(formSel);
  if (!form) return;
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    try {
      const data = Object.fromEntries(new FormData(form).entries());
      const res = await ajax(form.action, data, form.method || 'POST');
      if (opts?.onSuccess) opts.onSuccess(res, form);
    } catch (err) {
      console.error(err);
      toast('Falha ao enviar. Verifique os dados.', 'error');
    }
  });
}

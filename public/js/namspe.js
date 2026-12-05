(()=>{'use strict';const $=s=>document.querySelector(s);let toastTimer;function toast(msg){let n=$('.np-toast');if(!n){n=document.createElement('div');n.className='np-toast';n.setAttribute('role','status');document.body.append(n)}n.textContent=msg;n.hidden=false;clearTimeout(toastTimer);toastTimer=setTimeout(()=>n.hidden=true,3000)}
const dialog=$('#np-command'),query=$('#np-query'),results=$('#np-results');
function filter(){if(!dialog)return;let q=query.value.trim().toLowerCase();let links=[...document.querySelectorAll('#sidebar nav a')];results.replaceChildren();for(const link of links){let label=link.querySelector('span.flex-1')?.textContent.trim()||link.textContent.trim();if(!label.toLowerCase().includes(q))continue;let a=document.createElement('a');a.href=link.href;a.textContent=label;results.append(a)}$('#np-no-results').hidden=!!results.children.length}
function open(){if(!dialog||dialog.open)return;query.value='';filter();dialog.showModal();query.focus()}
query?.addEventListener('input',filter);
document.addEventListener('keydown',e=>{if((e.ctrlKey||e.metaKey)&&e.key.toLowerCase()==='k'&&dialog){e.preventDefault();open()}});
function density(on){document.body.classList.toggle('np-compact',on);let b=$('[data-np-density]');if(b){b.setAttribute('aria-pressed',String(on));b.textContent=on?'Comfortable view':'Compact view'}}
try{density(localStorage.getItem('np-density')==='compact')}catch{}
function csvCell(v){v=String(v??'');if(/^[\s]*[=+\-@\t\r]/.test(v))v="'"+v;return '"'+v.replaceAll('"','""')+'"'}
document.addEventListener('click',async e=>{let b=e.target.closest('button');if(!b)return;
if(b.matches('[data-np-search]'))open();
if(b.matches('[data-np-close]'))dialog?.close();
if(b.matches('[data-np-density]')){let on=!document.body.classList.contains('np-compact');density(on);try{localStorage.setItem('np-density',on?'compact':'comfortable')}catch{}}
if(b.matches('[data-np-print]'))window.print();
if(b.matches('[data-np-share]')){let url=b.dataset.npShare;try{if(navigator.share){await navigator.share({title:'NamsPe payment link',url});return}await navigator.clipboard.writeText(url);toast('Payment link copied')}catch(err){if(err.name!=='AbortError')toast('Use Copy link to share manually')}}
if(b.matches('[data-np-export]')){let rows=[...document.querySelectorAll('[data-np-orders] [data-np-order]')];if(!rows.length){toast('No orders on this page');return}let csv=[['Order ID','Amount INR','Status','Created at'],...rows.map(r=>[r.dataset.npOrder,r.dataset.npAmount,r.dataset.npStatus,r.dataset.npDate])].map(r=>r.map(csvCell).join(',')).join('\r\n');let u=URL.createObjectURL(new Blob(['\uFEFF',csv],{type:'text/csv;charset=utf-8'}));let a=document.createElement('a');a.href=u;a.download='namspe-orders-current-page.csv';document.body.append(a);a.click();a.remove();setTimeout(()=>URL.revokeObjectURL(u),1000);toast('Current page exported')}
});
})();
(()=>{function sync(){const input=document.querySelector('[data-amount-preview]');if(input)input.dispatchEvent(new Event('input',{bubbles:true}))}sync();document.addEventListener('click',e=>{const btn=e.target.closest('[data-np-amount-preset]');if(!btn)return;const input=document.querySelector('[data-amount-preview]');if(!input)return;input.value=btn.dataset.npAmountPreset;sync();input.focus()})})();

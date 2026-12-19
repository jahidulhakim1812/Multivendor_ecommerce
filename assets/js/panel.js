(function(){
  // confirm dialogs: <form data-confirm="Are you sure?"> or <a/button data-confirm>
  document.addEventListener('submit',function(e){var f=e.target;if(f.dataset&&f.dataset.confirm&&!confirm(f.dataset.confirm))e.preventDefault();});
  document.addEventListener('click',function(e){var a=e.target.closest('a[data-confirm]');if(a&&!confirm(a.dataset.confirm))e.preventDefault();});
  // live image preview for file inputs
  document.querySelectorAll('input[type=file][data-preview]').forEach(function(inp){
    inp.addEventListener('change',function(){var t=document.querySelector(inp.dataset.preview);if(t&&inp.files[0]){t.src=URL.createObjectURL(inp.files[0]);t.hidden=false;}});});
  // auto-calc slug etc. helpers could go here
  // profit helper on product form
  var pr=document.getElementById('f_price'),co=document.getElementById('f_cost'),sa=document.getElementById('f_sale'),out=document.getElementById('marginOut'),rate=document.getElementById('f_rate');
  function calc(){if(!pr||!co||!out)return;var p=parseFloat(sa&&sa.value>0&&parseFloat(sa.value)<parseFloat(pr.value)?sa.value:pr.value)||0,c=parseFloat(co.value)||0,r=parseFloat(rate?rate.value:0)||0;
    var com=p*r/100,net=p-c-com;out.innerHTML='Selling price <b>'+p.toFixed(2)+'</b> − cost <b>'+c.toFixed(2)+'</b> − commission ('+r+'%) <b>'+com.toFixed(2)+'</b> = <b class="'+(net<0?'loss':'profit')+'">'+net.toFixed(2)+'</b> per unit';}
  [pr,co,sa].forEach(function(el){if(el)el.addEventListener('input',calc);});calc();
  var side=document.getElementById('side'),toggle=document.getElementById('sidebarToggle'),closeButton=document.getElementById('sidebarClose'),backdrop=document.getElementById('sidebarBackdrop');
  if(side&&toggle){
    var body=document.body,breakpoint=window.matchMedia('(max-width: 991px)');
    function isOpen(){return breakpoint.matches?body.classList.contains('sidebar-open'):!body.classList.contains('sidebar-collapsed');}
    function setOpen(open){
      body.classList.toggle('sidebar-open',breakpoint.matches&&open);
      body.classList.toggle('sidebar-collapsed',!breakpoint.matches&&!open);
      toggle.setAttribute('aria-expanded',open?'true':'false');
    }
    toggle.addEventListener('click',function(){setOpen(!isOpen());});
    if(closeButton)closeButton.addEventListener('click',function(){setOpen(false);});
    if(backdrop)backdrop.addEventListener('click',function(){setOpen(false);});
    document.addEventListener('keydown',function(e){if(e.key==='Escape'&&isOpen()&&breakpoint.matches)setOpen(false);});
    function updateForBreakpoint(){setOpen(!breakpoint.matches);}
    setOpen(!breakpoint.matches);
    if(breakpoint.addEventListener)breakpoint.addEventListener('change',updateForBreakpoint);else breakpoint.addListener(updateForBreakpoint);
  }
})();
/* chart helper: msChart('id','line'|'bar'|'doughnut', labels, datasets, opts) */
window.msChart=function(id,type,labels,datasets,opts){
  var el=document.getElementById(id);if(!el||!window.Chart)return;
  var base={responsive:true,maintainAspectRatio:false,interaction:{mode:'index',intersect:false},plugins:{legend:{display:datasets.length>1||type==='doughnut',position:'bottom'}},scales:type==='doughnut'?{}:{y:{beginAtZero:true,grid:{color:'#f0ebf9'}},x:{grid:{display:false}}}};
  return new Chart(el,{type:type,data:{labels:labels,datasets:datasets},options:Object.assign(base,opts||{})});
};

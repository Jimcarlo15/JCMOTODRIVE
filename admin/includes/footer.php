</div><!-- end admin-body -->
</div><!-- end admin-main -->
<script>
document.addEventListener('DOMContentLoaded',()=>{
  const mb=document.getElementById('menuBtn');
  if(mb) mb.style.display='flex';
  document.querySelectorAll('.alert').forEach(el=>{
    setTimeout(()=>{el.style.transition='opacity .5s';el.style.opacity='0';setTimeout(()=>el.remove(),500);},4000);
  });
  document.querySelectorAll('[data-confirm]').forEach(el=>{
    el.addEventListener('click',e=>{if(!confirm(el.dataset.confirm||'Are you sure?'))e.preventDefault();});
  });
});
</script>
</body>
</html>

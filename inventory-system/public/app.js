
// simple polling for low stock count
setInterval(()=>{
  fetch('api.php?action=low_stock_count').then(r=>r.json()).then(j=>{
    if (j.count && j.count>0){
      console.log('low stock items:', j.count);
    }
  }).catch(()=>{});
}, 30000);

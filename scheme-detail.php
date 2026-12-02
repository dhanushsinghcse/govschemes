<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$scheme = $pdo->prepare("SELECT * FROM schemes WHERE id=? AND status='active'");
$scheme->execute([$id]);
$scheme = $scheme->fetch();
if (!$scheme) { flash('Scheme not found','danger'); header("Location: " . url('schemes.php')); exit(); }

$page_title = $scheme['title'];
$applied = false;
if (isLoggedIn() && !isAdmin()) {
    $chk = $pdo->prepare("SELECT id,status FROM applications WHERE user_id=? AND scheme_id=?");
    $chk->execute([$_SESSION['user_id'], $id]);
    $application = $chk->fetch();
    $applied = (bool)$application;
}

include 'includes/header.php';
?>

<div class="section" style="max-width:900px;">
    <a href="<?= url('schemes.php') ?>" style="color:var(--navy);font-size:0.875rem;font-weight:600;">← Back to Schemes</a>

    <div class="scheme-detail" style="margin-top:20px;">
        <div class="detail-header">
            <div class="card-category"><?= sanitize($scheme['category']) ?></div>
            <h2><?= sanitize($scheme['title']) ?></h2>
            <div style="display:flex;gap:20px;margin-top:16px;flex-wrap:wrap;">
                <span style="color:rgba(255,255,255,0.8);font-size:0.875rem;">🏛️ <?= sanitize($scheme['ministry']) ?></span>
                <span style="color:rgba(255,255,255,0.8);font-size:0.875rem;">📅 Deadline: <?= formatDate($scheme['deadline']) ?></span>
                <span style="color:rgba(255,255,255,0.8);font-size:0.875rem;">📋 Added: <?= formatDate($scheme['created_at']) ?></span>
            </div>
        </div>
        <div class="detail-body">
            <div class="detail-section">
                <h4>📄 About This Scheme</h4>
                <p><?= nl2br(sanitize($scheme['description'])) ?></p>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-top:20px;">
                <div class="detail-section">
                    <h4>✅ Eligibility Criteria</h4>
                    <p><?= nl2br(sanitize($scheme['eligibility'])) ?></p>
                </div>
                <div class="detail-section">
                    <h4>🎁 Benefits</h4>
                    <p><?= nl2br(sanitize($scheme['benefits'])) ?></p>
                </div>
            </div>
            <div class="detail-section" style="margin-top:20px;">
                <h4>📎 Required Documents</h4>
                <p><?= nl2br(sanitize($scheme['documents'])) ?></p>
            </div>

            <div style="margin-top:32px;padding-top:24px;border-top:1px solid var(--border);display:flex;gap:16px;flex-wrap:wrap;">
                <?php if (isLoggedIn() && !isAdmin()): ?>
                    <?php if ($applied): ?>
                    <div class="alert alert-<?= $application['status'] === 'approved' ? 'success' : ($application['status'] === 'rejected' ? 'danger' : 'warning') ?>" style="flex:1;margin:0;">
                        ℹ️ You have already applied for this scheme. Status: <strong><?= ucfirst($application['status']) ?></strong>
                        <a href="<?= url('user/my-applications.php') ?>" style="margin-left:12px;font-weight:700;color:inherit;">View Application →</a>
                    </div>
                    <?php else: ?>
                    <a href="<?= url('user/apply.php?id=') . $scheme['id'] ?>" class="btn btn-saffron" style="font-size:1rem;padding:12px 28px;">📝 Apply for This Scheme</a>
                    <?php endif; ?>
                <?php elseif (!isLoggedIn()): ?>
                <div class="alert alert-info" style="flex:1;margin:0;">
                    🔑 Please <a href="<?= url('login.php') ?>" style="font-weight:700;color:inherit;">login</a> or <a href="<?= url('register.php') ?>" style="font-weight:700;color:inherit;">register</a> to apply for this scheme.
                </div>
                <?php endif; ?>
                <a href="<?= url('schemes.php') ?>" class="btn btn-outline">← All Schemes</a>
                
                <!-- Button -->
<button id="openCalc" class="btn btn-outline">🧮 Open Calculator</button>

<!-- Modal -->
<div id="calcModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
  <div style="background:#fff; border-radius:14px; width:min(360px,95vw); overflow:hidden;">

    <div style="display:flex; justify-content:space-between; padding:14px 18px; border-bottom:1px solid #eee;">
      <span style="font-weight:500;">Calculator</span>
      <button id="closeCalc" style="background:none;border:none;font-size:20px;cursor:pointer;">✕</button>
    </div>

    <div style="padding:16px;">
      <div style="background:#f5f5f5; border-radius:8px; padding:14px 16px; text-align:right; margin-bottom:12px;">
        <div id="calcExpr" style="font-size:13px; color:#888; min-height:18px;"></div>
        <div id="calcVal" style="font-size:28px; font-weight:500;">0</div>
      </div>
      <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:8px;">
        <button class="cb cf" data-val="AC">AC</button>
        <button class="cb cf" data-val="+/-">+/-</button>
        <button class="cb cf" data-val="%">%</button>
        <button class="cb co" data-val="÷">÷</button>
        <button class="cb cn" data-val="7">7</button>
        <button class="cb cn" data-val="8">8</button>
        <button class="cb cn" data-val="9">9</button>
        <button class="cb co" data-val="×">×</button>
        <button class="cb cn" data-val="4">4</button>
        <button class="cb cn" data-val="5">5</button>
        <button class="cb cn" data-val="6">6</button>
        <button class="cb co" data-val="−">−</button>
        <button class="cb cn" data-val="1">1</button>
        <button class="cb cn" data-val="2">2</button>
        <button class="cb cn" data-val="3">3</button>
        <button class="cb co" data-val="+">+</button>
        <button class="cb cn" data-val="0" style="grid-column:span 2;text-align:left;padding-left:22px;">0</button>
        <button class="cb cn" data-val=".">.</button>
        <button class="cb ce" data-val="=">=</button>
      </div>
    </div>
  </div>
</div>

<style>
.cb{border:none;border-radius:8px;height:56px;font-size:18px;cursor:pointer;}
.cn{background:#fff;border:1px solid #ddd;}
.cf{background:#f0f0f0;}
.co{background:#ddeaf8;color:#185fa5;}
.ce{background:#185fa5;color:#fff;}
</style>

<script>
  let expr='',val='0',justEvaled=false;
  const valEl=document.getElementById('calcVal'),exprEl=document.getElementById('calcExpr');
  function upd(){valEl.textContent=val;exprEl.textContent=expr;}
  document.querySelectorAll('.cb').forEach(b=>b.addEventListener('click',()=>{
    const v=b.getAttribute('data-val');
    if(v==='AC'){expr='';val='0';justEvaled=false;}
    else if(v==='+/-'){val=val.startsWith('-')?val.slice(1):'-'+val;}
    else if(v==='%'){val=String(parseFloat(val)/100);}
    else if(['÷','×','−','+'].includes(v)){
      expr=(justEvaled?val:expr+(expr?val:val))+' '+v+' ';val='0';justEvaled=false;
    }else if(v==='='){
      if(!expr)return;
      exprEl.textContent=expr+val+' =';
      try{let r=Function('"use strict";return ('+(expr+val).replace(/÷/g,'/').replace(/×/g,'*').replace(/−/g,'-')+')')();val=String(parseFloat(r.toFixed(10)));expr='';justEvaled=true;}
      catch{val='Error';expr='';}
      upd();return;
    }else if(v==='.'){val=justEvaled?'0.':(val.includes('.')?val:val+'.');justEvaled=false;}
    else{val=justEvaled||val==='0'?v:val+v;justEvaled=false;}
    upd();
  }));
  document.getElementById('openCalc').onclick=()=>document.getElementById('calcModal').style.display='flex';
  document.getElementById('closeCalc').onclick=()=>document.getElementById('calcModal').style.display='none';
  document.getElementById('calcModal').onclick=e=>{if(e.target.id==='calcModal')document.getElementById('calcModal').style.display='none';};
</script>





                
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

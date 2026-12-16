@extends('layouts.app')

@section('title', 'Hours Audit Calculator — Firmery')
@section('meta_description', 'Estimate how many administrative hours your UK accountancy practice loses each month and calculate the indicative value of reclaiming capacity.')

@push('schema')
@php
    $calcSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebApplication',
        'name' => 'Firmery Hours Audit Calculator',
        'url' => route('calculator'),
        'applicationCategory' => 'BusinessApplication',
        'operatingSystem' => 'Any',
        'description' => 'Interactive calculator for UK accountancy practices to estimate monthly admin hours leakage and net capacity reclaimed.',
        'provider' => ['@id' => url('/') . '#organization'],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($calcSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<style>
  .hours-calc-page {
    --cream:#F5EFE2; --card:#FCF8EE; --ink:#1C2B4A; --navy:#16223C;
    --gold:#A67C1E; --line:#E3D8C2; --muted:#6B6252;
    --green:#2F6B3F; --amber:#A6731D; --red:#93312B;
    --serif:"Cormorant Garamond","Iowan Old Style",Palatino,"Palatino Linotype",Georgia,serif;
    --mono:"JetBrains Mono",ui-monospace,"SF Mono",Menlo,Consolas,monospace;
    --sans:"DM Sans",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;
    color:var(--ink);
    font-family:var(--sans);
  }
  .hours-calc-page .wrap{max-width:1060px;margin:0 auto;padding:32px 20px 64px}
  .hours-calc-page .calc-header{border-bottom:1px solid var(--line);padding-bottom:18px;margin-bottom:26px;
         display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap}
  .hours-calc-page .eyebrow{font-family:var(--mono);font-size:11px;letter-spacing:.22em;text-transform:uppercase;color:var(--gold)}
  .hours-calc-page h1{font-family:var(--serif);font-weight:600;font-size:clamp(28px,4vw,38px);line-height:1.15;margin-top:6px}
  .hours-calc-page .sub{color:var(--muted);font-size:14.5px;margin-top:6px;max-width:56ch}
  .hours-calc-page .modechip{display:none;font-family:var(--mono);font-size:11px;letter-spacing:.18em;text-transform:uppercase;
            border:1px solid var(--gold);color:var(--gold);padding:5px 10px;border-radius:2px;white-space:nowrap}
  body.audit .hours-calc-page .modechip{display:inline-block}

  .hours-calc-page .grid{display:grid;grid-template-columns:1.15fr .95fr;gap:22px;align-items:start}
  @media (max-width:820px){.hours-calc-page .grid{grid-template-columns:1fr}}

  .hours-calc-page .card{background:var(--card);border:1px solid var(--line);border-radius:6px;padding:22px}
  .hours-calc-page .fieldno{font-family:var(--mono);font-size:11px;letter-spacing:.2em;color:var(--gold);text-transform:uppercase}
  .hours-calc-page .flabel{font-family:var(--serif);font-size:20px;font-weight:600;margin:2px 0 10px}
  .hours-calc-page .field{padding:16px 0;border-bottom:1px solid var(--line)}
  .hours-calc-page .field:first-child{padding-top:2px}
  .hours-calc-page .field:last-child{border-bottom:none;padding-bottom:4px}
  .hours-calc-page .hint{font-size:13px;color:var(--muted);margin-top:8px}

  .hours-calc-page .seg{display:grid;grid-template-columns:repeat(4,1fr);gap:6px}
  .hours-calc-page .seg button{font-family:var(--mono);font-size:12px;letter-spacing:.04em;padding:10px 4px;background:transparent;
              border:1px solid var(--line);border-radius:4px;cursor:pointer;color:var(--ink)}
  .hours-calc-page .seg button.on{background:var(--navy);color:#F3EDDE;border-color:var(--navy)}
  .hours-calc-page .seg button:focus-visible{outline:2px solid var(--gold);outline-offset:2px}

  .hours-calc-page .raterow{display:flex;align-items:center;gap:14px}
  .hours-calc-page .raterow input[type=range]{flex:1}
  .hours-calc-page .num{width:92px;font-family:var(--mono);font-size:16px;padding:8px 10px;border:1px solid var(--line);
       border-radius:4px;background:#fff;color:var(--ink)}
  .hours-calc-page .scale{display:flex;justify-content:space-between;font-family:var(--mono);font-size:10.5px;color:var(--muted);
         letter-spacing:.04em;margin-top:6px}

  .hours-calc-page .srow{display:grid;grid-template-columns:1fr 200px 74px;gap:12px;align-items:center;padding:9px 0}
  .hours-calc-page .srow label{font-size:14.5px}
  .hours-calc-page .srow .val{font-family:var(--mono);font-size:14px;text-align:right;white-space:nowrap}
  @media (max-width:520px){.hours-calc-page .srow{grid-template-columns:1fr 84px}.hours-calc-page .srow input[type=range]{grid-column:1/-1}}
  .hours-calc-page input[type=range]{accent-color:var(--gold);height:26px}
  .hours-calc-page .auditonly{display:none}
  body.audit .hours-calc-page .auditonly{display:grid}
  .hours-calc-page .totalrow{display:flex;justify-content:space-between;align-items:baseline;margin-top:12px;padding-top:12px;
            border-top:1px dashed var(--line)}
  .hours-calc-page .totalrow b{font-family:var(--serif);font-size:20px}
  .hours-calc-page .totalrow .val{font-family:var(--mono);font-size:18px}

  .hours-calc-page .toggle{display:flex;gap:10px;align-items:flex-start;font-size:14.5px}
  .hours-calc-page .toggle input{margin-top:3px;accent-color:var(--gold);width:16px;height:16px}

  .hours-calc-page .tierline{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:14px}
  .hours-calc-page .tierpill{font-family:var(--serif);font-size:24px;font-weight:700}
  .hours-calc-page .tiermeta{font-family:var(--mono);font-size:12px;color:var(--muted)}
  .hours-calc-page .verdict{background:var(--navy);color:#F3EDDE;border-radius:6px;padding:18px 18px 16px;border-left:6px solid var(--green)}
  .hours-calc-page .verdict .k{font-family:var(--mono);font-size:11px;letter-spacing:.2em;text-transform:uppercase;color:#C9B37A}
  .hours-calc-page .verdict .n{font-family:var(--serif);font-size:clamp(30px,5vw,40px);font-weight:700;line-height:1.05;margin:4px 0 6px}
  .hours-calc-page .verdict .m{font-size:13.5px;color:#DCD3BC;max-width:52ch}
  .hours-calc-page .v-green{border-left-color:#5E9B6C}.hours-calc-page .v-amber{border-left-color:#D2A94E}.hours-calc-page .v-red{border-left-color:#C4655C}
  .hours-calc-page .v-red .n{color:#F1C9C4}.hours-calc-page .v-amber .n{color:#F0DCAC}

  .hours-calc-page .stats{display:grid;grid-template-columns:1fr 1fr;gap:0;border:1px solid var(--line);border-radius:6px;
         margin-top:14px;background:#fff}
  .hours-calc-page .stat{padding:13px 14px;border-bottom:1px solid var(--line)}
  .hours-calc-page .stat:nth-child(odd){border-right:1px solid var(--line)}
  .hours-calc-page .stat:nth-last-child(-n+2){border-bottom:none}
  .hours-calc-page .stat .k{font-family:var(--mono);font-size:10.5px;letter-spacing:.14em;text-transform:uppercase;color:var(--muted)}
  .hours-calc-page .stat .v{font-family:var(--serif);font-size:21px;font-weight:600;margin-top:2px}
  .hours-calc-page .stat .s{font-size:12px;color:var(--muted)}

  .hours-calc-page .auditblock{display:none;margin-top:16px;border:1px solid var(--gold);border-radius:6px;padding:16px;background:#FBF4E2}
  body.audit .hours-calc-page .auditblock{display:block}
  .hours-calc-page .auditblock h3{font-family:var(--mono);font-size:11px;letter-spacing:.2em;text-transform:uppercase;color:var(--gold);margin-bottom:10px}
  .hours-calc-page table{width:100%;border-collapse:collapse;font-size:13.5px}
  .hours-calc-page td,.hours-calc-page th{padding:6px 4px;border-bottom:1px solid var(--line);text-align:left}
  .hours-calc-page td:last-child,.hours-calc-page th:last-child{text-align:right;font-family:var(--mono)}
  .hours-calc-page tr:last-child td{border-bottom:none}

  .hours-calc-page .cta{margin-top:16px;padding:14px 16px;border:1px solid var(--line);border-radius:6px;background:#fff;font-size:14px}
  .hours-calc-page .cta b{font-family:var(--serif)}
  body.audit .hours-calc-page .cta{display:none}
  .hours-calc-page .fine{font-size:12px;color:var(--muted);margin-top:16px;line-height:1.55}
  .hours-calc-page .stamp{font-family:var(--mono);font-size:10.5px;color:var(--muted);letter-spacing:.08em;margin-top:8px}
  @media (prefers-reduced-motion:no-preference){.hours-calc-page .verdict,.hours-calc-page .stat .v{transition:all .25s ease}}
</style>

<div class="hours-calc-page">
  <div class="wrap">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-muted mb-6">
      <a href="{{ route('home') }}" class="hover:text-on-surface font-body text-body-sm">Home</a>
      <span class="font-body text-body-sm">/</span>
      <span class="font-body text-body-sm text-on-surface">Hours Audit Calculator</span>
    </nav>

    <div class="calc-header">
      <div>
        <div class="eyebrow">Two minutes · five inputs · honest maths</div>
        <h1>The Hours Audit Calculator.</h1>
        <p class="sub">Where is admin time leaking in your practice — and what would reclaiming it be worth? Indicative figures, not a quote: your actual hours are measured in the 60-day Results Report.</p>
      </div>
      <span class="modechip">Audit mode · internal</span>
    </div>

    <div class="grid">
      <!-- INPUTS -->
      <section class="card" aria-label="Your inputs">
        <div class="field">
          <div class="fieldno">Field 01</div>
          <div class="flabel">Practice size</div>
          <div class="seg" id="seg" role="group" aria-label="Practice size">
            <button type="button" data-i="0" class="on">Sole / 1</button>
            <button type="button" data-i="1">2–10 staff</button>
            <button type="button" data-i="2">11–20</button>
            <button type="button" data-i="3">20+</button>
          </div>
          <p class="hint">Fee-earners, not admin support — a sole practitioner with a part-time assistant counts as sole.</p>
        </div>

        <div class="field">
          <div class="fieldno">Field 02</div>
          <div class="flabel">Effective hourly value</div>
          <div class="raterow">
            <input type="range" id="rate" min="20" max="120" step="1" value="40" aria-label="Effective hourly value in pounds">
            <input type="number" id="rateNum" class="num" min="20" max="120" value="40" aria-label="Hourly value, direct entry">
          </div>
          <div class="scale"><span>£20 junior</span><span>£40 senior</span><span>£80 partner</span><span>£120</span></div>
          <p class="hint">Not your billable rate net of overhead — the value of an hour at its highest-leverage use. What would one more advisory engagement bill per hour?</p>
        </div>

        <div class="field">
          <div class="fieldno">Field 03</div>
          <div class="flabel">Admin hours per month</div>
          <div id="sliders">
            <div class="srow"><label for="h0">Onboarding new clients</label><input type="range" id="h0" min="0" max="80" value="0"><span class="val" id="v0">0 hrs</span></div>
            <div class="srow"><label for="h1">Document &amp; receipt chasing</label><input type="range" id="h1" min="0" max="80" value="0"><span class="val" id="v1">0 hrs</span></div>
            <div class="srow"><label for="h2">Deadline tracking &amp; reminders</label><input type="range" id="h2" min="0" max="80" value="0"><span class="val" id="v2">0 hrs</span></div>
            <div class="srow"><label for="h3">Client comms &amp; status updates</label><input type="range" id="h3" min="0" max="80" value="0"><span class="val" id="v3">0 hrs</span></div>
            <div class="srow auditonly"><label for="h4">Engagement letters &amp; proposals</label><input type="range" id="h4" min="0" max="80" value="0"><span class="val" id="v4">0 hrs</span></div>
            <div class="srow auditonly"><label for="h5">Internal task &amp; job tracking</label><input type="range" id="h5" min="0" max="80" value="0"><span class="val" id="v5">0 hrs</span></div>
          </div>
          <div class="totalrow"><b>Total admin</b><span class="val" id="total">0 hrs / mo</span></div>
          <p class="hint">Estimated separately on purpose — a single global guess runs 30–50% low. When you onboard a client — engagement letter, KYC, 64-8, Xero setup, welcome pack — how many hours start to finish?</p>
        </div>

        <div class="field">
          <div class="fieldno">Field 05</div>
          <label class="toggle"><input type="checkbox" id="upfront">
            <span>Pay 12 months upfront — save 10% on the retainer <span style="color:var(--muted)">(retainer only; not setup, not software pass-through)</span></span></label>
        </div>
      </section>

      <!-- RESULTS -->
      <section aria-live="polite" aria-label="Results">
        <div class="card">
          <div class="tierline">
            <span class="tierpill" id="tier">Starter</span>
            <span class="tiermeta" id="tiermeta">£997 setup · £497 / mo</span>
          </div>

          <div class="verdict v-green" id="verdict">
            <div class="k">Net monthly capacity reclaimed</div>
            <div class="n" id="net">£0</div>
            <div class="m" id="netmsg"></div>
          </div>

          <div class="stats">
            <div class="stat"><div class="k">Hours reclaimed</div><div class="v" id="recl">0 hrs/mo</div><div class="s">capped at 85% of your admin</div></div>
            <div class="stat"><div class="k">Reclaimed value</div><div class="v" id="reclval">£0/mo</div><div class="s">hours × your hourly value</div></div>
            <div class="stat"><div class="k">Current capacity cost</div><div class="v" id="capcost">£0/mo</div><div class="s">what admin costs in unbilled hours</div></div>
            <div class="stat"><div class="k">Break-even</div><div class="v" id="breakeven">0 hrs/mo</div><div class="s">hours that cover the retainer</div></div>
            <div class="stat"><div class="k">Annual net reclaimed</div><div class="v" id="annual">£0/yr</div><div class="s" id="annualnote">no upfront discount applied</div></div>
            <div class="stat"><div class="k">Setup payback</div><div class="v" id="payback">—</div><div class="s">months to recover the setup fee</div></div>
          </div>

          <div class="auditblock">
            <h3>Audit transfer · Findings §01 / §03</h3>
            <table id="cattable">
              <tr><th>Category</th><th>hrs / mo</th></tr>
            </table>
            <table style="margin-top:8px">
              <tr><td><b>Cost of inaction</b> (total × rate × 12)</td><td id="inaction">£0 / yr</td></tr>
              <tr><td>Compare tiers — net monthly</td><td id="compare">—</td></tr>
            </table>
            <div class="stamp">Hours Audit Methodology v1.0 · figures are working assumptions until Benchmark Ledger n≥5 per tier</div>
          </div>

          <div class="cta"><b>Worth twenty minutes?</b> <a href="{{ route('discovery-call') }}" class="text-rust-action underline">Book a free Discovery Call</a> — no slides, no commitment.<br>
            <span style="font-family:var(--mono);font-size:13px">020 4600 7602 · azeem@firmery.co.uk · Mon–Fri 9–6 UK</span></div>

          <p class="fine">Indicative only — modelled on Firmery’s documented assumptions for comparable UK practices (Hours Audit Methodology v1.0), not a quote and not a guarantee. The recommendation is descriptive, not prescriptive. Actual hours saved are measured in the 60-day Results Report; a 30-day commercial exit applies in your first retainer month. Prices ex-VAT. Firmery is a trading name of Azeem Automations Ltd · Co. No. 17175267 · ICO ZC133006.</p>
        </div>
      </section>
    </div>
  </div>
</div>

<script>
(function(){
  var TIERS={
    starter:{name:"Starter",typical:18,setup:997,retainer:497},
    pro:{name:"Pro",typical:45,setup:1997,retainer:997},
    scale:{name:"Scale",typical:85,setup:4997,retainer:2497}
  };
  // sizeIdx: 0 sole/1 · 1 = 2–10 · 2 = 11–20 · 3 = 20+
  function tierFor(sizeIdx,total){
    if(sizeIdx===3||total>=90) return TIERS.scale;
    if(sizeIdx===2||total>=70) return TIERS.scale;
    if(sizeIdx===1||total>=35) return TIERS.pro;
    return TIERS.starter;
  }
  function compute(sizeIdx,rate,total,upfront,tier){
    tier=tier||tierFor(sizeIdx,total);
    var recl=Math.min(tier.typical,Math.round(total*0.85));
    var reclVal=recl*rate;
    var net=reclVal-tier.retainer;
    var annual=reclVal*12-tier.retainer*12*(upfront?0.9:1);
    var payback=net<=0?"—":(function(){var m=Math.ceil(tier.setup/net);return m>60?"60+":String(m);})();
    return{tier:tier,recl:recl,reclVal:reclVal,capCost:total*rate,net:net,
           breakEven:Math.ceil(tier.retainer/rate),annual:annual,payback:payback};
  }
  window.__firmeryCompute=compute; window.__firmeryTierFor=tierFor;

  var AUDIT=/[?&#](mode=)?audit\b/i.test(location.search+location.hash);
  if(AUDIT)document.body.classList.add("audit");
  var CATS=["Onboarding new clients","Document & receipt chasing","Deadline tracking & reminders",
            "Client comms & status updates","Engagement letters & proposals","Internal task & job tracking"];
  var nCats=AUDIT?6:4;

  var sizeIdx=0, rate=40, hrs=[0,0,0,0,0,0], upfront=false;
  var $=function(id){return document.getElementById(id)};
  var gbp=function(n){return "£"+Math.round(n).toLocaleString("en-GB")};

  function msgFor(net){
    if(net<0) return "Honestly — the numbers don’t stack up yet, and we’d rather tell you that now than sign you for six months. Worth revisiting when your hourly value or client intake grows.";
    if(net<150) return "Borderline. The retainer roughly pays for itself — worth a Discovery Call to see whether your real numbers land higher than these estimates.";
    return "What you keep every month after the retainer is paid — before any new revenue from the capacity you free up.";
  }
  function render(){
    var total=0; for(var i=0;i<nCats;i++) total+=hrs[i];
    var r=compute(sizeIdx,rate,total,upfront);
    for(var j=0;j<6;j++){var v=$("v"+j); if(v) v.textContent=hrs[j]+" hrs";}
    $("total").textContent=total+" hrs / mo";
    $("tier").textContent=r.tier.name;
    $("tiermeta").textContent=gbp(r.tier.setup)+" setup · "+gbp(r.tier.retainer)+" / mo";
    $("net").textContent=(r.net<0?"−":"")+gbp(Math.abs(r.net))+" / mo";
    $("netmsg").textContent=msgFor(r.net);
    var vd=$("verdict"); vd.className="verdict "+(r.net<0?"v-red":(r.net<150?"v-amber":"v-green"));
    $("recl").textContent=r.recl+" hrs/mo";
    $("reclval").textContent=gbp(r.reclVal)+"/mo";
    $("capcost").textContent=gbp(r.capCost)+"/mo";
    $("breakeven").textContent=r.breakEven+" hrs/mo";
    $("annual").textContent=(r.annual<0?"−":"")+gbp(Math.abs(r.annual))+"/yr";
    $("annualnote").textContent=upfront?"with 10% annual-upfront discount":"no upfront discount applied";
    $("payback").textContent=r.payback==="—"?"—":r.payback+" mo";
    if(AUDIT){
      var t=$("cattable");
      t.innerHTML="<tr><th>Category</th><th>hrs / mo</th></tr>";
      for(var k=0;k<6;k++){var tr=document.createElement("tr");
        tr.innerHTML="<td>"+CATS[k]+"</td><td>"+hrs[k]+"</td>"; t.appendChild(tr);}
      $("inaction").textContent=gbp(total*rate*12)+" / yr";
      var names=["starter","pro","scale"], parts=[];
      for(var m=0;m<3;m++){var c=compute(sizeIdx,rate,total,upfront,TIERS[names[m]]);
        parts.push(TIERS[names[m]].name+" "+(c.net<0?"−":"")+gbp(Math.abs(c.net)));}
      $("compare").textContent=parts.join(" · ");
    }
  }

  document.querySelectorAll("#seg button").forEach(function(b){
    b.addEventListener("click",function(){
      document.querySelectorAll("#seg button").forEach(function(x){x.classList.remove("on")});
      b.classList.add("on"); sizeIdx=+b.dataset.i; render();
    });
  });
  function bindRate(el){el.addEventListener("input",function(){
    var v=Math.max(20,Math.min(120,+el.value||40)); rate=v; $("rate").value=v; $("rateNum").value=v; render();});}
  bindRate($("rate")); bindRate($("rateNum"));
  for(var i=0;i<6;i++)(function(i){var el=$("h"+i); if(el)el.addEventListener("input",function(){hrs[i]=+el.value; render();});})(i);
  $("upfront").addEventListener("change",function(){upfront=this.checked; render();});
  render();
})();
</script>
@endsection

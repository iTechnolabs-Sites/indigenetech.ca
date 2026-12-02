<?php
/* Template Name: Testing Services */
get_header();
?>

        <style>
     .kpi .bar i {
    width: var(--w);
}

.chart-box .line {
    stroke-dasharray: none;
    stroke-dashoffset: 0;
}

.ring-box .ring {
    stroke-dasharray: 283;
    stroke-dashoffset: var(--off);
}

/* Terminal text always visible */
.term-body p {
    opacity: 1;
    transform: none;
}
  :root{
    --teal:#085E69;
    --teal-dark:#05434B;
    --teal-deep:#0D1415;
    --teal-soft:#E6F1F2;
    --red:#DD2C2A;
    --red-dark:#B81F1D;
    --ink:#2D2A2A;
    --muted:#636A74;
    --line:#E3E8EA;
    --bg:#F7FAFA;
    --white:#FFFFFF;
    --radius:16px;
    --shadow:0 10px 30px rgba(8,94,105,.10);
    --shadow-lg:0 24px 60px rgba(13,20,21,.18);
  }
  *{box-sizing:border-box;margin:0;padding:0}
  html{scroll-behavior:smooth}
  body{font-family:Poppins,system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;color:var(--ink);background:var(--white);line-height:1.65;font-size:16px}
  h1,h2,h3{font-family:Livvic,Poppins,sans-serif;line-height:1.2;color:var(--teal-deep)}
  a{color:inherit;text-decoration:none}
  img{max-width:100%;display:block}
  .wrap{max-width:1200px;margin:0 auto;padding:0 24px}

  /* Buttons */
  .btn{display:inline-flex;align-items:center;gap:10px;font-weight:600;font-size:15px;padding:14px 26px;border-radius:999px;border:2px solid transparent;cursor:pointer;transition:all .25s ease;font-family:inherit}
  .btn-red{background:var(--red);color:#fff;box-shadow:0 8px 20px rgba(221,44,42,.28)}
  .btn-red:hover{background:var(--red-dark);transform:translateY(-2px);color: white !important;}
  .btn-ghost{border-color:rgba(255,255,255,.55);color:#fff}
  .btn-ghost:hover{background:#fff;color:var(--teal)}
  .btn svg{width:18px;height:18px}

  /* Top bar + header */
  .topbar{background:var(--teal-deep);color:#cfdcde;font-size:13px}
  .topbar .wrap{display:flex;justify-content:space-between;align-items:center;padding-top:8px;padding-bottom:8px;gap:16px;flex-wrap:wrap}
  .topbar a:hover{color:#fff}
  .topbar span{display:inline-flex;align-items:center;gap:6px;margin-right:18px}
  header{position:sticky;top:0;z-index:50;background:rgba(255,255,255,.96);backdrop-filter:blur(8px);border-bottom:1px solid var(--line)}
  header .wrap{display:flex;align-items:center;justify-content:space-between;height:76px}
  .logo img{height:46px;width:auto}
  nav ul{display:flex;gap:30px;list-style:none;align-items:center}
  nav a{font-weight:500;font-size:15px;color:#161414;transition:color .2s}
  nav a:hover,nav a.active{color:var(--teal)}
  nav a.active{position:relative}
  nav a.active::after{content:"";position:absolute;left:0;right:0;bottom:-6px;height:2px;background:var(--red);border-radius:2px}
  .menu-toggle{display:none;background:none;border:0;cursor:pointer}

  /* Hero */
  .hero{position:relative;background:linear-gradient(120deg,var(--teal-deep) 0%,var(--teal-dark) 45%,var(--teal) 100%);color:#fff;overflow:hidden}
  .hero::before{content:"";position:absolute;inset:0;background:
     radial-gradient(circle at 85% 20%,rgba(255,255,255,.08) 0,transparent 40%),
     radial-gradient(circle at 10% 90%,rgba(221,44,42,.18) 0,transparent 35%);}
  .hero .pattern{position:absolute;right:-80px;top:-80px;width:520px;height:520px;opacity:.07}
  .hero .wrap{position:relative;display:grid;grid-template-columns:1.15fr .85fr;gap:56px;align-items:center;padding-top:84px;padding-bottom:96px}
  .eyebrow{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);padding:7px 14px;border-radius:999px;font-size:13px;font-weight:500;letter-spacing:.3px;margin-bottom:22px}
  .eyebrow i{width:8px;height:8px;border-radius:50%;background:var(--red);display:inline-block;box-shadow:0 0 0 4px rgba(221,44,42,.25)}
  .hero h1{color:#fff;font-size:clamp(34px,4.6vw,54px);margin-bottom:20px}
  .hero h1 em{font-style:normal;color:#ffd9d8;position:relative}
  .hero p.lead{font-size:18px;color:#d6e6e8;max-width:600px;margin-bottom:32px;font-weight:300}
  .hero-ctas{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:36px}
  .trust{display:flex;gap:26px;flex-wrap:wrap;font-size:14px;color:#cfe2e4}
  .trust div{display:flex;align-items:center;gap:8px}
  .trust svg{width:20px;height:20px;color:#7fd0c4;flex-shrink:0}

  /* Lead form card */
  .form-card{background:#fff;color:var(--ink);border-radius:20px;padding:32px;box-shadow:var(--shadow-lg);position:relative}
  .form-card::before{content:"";position:absolute;top:0;left:32px;right:32px;height:4px;background:linear-gradient(90deg,var(--red),var(--teal));border-radius:0 0 4px 4px}
  .form-card h3{font-size:24px;margin-bottom:6px}
  .form-card .sub{font-size:14px;color:var(--muted);margin-bottom:22px}
  .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  .form-grid .full{grid-column:1/-1}
  label.sr{position:absolute;left:-9999px}
  .field{width:100%;padding:13px 15px;border:1.5px solid var(--line);border-radius:10px;font:inherit;font-size:14px;color:var(--ink);background:var(--bg);transition:border-color .2s,background .2s}
  .field:focus{outline:none;border-color:var(--teal);background:#fff;box-shadow:0 0 0 4px rgba(8,94,105,.10)}
  textarea.field{resize:vertical;min-height:84px}
  .form-card .btn{width:100%;justify-content:center;margin-top:14px;padding:15px}
  .privacy{font-size:12px;color:var(--muted);margin-top:12px;display:flex;gap:6px;align-items:center;justify-content:center}
  .privacy svg{width:14px;height:14px}
  .form-success{display:none;text-align:center;padding:30px 10px}
  .form-success .tick{width:64px;height:64px;border-radius:50%;background:var(--teal-soft);color:var(--teal);display:grid;place-items:center;margin:0 auto 16px}
  .form-success .tick svg{width:32px;height:32px}

  /* Service chips strip */
  .strip{background:var(--bg);border-bottom:1px solid var(--line)}
  .strip .wrap{display:flex;gap:10px;flex-wrap:wrap;justify-content:center;padding-top:22px;padding-bottom:22px}
  .chip{font-size:13px;font-weight:500;color:var(--teal);background:#fff;border:1px solid var(--line);padding:8px 16px;border-radius:999px;transition:all .2s}
  .chip:hover{background:var(--teal);color:#fff;border-color:var(--teal)}

  /* Services */
  section.services{padding:50px 0;background:#fff}
  .sec-head{text-align:center;max-width:720px;margin:0 auto 56px}
  .kicker{display:inline-block;font-size:13px;font-weight:600;letter-spacing:1.6px;text-transform:uppercase;color:var(--red);margin-bottom:12px}
  .sec-head h2{font-size:clamp(28px,3.4vw,40px);margin-bottom:14px}
  .sec-head p{color:var(--muted)}
  .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:28px}
  .card{background:#fff;border:1px solid var(--line);border-radius:var(--radius);overflow:hidden;display:flex;flex-direction:column;transition:transform .3s ease,box-shadow .3s ease,border-color .3s}
  .card:hover{transform:translateY(-6px);box-shadow:var(--shadow);border-color:rgba(8,94,105,.25)}
  .card .media{position:relative;aspect-ratio:16/10;overflow:hidden;background:var(--teal-soft)}
  .card .media img{width:100%;height:100%;object-fit:cover;transition:transform .5s ease}
  .card:hover .media img{transform:scale(1.06)}
  .card .num{z-index:3;position:absolute;top:14px;left:14px;background:rgba(13,20,21,.75);color:#fff;font-family:Livvic,sans-serif;font-weight:700;font-size:13px;padding:5px 11px;border-radius:999px;backdrop-filter:blur(4px)}
  .card .body{padding:26px 26px 24px;display:flex;flex-direction:column;flex:1}
  .card h3{font-size:21px;margin-bottom:12px}
  .card p{font-size:15px;color:var(--muted);margin-bottom:20px;flex:1}
  .card .actions{display:flex;justify-content:space-between;align-items:center;gap:10px;border-top:1px solid var(--line);padding-top:16px}
  .learn{font-size:14px;font-weight:600;color:var(--teal);display:inline-flex;align-items:center;gap:6px}
  .learn:hover{color:var(--teal-dark)}
  .learn svg{width:16px;height:16px;transition:transform .2s}
  .learn:hover svg{transform:translateX(4px)}
  .quote-link{font-size:13px;font-weight:600;color:var(--red);background:#fdeceb;padding:7px 13px;border-radius:999px;border:0;cursor:pointer;font-family:inherit;transition:all .2s;white-space:nowrap}
  .quote-link:hover{background:var(--red);color:#fff !important;}
  .card.featured{background:linear-gradient(160deg,var(--teal) 0%,var(--teal-deep) 100%);border:0}
  .card.featured h3{color:#fff}
  .card.featured p{color:#cfe2e4}
  .card.featured .actions{border-color:rgba(255,255,255,.15)}
  .card.featured .learn{color:#fff}
  .badge-new{z-index:3;position:absolute;top:14px;right:14px;background:var(--red);color:#fff;font-size:11px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;padding:5px 10px;border-radius:999px}

  /* Why band */
  .why{background:linear-gradient(135deg, var(--teal-deep) 0%, var(--teal-dark) 60%, var(--teal) 100%);padding:50px 0}
  .why-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:22px}
  .why-item{background:#fff;border-radius:var(--radius);padding:28px 24px;border:1px solid var(--line)}
  .why-item .ic{width:52px;height:52px;border-radius:14px;background:var(--teal-soft);color:var(--teal);display:grid;place-items:center;margin-bottom:16px}
  .why-item .ic svg{width:26px;height:26px}
  .why-item h4{font-family:Livvic,sans-serif;font-size:18px;color:var(--teal-deep);margin-bottom:6px}
  .why-item p{font-size:14px;color:var(--muted)}

  /* CTA band */
  .cta-band{position:relative;padding:90px 0;background:linear-gradient(120deg,var(--teal) 0%,var(--teal-deep) 100%);color:#fff;overflow:hidden}
  .cta-band::after{content:"";position:absolute;right:-120px;bottom:-120px;width:380px;height:380px;border-radius:50%;background:rgba(221,44,42,.22);filter:blur(10px)}
  .cta-band .wrap{position:relative;z-index:1;display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}
  .cta-band h2{color:#fff;font-size:clamp(28px,3.4vw,42px);margin-bottom:16px}
  .cta-band p{color:#d6e6e8;margin-bottom:26px}
  .contact-list{list-style:none;display:grid;gap:14px}
  .contact-list li{display:flex;gap:14px;align-items:flex-start}
  .contact-list .ci{width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,.12);display:grid;place-items:center;flex-shrink:0}
  .contact-list .ci svg{width:20px;height:20px}
  .contact-list small{display:block;color:#a9c8cb;font-size:12px;text-transform:uppercase;letter-spacing:1px}
  .contact-list a,.contact-list span.v{font-weight:500;color:#fff}

 

  /* ===== Visual enhancements ===== */
  .hero-grid{position:absolute;inset:0;width:100%;height:100%;opacity:.12}
  .hero-grid .scan{animation:scan 6s linear infinite}
  @keyframes scan{from{transform:translateY(-100%)}to{transform:translateY(100%)}}
  .form-wrap{position:relative}
  .float-badge{position:absolute;z-index:2;background:#fff;color:var(--teal-deep);border-radius:14px;padding:10px 14px;box-shadow:var(--shadow-lg);display:flex;align-items:center;gap:10px;font-size:13px;font-weight:600;animation:bob 5s ease-in-out infinite}
  .float-badge small{display:block;font-weight:400;color:var(--muted);font-size:11px}
  .float-badge .dot{width:34px;height:34px;border-radius:10px;display:grid;place-items:center;flex-shrink:0}
  .float-badge .dot svg{width:18px;height:18px}
  .fb1{top:-26px;left:-46px}
  .fb2{bottom:-26px;right:-24px;animation-delay:-2.5s}
  .fb3{bottom:-22px;left:-30px;animation-delay:-1.2s}
  @keyframes bob{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
  .hero-icons{display:flex;gap:14px;margin-top:34px}
  .hero-icons div{width:48px;height:48px;border-radius:14px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.18);display:grid;place-items:center}
  .hero-icons svg{width:22px;height:22px;color:#fff}

  /* Showcase */
  .showcase{padding:96px 0;background:linear-gradient(180deg,#fff 0%,var(--bg) 100%);overflow:hidden}
  .show-grid{display:grid;grid-template-columns:1.25fr .75fr;gap:28px;align-items:stretch}
  .dash{background:#fff;border:1px solid var(--line);border-radius:20px;box-shadow:var(--shadow);overflow:hidden}
  .dash-top{display:flex;align-items:center;gap:8px;padding:14px 18px;border-bottom:1px solid var(--line);background:var(--bg)}
  .dash-top i{width:11px;height:11px;border-radius:50%;display:inline-block}
  .dash-top span{margin-left:10px;font-size:12px;color:var(--muted);font-weight:500}
  .dash-top .tag{font-style:normal;margin-left:auto;font-size:11px;background:var(--teal-soft);color:var(--teal);padding:3px 10px;border-radius:999px;font-weight:600}
  .dash-body{padding:22px;display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
  .kpi{border:1px solid var(--line);border-radius:14px;padding:16px}
  .kpi small{font-size:12px;color:var(--muted)}
  .kpi b{display:block;font-family:Livvic,sans-serif;font-size:26px;color:var(--teal-deep);margin-top:2px}
  .kpi .bar{height:6px;border-radius:6px;background:var(--line);margin-top:10px;overflow:hidden}
  .kpi .bar i{display:block;height:100%;border-radius:6px;background:linear-gradient(90deg,var(--teal),#2aa59a);width:0;transition:width 1.6s ease}
  .in .kpi .bar i{width:var(--w)}
  .chart-box{grid-column:1/3;border:1px solid var(--line);border-radius:14px;padding:16px}
  .chart-box h6,.ring-box h6{font-size:13px;font-weight:600;color:var(--teal-deep);margin-bottom:10px;font-family:Poppins,sans-serif}
  .chart-box .line{stroke-dasharray:600;stroke-dashoffset:600;transition:stroke-dashoffset 2.2s ease}
  .in .chart-box .line{stroke-dashoffset:0}
  .ring-box{border:1px solid var(--line);border-radius:14px;padding:16px;text-align:center}
  .ring-box .ring{stroke-dasharray:283;stroke-dashoffset:283;transition:stroke-dashoffset 2s ease}
  .in .ring-box .ring{stroke-dashoffset:var(--off)}
  .legend{display:flex;justify-content:center;gap:12px;font-size:11px;color:var(--muted);margin-top:8px}
  .legend i{display:inline-block;width:8px;height:8px;border-radius:50%;margin-right:4px}
  .terminal{background:var(--teal-deep);border-radius:20px;box-shadow:var(--shadow-lg);overflow:hidden;display:flex;flex-direction:column;font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace}
  .terminal .dash-top{background:#121c1d;border-color:rgba(255,255,255,.06)}
  .terminal .dash-top span{color:#7d9396}
  .term-body{padding:20px;font-size:13px;line-height:2;color:#cfe2e4;flex:1}
  .term-body p{opacity:0;transform:translateX(-8px);transition:all .4s ease}
  .term-body p.on{opacity:1;transform:none}
  .ok{color:#5fd3a6}.warn{color:#ffc46b}.cmd{color:#7fc8d0}.dim{color:#6f8588}
  .cursor{display:inline-block;width:8px;height:15px;background:#5fd3a6;vertical-align:middle;animation:blink 1s steps(1) infinite}
  @keyframes blink{50%{opacity:0}}
  .sample-note{font-size:12px;color:var(--muted);text-align:center;margin-top:18px}

  /* Service icons on cards */
  .svc-ic{position:absolute;left:20px;bottom:-24px;width:52px;height:52px;border-radius:14px;background:#fff;color:var(--teal);display:grid;place-items:center;box-shadow:0 8px 20px rgba(13,20,21,.15);z-index:2;transition:all .3s}
  .svc-ic svg{width:26px;height:26px}
  .card:hover .svc-ic{background:var(--red);color:#fff;transform:rotate(-6deg)}
  .card .media{overflow:visible}
  .card .media .img-clip{position:absolute;inset:0;overflow:hidden}
  .card .media::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,transparent 50%,rgba(13,20,21,.35));pointer-events:none}
  .card .body{padding-top:40px}
  .card.featured .svc-ic{background:var(--red);color:#fff}

  /* Process */
  .process{padding:50px 0;background:#fff}
  .steps{display:grid;grid-template-columns:repeat(4,1fr);gap:24px;position:relative}
  .steps::before{content:"";position:absolute;top:44px;left:12%;right:12%;height:2px;background:repeating-linear-gradient(90deg,var(--teal) 0 10px,transparent 10px 18px);opacity:.35}
  .step{text-align:center;position:relative}
  .step .circle{width:88px;height:88px;border-radius:50%;margin:0 auto 20px;background:#fff;border:2px solid var(--teal-soft);display:grid;place-items:center;position:relative;box-shadow:var(--shadow);transition:all .3s}
  .step:hover .circle{border-color:var(--teal);transform:translateY(-4px)}
  .step .circle svg{width:36px;height:36px;color:var(--teal)}
  .step .circle b{position:absolute;top:-4px;right:-4px;width:28px;height:28px;border-radius:50%;background:var(--red);color:#fff;font-size:12px;display:grid;place-items:center;font-family:Livvic,sans-serif}
  .step h4{font-family:Livvic,sans-serif;font-size:19px;color:var(--teal-deep);margin-bottom:8px}
  .step p{font-size:14px;color:var(--muted);max-width:240px;margin:0 auto}

  /* Wave dividers */
  .wave{display:block;width:100%;height:70px}
  .why{position:relative}


  /* Outcomes */
  .outcomes{position:relative;padding:50px 0;background:linear-gradient(135deg,var(--teal-deep) 0%,var(--teal-dark) 60%,var(--teal) 100%);color:#fff;overflow:hidden}
  .outcomes::before{content:"";position:absolute;inset:0;background-image:radial-gradient(rgba(255,255,255,.08) 1px,transparent 1px);background-size:26px 26px}
  .outcomes .wrap{position:relative}
  .outcomes .sec-head h2{color:#fff}
  .outcomes .sec-head p{color:#cfe2e4}
  .outcomes .kicker{color:#ffb3b2}
  .out-layout{display:grid;grid-template-columns:.9fr 1.1fr;gap:48px;align-items:center}
  .out-visual{position:relative;aspect-ratio:1;max-width:440px;margin:0 auto;width:100%}
  .out-visual svg{width:100%;height:100%}
  .out-visual .orbit{transform-origin:200px 200px;animation:spin 40s linear infinite}
  .out-visual .orbit-rev{transform-origin:200px 200px;animation:spin 60s linear infinite reverse}
  @keyframes spin{to{transform:rotate(360deg)}}
  .out-visual .pulse{transform-origin:200px 200px;animation:pulse 3s ease-in-out infinite}
  @keyframes pulse{0%,100%{transform:scale(1);opacity:.5}50%{transform:scale(1.08);opacity:.15}}
  .out-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
  .out-card{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:16px;padding:22px;backdrop-filter:blur(6px);transition:all .3s}
  .out-card:hover{background:rgba(255,255,255,.11);transform:translateY(-4px);border-color:rgba(255,255,255,.3)}
  .out-card .oi{width:46px;height:46px;border-radius:12px;background:linear-gradient(135deg,var(--red),#f0605e);display:grid;place-items:center;margin-bottom:14px;box-shadow:0 8px 18px rgba(221,44,42,.35)}
  .out-card .oi svg{width:22px;height:22px;color:#fff}
  .out-card h4{font-family:Livvic,sans-serif;font-size:18px;color:#fff;margin-bottom:6px}
  .out-card p{font-size:14px;color:#cfe2e4;margin-bottom:12px}
  .out-card .via{font-size:11px;font-weight:600;letter-spacing:.6px;text-transform:uppercase;color:#7fd0c4}

  /* FAQ */
  .faq{padding:50px 0;background:#fff}
  .faq-layout{display:grid;grid-template-columns:.8fr 1.2fr;gap:56px;align-items:start}
  .faq-side{position:sticky;top:110px}
  .faq-side .sec-head{text-align:left;margin:0 0 24px}
  .faq-help{background:var(--bg);border:1px solid var(--line);border-radius:16px;padding:24px;display:flex;gap:16px;align-items:flex-start}
  .faq-help .hi{width:48px;height:48px;border-radius:50%;background:var(--teal);color:#fff;display:grid;place-items:center;flex-shrink:0}
  .faq-help .hi svg{width:22px;height:22px}
  .faq-help h5{font-family:Livvic,sans-serif;font-size:17px;color:var(--teal-deep);margin-bottom:4px}
  .faq-help p{font-size:14px;color:var(--muted);margin-bottom:12px}
  .faq-help .btn{padding:10px 20px;font-size:14px}
  .acc{display:grid;gap:14px}
  .acc details{border:1px solid var(--line);border-radius:14px;background:#fff;transition:all .25s;overflow:hidden}
  .acc details[open]{border-color:rgba(8,94,105,.35);box-shadow:var(--shadow)}
  .acc summary{list-style:none;cursor:pointer;padding:20px 22px;display:flex;justify-content:space-between;align-items:center;gap:16px;font-weight:600;color:var(--teal-deep);font-size:16px}
  .acc summary::-webkit-details-marker{display:none}
  .acc summary .pm{width:30px;height:30px;border-radius:50%;background:var(--teal-soft);color:var(--teal);display:grid;place-items:center;flex-shrink:0;transition:all .25s}
  .acc summary .pm svg{width:14px;height:14px;transition:transform .25s}
  .acc details[open] summary .pm{background:var(--red);color:#fff}
  .acc details[open] summary .pm svg{transform:rotate(45deg)}
  .acc .ans{padding:0 22px 20px;color:var(--muted);font-size:15px}

  @media (max-width:1024px){
    .out-layout,.faq-layout{grid-template-columns:1fr}
    .out-visual{max-width:320px}
    .faq-side{position:static}
  }
  @media (max-width:760px){ .out-grid{grid-template-columns:1fr} }

  @media (max-width:1024px){
    .show-grid{grid-template-columns:1fr}
    .steps{grid-template-columns:repeat(2,1fr);row-gap:40px}
    .steps::before{display:none}
    .float-badge{display:none}
  }
  @media (max-width:760px){
    .dash-body{grid-template-columns:1fr}
    .chart-box{grid-column:auto}
    .steps{grid-template-columns:1fr}
  }

  @media (max-width:1024px){
    .hero .wrap,.cta-band .wrap{grid-template-columns:1fr}
    .grid{grid-template-columns:repeat(2,1fr)}
    .why-grid{grid-template-columns:repeat(2,1fr)}
    .f-grid{grid-template-columns:1fr 1fr}
  }
  @media (max-width:760px){
    nav ul{display:none;position:absolute;top:76px;left:0;right:0;background:#fff;flex-direction:column;padding:20px;gap:18px;border-bottom:1px solid var(--line)}
    nav ul.show{display:flex}
    .menu-toggle{display:block}
    .grid,.why-grid,.f-grid,.form-grid{grid-template-columns:1fr}
    .hero .wrap{padding-top:56px;padding-bottom:64px}
    .topbar .addr{display:none}
    .float-cta{left:16px;right:16px;justify-content:center}
  }
  @media (prefers-reduced-motion:reduce){*{transition:none!important;animation:none!important}.
</style>
</head>
<body>





<!-- Hero -->
<section class="hero" style="padding:0px !important;">
  <svg class="hero-grid" preserveAspectRatio="none" viewBox="0 0 100 100" aria-hidden="true">
    <defs><pattern id="g" width="5" height="5" patternUnits="userSpaceOnUse"><path d="M5 0H0V5" fill="none" stroke="#fff" stroke-width=".08"/></pattern>
    <linearGradient id="sg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset="1" stop-color="#7fd0c4" stop-opacity=".9"/></linearGradient></defs>
    <rect width="100" height="100" fill="url(#g)"/>
    <rect class="scan" width="100" height="18" fill="url(#sg)" opacity=".35"/>
  </svg>
  <svg class="pattern" viewBox="0 0 200 200" fill="none" stroke="#fff" stroke-width="1"><circle cx="100" cy="100" r="96"/><circle cx="100" cy="100" r="76"/><circle cx="100" cy="100" r="56"/><circle cx="100" cy="100" r="36"/><path d="M100 4v192M4 100h192M32 32l136 136M168 32L32 168"/></svg>
  <div class="wrap">
    <div>
      <div class="eyebrow"><i></i> Testing &amp; AI Testing Services in Canada</div>
      <h1>Comprehensive Testing Services for <em>Better Software Performance</em></h1>
      <p class="lead">From test automation and functional validation to AI-powered testing, IndigeneTech helps Indigenous-owned businesses, community organizations, and enterprises improve software quality, minimize risks, and build reliable digital solutions that support their evolving needs.</p>
      <div class="trust">
        <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>Indigenous-owned &amp; operated</div>
        <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>Response within 24 hours</div>
        <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>Based in Alberta, Canada</div>
      </div>
      <div class="indigene-hero-button-wrapper" style="margin-top: 17px;">
                    <button class="indigene-hero-button itechOpenPopup" style="background: var(--red); display: flex; align-items: center; justify-content: space-between; gap:10px;">
                        <span>Get a Free Testing Consultation</span> 
                        <svg width="20" height="20" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.2793 0C26.8223 0 34.5585 7.73629 34.5586 17.2793C34.5586 26.8224 26.8224 34.5586 17.2793 34.5586C7.7362 34.5586 0 26.8224 0 17.2793C9.89569e-05 7.73629 7.73627 0 17.2793 0ZM21.3369 10.208C20.9465 9.81781 20.3134 9.818 19.9229 10.208C19.5324 10.5985 19.5325 11.2315 19.9229 11.6221L24.5801 16.2793H7.56543C7.01321 16.2793 6.56553 16.7271 6.56543 17.2793C6.56543 17.8316 7.01314 18.2793 7.56543 18.2793H24.5801L19.9229 22.9365C19.5325 23.3271 19.5324 23.9601 19.9229 24.3506C20.3133 24.7408 20.9465 24.7408 21.3369 24.3506L27.7012 17.9863C28.0911 17.5959 28.0913 16.9627 27.7012 16.5723L21.3369 10.208Z" fill="white"/>
                        </svg>
                    </button>
                </div>
      
      
    </div>

    <!-- Lead form -->
    <div class="growth-form p-40 white-bg radius-12 box-shadow-1">
                <div class="text-center">
                    <p class="fs-20 fw-7 lh-2 secondary-text mb-10">Grow Your Company with IndigeneTech</p>
                    <p>Tell us about your project — our team will contact you within 24 hours.</p>
                </div>
                <!-- HubSpot Form -->
                <div class="hubspot-form-wrapper">
                    <?php echo itech_hubspot_form('45b7d1ce-b5de-45bc-b793-223818478cbb'); ?>
                </div>
            </div>
    </div>
  </div>
</section>

<!-- Quick service chips -->
<div class="strip">
  <div class="wrap">
    <a class="chip" href="#s1">Test Automation</a>
    <a class="chip" href="#s2">Functional Testing</a>
    <a class="chip" href="#s3">Performance Testing</a>
    <a class="chip" href="#s4">ERP Testing</a>
    <a class="chip" href="#s5">Test Advisory</a>
    <a class="chip" href="#s6">Accessibility Testing</a>
    <a class="chip" href="#s7">Content Migration &amp; QA</a>
    <a class="chip" href="#s8">User Acceptance Testing</a>
    <a class="chip" href="#s9">AI-Powered Testing</a>
  </div>
</div>



<!-- Services -->
<section class="services" id="services">
  <div class="wrap">
    <div class="sec-head ">
      <span class="kicker">Our Testing Services</span>
      <h2>Quality, performance, security and reliability — tested end to end</h2>
      <p>Choose a service below, or request a consultation and we'll recommend the right mix for your systems.</p>
    </div>

    <div class="grid">
      <article class="card " id="s1">
        <div class="media"><span class="num">01</span><div class="img-clip"><img loading="lazy" src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/Test-Automation-img.webp" alt="Test Automation"></div><span class="svc-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8V4H8"/><rect x="4" y="8" width="16" height="12" rx="2"/><path d="M2 14h2M20 14h2M9 13v2M15 13v2"/></svg></span></div>
        <div class="body">
          <h3>Test Automation</h3>
          <p>Automate repetitive testing activities to reduce manual effort, detect defects earlier, and improve software quality. Support Indigenous businesses and community organizations in managing technology more efficiently while controlling testing costs.</p>
          <div class="actions">
            <a class="learn" href="#">Learn more about Test Automation <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a>
            <button class="quote-link itechOpenPopup" data-service="Test Automation">Get a quote</button>
          </div>
        </div>
      </article>

      <article class="card " id="s2">
        <div class="media"><span class="num">02</span><div class="img-clip"><img loading="lazy" src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/Functional-Testing-img.webp" alt="Functional Testing"></div><span class="svc-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg></span></div>
        <div class="body">
          <h3>Functional Testing</h3>
          <p>Validate website features, application workflows, and business system functionality to ensure everything works as expected. Deliver reliable digital experiences that meet the operational needs of Indigenous enterprises, nonprofits, and community organizations.</p>
          <div class="actions">
            <a class="learn" href="#">Learn more about Functional Testing <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a>
            <button class="quote-link itechOpenPopup" data-service="Functional Testing">Get a quote</button>
          </div>
        </div>
      </article>

      <article class="card " id="s3">
        <div class="media"><span class="num">03</span><div class="img-clip"><img loading="lazy" src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/Performance-Testing-img.webp" alt="Performance Testing"></div><span class="svc-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 14l4-4"/><path d="M3.3 19a10 10 0 1117.4 0"/></svg></span></div>
        <div class="body">
          <h3>Performance Testing</h3>
          <p>Evaluate application speed, stability, and scalability under varying workloads. Help Indigenous businesses, educational institutions, and community organizations maintain reliable digital services as user traffic grows and operational demands become more complex.</p>
          <div class="actions">
            <a class="learn" href="#">Learn more about Performance Testing <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a>
            <button class="quote-link itechOpenPopup" data-service="Performance Testing">Get a quote</button>
          </div>
        </div>
      </article>

      <article class="card " id="s4">
        <div class="media"><span class="num">04</span><div class="img-clip"><img loading="lazy" src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/Enterprise-Resource-Planning-ERP-Testing.webp" alt="Enterprise Resource Planning (ERP) Testing"></div><span class="svc-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="8" height="6" rx="1"/><rect x="14" y="3" width="8" height="6" rx="1"/><rect x="8" y="15" width="8" height="6" rx="1"/><path d="M6 9v3h12V9M12 12v3"/></svg></span></div>
        <div class="body">
          <h3>Enterprise Resource Planning (ERP) Testing</h3>
          <p>Validate ERP platforms, system integrations, and business workflows to ensure accurate operations across finance, HR, inventory, and other departments. Support Indigenous enterprises and community institutions with dependable business systems.</p>
          <div class="actions">
            <a class="learn" href="#">Learn more about ERP Testing <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a>
            <button class="quote-link itechOpenPopup" data-service="Enterprise Resource Planning (ERP) Testing">Get a quote</button>
          </div>
        </div>
      </article>

      <article class="card " id="s5">
        <div class="media"><span class="num">05</span><div class="img-clip"><img loading="lazy" src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/Test-Advisory-img.webp" alt="Test Advisory"></div><span class="svc-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 22h4M12 2a7 7 0 00-4 12.7V17h8v-2.3A7 7 0 0012 2z"/></svg></span></div>
        <div class="body">
          <h3>Test Advisory</h3>
          <p>Assess existing quality assurance practices, identify testing gaps, and develop practical strategies aligned with organizational objectives. Help Indigenous businesses, tribal organizations, and nonprofits strengthen software quality and support long-term digital growth.</p>
          <div class="actions">
            <a class="learn" href="#">Learn more about Test Advisory <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a>
            <button class="quote-link itechOpenPopup" data-service="Test Advisory">Get a quote</button>
          </div>
        </div>
      </article>

      <article class="card " id="s6">
        <div class="media"><span class="num">06</span><div class="img-clip"><img loading="lazy" src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/Accessibility-Testing-img.webp" alt="Accessibility Testing"></div><span class="svc-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="4" r="2"/><path d="M4 8l8 2 8-2M12 10v5l-3 6M12 15l3 6"/></svg></span></div>
        <div class="body">
          <h3>Accessibility Testing</h3>
          <p>Evaluate websites and applications against WCAG accessibility standards to identify barriers and improve usability. Help Indigenous organizations, educational institutions, and public service providers create inclusive digital experiences for people of all abilities.</p>
          <div class="actions">
            <a class="learn" href="#">Learn more about Accessibility Testing <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a>
            <button class="quote-link itechOpenPopup" data-service="Accessibility Testing">Get a quote</button>
          </div>
        </div>
      </article>

      <article class="card " id="s7">
        <div class="media"><span class="num">07</span><div class="img-clip"><img loading="lazy" src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/Content-Migration-and-QA-img.webp" alt="Content Migration and QA"></div><span class="svc-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7V4h16v3M4 17v3h16v-3"/><path d="M8 12h11M15 8l4 4-4 4"/></svg></span></div>
        <div class="body">
          <h3>Content Migration and QA</h3>
          <p>Manage website content migration while verifying links, images, formatting, and information accuracy. Help Indigenous businesses, cultural institutions, and community organizations preserve valuable digital resources during platform upgrades and website transitions.</p>
          <div class="actions">
            <a class="learn" href="#">Learn more about Content Migration <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a>
            <button class="quote-link itechOpenPopup" data-service="Content Migration and QA">Get a quote</button>
          </div>
        </div>
      </article>

      <article class="card " id="s8">
        <div class="media"><span class="num">08</span><div class="img-clip"><img loading="lazy" src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/User-Acceptance-Testing-img.webp" alt="User Acceptance Testing"></div><span class="svc-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M16 11l2 2 4-4"/></svg></span></div>
        <div class="body">
          <h3>User Acceptance Testing</h3>
          <p>Validate digital solutions through real-world scenarios, user feedback, and business workflow assessments. Ensure new systems meet user expectations and operational requirements before deployment across Indigenous businesses and community organizations.</p>
          <div class="actions">
            <a class="learn" href="#">Learn more about User Acceptance Testing <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a>
            <button class="quote-link itechOpenPopup" data-service="User Acceptance Testing">Get a quote</button>
          </div>
        </div>
      </article>

      <article class="card featured " id="s9">
        <div class="media"><span class="num">09</span><span class="badge-new">AI</span><div class="img-clip"><img loading="lazy" src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/AI-Powered-Testing-Services-img.webp" alt="AI-Powered Testing Services"></div><span class="svc-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="5" width="14" height="14" rx="2"/><path d="M9 9h6v6H9zM9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3"/></svg></span></div>
        <div class="body">
          <h3>AI-Powered Testing Services</h3>
          <p>Improve quality assurance with AI-driven testing that automates repetitive tasks, detects potential defects, analyzes application behavior, and expands test coverage. Help Indigenous enterprises and community organizations reduce manual effort and improve software reliability.</p>
          <div class="actions">
            <a class="learn" href="#">Learn more about AI-Powered Testing <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a>
            <button class="quote-link itechOpenPopup" data-service="AI-Powered Testing Services">Get a quote</button>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- Outcomes -->
<section class="outcomes" id="outcomes">
  <div class="wrap">
    <div class="sec-head ">
      <span class="kicker">Outcomes You Can Expect</span>
      <h2>What better testing delivers for your organization</h2>
      <p>Every service is designed around results that matter to Indigenous businesses, community organizations, and enterprises.</p>
    </div>
    <div class="out-layout">
      <div class="out-visual ">
        <svg viewBox="0 0 400 400" aria-hidden="true">
          <defs>
            <radialGradient id="core" cx="50%" cy="50%" r="50%"><stop offset="0" stop-color="#ffffff" stop-opacity=".25"/><stop offset="1" stop-color="#ffffff" stop-opacity="0"/></radialGradient>
            <linearGradient id="arc" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#DD2C2A"/><stop offset="1" stop-color="#7fd0c4"/></linearGradient>
          </defs>
          <circle cx="200" cy="200" r="190" fill="url(#core)"/>
          <circle class="pulse" cx="200" cy="200" r="120" fill="none" stroke="#7fd0c4" stroke-width="2"/>
          <g class="orbit-rev"><circle cx="200" cy="200" r="175" fill="none" stroke="rgba(255,255,255,.18)" stroke-dasharray="3 9"/></g>
          <g class="orbit">
            <circle cx="200" cy="200" r="145" fill="none" stroke="rgba(255,255,255,.22)"/>
            <circle cx="200" cy="55" r="9" fill="#DD2C2A"/><circle cx="345" cy="200" r="7" fill="#7fd0c4"/>
            <circle cx="200" cy="345" r="9" fill="#ffffff"/><circle cx="55" cy="200" r="7" fill="#7fd0c4"/>
          </g>
          <circle cx="200" cy="200" r="95" fill="none" stroke="rgba(255,255,255,.12)" stroke-width="14"/>
          <circle cx="200" cy="200" r="95" fill="none" stroke="url(#arc)" stroke-width="14" stroke-linecap="round" stroke-dasharray="597" stroke-dashoffset="90" transform="rotate(-90 200 200)"/>
          <circle cx="200" cy="200" r="70" fill="#0D1415" stroke="rgba(255,255,255,.15)"/>
          <path d="M175 202l17 17 34-36" fill="none" stroke="#fff" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/>
          <text x="200" y="300" text-anchor="middle" font-family="Livvic, Poppins, sans-serif" font-size="15" font-weight="700" fill="#fff" letter-spacing="2">QUALITY ASSURED</text>
        </svg>
      </div>
      <div class="out-grid">
        <div class="out-card "><div class="oi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M12 18v4M4.9 4.9l2.8 2.8M16.3 16.3l2.8 2.8M2 12h4M18 12h4"/></svg></div><h4>Less Manual Effort</h4><p>Repetitive testing runs automatically, freeing your team to focus on higher-value work.</p><span class="via">Test Automation · AI-Powered Testing</span></div>
        <div class="out-card "><div class="oi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3M11 8v3M11 14h.01"/></svg></div><h4>Defects Caught Earlier</h4><p>Issues are found before release, when they are faster and cheaper to fix.</p><span class="via">Functional · Automation · AI</span></div>
        <div class="out-card "><div class="oi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9z"/></svg></div><h4>Reliable Under Growth</h4><p>Applications stay fast and stable as user traffic and operational demands increase.</p><span class="via">Performance Testing</span></div>
        <div class="out-card "><div class="oi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="8" height="6" rx="1"/><rect x="14" y="3" width="8" height="6" rx="1"/><rect x="8" y="15" width="8" height="6" rx="1"/><path d="M6 9v3h12V9M12 12v3"/></svg></div><h4>Dependable Business Systems</h4><p>Accurate operations across finance, HR, inventory, and connected departments.</p><span class="via">ERP Testing</span></div>
        <div class="out-card "><div class="oi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="4" r="2"/><path d="M4 8l8 2 8-2M12 10v5l-3 6M12 15l3 6"/></svg></div><h4>Inclusive Digital Experiences</h4><p>Websites and apps that people of all abilities can use, aligned with WCAG standards.</p><span class="via">Accessibility Testing</span></div>
        <div class="out-card "><div class="oi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg></div><h4>Confident Launches</h4><p>New systems meet user expectations and preserve valuable content before go-live.</p><span class="via">UAT · Content Migration · Test Advisory</span></div>
      </div>
    </div>
  </div>
</section>

<!-- Process -->
<section class="process">
  <div class="wrap">
    <div class="sec-head ">
      <span class="kicker">How We Work</span>
      <h2>A simple path to reliable software</h2>
    </div>
    <div class="steps">
      <div class="step ">
        <div class="circle"><b>1</b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg></div>
        <h4>Discover</h4><p>We learn about your systems, users, and quality goals.</p>
      </div>
      <div class="step ">
        <div class="circle"><b>2</b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg></div>
        <h4>Plan</h4><p>We recommend the right mix of testing services for your needs.</p>
      </div>
      <div class="step ">
        <div class="circle"><b>3</b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M10 2v7.3L4.5 19A2 2 0 006.2 22h11.6a2 2 0 001.7-3L14 9.3V2M8.5 2h7M7 16h10"/></svg></div>
        <h4>Test</h4><p>We run manual, automated, and AI-powered tests across your platforms.</p>
      </div>
      <div class="step ">
        <div class="circle"><b>4</b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 6-6"/></svg></div>
        <h4>Report &amp; Improve</h4><p>You get clear findings and practical next steps to fix issues.</p>
      </div>
    </div>
    
    <div style="text-align:center;margin-top:48px" class="reveal">
      <button class="btn btn-red itechOpenPopup">Start with a Free Consultation
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 5l7 7-7 7"/></svg></button>
    </div>
  </div>
</section>


<section class="why">
  <div class="wrap">
    <div class="sec-head ">
      <span class="kicker">Why IndigeneTech</span>
      <h2 style="color:#fafafa !important">A testing partner that understands your community</h2>
    </div>
    <div class="why-grid">
      <div class="why-item ">
        <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3 7h7l-5.5 4.5L18 21l-6-4-6 4 1.5-7.5L2 9h7z"/></svg></div>
        <h4>Indigenous-Owned</h4>
        <p>An Indigenous-owned and operated business serving communities and enterprises.</p>
      </div>
      <div class="why-item ">
        <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4"/><path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z"/></svg></div>
        <h4>Quality &amp; Security</h4>
        <p>Testing focused on quality, performance, security, and reliability.</p>
      </div>
      <div class="why-item ">
        <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 2v4M16 2v4M3 10h18"/></svg></div>
        <h4>End-to-End Coverage</h4>
        <p>Nine testing services, from automation and UAT to ERP and accessibility.</p>
      </div>
      <div class="why-item ">
        <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg></div>
        <h4>24-Hour Response</h4>
        <p>Share your needs and our team will contact you within 24 hours.</p>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="faq" id="faq">
  <div class="wrap faq-layout">
    <div class="faq-side ">
      <div class="sec-head">
        <span class="kicker">FAQ</span>
        <h2>Frequently asked questions</h2>
        <p>Answers to common questions about our testing and AI testing services.</p>
      </div>
      <div class="faq-help">
        <div class="hi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg></div>
        <div><h5>Still have questions?</h5><p>Talk to our testing team. We'll reply within 24 hours.</p>
        <button class="btn btn-red itechOpenPopup">Ask Our Team</button></div>
      </div>
    </div>
    <div class="acc">
        <details class="" open><summary>What testing services does IndigeneTech offer?<span class="pm"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></summary><div class="ans">We offer Test Automation, Functional Testing, Performance Testing, ERP Testing, Test Advisory, Accessibility Testing, Content Migration and QA, User Acceptance Testing, and AI-Powered Testing Services.</div></details>
        <details class=""><summary>Who do you provide testing services for?<span class="pm"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></summary><div class="ans">We work with Indigenous-owned businesses, community organizations, nonprofits, educational institutions, and enterprises that want to improve software quality and reliability.</div></details>
        <details class=""><summary>How do I know which type of testing my project needs?<span class="pm"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></summary><div class="ans">Start with a free consultation. Our Test Advisory approach reviews your current quality assurance practices, identifies gaps, and recommends the right mix of testing services for your goals.</div></details>
        <details class=""><summary>What is AI-powered testing and how does it help?<span class="pm"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></summary><div class="ans">AI-powered testing uses artificial intelligence to automate repetitive tasks, detect potential defects, analyze application behavior, and expand test coverage, helping reduce manual effort and improve software reliability.</div></details>
        <details class=""><summary>Can you test our ERP system and its integrations?<span class="pm"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></summary><div class="ans">Yes. We validate ERP platforms, system integrations, and business workflows to ensure accurate operations across finance, HR, inventory, and other departments.</div></details>
        <details class=""><summary>Do you test websites for accessibility?<span class="pm"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></summary><div class="ans">Yes. We evaluate websites and applications against WCAG accessibility standards to identify barriers and help you create inclusive digital experiences for people of all abilities.</div></details>
        <details class=""><summary>Can you help when we move to a new website or platform?<span class="pm"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></summary><div class="ans">Yes. Our Content Migration and QA service manages content migration while verifying links, images, formatting, and information accuracy, so valuable digital resources are preserved.</div></details>
        <details class=""><summary>How quickly will you respond to my enquiry?<span class="pm"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></summary><div class="ans">Submit your details through any form on this page and our team will contact you within 24 hours.</div></details>
    </div>
  </div>
</section>

<?php get_footer(); ?>
<script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@type": "FAQPage",
 "mainEntity": [
  {
   "@type": "Question",
   "name": "What testing services does IndigeneTech offer?",
   "acceptedAnswer": {
    "@type": "Answer",
    "text": "We offer Test Automation, Functional Testing, Performance Testing, ERP Testing, Test Advisory, Accessibility Testing, Content Migration and QA, User Acceptance Testing, and AI-Powered Testing Services."
   }
  },
  {
   "@type": "Question",
   "name": "Who do you provide testing services for?",
   "acceptedAnswer": {
    "@type": "Answer",
    "text": "We work with Indigenous-owned businesses, community organizations, nonprofits, educational institutions, and enterprises that want to improve software quality and reliability."
   }
  },
  {
   "@type": "Question",
   "name": "How do I know which type of testing my project needs?",
   "acceptedAnswer": {
    "@type": "Answer",
    "text": "Start with a free consultation. Our Test Advisory approach reviews your current quality assurance practices, identifies gaps, and recommends the right mix of testing services for your goals."
   }
  },
  {
   "@type": "Question",
   "name": "What is AI-powered testing and how does it help?",
   "acceptedAnswer": {
    "@type": "Answer",
    "text": "AI-powered testing uses artificial intelligence to automate repetitive tasks, detect potential defects, analyze application behavior, and expand test coverage, helping reduce manual effort and improve software reliability."
   }
  },
  {
   "@type": "Question",
   "name": "Can you test our ERP system and its integrations?",
   "acceptedAnswer": {
    "@type": "Answer",
    "text": "Yes. We validate ERP platforms, system integrations, and business workflows to ensure accurate operations across finance, HR, inventory, and other departments."
   }
  },
  {
   "@type": "Question",
   "name": "Do you test websites for accessibility?",
   "acceptedAnswer": {
    "@type": "Answer",
    "text": "Yes. We evaluate websites and applications against WCAG accessibility standards to identify barriers and help you create inclusive digital experiences for people of all abilities."
   }
  },
  {
   "@type": "Question",
   "name": "Can you help when we move to a new website or platform?",
   "acceptedAnswer": {
    "@type": "Answer",
    "text": "Yes. Our Content Migration and QA service manages content migration while verifying links, images, formatting, and information accuracy, so valuable digital resources are preserved."
   }
  },
  {
   "@type": "Question",
   "name": "How quickly will you respond to my enquiry?",
   "acceptedAnswer": {
    "@type": "Answer",
    "text": "Submit your details through any form on this page and our team will contact you within 24 hours."
   }
  }
 ]
}
</script>





<script>
  document.getElementById('yr').textContent = new Date().getFullYear();

  // Modal
  const modal = document.getElementById('modal');
  const openModal = (service) => {
    if (service) modal.querySelector('.service-select').value = service;
    modal.classList.add('open');
    setTimeout(() => modal.querySelector('input').focus(), 50);
  };
  const closeModal = () => modal.classList.remove('open');
  document.querySelectorAll('.open-modal').forEach(b => b.addEventListener('click', () => openModal()));
  document.querySelectorAll('.quote-link').forEach(b => b.addEventListener('click', () => openModal(b.dataset.service)));
  modal.querySelector('.close').addEventListener('click', closeModal);
  modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

  // Exit-intent popup (desktop, once per visit)
  let shown = false;
  document.addEventListener('mouseout', e => {
    if (!shown && !e.relatedTarget && e.clientY < 10) { shown = true; openModal(); }
  });

  // Form handling — replace with your form endpoint (e.g. Elementor/CF7/HubSpot)
  document.querySelectorAll('form.lead').forEach(form => {
    form.addEventListener('submit', e => {
      e.preventDefault();
      const name = form.querySelector('[name=name]'), email = form.querySelector('[name=email]');
      let ok = true;
      [name, email].forEach(f => { f.style.borderColor = ''; });
      if (!name.value.trim()) { name.style.borderColor = '#DD2C2A'; ok = false; }
      if (!/^\S+@\S+\.\S+$/.test(email.value)) { email.style.borderColor = '#DD2C2A'; ok = false; }
      if (!ok) return;
      const card = form.closest('.form-card');
      card.querySelector('.form-inner').style.display = 'none';
      card.querySelector('.form-success').style.display = 'block';
    });
  });

  // Scroll 


  // FAQ: keep one answer open at a time
  document.querySelectorAll('.acc details').forEach(d => d.addEventListener('toggle', () => {
    if (d.open) document.querySelectorAll('.acc details').forEach(o => { if (o !== d) o.open = false; });
  }));
  
 
</script>


  
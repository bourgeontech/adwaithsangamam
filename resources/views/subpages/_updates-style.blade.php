<style>
    .nw { --nw-ink:#1f1a17; --nw-muted:#6b625b; --nw-rule:#e7ddd0; --nw-accent:#b5651d; --nw-gold:#f6a623; --nw-paper:#fffaf2;
 color:var(--nw-ink); }
    .nw a { color:inherit; text-decoration:none; }
    .nw-bg { background:var(--nw-paper); }

    /* Masthead */
    .nw-masthead { padding:190px 0 26px; color:#fff;
                   background:linear-gradient(rgba(22,14,8,.78), rgba(22,14,8,.78)), url('{{ asset('assets/img/bg.jpg') }}') center/cover no-repeat; }
    .nw-masthead-inner { border-top:3px solid var(--nw-gold); border-bottom:1px solid rgba(255,255,255,.35); padding:18px 0 14px;
                         display:flex; align-items:flex-end; justify-content:space-between; gap:16px; flex-wrap:wrap; }
    .nw-masthead h1 { color:#fff; font-weight:900; font-size:clamp(30px,5vw,48px); line-height:1.05; margin:0; }
    .nw-masthead h1 span { color:var(--nw-gold); }
    .nw-masthead-meta { font-size:13px; letter-spacing:.08em; text-transform:uppercase; color:rgba(255,255,255,.75); }
    .nw-crumb { font-size:13px; color:rgba(255,255,255,.75); padding:10px 0 0; }
    .nw-crumb a { color:var(--nw-gold); }

    /* Shared bits */
    .nw-kicker { display:inline-block; font-size:12px; font-weight:700; letter-spacing:.12em; text-transform:uppercase; color:var(--nw-accent); margin-bottom:8px; }
    .nw-date { font-size:13px; color:var(--nw-muted); }
    .nw-date i { margin-right:5px; }
    .nw-img { overflow:hidden; background:#eee5d9; }
    .nw-img img { width:100%; height:100%; object-fit:cover; transition:transform .5s ease; }
    .nw-section-label { font-size:20px; font-weight:900; padding-bottom:10px; margin-bottom:24px;
                        border-bottom:2px solid var(--nw-ink); display:flex; align-items:center; gap:10px; }
    .nw-section-label::before { content:''; width:10px; height:10px; background:var(--nw-gold); display:inline-block; }

    /* Lead story */
    .nw-lead { display:grid; grid-template-columns:7fr 5fr; gap:32px; padding:32px 0; border-bottom:1px solid var(--nw-rule); margin-bottom:36px; }
    .nw-lead .nw-img { aspect-ratio:16/10; border-radius:4px; }
    .nw-lead:hover .nw-img img { transform:scale(1.03); }
    .nw-lead-body { display:flex; flex-direction:column; justify-content:center; }
    .nw-lead-title { font-weight:900; font-size:clamp(24px,3.2vw,38px); line-height:1.2; margin:0 0 14px; }
    .nw-lead:hover .nw-lead-title { color:var(--nw-accent); }
    .nw-lead-text { font-size:18px; line-height:1.7; color:#3d3632; margin:0 0 16px; }
    .nw-readmore { font-size:14px; font-weight:700; color:var(--nw-accent); text-transform:uppercase; letter-spacing:.06em; }

    /* Story card */
    .nw-card { display:flex; flex-direction:column; height:100%; padding-bottom:22px; border-bottom:1px solid var(--nw-rule); }
    .nw-card .nw-img { aspect-ratio:16/10; border-radius:4px; margin-bottom:14px; }
    .nw-card:hover .nw-img img { transform:scale(1.04); }
    .nw-card-title { font-weight:700; font-size:20px; line-height:1.35; margin:0 0 8px; }
    .nw-card:hover .nw-card-title { color:var(--nw-accent); }
    .nw-card-text { font-size:16px; line-height:1.6; color:#4a423d; margin:0 0 10px; }
    .nw-card .nw-date { margin-top:auto; }

    /* Article */
    .nw-article-head { padding:28px 0 20px; }
    .nw-article-title { font-weight:900; font-size:clamp(28px,4.2vw,46px); line-height:1.18; margin:0 0 18px; }
    .nw-byline { display:flex; flex-wrap:wrap; align-items:center; gap:8px 22px; padding:14px 0; border-top:1px solid var(--nw-rule);
                 border-bottom:1px solid var(--nw-rule); font-size:14px; color:var(--nw-muted); }
    .nw-byline strong { color:var(--nw-ink); }
    .nw-share { display:flex; gap:8px; margin-left:auto; }
    .nw-share a, .nw-share button { width:36px; height:36px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center;
                 border:1px solid var(--nw-rule); background:#fff; color:var(--nw-ink); font-size:15px; transition:all .2s; cursor:pointer; }
    .nw-share a:hover, .nw-share button:hover { background:var(--nw-accent); border-color:var(--nw-accent); color:#fff; }
    .nw-figure { margin:24px 0 28px; }
    .nw-figure .nw-img { border-radius:4px; background:#eee5d9; }
    .nw-figure img { width:100%; height:auto; display:block; }
    .nw-figure figcaption { font-size:14px; color:var(--nw-muted); padding:8px 0; border-bottom:1px solid var(--nw-rule); font-style:italic; }
    .nw-story { font-size:19px; line-height:1.85; color:#2b2522; }
    .nw-story::first-letter { font-weight:900; float:left; font-size:64px; line-height:.9; padding:6px 10px 0 0; color:var(--nw-accent); }
    .nw-article-foot { display:flex; flex-wrap:wrap; align-items:center; gap:14px; justify-content:space-between;
                       margin-top:36px; padding-top:18px; border-top:2px solid var(--nw-ink); }
    .nw-back { font-size:14px; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:var(--nw-accent) !important; }

    /* Sidebar */
    .nw-side { position:sticky; top:110px; }
    .nw-side-item { display:grid; grid-template-columns:28px 1fr 84px; gap:12px; align-items:start; padding:14px 0; border-bottom:1px solid var(--nw-rule); }
    .nw-side-num { font-weight:900; font-size:26px; line-height:1; color:var(--nw-gold); }
    .nw-side-title { font-weight:700; font-size:15px; line-height:1.4; margin:0 0 4px; }
    .nw-side-item:hover .nw-side-title { color:var(--nw-accent); }
    .nw-side-item .nw-img { aspect-ratio:4/3; border-radius:3px; }

    .nw .pagination { gap:6px; }
    .nw .page-link { color:var(--nw-ink); border-color:var(--nw-rule); border-radius:3px; }
    .nw .page-item.active .page-link { background:var(--nw-accent); border-color:var(--nw-accent); color:#fff; }

    @media (max-width: 991px) {
        .nw-lead { grid-template-columns:1fr; gap:18px; }
        .nw-side { position:static; margin-top:20px; }
    }
    @media (max-width: 767px) {
        .nw-masthead { padding-top:120px; }
        .nw-share { margin-left:0; }
        .nw-story { font-size:17px; }
        .nw-story::first-letter { font-size:52px; }
    }
</style>

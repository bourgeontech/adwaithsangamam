<style>
    /* Committee tabs */
    .cm-tabs { display:flex; flex-wrap:wrap; gap:10px; padding:22px 0 6px; }
    .nw .cm-tabs a { padding:8px 18px; border:1px solid rgba(255,255,255,.35); border-radius:30px; background:rgba(255,255,255,.08); color:#fff; font-size:15px; font-weight:600; transition:all .2s; }
    .nw .cm-tabs a:hover { background:var(--nw-accent); border-color:var(--nw-accent); color:#fff; }
    .nw .cm-tabs a.cm-tab-gold { background:var(--nw-gold); border-color:var(--nw-gold); color:#fff; }
    .nw .cm-tabs a.cm-tab-gold:hover { background:var(--nw-accent); border-color:var(--nw-accent); }

    .cm-section { padding-top:40px; scroll-margin-top:120px; }
    .cm-section-desc { color:var(--nw-muted); font-size:16px; margin:-12px 0 24px; }

    /* Member card */
    .cm-card { text-align:center; background:#fff; border-radius:10px; padding:26px 16px 22px; height:100%;
               box-shadow:0 2px 12px rgba(0,0,0,.06); transition:transform .25s, box-shadow .25s; }
    .cm-card:hover { transform:translateY(-4px); box-shadow:0 10px 26px rgba(0,0,0,.12); }
    .cm-photo { width:150px; height:150px; margin:0 auto 16px; border-radius:50%; padding:4px;
                background:linear-gradient(135deg, var(--nw-gold), var(--nw-accent)); }
    .cm-photo img, .cm-photo span { width:100%; height:100%; border-radius:50%; border:3px solid #fff; object-fit:cover; object-position:top; display:block; }
    .cm-photo span { background:#f6ecdd; color:var(--nw-accent); font-size:42px; font-weight:700; display:flex; align-items:center; justify-content:center; }
    .cm-name { font-size:19px; font-weight:700; margin:0 0 4px; line-height:1.3; }
    .cm-desig { color:var(--nw-accent); font-weight:600; font-size:15px; }
    .cm-place { color:var(--nw-muted); font-size:14px; margin-top:4px; }
    .cm-about { color:#555; font-size:14px; line-height:1.6; margin:10px 0 0; }

    /* Special guest card */
    .sg-card { background:#fff; border-radius:10px; overflow:hidden; height:100%; display:flex; flex-direction:column; max-width:240px; margin:0 auto;
               box-shadow:0 4px 18px rgba(0,0,0,.08); transition:transform .25s, box-shadow .25s; }
    .sg-card:hover { transform:translateY(-4px); box-shadow:0 12px 30px rgba(0,0,0,.14); }
    .sg-photo { position:relative; height:180px; background:#f3ece2; overflow:hidden; }
    /* contain (not cover) so every photo shows in full whatever its shape — no uneven cropping/zoom */
    .sg-photo img { width:100%; height:100%; object-fit:contain; object-position:center bottom; transition:transform .5s; }
    .sg-card:hover .sg-photo img { transform:scale(1.04); }
    .sg-photo span.sg-initials { position:absolute; inset:0; display:flex; align-items:center; justify-content:center; font-size:48px; font-weight:700; color:var(--nw-accent); }
    .sg-badge { position:absolute; top:10px; left:10px; background:var(--nw-gold); color:#fff; font-size:10px; font-weight:700;
                letter-spacing:.06em; text-transform:uppercase; padding:4px 10px; border-radius:20px; box-shadow:0 2px 8px rgba(0,0,0,.2); }
    .sg-body { padding:12px 14px 14px; border-top:4px solid var(--nw-gold); flex:1; display:flex; flex-direction:column; }
    .sg-name { font-size:16px; font-weight:700; margin:0 0 4px; line-height:1.3; }
    .sg-desig { color:var(--nw-accent); font-weight:600; font-size:13px; line-height:1.4; }
    .sg-date { color:var(--nw-muted); font-size:13px; margin-top:4px; }
    .sg-date i { margin-right:5px; }
    .sg-about { color:#555; font-size:14px; line-height:1.6; margin:8px 0 0; }
    .sg-about.clamp { display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }

    /* Organizing Committee page — smaller text throughout */
    .cm-page .nw-masthead h1 { font-size:clamp(24px,3.5vw,34px); }
    .cm-page .nw-masthead-meta, .cm-page .nw-crumb { font-size:12px; }
    .nw.cm-page .cm-tabs a { font-size:13px; padding:6px 14px; }
    .cm-page .nw-section-label { font-size:17px; margin-bottom:18px; }
    .cm-page .cm-section-desc { font-size:14px; }
    .cm-page .cm-photo { width:120px; height:120px; margin-bottom:12px; }
    .cm-page .cm-photo span { font-size:34px; }
    .cm-page .cm-card { padding:20px 12px 16px; }
    .cm-page .cm-name { font-size:16px; }
    .cm-page .cm-desig { font-size:13px; }
    .cm-page .cm-place { font-size:12px; }
    .cm-page .cm-about { font-size:13px; }

    /* Special Guests page — smaller text throughout */
    .sg-page .nw-masthead h1 { font-size:clamp(24px,3.5vw,34px); }
    .sg-page .nw-masthead-meta, .sg-page .nw-crumb { font-size:12px; }
    .sg-page .sg-name { font-size:14px; }
    .sg-page .sg-desig { font-size:12px; }
    .sg-page .sg-date { font-size:12px; }
    .sg-page .sg-about { font-size:12px; line-height:1.5; }
    .sg-page .sg-badge { font-size:9px; padding:3px 8px; }

    @media (max-width: 575px) {
        .cm-page .cm-photo { width:100px; height:100px; }
        .cm-page .cm-name { font-size:14px; }
        .cm-page .cm-desig { font-size:12px; }
        .cm-photo { width:110px; height:110px; }
        .cm-photo span { font-size:32px; }
        .cm-card { padding:18px 10px; }
        .cm-name { font-size:16px; }
        .cm-desig { font-size:13px; }
    }
</style>

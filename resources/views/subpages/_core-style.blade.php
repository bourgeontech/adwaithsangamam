<style>
    /* Core committee tiles (list page) */
    .cc-tile { display:flex; align-items:center; justify-content:space-between; gap:12px; height:100%;
               background:#fff; border-radius:10px; padding:18px 20px; border-left:4px solid var(--nw-gold);
               box-shadow:0 2px 12px rgba(0,0,0,.06); color:var(--nw-ink); transition:transform .2s, box-shadow .2s; }
    .cc-tile:hover { transform:translateY(-3px); box-shadow:0 8px 22px rgba(0,0,0,.12); color:var(--nw-accent); }
    .cc-tile-name { font-size:16px; font-weight:700; line-height:1.3; }
    .cc-tile-count { font-size:12px; color:var(--nw-muted); margin-top:3px; }
    .cc-tile-arrow { font-size:18px; color:var(--nw-gold); flex-shrink:0; }

    /* Member name list (one committee) */
    .cc-search { max-width:420px; margin:0 auto 24px; }
    .cc-search input { width:100%; padding:10px 16px; border:1px solid var(--nw-rule); border-radius:30px; font-size:14px; background:#fff; }
    .cc-names { list-style:none; counter-reset:cc; padding:0; margin:0; columns:3 240px; column-gap:28px; }
    .cc-names li { counter-increment:cc; break-inside:avoid; display:flex; gap:10px; align-items:baseline;
                   padding:9px 4px; border-bottom:1px dashed var(--nw-rule); font-size:15px; color:var(--nw-ink); }
    .cc-names li::before { content:counter(cc) "."; min-width:30px; text-align:right; font-size:13px; font-weight:700; color:var(--nw-accent); }
    .cc-names li.cc-hide { display:none; }
    .cc-name { line-height:1.35; }
    .cc-desig { font-size:12px; font-weight:600; color:var(--nw-accent); line-height:1.35; margin-top:2px; }
    .cc-count { text-align:center; font-size:14px; color:var(--nw-muted); margin:-8px 0 20px; }
    .cc-nav { display:flex; justify-content:space-between; gap:12px; flex-wrap:wrap; margin-top:36px; }
    .cc-nav a { font-size:14px; font-weight:700; color:var(--nw-accent); }
    .nw .cm-tabs a.active { background:var(--nw-gold); border-color:var(--nw-gold); color:#fff; }
</style>

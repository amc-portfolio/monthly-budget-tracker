<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>Monthly Budget Tracker</title>
    @livewireStyles
    <style>
        :root{font-family:Inter,"Segoe UI",Arial,sans-serif;color:#18231f;background:#f4f7f5;font-synthesis:none;text-rendering:optimizeLegibility}
        *{box-sizing:border-box}
        body{margin:0;min-width:320px;background:#f4f7f5;color:#18231f}
        button,input{font:inherit}
        .page-shell{max-width:1180px;margin:0 auto;padding:34px 24px 56px}
        .topbar{display:flex;align-items:center;justify-content:space-between;gap:20px;margin-bottom:28px}
        .brand{display:flex;align-items:center;gap:13px}
        .brand-mark{display:grid;place-items:center;width:46px;height:46px;border-radius:14px;background:#176c54;color:#fff;font-size:22px;font-weight:800;box-shadow:0 7px 18px #176c5426}
        .brand h1{font-size:20px;line-height:1.2;margin:0;font-weight:750;letter-spacing:-.03em}
        .brand p{margin:4px 0 0;color:#75827c;font-size:13px}
        .privacy-pill{display:inline-flex;align-items:center;gap:8px;border:1px solid #dce5df;border-radius:999px;padding:9px 13px;color:#59675f;font-size:12px;background:#fff}
        .privacy-dot{width:7px;height:7px;border-radius:50%;background:#39a879}
        .intro{margin:0 0 21px}
        .intro h2{font-size:30px;line-height:1.2;letter-spacing:-.045em;margin:0 0 8px}
        .intro p{margin:0;color:#738078;font-size:14px}
        .month-filter{display:flex;align-items:center;justify-content:space-between;gap:18px;margin:0 0 14px;padding:14px 18px;background:#fff;border:1px solid #e5ebe7;border-radius:14px;box-shadow:0 3px 12px #243b2e06}
        .month-filter label{margin:0 0 3px;font-size:12px;font-weight:700;color:#35483d}
        .month-filter p{margin:0;color:#849087;font-size:12px}
        .month-filter input{width:190px;flex:0 0 190px}
        .summary-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:22px}
        .summary-card{background:#fff;border:1px solid #e5ebe7;border-radius:16px;padding:18px 20px;box-shadow:0 3px 12px #243b2e06}
        .summary-label{font-size:12px;font-weight:650;color:#78857e;letter-spacing:.03em;text-transform:uppercase}
        .summary-value{font-size:25px;font-weight:750;letter-spacing:-.04em;margin-top:8px;color:#1c2c24}
        .summary-note{font-size:12px;color:#89958e;margin-top:4px}
        .content-grid{display:grid;grid-template-columns:minmax(0,1.06fr) minmax(0,.94fr);gap:18px;align-items:start}
        .panel{background:#fff;border:1px solid #e4ebe6;border-radius:18px;box-shadow:0 4px 18px #243b2e07;overflow:hidden}
        .panel-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:21px 22px 17px;border-bottom:1px solid #edf1ee}
        .panel-title{font-size:17px;font-weight:740;letter-spacing:-.02em;margin:0}
        .panel-subtitle{margin:5px 0 0;font-size:12px;color:#849087}
        .panel-body{padding:20px 22px 22px}
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:13px}
        .field{min-width:0}
        .field.full{grid-column:1/-1}
        label{display:block;margin:0 0 7px;font-size:12px;font-weight:650;color:#59675f}
        input{width:100%;height:43px;border:1px solid #dfe7e2;border-radius:10px;padding:0 12px;background:#fff;color:#1d2c25;outline:none;transition:border-color .15s,box-shadow .15s}
        input:focus{border-color:#4d9a7c;box-shadow:0 0 0 3px #4d9a7c1c}
        .field-error{font-size:12px;color:#b42318;margin:6px 0 0}
        .form-actions{display:flex;gap:9px;align-items:center;margin-top:15px}
        .button{display:inline-flex;align-items:center;justify-content:center;min-height:40px;padding:0 14px;border:0;border-radius:10px;cursor:pointer;font-size:13px;font-weight:700;transition:transform .12s,background .12s}
        .button:hover{transform:translateY(-1px)}
        .button-primary{background:#176c54;color:#fff}
        .button-primary:hover{background:#125a46}
        .button-quiet{background:#edf3ef;color:#43564b}
        .button-quiet:hover{background:#e3ece6}
        .button-link{background:transparent;color:#246c55;padding:0 7px;min-height:30px;font-size:12px}
        .summary-action{margin-top:7px;margin-left:-7px;justify-content:flex-start}
        .button-link.danger{color:#b42318}
        .modal-backdrop{position:fixed;inset:0;z-index:1000;display:grid;place-items:center;padding:18px;background:#10201980;backdrop-filter:blur(3px)}
        .modal-card{width:min(520px,100%);max-height:min(82vh,720px);overflow:auto;background:#fff;border:1px solid #e5ebe7;border-radius:18px;padding:23px;box-shadow:0 24px 80px #10201938}
        .modal-header{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;padding-bottom:17px;border-bottom:1px solid #edf1ee}
        .modal-eyebrow{margin:0 0 7px;color:#4a896e;font-size:10px;font-weight:800;letter-spacing:.12em}
        .modal-header h2{margin:0;color:#1c2c24;font-size:21px;letter-spacing:-.03em}
        .modal-description{margin:6px 0 0;color:#849087;font-size:12px}
        .modal-close{display:grid;place-items:center;width:34px;height:34px;flex:0 0 34px;border:1px solid #e3eae5;border-radius:10px;background:#f8faf8;color:#526158;font-size:22px;cursor:pointer}
        .modal-total{display:flex;align-items:center;justify-content:space-between;gap:16px;margin:16px 0;padding:15px 16px;border-radius:12px;background:#f0f6f2;color:#53645a;font-size:13px}
        .modal-total strong{font-size:20px;color:#1c2c24;letter-spacing:-.03em}
        .modal-credit-list{display:flex;flex-direction:column}
        .modal-credit-row{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:13px 2px;border-bottom:1px solid #eff3f0}
        .modal-credit-row:last-child{border-bottom:0}
        .modal-empty{margin-top:14px}
        .modal-footer{display:flex;justify-content:flex-end;margin-top:17px}
        .list-wrap{margin-top:20px;border-top:1px solid #edf1ee}
        .list-heading{display:flex;justify-content:space-between;align-items:center;padding:16px 0 9px}
        .list-heading h3{font-size:13px;margin:0;font-weight:720}
        .count{font-size:11px;color:#86928b;background:#f1f5f2;border-radius:999px;padding:4px 8px}
        .records{display:flex;flex-direction:column}
        .record{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #eff3f0}
        .record:last-child{border-bottom:0}
        .record-main{min-width:0}
        .record-title{font-size:13px;font-weight:700;color:#293931;overflow-wrap:anywhere}
        .record-meta{margin-top:4px;font-size:11px;color:#8a958e}
        .record-right{display:flex;align-items:center;gap:10px;flex-shrink:0}
        .record-amount{font-size:13px;font-weight:730;color:#22362b;white-space:nowrap}
        .record-actions{display:flex;gap:4px}
        .empty-state{padding:20px 10px;text-align:center;color:#8a958e;font-size:12px;background:#fafcfb;border:1px dashed #e1e9e4;border-radius:12px}
        .notice{margin-bottom:16px;border:1px solid #b8e4ce;background:#effaf3;color:#246543;border-radius:11px;padding:11px 14px;font-size:13px}
        .section-spacer{height:22px}
        .footer-note{text-align:center;color:#9aa59e;font-size:11px;margin-top:20px}
        @media(max-width:560px){.month-filter{align-items:stretch;flex-direction:column;gap:9px}.month-filter input{width:100%;flex:0 0 auto}.modal-card{padding:19px}.modal-header h2{font-size:19px}}
        @media(max-width:850px){.content-grid{grid-template-columns:1fr}.summary-grid{gap:10px}.summary-card{padding:15px}}
        @media(max-width:560px){.page-shell{padding:23px 15px 40px}.topbar{align-items:flex-start;margin-bottom:24px}.privacy-pill{font-size:0;padding:10px}.privacy-dot{width:8px;height:8px}.intro h2{font-size:26px}.summary-grid{grid-template-columns:1fr}.summary-card{display:flex;justify-content:space-between;align-items:center;gap:10px}.summary-value{font-size:20px;margin:0}.summary-note{display:none}.panel-head{padding:18px 17px 15px}.panel-body{padding:17px}.form-grid{grid-template-columns:1fr}.field.full{grid-column:auto}.record{align-items:flex-start}.record-right{align-items:flex-end;flex-direction:column;gap:3px}.record-actions{gap:0}}
    </style>
</head>
<body>
    @yield('content')
    @livewireScripts
</body>
</html>

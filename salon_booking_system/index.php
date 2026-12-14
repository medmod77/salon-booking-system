<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#172B22">
<title>سامانه نوبت‌دهی و مدیریت کلینیک زیبایی</title>
<link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">
<style>
:root{
  --ink:#192620;
  --muted:#65756D;
  --green:#1E4636;
  --green2:#2E634D;
  --green-soft:#EBF3EE;
  --gold:#C59B5F;
  --gold-soft:#FAF4E8;
  --bg:#F6F7F4;
  --line:#E2E8E3;
  --white:#FFFFFF;
  --red:#B53D3D;
  --red-soft:#FDF0EF;
  --amber:#B36B12;
  --amber-soft:#FEF6E9;
  --shadow:0 12px 32px -8px rgba(23, 43, 34, 0.08);
  --shadow-lg:0 20px 45px -12px rgba(23, 43, 34, 0.18);
  --radius:16px;
  --radius-sm:10px;
  --transition:all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
}
*{box-sizing:border-box}
body{
  margin:0;
  background:var(--bg);
  color:var(--ink);
  font-family:'Vazirmatn',Tahoma,"Segoe UI",sans-serif;
  line-height:1.75;
  background-image:
    radial-gradient(circle at 92% 4%, rgba(197,155,95,0.08) 0%, transparent 38%),
    radial-gradient(circle at 8% 92%, rgba(30,70,54,0.06) 0%, transparent 42%);
  min-height:100vh;
}
.num{font-variant-numeric:tabular-nums}
button,input,select,textarea{font:inherit}
button{cursor:pointer;border:0;transition:var(--transition)}
.wrap{max-width:1220px;margin:auto;padding:22px}

/* Header */
.top{
  background:linear-gradient(125deg,#14281F 0%,#264F3D 65%,#1D3F30 100%);
  color:#fff;
  padding:24px 0;
  border-bottom:3px solid var(--gold);
  position:relative;
  overflow:hidden;
}
.top::after{
  content:"";
  position:absolute;
  width:240px;height:240px;border-radius:50%;
  border:1px solid rgba(197,155,95,0.22);
  top:-110px;left:-60px;pointer-events:none;
}
.topin{
  max-width:1220px;margin:auto;padding:0 22px;
  display:flex;align-items:center;justify-content:space-between;gap:16px;
}
.brand{display:flex;align-items:center;gap:14px}
.mark{
  width:50px;height:50px;
  border:1.5px solid rgba(197,155,95,0.7);
  background:rgba(255,255,255,0.06);
  border-radius:15px;display:grid;place-items:center;
  color:#E6C78B;font-size:22px;flex-shrink:0;
}
.brand h1{font-size:20px;margin:0;font-weight:700;letter-spacing:-0.2px}
.brand p{margin:3px 0 0;color:#D4E0D9;font-size:12.5px}

/* Buttons */
.btn{
  padding:10px 18px;border-radius:var(--radius-sm);
  background:var(--green);color:#fff;font-weight:600;font-size:13.5px;
  display:inline-flex;align-items:center;justify-content:center;gap:6px;
}
.btn:hover:not(:disabled){background:var(--green2);transform:translateY(-1px)}
.btn:disabled{opacity:.5;cursor:not-allowed;transform:none}
.btn.gold{background:var(--gold);color:#1B2A22;font-weight:700}
.btn.gold:hover{filter:brightness(1.06)}
.btn.light{background:var(--green-soft);color:var(--green)}
.btn.light:hover{background:#DCEAE1}
.btn.success{background:#1B6B4B;color:#fff}
.btn.success:hover{background:#15573D}
.btn.danger{background:var(--red-soft);color:var(--red)}
.btn.danger:hover{background:#FADBD8}
.btn.small{padding:6px 11px;font-size:12px;border-radius:8px}

/* Public Hero & Layout */
.hero{padding:24px 0 14px}
.hero h2{margin:0 0 4px;font-size:23px;color:var(--green)}
.muted{color:var(--muted);font-size:13px}
.grid{display:grid;grid-template-columns:repeat(12,1fr);gap:18px}
.card{
  background:var(--white);border:1px solid var(--line);
  border-radius:var(--radius);padding:22px;box-shadow:var(--shadow);
}
.booking{grid-column:span 7}
.side{grid-column:span 5}
.card h3{margin:0 0 14px;font-size:16.5px;color:var(--green);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px}

/* Stepper */
.steps{display:flex;gap:8px;margin-bottom:20px}
.step{
  flex:1;padding:9px 8px;border-radius:10px;
  background:#F0F3EF;color:var(--muted);
  text-align:center;font-size:12px;font-weight:500;transition:var(--transition);
}
.step.active{background:var(--green-soft);color:var(--green);font-weight:700;border:1px solid rgba(30,70,54,0.18)}

/* Forms */
.field{margin-bottom:14px;position:relative}
.field label{display:block;font-size:12.5px;font-weight:600;margin-bottom:6px;color:#3E4F46}
.field input,.field select,.field textarea{
  width:100%;padding:10px 12px;border:1.5px solid #DCE3DD;
  border-radius:var(--radius-sm);background:#fff;outline:none;
  font-size:13.5px;transition:var(--transition);
}
.field input:focus,.field select:focus,.field textarea:focus{
  border-color:var(--green2);box-shadow:0 0 0 3px rgba(46,99,77,0.12);
}
.row{display:grid;grid-template-columns:1fr 1fr;gap:12px}

/* Custom Jalali Datepicker */
.jdp-input{
  cursor:pointer;
  background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='%231E4636' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='3' y='4' width='18' height='18' rx='2' ry='2'/%3E%3Cline x1='16' y1='2' x2='16' y2='6'/%3E%3Cline x1='8' y1='2' x2='8' y2='6'/%3E%3Cline x1='3' y1='10' x2='21' y2='10'/%3E%3C/svg%3E") no-repeat left 12px center;
  padding-left:38px !important;
}
.jdp-popup{
  position:absolute;top:calc(100% + 6px);right:0;z-index:45;
  width:305px;background:#fff;border:1.5px solid #D3DDD5;
  border-radius:14px;box-shadow:var(--shadow-lg);padding:14px;
}
.jdp-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
.jdp-head b{font-size:14px;color:var(--green)}
.jdp-nav{
  width:30px;height:30px;border-radius:8px;background:var(--green-soft);
  color:var(--green);font-weight:700;display:grid;place-items:center;
}
.jdp-nav:hover{background:#DCEAE1}
.jdp-weekdays{display:grid;grid-template-columns:repeat(7,1fr);text-align:center;font-size:11px;color:var(--muted);font-weight:700;margin-bottom:6px}
.jdp-days{display:grid;grid-template-columns:repeat(7,1fr);gap:4px}
.jdp-day{
  height:34px;border-radius:8px;background:transparent;
  font-size:12.5px;font-weight:600;color:var(--ink);
  display:grid;place-items:center;
}
.jdp-day:hover:not(:disabled):not(.empty){background:var(--green-soft);color:var(--green)}
.jdp-day.today{border:1.5px solid var(--gold);color:var(--green)}
.jdp-day.selected{background:var(--green) !important;color:#fff !important}
.jdp-day:disabled{opacity:.32;cursor:not-allowed;text-decoration:line-through}
.jdp-day.empty{pointer-events:none}
.jdp-foot{margin-top:10px;padding-top:8px;border-top:1px solid var(--line);display:flex;justify-content:space-between;align-items:center;font-size:11.5px}

/* Slots */
.slots{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin:8px 0 16px}
.slot{
  padding:9px 6px;border:1.5px solid var(--line);
  background:#fff;border-radius:9px;font-weight:600;font-size:13px;color:var(--ink);
}
.slot:hover:not(:disabled){border-color:var(--green2);background:var(--green-soft)}
.slot.selected{background:var(--green);color:#fff;border-color:var(--green);box-shadow:0 4px 12px rgba(30,70,54,0.22)}
.slot:disabled{opacity:.38;cursor:not-allowed;background:#F3F5F2;text-decoration:line-through}

/* Service Cards & Notices */
.prep-box{
  padding:12px 14px;border-radius:11px;
  background:var(--amber-soft);border:1px solid rgba(179,107,18,0.25);
  color:#6A4512;font-size:12.5px;margin-bottom:14px;
}
.prep-box strong{display:block;margin-bottom:3px;color:var(--amber)}
.notice{
  padding:12px 14px;border-radius:11px;
  background:var(--gold-soft);border:1px solid rgba(197,155,95,0.28);
  color:#5E4B28;font-size:12.5px;
}
.service-item{padding:13px 0;border-bottom:1px solid var(--line)}
.service-item:last-child{border:0;padding-bottom:0}
.service-item-top{display:flex;justify-content:space-between;align-items:flex-start;gap:10px}
.service-item strong{font-size:14px;color:var(--ink)}
.service-item .price-tag{font-size:13px;font-weight:700;color:var(--green);white-space:nowrap}
.service-badges{display:flex;flex-wrap:wrap;gap:6px;margin-top:6px}
.pill{font-size:11.5px;padding:2px 9px;border-radius:99px;font-weight:500}
.pill-green{background:var(--green-soft);color:var(--green)}
.pill-gold{background:var(--gold-soft);color:#7B5822;border:1px solid rgba(197,155,95,0.35)}

.footer{padding:26px;text-align:center;color:#7D8B83;font-size:12px}
.hidden{display:none!important}

/* Admin Area */
.admin-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin:10px 0 18px}
.tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px}
.tab{
  background:#E8EDE8;color:#44554C;padding:9px 15px;
  border-radius:10px;font-size:13px;font-weight:600;
}
.tab:hover{background:#DCE4DC}
.tab.active{background:var(--green);color:#fff;box-shadow:0 4px 12px rgba(30,70,54,0.2)}
.panel{display:none}
.panel.active{display:block}

.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:18px}
.stat{
  background:var(--white);border:1px solid var(--line);
  padding:16px 18px;border-radius:14px;box-shadow:var(--shadow);
}
.stat small{color:var(--muted);font-size:12px;display:block}
.stat b{display:block;font-size:21px;margin-top:4px;color:var(--green)}
.stat .sub{font-size:11.5px;color:var(--muted);margin-top:3px}

/* Filter Toolbar */
.toolbar{
  display:flex;flex-wrap:wrap;gap:10px;align-items:center;
  margin-bottom:14px;padding:12px;background:#F7F9F6;
  border-radius:12px;border:1px solid var(--line);
}
.toolbar input,.toolbar select{
  padding:8px 11px;border:1px solid #D5DFD7;border-radius:8px;
  background:#fff;font-size:12.5px;outline:none;min-width:165px;
}
.toolbar input{flex:1;min-width:200px}

.tablewrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:720px;font-size:12.5px}
th,td{text-align:right;padding:11px 10px;border-bottom:1px solid var(--line);vertical-align:middle}
th{color:#4D5E55;background:#F4F7F4;font-weight:700}

.badge{display:inline-block;padding:3px 9px;border-radius:99px;font-size:11.5px;font-weight:600}
.b-ok{background:#E6F4EC;color:#1A6B49}
.b-warn{background:var(--amber-soft);color:var(--amber)}
.b-low{background:var(--red-soft);color:var(--red)}
.b-soft{background:#EEF2EE;color:#485850}

.formgrid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.formgrid .field{margin:0}
.form-actions{margin-top:14px;display:flex;gap:8px;flex-wrap:wrap;align-items:center}

.sms-box{
  margin-top:18px;padding-top:18px;border-top:1.5px dashed var(--line);
}
.code-pill{
  display:inline-block;background:#F1F5F2;border:1px solid #D4DFD7;
  padding:4px 9px;border-radius:7px;font-family:monospace;font-size:11.5px;direction:ltr;
}

/* Modal & Toast */
.modal{position:fixed;inset:0;background:rgba(15,29,23,0.62);display:grid;place-items:center;padding:18px;z-index:50;backdrop-filter:blur(3px)}
.modalbox{background:#fff;border-radius:18px;padding:24px;width:min(480px,100%);box-shadow:var(--shadow-lg);max-height:90vh;overflow-y:auto}
.toast{
  position:fixed;bottom:22px;left:22px;background:#1A3528;color:#fff;
  padding:12px 18px;border-radius:11px;box-shadow:var(--shadow-lg);
  z-index:60;max-width:92vw;font-size:13px;border-right:4px solid var(--gold);
}
.toast.error{background:#8A2B2B;border-right-color:#F5B7B1}
.toast.warn{background:#7D4B0C;border-right-color:#F8C471}
.empty{padding:24px;text-align:center;color:var(--muted);font-size:13px}

@media(max-width:860px){
  .booking,.side{grid-column:span 12}
  .stats{grid-template-columns:repeat(2,1fr)}
  .formgrid{grid-template-columns:1fr 1fr}
}
@media(max-width:540px){
  .wrap{padding:14px}
  .topin{padding:0 14px;flex-wrap:wrap}
  .brand h1{font-size:17px}
  .row,.formgrid{grid-template-columns:1fr}
  .slots{grid-template-columns:repeat(3,1fr)}
  .hero h2{font-size:19px}
  .jdp-popup{width:100%;min-width:275px}
}
</style>
</head>
<body>

<header class="top">
  <div class="topin">
    <div class="brand">
      <div class="mark">✦</div>
      <div>
        <h1 id="salonTitle">کلینیک تخصصی زیبایی روژین</h1>
        <p id="salonTagline">سامانه رزرو آنلاین و مدیریت یکپارچه</p>
      </div>
    </div>
    <button class="btn gold" id="adminOpen">ورود مدیریت</button>
  </div>
</header>

<!-- ==================== نمای عمومی رزرو مشتری ==================== -->
<main class="wrap" id="clientView">
  <section class="hero">
    <h2>رزرو نوبت آنلاین</h2>
    <div class="muted">خدمت موردنظر را انتخاب کنید و زمان مناسب خود را در تقویم شمسی رزرو نمایید.</div>
  </section>

  <div class="grid">
    <section class="card booking">
      <h3>ثبت درخواست نوبت</h3>
      <div class="steps">
        <div class="step active" id="s1">۱. انتخاب خدمت</div>
        <div class="step" id="s2">۲. تاریخ و ساعت</div>
        <div class="step" id="s3">۳. اطلاعات شما</div>
      </div>

      <div class="field">
        <label for="serviceSelect">خدمت موردنظر</label>
        <select id="serviceSelect"><option value="">در حال دریافت خدمات...</option></select>
      </div>

      <div id="servicePrepBox" class="prep-box hidden"></div>

      <div class="row">
        <div class="field">
          <label for="staffSelect">متخصص</label>
          <select id="staffSelect"><option value="0">اولین متخصص آزاد</option></select>
        </div>
        <div class="field" id="dateFieldWrap">
          <label for="dateJalaliDisplay">تاریخ مراجعه (شمسی)</label>
          <input id="dateJalaliDisplay" type="text" readonly class="jdp-input num" placeholder="انتخاب تاریخ از تقویم شمسی...">
          <input id="dateSelect" type="hidden">
          <div id="jdpPopup" class="jdp-popup hidden"></div>
        </div>
      </div>

      <div class="field">
        <label>ساعت‌های قابل رزرو</label>
        <div class="slots" id="slotList"><div class="empty" style="grid-column:1/-1">ابتدا خدمت و تاریخ مراجعه را انتخاب کنید.</div></div>
      </div>

      <div class="row">
        <div class="field">
          <label for="clientName">نام و نام خانوادگی</label>
          <input id="clientName" maxlength="150" autocomplete="name" placeholder="مثلاً: سارا محمدی">
        </div>
        <div class="field">
          <label for="clientPhone">شماره موبایل (جهت پیامک تایید)</label>
          <input id="clientPhone" maxlength="30" inputmode="tel" autocomplete="tel" class="num" placeholder="09150000000" dir="ltr" style="text-align:right">
        </div>
      </div>

      <div class="field">
        <label for="clientNotes">توضیحات یا سابقه حساسیت (اختیاری)</label>
        <textarea id="clientNotes" rows="2" maxlength="1000" placeholder="در صورت نیاز توضیحی بنویسید..."></textarea>
      </div>

      <div class="notice" id="bookingNotice">
        ثبت نوبت به معنی پرداخت بیعانه نیست. هماهنگی نهایی از سوی کلینیک انجام می‌شود.
      </div>

      <div style="margin-top:16px">
        <button class="btn" style="width:100%;padding:12px" id="bookBtn">ثبت نهایی نوبت</button>
      </div>
    </section>

    <aside class="card side">
      <h3>خدمات قابل ارائه</h3>
      <div id="serviceList"><div class="empty">در حال بارگذاری...</div></div>
      <div class="notice" style="margin-top:16px">
        برای مشاهده زمان‌های آزاد، خدمت، متخصص و تاریخ مراجعه را انتخاب کنید. ثبت نهایی پس از بررسی مجدد ظرفیت در سرور انجام می‌شود.
      </div>
    </aside>
  </div>
</main>

<!-- ==================== پنل مدیریت یکپارچه ==================== -->
<main class="wrap hidden" id="adminView">
  <div class="admin-head">
    <div>
      <h2 style="margin:0;color:var(--green)">پنل مدیریت کلینیک</h2>
      <div class="muted">مدیریت نوبت‌ها، تایید انجام خدمت (ثبت درآمد و کسر مواد)، تسویه پرسنل، پیامک و گزارش اکسل</div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <button class="btn light" id="viewPublicBtn">نمای صفحه رزرو</button>
      <button class="btn danger" id="logoutBtn">خروج امن</button>
    </div>
  </div>

  <div class="tabs">
    <button class="tab active" data-tab="dashboard">داشبورد</button>
    <button class="tab" data-tab="bookings">نوبت‌ها</button>
    <button class="tab" data-tab="services">خدمات</button>
    <button class="tab" data-tab="staff">متخصصان و تسویه</button>
    <button class="tab" data-tab="inventory">انبار</button>
    <button class="tab" data-tab="finance">مالی</button>
    <button class="tab" data-tab="settings">تنظیمات و پیامک</button>
  </div>

  <!-- داشبورد -->
  <section class="panel active" id="panel-dashboard">
    <div class="stats">
      <div class="stat"><small>نوبت‌های فعال در انتظار انجام</small><b id="statActive" class="num">۰</b><div class="sub num" id="statTotalSub">کل نوبت‌ها: ۰</div></div>
      <div class="stat"><small>خدمات انجام‌شده (درآمد ثبت‌شده)</small><b id="statDone" class="num">۰</b><div class="sub">ثبت‌شده در دفتر مالی</div></div>
      <div class="stat"><small>خالص تراز مالی</small><b id="statNet" class="num">۰</b><div class="sub num" id="statIncSub">درآمد کل: ۰</div></div>
      <div class="stat"><small>اقلام کم‌موجودی انبار</small><b id="statLow" class="num">۰</b><div class="sub">نیازمند شارژ مجدد</div></div>
    </div>
    <div class="card">
      <h3>
        <span>آخرین نوبت‌ها</span>
        <button class="btn light small" id="sendRemindersBtn">📩 ارسال پیامک یادآور نوبت‌های فردا</button>
      </h3>
      <div id="recentBookings" class="tablewrap"></div>
    </div>
  </section>

  <!-- نوبت‌ها -->
  <section class="panel" id="panel-bookings">
    <div class="card">
      <h3>
        <span>مدیریت نوبت‌ها و ثبت انجام خدمت</span>
        <button class="btn light small" id="exportBookingsCsv">📥 خروجی اکسل (CSV)</button>
      </h3>
      <div class="toolbar">
        <input id="bkSearch" type="search" placeholder="جستجو بر اساس نام مشتری، موبایل یا کد نوبت...">
        <select id="bkStatusFilter">
          <option value="">همه وضعیت‌ها</option>
          <option value="تاییدشده">تاییدشده</option>
          <option value="در انتظار">در انتظار</option>
          <option value="انجام‌شده">انجام‌شده</option>
          <option value="لغو شده">لغو شده</option>
        </select>
        <select id="bkStaffFilter">
          <option value="">همه متخصصان</option>
        </select>
      </div>
      <div id="bookingTable" class="tablewrap"></div>
    </div>
  </section>

  <!-- خدمات -->
  <section class="panel" id="panel-services">
    <div class="card">
      <h3>افزودن خدمت جدید</h3>
      <form id="serviceForm">
        <div class="formgrid">
          <div class="field"><label>نام خدمت</label><input name="name" required maxlength="200" placeholder="مثلاً: فیشیال تخصصی یا ژل لب"></div>
          <div class="field"><label>مدت انجام (دقیقه)</label><input name="duration" type="number" min="1" value="60" required class="num"></div>
          <div class="field"><label>بافر بین نوبت‌ها (دقیقه)</label><input name="buffer" type="number" min="0" value="15" class="num"></div>
          <div class="field"><label>قیمت (تومان)</label><input name="price" type="number" min="0" value="0" class="num"></div>
          <div class="field"><label>بیعانه (تومان)</label><input name="deposit" type="number" min="0" value="0" class="num"></div>
          <div class="field"><label>هفته ترمیم (۰ = ندارد)</label><input name="touchup_weeks" type="number" min="0" value="0" class="num"></div>
          <div class="field"><label>متریال مصرفی مرتبط (اختیاری)</label><select name="mat_id" id="serviceMatSelect"><option value="">بدون کسر متریال</option></select></div>
          <div class="field"><label>مقدار مصرف در هر نوبت</label><input name="mat_qty" type="number" min="0" step="0.01" value="0" class="num"></div>
          <div class="field"><label>نکات آماده‌سازی قبل از مراجعه</label><input name="prep_notes" placeholder="نمایش به مشتری هنگام رزرو"></div>
        </div>
        <div class="field" style="margin-top:12px"><label>توضیحات خدمت</label><textarea name="description" rows="2" placeholder="توضیحات نمایشی در لیست خدمات..."></textarea></div>
        <div class="form-actions"><button class="btn">+ افزودن خدمت</button></div>
      </form>
    </div>
    <div class="card" style="margin-top:16px">
      <h3>فهرست خدمات</h3>
      <div id="adminServices" class="tablewrap"></div>
    </div>
  </section>

  <!-- متخصصان و تسویه -->
  <section class="panel" id="panel-staff">
    <div class="card">
      <h3>افزودن متخصص</h3>
      <form id="staffForm">
        <div class="formgrid">
          <div class="field"><label>نام متخصص</label><input name="name" required></div>
          <div class="field"><label>عنوان تخصص</label><input name="role"></div>
          <div class="field"><label>درصد سهم (%)</label><input name="share_percent" type="number" min="0" max="100" value="40" class="num"></div>
        </div>
        <div class="form-actions"><button class="btn">+ افزودن متخصص</button></div>
      </form>
    </div>
    <div class="card" style="margin-top:16px">
      <h3>
        <span>فهرست متخصصان، محاسبه پورسانت و ثبت تسویه</span>
        <span class="muted" style="font-weight:400;font-size:12px">مبلغ تسویه‌شده به‌طور خودکار در هزینه‌های مالی ثبت می‌شود</span>
      </h3>
      <div id="adminStaff" class="tablewrap"></div>
    </div>
  </section>

  <!-- انبار -->
  <section class="panel" id="panel-inventory">
    <div class="card">
      <h3>ثبت کالای جدید در انبار</h3>
      <form id="inventoryForm">
        <div class="formgrid">
          <div class="field"><label>نام کالا / متریال</label><input name="name" required></div>
          <div class="field"><label>واحد شمارش</label><input name="unit" value="عدد"></div>
          <div class="field"><label>موجودی اولیه</label><input name="stock" type="number" min="0" step="0.01" value="0" class="num"></div>
          <div class="field"><label>حد هشدار کمبود</label><input name="min_stock" type="number" min="0" step="0.01" value="3" class="num"></div>
          <div class="field"><label>قیمت خرید واحد (تومان)</label><input name="unit_cost" type="number" min="0" value="0" class="num"></div>
        </div>
        <div class="form-actions"><button class="btn">+ ثبت کالا</button></div>
      </form>
    </div>
    <div class="card" style="margin-top:16px">
      <h3>موجودی انبار و هشدارها</h3>
      <div id="inventoryTable" class="tablewrap"></div>
    </div>
  </section>

  <!-- مالی -->
  <section class="panel" id="panel-finance">
    <div class="stats" id="financeStats"></div>
    <div class="card">
      <h3>ثبت تراکنش مالی دستی</h3>
      <form id="financeForm">
        <div class="formgrid">
          <div class="field"><label>شرح تراکنش</label><input name="title" required></div>
          <div class="field"><label>نوع</label><select name="f_type"><option value="income">درآمد</option><option value="expense">هزینه</option></select></div>
          <div class="field"><label>مبلغ (تومان)</label><input name="amount" type="number" min="1" required class="num"></div>
        </div>
        <div class="form-actions"><button class="btn">+ ثبت تراکنش</button></div>
      </form>
    </div>
    <div class="card" style="margin-top:16px">
      <h3>
        <span>دفتر مالی</span>
        <button class="btn light small" id="exportFinanceCsv">📥 خروجی اکسل (CSV)</button>
      </h3>
      <div class="toolbar">
        <input id="finSearch" type="search" placeholder="جستجو در شرح تراکنش‌های مالی...">
        <select id="finTypeFilter">
          <option value="">همه تراکنش‌ها</option>
          <option value="income">فقط درآمدها</option>
          <option value="expense">فقط هزینه‌ها</option>
        </select>
      </div>
      <div id="financeTable" class="tablewrap"></div>
    </div>
  </section>

  <!-- تنظیمات و پیامک -->
  <section class="panel" id="panel-settings">
    <div class="card">
      <h3>تنظیمات عمومی و وب‌سرویس پیامک</h3>
      <form id="settingsForm">
        <div class="formgrid">
          <div class="field"><label>نام مجموعه</label><input name="salon_name"></div>
          <div class="field"><label>شعار / توضیح کوتاه</label><input name="salon_tagline"></div>
          <div class="field"><label>شروع ساعت کاری</label><input name="work_start" type="time" class="num"></div>
          <div class="field"><label>پایان ساعت کاری</label><input name="work_end" type="time" class="num"></div>
          <div class="field"><label>فاصله شروع نوبت‌ها (دقیقه)</label><input name="slot_step" type="number" min="5" max="240" class="num"></div>
          <div class="field"><label>مهلت لغو (ساعت)</label><input name="cancel_hours" type="number" min="0" class="num"></div>
          <div class="field"><label>رمز جدید مدیر (حداقل ۸ کاراکتر)</label><input name="admin_pass" type="password" minlength="8" autocomplete="new-password" placeholder="برای حفظ رمز فعلی خالی بگذارید"></div>
        </div>

        <div class="sms-box">
          <h4 style="margin:0 0 12px;color:var(--green)">تنظیمات ارسال پیامک تایید و یادآوری</h4>
          <div class="formgrid">
            <div class="field">
              <label>وضعیت سامانه پیامک</label>
              <select name="sms_enabled">
                <option value="0">غیرفعال</option>
                <option value="1">فعال (ارسال خودکار)</option>
              </select>
            </div>
            <div class="field">
              <label>سرویس‌دهنده پیامک</label>
              <select name="sms_provider">
                <option value="kavenegar">کاوه نگار (Kavenegar)</option>
                <option value="melipayamak">ملی‌پیامک (username:password)</option>
                <option value="custom_url">لینک وب‌سرویس سفارشی (URL)</option>
              </select>
            </div>
            <div class="field">
              <label>شماره خط ارسال‌کننده</label>
              <input name="sms_sender" placeholder="مثلاً: 10008663" dir="ltr" style="text-align:right">
            </div>
            <div class="field" style="grid-column:span 2">
              <label>کلید API / رمز عبور درگاه (برای حفظ مقدار قبلی خالی بگذارید)</label>
              <input name="sms_api_key" type="password" autocomplete="new-password" placeholder="API Key کاوه‌نگار یا user:pass ملی‌پیامک">
            </div>
            <div class="field">
              <label>تست ارسال پیامک</label>
              <div style="display:flex;gap:6px">
                <input id="testSmsPhone" placeholder="0915..." dir="ltr" style="text-align:right">
                <button type="button" class="btn light" id="testSmsBtn" style="white-space:nowrap">ارسال تست</button>
              </div>
            </div>
          </div>
          <div class="row" style="margin-top:12px">
            <div class="field">
              <label>متن پیامک تایید رزرو (متغیرها: {name} {service} {date} {time} {code} {salon})</label>
              <textarea name="sms_tpl_confirm" rows="2"></textarea>
            </div>
            <div class="field">
              <label>متن پیامک یادآوری روز قبل</label>
              <textarea name="sms_tpl_reminder" rows="2"></textarea>
            </div>
          </div>
          <div class="notice" style="margin-top:6px">
            <strong>لینک اجرای خودکار یادآوری (Cron Job در cPanel):</strong><br>
            برای ارسال خودکار یادآور نوبت‌های فردا هر روز رأس ساعت ۱۸، لینک زیر را در Cron Jobs هاست تنظیم کنید:<br>
            <span class="code-pill" id="cronUrlDisplay">api.php?action=send_reminders&token=...</span>
          </div>
        </div>

        <div class="form-actions"><button class="btn">ذخیره تمام تنظیمات</button></div>
      </form>
    </div>
  </section>
</main>

<div class="footer">سامانه نوبت‌دهی و مدیریت کلینیک · نسخه یکپارچه تحت وب</div>

<!-- مودال ورود مدیر -->
<div class="modal hidden" id="loginModal">
  <div class="modalbox">
    <h3 style="margin-top:0;color:var(--green)">ورود مدیر کلینیک</h3>
    <form id="loginForm">
      <div class="field"><label>رمز عبور</label><input id="adminPassword" type="password" required autocomplete="current-password"></div>
      <div class="muted" style="margin-bottom:14px">دسترسی به اطلاعات مدیریتی فقط پس از احراز هویت امکان‌پذیر است.</div>
      <div style="display:flex;gap:8px">
        <button class="btn" type="submit">ورود</button>
        <button class="btn light" type="button" id="closeLogin">انصراف</button>
      </div>
    </form>
  </div>
</div>

<!-- مودال ویرایش خدمت -->
<div class="modal hidden" id="editServiceModal">
  <div class="modalbox">
    <h3 style="margin-top:0;color:var(--green)">ویرایش خدمت</h3>
    <form id="editServiceForm">
      <input type="hidden" name="id">
      <div class="field"><label>نام خدمت</label><input name="name" required maxlength="200"></div>
      <div class="row">
        <div class="field"><label>مدت انجام (دقیقه)</label><input name="duration" type="number" min="1" required class="num"></div>
        <div class="field"><label>بافر (دقیقه)</label><input name="buffer" type="number" min="0" class="num"></div>
      </div>
      <div class="row">
        <div class="field"><label>قیمت (تومان)</label><input name="price" type="number" min="0" class="num"></div>
        <div class="field"><label>بیعانه (تومان)</label><input name="deposit" type="number" min="0" class="num"></div>
      </div>
      <div class="row">
        <div class="field"><label>هفته ترمیم</label><input name="touchup_weeks" type="number" min="0" class="num"></div>
        <div class="field"><label>متریال مرتبط</label><select name="mat_id" id="editServiceMatSelect"></select></div>
      </div>
      <div class="field"><label>مقدار مصرف متریال</label><input name="mat_qty" type="number" min="0" step="0.01" class="num"></div>
      <div class="field"><label>نکات آماده‌سازی</label><input name="prep_notes"></div>
      <div class="field"><label>توضیحات</label><textarea name="description" rows="2"></textarea></div>
      <div style="display:flex;gap:8px;margin-top:12px">
        <button class="btn" type="submit">ذخیره تغییرات</button>
        <button class="btn light" type="button" id="closeEditService">بستن</button>
      </div>
    </form>
  </div>
</div>

<div id="toast" class="toast hidden" role="status"></div>

<script>
'use strict';
const $=id=>document.getElementById(id);
let state={settings:{},services:[],staff:[],bookings:[],inventory:[],finance:[]};
let selectedTime='';
let isAdminLoggedIn=false;
let availabilityRequest=0;

const money=n=>new Intl.NumberFormat('fa-IR').format(Number(n)||0)+' تومان';
const fa=n=>new Intl.NumberFormat('fa-IR').format(Number(n)||0);
function esc(v){return String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}

/* ==================== موتور تقویم شمسی (Jalali Calendar Engine) ==================== */
const J_MONTHS=['فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آبان','آذر','دی','بهمن','اسفند'];
const J_WEEKDAYS=['ش','ی','د','س','چ','پ','ج'];

function div(a,b){return ~~(a/b)}
function mod(a,b){return a-~~(a/b)*b}

function jalCal(jy){
  const breaks=[-61,9,38,199,426,686,756,818,1111,1181,1210,1635,2060,2097,2192,2262,2324,2394,2456,3178];
  const bl=breaks.length,gy=jy+621;
  let leapJ=-14,jp=breaks[0],jm,jump,leap,n,i;
  for(i=1;i<bl;i+=1){
    jm=breaks[i];jump=jm-jp;
    if(jy<jm)break;
    leapJ=leapJ+div(jump,33)*8+div(mod(jump,33),4);
    jp=jm;
  }
  n=jy-jp;
  leapJ=leapJ+div(n,33)*8+div(mod(n,33)+3,4);
  if(mod(jump,33)===4&&jump-n===4)leapJ+=1;
  const leapG=div(gy,4)-div((div(gy,100)+1)*3,4)-150;
  const march=20+leapJ-leapG;
  if(jump-n<6)n=n-jump+div(jump+4,33)*33;
  leap=mod(mod(n+1,33)-1,4);
  if(leap===-1)leap=4;
  return{leap:leap,gy:gy,march:march};
}

function j2d(jy,jm,jd){
  const r=jalCal(jy);
  return g2d(r.gy,3,r.march)+(jm-1)*31-div(jm,7)*(jm-7)+jd-1;
}

function d2j(jdn){
  const gy=d2g(jdn).gy;
  let jy=gy-621;
  const r=jalCal(jy);
  const jdn1f=g2d(gy,3,r.march);
  let k=jdn-jdn1f,jm,jd;
  if(k>=0){
    if(k<=185){jm=1+div(k,31);jd=mod(k,31)+1;return{jy,jm,jd};}
    k-=186;
  }else{
    jy-=1;k+=179;if(r.leap===1)k+=1;
  }
  jm=7+div(k,30);jd=mod(k,30)+1;
  return{jy,jm,jd};
}

function g2d(gy,gm,gd){
  let d=div((gy+div(gm-8,6)+100100)*1461,4)+div(153*mod(gm+9,12)+2,5)+gd-34840408;
  d=d-div(div(gy+100100+div(gm-8,6),100)*3,4)+752;
  return d;
}

function d2g(jdn){
  let j=4*jdn+139361631;
  j=j+div(div(4*jdn+183187720,146097)*3,4)*4-3908;
  const i=div(mod(j,1461),4)*5+308;
  const gd=div(mod(i,153),5)+1;
  const gm=mod(div(i,153),12)+1;
  const gy=div(j,1461)-100100+div(8-gm,6);
  return{gy,gm,gd};
}

function toJalaali(gy,gm,gd){return d2j(g2d(gy,gm,gd))}
function toGregorian(jy,jm,jd){return d2g(j2d(jy,jm,jd))}
function jalaaliMonthLength(jy,jm){
  if(jm<=6)return 31;
  if(jm<=11)return 30;
  return jalCal(jy).leap===0?30:29;
}

function formatYMD(y,m,d){return `${String(y).padStart(4,'0')}-${String(m).padStart(2,'0')}-${String(d).padStart(2,'0')}`}
function formatJalaliSlash(jy,jm,jd){return `${String(jy).padStart(4,'0')}/${String(jm).padStart(2,'0')}/${String(jd).padStart(2,'0')}`}

function ymdToJalaliLabel(ymd){
  if(!ymd||!/^\d{4}-\d{2}-\d{2}$/.test(ymd))return ymd||'—';
  const [gy,gm,gd]=ymd.split('-').map(Number);
  const j=toJalaali(gy,gm,gd);
  return `${fa(j.jd)} ${J_MONTHS[j.jm-1]} ${fa(j.jy)}`;
}

function ymdToJalaliShort(ymd){
  if(!ymd||!/^\d{4}-\d{2}-\d{2}$/.test(ymd))return ymd||'—';
  const [gy,gm,gd]=ymd.split('-').map(Number);
  const j=toJalaali(gy,gm,gd);
  return formatJalaliSlash(j.jy,j.jm,j.jd);
}

// Interactive Jalali Datepicker state & renderer
const nowG=new Date();
const todayYMD=formatYMD(nowG.getFullYear(),nowG.getMonth()+1,nowG.getDate());
const todayJ=toJalaali(nowG.getFullYear(),nowG.getMonth()+1,nowG.getDate());
let jdpView={jy:todayJ.jy,jm:todayJ.jm};

function setBookingDate(ymd){
  $('dateSelect').value=ymd;
  $('dateJalaliDisplay').value=ymd ? `${ymdToJalaliLabel(ymd)} (${ymdToJalaliShort(ymd)})` : '';
  $('jdpPopup').classList.add('hidden');
  renderSlots();
}

function renderJdp(){
  const popup=$('jdpPopup');
  const daysInMonth=jalaaliMonthLength(jdpView.jy,jdpView.jm);
  const firstG=toGregorian(jdpView.jy,jdpView.jm,1);
  const firstDate=new Date(firstG.gy,firstG.gm-1,firstG.gd);
  // Saturday = 0 in Persian week
  const startOffset=(firstDate.getDay()+1)%7;
  const selectedYMD=$('dateSelect').value;

  let daysHtml='';
  for(let i=0;i<startOffset;i++)daysHtml+='<div class="jdp-day empty"></div>';
  for(let d=1;d<=daysInMonth;d++){
    const g=toGregorian(jdpView.jy,jdpView.jm,d);
    const ymd=formatYMD(g.gy,g.gm,g.gd);
    const isPast=ymd<todayYMD;
    const isToday=ymd===todayYMD;
    const isSel=ymd===selectedYMD;
    daysHtml+=`<button type="button" class="jdp-day num ${isToday?'today':''} ${isSel?'selected':''}" data-ymd="${ymd}" ${isPast?'disabled':''}>${fa(d)}</button>`;
  }

  popup.innerHTML=`
    <div class="jdp-head">
      <button type="button" class="jdp-nav" id="jdpPrev" title="ماه قبل">‹</button>
      <b>${J_MONTHS[jdpView.jm-1]} ${fa(jdpView.jy)}</b>
      <button type="button" class="jdp-nav" id="jdpNext" title="ماه بعد">›</button>
    </div>
    <div class="jdp-weekdays">${J_WEEKDAYS.map(w=>`<div>${w}</div>`).join('')}</div>
    <div class="jdp-days">${daysHtml}</div>
    <div class="jdp-foot">
      <button type="button" class="btn light small" id="jdpTodayBtn">انتخاب امروز</button>
      <button type="button" class="btn small" style="background:#eee;color:#444" id="jdpCloseBtn">بستن</button>
    </div>
  `;

  $('jdpPrev').onclick=e=>{
    e.stopPropagation();
    jdpView.jm--;if(jdpView.jm<1){jdpView.jm=12;jdpView.jy--;}
    renderJdp();
  };
  $('jdpNext').onclick=e=>{
    e.stopPropagation();
    jdpView.jm++;if(jdpView.jm>12){jdpView.jm=1;jdpView.jy++;}
    renderJdp();
  };
  $('jdpTodayBtn').onclick=e=>{
    e.stopPropagation();
    jdpView={jy:todayJ.jy,jm:todayJ.jm};
    setBookingDate(todayYMD);
  };
  $('jdpCloseBtn').onclick=e=>{
    e.stopPropagation();
    popup.classList.add('hidden');
  };
  popup.querySelectorAll('.jdp-day[data-ymd]:not(:disabled)').forEach(btn=>{
    btn.onclick=e=>{
      e.stopPropagation();
      setBookingDate(btn.dataset.ymd);
    };
  });
}

$('dateJalaliDisplay').addEventListener('click',e=>{
  e.stopPropagation();
  renderJdp();
  $('jdpPopup').classList.toggle('hidden');
});
document.addEventListener('click',e=>{
  if(!$('dateFieldWrap').contains(e.target))$('jdpPopup').classList.add('hidden');
});

/* ==================== UI & API Logic ==================== */
function toast(msg,type='ok'){
  const el=$('toast');
  el.textContent=msg;
  el.classList.remove('error','warn');
  if(type==='error'||type===true)el.classList.add('error');
  if(type==='warn')el.classList.add('warn');
  el.classList.remove('hidden');
  clearTimeout(toast.timer);
  toast.timer=setTimeout(()=>el.classList.add('hidden'),4400);
}

async function apiCall(action,data=null){
  const opts={method:data===null?'GET':'POST',credentials:'same-origin',headers:{'Accept':'application/json'}};
  let url='api.php?action='+encodeURIComponent(action);
  if(data!==null){
    opts.headers['Content-Type']='application/json';
    opts.body=JSON.stringify(data);
  }
  let res;
  try{res=await fetch(url,opts);}
  catch(e){throw new Error('ارتباط با سرور برقرار نشد. اتصال اینترنت و وضعیت هاست را بررسی کنید.');}
  let raw=await res.text(),json;
  try{json=JSON.parse(raw);}
  catch(e){throw new Error('پاسخ سرور معتبر نیست (HTTP '+res.status+'). احتمالاً خطای PHP یا تنظیمات هاست رخ داده است.');}
  if(!res.ok||json.ok===false)throw new Error(json.error||'درخواست انجام نشد.');
  return json;
}

async function loadState(){
  state=await apiCall('state');
  state.services=state.services||[];
  state.staff=state.staff||[];
  state.bookings=state.bookings||[];
  state.inventory=state.inventory||[];
  state.finance=state.finance||[];
  isAdminLoggedIn=!!state.admin_authenticated;
  renderPublic();
  if(isAdminLoggedIn)renderAdmin();
}

function updateServicePrepNotice(){
  const srv=state.services.find(x=>Number(x.id)===Number($('serviceSelect').value));
  const box=$('servicePrepBox');
  if(srv && srv.prep_notes && srv.prep_notes.trim()!==''){
    box.innerHTML=`<strong>⚠️ نکات آماده‌سازی قبل از ${esc(srv.name)}:</strong>${esc(srv.prep_notes)}`;
    box.classList.remove('hidden');
  }else{
    box.classList.add('hidden');
  }
}

function renderPublic(){
  const s=state.settings||{};
  $('salonTitle').textContent=s.salon_name||'کلینیک زیبایی';
  $('salonTagline').textContent=s.salon_tagline||'رزرو آنلاین خدمات';
  $('bookingNotice').textContent=`ثبت نوبت به معنی پرداخت بیعانه نیست. امکان تغییر یا لغو نوبت تا ${fa(s.cancel_hours||24)} ساعت قبل وجود دارد.`;

  const prevSrv=$('serviceSelect').value;
  $('serviceSelect').innerHTML='<option value="">انتخاب خدمت...</option>'+
    state.services.map(x=>`<option value="${Number(x.id)}">${esc(x.name)} · ${money(x.price)}</option>`).join('');
  if(prevSrv)$('serviceSelect').value=prevSrv;

  const prevStf=$('staffSelect').value;
  $('staffSelect').innerHTML='<option value="0">اولین متخصص آزاد</option>'+
    state.staff.map(x=>`<option value="${Number(x.id)}">${esc(x.name)}${x.role?' – '+esc(x.role):''}</option>`).join('');
  if(prevStf)$('staffSelect').value=prevStf;

  $('serviceList').innerHTML=state.services.length?state.services.map(x=>`
    <div class="service-item">
      <div class="service-item-top">
        <strong>${esc(x.name)}</strong>
        <span class="price-tag num">${money(x.price)}</span>
      </div>
      <div class="muted">${esc(x.description||'')}</div>
      <div class="service-badges">
        <span class="pill pill-green num">⏱ ${fa(x.duration)} دقیقه</span>
        ${Number(x.touchup_weeks)>0?`<span class="pill pill-gold num">🔄 ترمیم: ${fa(x.touchup_weeks)} هفته بعد</span>`:''}
        ${Number(x.deposit)>0?`<span class="pill pill-green num">بیعانه: ${money(x.deposit)}</span>`:''}
      </div>
    </div>
  `).join(''):'<div class="empty">هنوز خدمتی ثبت نشده است.</div>';

  updateServicePrepNotice();
  renderSlots();
}

function parseMinutes(t){const [h,m]=String(t).split(':').map(Number);return h*60+m}

async function renderSlots(){
  const request=++availabilityRequest;
  const date=$('dateSelect').value;
  const service=state.services.find(x=>Number(x.id)===Number($('serviceSelect').value));
  selectedTime='';
  $('s2').classList.toggle('active',!!service);

  if(!date||!service){
    $('slotList').innerHTML='<div class="empty" style="grid-column:1/-1">ابتدا خدمت و تاریخ مراجعه را انتخاب کنید.</div>';
    return;
  }
  if(date<todayYMD){
    $('slotList').innerHTML='<div class="empty" style="grid-column:1/-1">امکان رزرو تاریخ گذشته وجود ندارد.</div>';
    return;
  }
  $('slotList').innerHTML='<div class="empty" style="grid-column:1/-1">در حال بررسی ظرفیت...</div>';
  let booked=[];
  try{
    const response=await fetch('api.php?action=availability&date='+encodeURIComponent(date),{credentials:'same-origin',headers:{'Accept':'application/json'}});
    const raw=await response.text();
    const result=JSON.parse(raw);
    if(!response.ok||!result.ok)throw new Error(result.error||'دریافت ظرفیت ممکن نشد.');
    booked=result.booked||[];
  }catch(e){
    if(request===availabilityRequest)$('slotList').innerHTML='<div class="empty" style="grid-column:1/-1">دریافت زمان‌های آزاد ممکن نشد. لطفاً صفحه را تازه‌سازی کنید.</div>';
    return;
  }
  if(request!==availabilityRequest)return;

  const start=parseMinutes(state.settings.work_start||'09:30');
  const end=parseMinutes(state.settings.work_end||'20:00');
  const step=Math.max(5,Number(state.settings.slot_step)||30);
  const duration=Number(service.duration)+Number(service.buffer);
  const staffId=Number($('staffSelect').value||0);
  const slots=[];

  for(let t=start;t+duration<=end;t+=step){
    const busyFor=id=>booked.some(b=>Number(b.staff_id)===id&&t<parseMinutes(b.start_time)+Number(b.total_minutes)&&t+duration>parseMinutes(b.start_time));
    const available=staffId===0?state.staff.some(st=>!busyFor(Number(st.id))):!busyFor(staffId);
    slots.push({time:String(Math.floor(t/60)).padStart(2,'0')+':'+String(t%60).padStart(2,'0'),available});
  }

  $('slotList').innerHTML=slots.length?slots.map(x=>`<button type="button" class="slot num" data-time="${x.time}" ${x.available?'':'disabled'}>${x.time}</button>`).join(''):'<div class="empty" style="grid-column:1/-1">برای این تاریخ زمانی تعریف نشده است.</div>';
  document.querySelectorAll('.slot:not(:disabled)').forEach(b=>b.addEventListener('click',()=>{
    selectedTime=b.dataset.time;
    document.querySelectorAll('.slot').forEach(x=>x.classList.toggle('selected',x===b));
    $('s3').classList.add('active');
  }));
}

$('serviceSelect').addEventListener('change',()=>{updateServicePrepNotice();renderSlots();});
$('staffSelect').addEventListener('change',renderSlots);

$('bookBtn').addEventListener('click',async()=>{
  const serviceId=Number($('serviceSelect').value),date=$('dateSelect').value,name=$('clientName').value.trim(),phone=$('clientPhone').value.trim();
  if(!serviceId||!date||!selectedTime||!name||!phone){
    toast('لطفاً خدمت، تاریخ شمسی، ساعت، نام و شماره تماس را تکمیل کنید.','error');
    return;
  }
  const btn=$('bookBtn');
  btn.disabled=true;
  try{
    const result=await apiCall('book',{
      service_id:serviceId,
      staff_id:Number($('staffSelect').value||0),
      booking_date:date,
      start_time:selectedTime,
      client_name:name,
      client_phone:phone,
      notes:$('clientNotes').value.trim()
    });
    const chosen=state.services.find(x=>Number(x.id)===serviceId);
    const jLabel=ymdToJalaliLabel(date);
    toast('نوبت شما با موفقیت ثبت شد. کد پیگیری: '+fa(result.booking_id));
    alert('رزرو با موفقیت ثبت شد.\nکد پیگیری: '+result.booking_id+'\nخدمت: '+chosen.name+'\nتاریخ: '+jLabel+'\nساعت: '+selectedTime+(result.sms_sent?'\nپیامک تایید ارسال شد.':''));
    $('clientName').value='';
    $('clientPhone').value='';
    $('clientNotes').value='';
    await loadState();
  }catch(e){
    toast(e.message,'error');
    await loadState().catch(()=>{});
  }finally{
    btn.disabled=false;
  }
});

/* ==================== CSV Export Helper (Excel UTF-8 BOM) ==================== */
function downloadCsv(filename, headers, rows){
  const escCsv=v=>'"'+String(v??'').replace(/"/g,'""')+'"';
  const lines=[headers.map(escCsv).join(',')].concat(rows.map(r=>r.map(escCsv).join(',')));
  const blob=new Blob(['\uFEFF'+lines.join('\r\n')],{type:'text/csv;charset=utf-8;'});
  const url=URL.createObjectURL(blob);
  const a=document.createElement('a');
  a.href=url;a.download=filename;document.body.appendChild(a);a.click();a.remove();
  URL.revokeObjectURL(url);
}

function table(headers,rows){
  if(!rows.length)return '<div class="empty">اطلاعاتی برای نمایش وجود ندارد.</div>';
  return '<table><thead><tr>'+headers.map(h=>'<th>'+h+'</th>').join('')+'</tr></thead><tbody>'+rows.join('')+'</tbody></table>';
}

async function handleStatusUpdate(bookingId, newStatus){
  try{
    const res=await apiCall('update_booking_status',{id:bookingId,status:newStatus});
    await loadState();
    if(res.recorded_now){
      toast('انجام خدمت تایید شد: درآمد در بخش مالی ثبت و متریال مصرفی از انبار کسر گردید.');
    }else{
      toast('وضعیت نوبت به‌روزرسانی شد.');
    }
    if(res.low_stock_warning){
      setTimeout(()=>toast(res.low_stock_warning,'warn'),1500);
    }
  }catch(e){
    toast(e.message,'error');
  }
}

function getFilteredBookings(){
  const q=($('bkSearch')?.value||'').trim().toLowerCase();
  const st=$('bkStatusFilter')?.value||'';
  const sf=$('bkStaffFilter')?.value||'';
  return state.bookings.filter(b=>{
    if(st && b.status!==st)return false;
    if(sf && String(b.staff_id)!==sf)return false;
    if(q){
      const hay=`${b.id} ${b.client_name} ${b.client_phone}`.toLowerCase();
      if(!hay.includes(q))return false;
    }
    return true;
  });
}

function getFilteredFinance(){
  const q=($('finSearch')?.value||'').trim().toLowerCase();
  const tp=$('finTypeFilter')?.value||'';
  return state.finance.filter(f=>{
    if(tp && f.f_type!==tp)return false;
    if(q && !String(f.title||'').toLowerCase().includes(q))return false;
    return true;
  });
}

function renderBookingsTableOnly(){
  const serviceObj=id=>state.services.find(x=>Number(x.id)===Number(id));
  const staffName=id=>state.staff.find(x=>Number(x.id)===Number(id))?.name||'—';
  const statusBadge=b=>{
    if(b.status==='انجام‌شده')return `<span class="badge b-ok">انجام‌شده ✓</span>`;
    if(b.status==='لغو شده')return `<span class="badge b-low">لغو شده</span>`;
    if(b.status==='در انتظار')return `<span class="badge b-warn">در انتظار</span>`;
    return `<span class="badge b-soft">تاییدشده</span>`;
  };

  const filtered=getFilteredBookings();
  const bookingRows=filtered.map(b=>{
    const srv=serviceObj(b.service_id);
    const touchup=srv && Number(srv.touchup_weeks)>0 ? `<span class="badge b-warn num">${fa(srv.touchup_weeks)} هفته بعد</span>` : '<span class="muted">—</span>';
    const doneBtn = b.status!=='انجام‌شده'
      ? `<button class="btn success small completeBooking" data-id="${Number(b.id)}">✓ تایید انجام</button>`
      : `<span class="badge b-ok">مالی و مواد ثبت شد</span>`;
    return `<tr>
      <td class="num">${fa(b.id)}</td>
      <td><strong>${esc(b.client_name)}</strong><br><small class="muted num">${esc(b.client_phone)}</small></td>
      <td>${esc(srv?.name||'—')}</td>
      <td>${esc(staffName(b.staff_id))}</td>
      <td class="num">${esc(ymdToJalaliShort(b.booking_date))}<br><small class="muted">ساعت ${esc(b.start_time)}</small></td>
      <td>${touchup}</td>
      <td>${statusBadge(b)}</td>
      <td>
        <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap">
          ${doneBtn}
          <select class="statusSelect" data-id="${Number(b.id)}" style="padding:5px 8px;border-radius:8px;border:1px solid #DCE3DD">
            ${['تاییدشده','در انتظار','انجام‌شده','لغو شده'].map(s=>`<option ${b.status===s?'selected':''}>${s}</option>`).join('')}
          </select>
          <button class="btn danger small delBooking" data-id="${Number(b.id)}">حذف</button>
        </div>
      </td>
    </tr>`;
  });

  $('bookingTable').innerHTML=table(['کد','مشتری','خدمت','متخصص','تاریخ شمسی / ساعت','یادآور ترمیم','وضعیت','عملیات و ثبت انجام'],bookingRows);
  bindBookingRowEvents();
}

function renderFinanceTableOnly(){
  const filtered=getFilteredFinance();
  $('financeTable').innerHTML=table(
    ['شرح تراکنش','نوع','مبلغ','تاریخ ثبت'],
    filtered.map(x=>`<tr>
      <td>${esc(x.title)}</td>
      <td>${x.f_type==='income'?'<span class="badge b-ok">درآمد</span>':'<span class="badge b-low">هزینه</span>'}</td>
      <td class="num"><strong>${money(x.amount)}</strong></td>
      <td class="num">${esc(x.created_at)}</td>
    </tr>`)
  );
}

function bindBookingRowEvents(){
  document.querySelectorAll('.completeBooking').forEach(el=>el.onclick=()=>{
    if(confirm('آیا انجام این خدمت را تایید می‌کنید؟ با تایید، مبلغ خدمت در درآمدها ثبت و متریال مصرفی از انبار کسر می‌شود.')){
      handleStatusUpdate(Number(el.dataset.id),'انجام‌شده');
    }
  });
  document.querySelectorAll('.statusSelect').forEach(el=>el.onchange=()=>{
    handleStatusUpdate(Number(el.dataset.id),el.value);
  });
  document.querySelectorAll('.delBooking').forEach(el=>el.onclick=async()=>{
    if(!confirm('از حذف این نوبت مطمئن هستید؟'))return;
    try{
      await apiCall('delete_booking',{id:Number(el.dataset.id)});
      await loadState();
      toast('نوبت حذف شد.');
    }catch(e){toast(e.message,'error');}
  });
}

function renderAdmin(){
  if(!isAdminLoggedIn)return;

  const activeCount=state.bookings.filter(b=>b.status!=='لغو شده'&&b.status!=='انجام‌شده').length;
  const doneCount=state.bookings.filter(b=>b.status==='انجام‌شده').length;
  const lowCount=state.inventory.filter(i=>Number(i.stock)<=Number(i.min_stock)).length;
  const totalIncome=state.finance.filter(f=>f.f_type==='income').reduce((a,b)=>a+Number(b.amount),0);
  const totalExpense=state.finance.filter(f=>f.f_type==='expense').reduce((a,b)=>a+Number(b.amount),0);
  const netBalance=totalIncome-totalExpense;

  $('statActive').textContent=fa(activeCount);
  $('statTotalSub').textContent='کل نوبت‌ها: '+fa(state.bookings.length);
  $('statDone').textContent=fa(doneCount);
  $('statNet').textContent=money(netBalance);
  $('statIncSub').textContent='درآمد کل: '+money(totalIncome);
  $('statLow').textContent=fa(lowCount);

  $('financeStats').innerHTML=`
    <div class="stat"><small>مجموع درآمدها</small><b class="num" style="color:#1A6B49">${money(totalIncome)}</b></div>
    <div class="stat"><small>مجموع هزینه‌ها</small><b class="num" style="color:var(--red)">${money(totalExpense)}</b></div>
    <div class="stat"><small>خالص سود / تراز</small><b class="num">${money(netBalance)}</b></div>
    <div class="stat"><small>تعداد اسناد مالی</small><b class="num">${fa(state.finance.length)} سند</b></div>
  `;

  // Populate staff filter dropdown
  const prevStaffFilter=$('bkStaffFilter').value;
  $('bkStaffFilter').innerHTML='<option value="">همه متخصصان</option>'+
    state.staff.map(st=>`<option value="${Number(st.id)}">${esc(st.name)}</option>`).join('');
  if(prevStaffFilter)$('bkStaffFilter').value=prevStaffFilter;

  // Populate inventory dropdowns for services
  const invOptions='<option value="">بدون کسر متریال</option>'+
    state.inventory.map(m=>`<option value="${Number(m.id)}">${esc(m.name)} (${esc(m.unit)})</option>`).join('');
  $('serviceMatSelect').innerHTML=invOptions;
  $('editServiceMatSelect').innerHTML=invOptions;

  const serviceObj=id=>state.services.find(x=>Number(x.id)===Number(id));
  const matName=id=>state.inventory.find(x=>Number(x.id)===Number(id))?.name||'—';

  const statusBadge=b=>{
    if(b.status==='انجام‌شده')return `<span class="badge b-ok">انجام‌شده ✓</span>`;
    if(b.status==='لغو شده')return `<span class="badge b-low">لغو شده</span>`;
    if(b.status==='در انتظار')return `<span class="badge b-warn">در انتظار</span>`;
    return `<span class="badge b-soft">تاییدشده</span>`;
  };

  $('recentBookings').innerHTML=table(
    ['کد','مشتری','خدمت','تاریخ شمسی و ساعت','وضعیت','ثبت انجام خدمت'],
    state.bookings.slice(0,8).map(b=>`<tr>
      <td class="num">${fa(b.id)}</td>
      <td><strong>${esc(b.client_name)}</strong></td>
      <td>${esc(serviceObj(b.service_id)?.name||'—')}</td>
      <td class="num">${esc(ymdToJalaliShort(b.booking_date))} · ${esc(b.start_time)}</td>
      <td>${statusBadge(b)}</td>
      <td>${b.status!=='انجام‌شده'
        ? `<button class="btn success small completeBooking" data-id="${Number(b.id)}">✓ تایید انجام (ثبت درآمد و کسر مواد)</button>`
        : `<span class="badge b-ok">ثبت‌شده در مالی و انبار</span>`}</td>
    </tr>`)
  );

  renderBookingsTableOnly();
  renderFinanceTableOnly();

  $('adminServices').innerHTML=table(
    ['خدمت','مدت','بافر','ترمیم','قیمت','متریال مرتبط','عملیات'],
    state.services.map(x=>`<tr>
      <td><strong>${esc(x.name)}</strong></td>
      <td class="num">${fa(x.duration)} د</td>
      <td class="num">${fa(x.buffer)} د</td>
      <td class="num">${Number(x.touchup_weeks)>0?fa(x.touchup_weeks)+' هفته':'ندارد'}</td>
      <td class="num">${money(x.price)}</td>
      <td class="num">${x.mat_id?`${esc(matName(x.mat_id))} (${fa(x.mat_qty)})`:'—'}</td>
      <td>
        <div style="display:flex;gap:6px">
          <button class="btn light small editService" data-id="${Number(x.id)}">ویرایش</button>
          <button class="btn danger small delService" data-id="${Number(x.id)}">حذف</button>
        </div>
      </td>
    </tr>`)
  );

  // Staff with earned commission, settled amount, remaining payable & settle button
  $('adminStaff').innerHTML=table(
    ['نام متخصص','تخصص','سهم','نوبت انجام‌شده','پورسانت کل','تسویه‌شده','مانده قابل پرداخت','عملیات'],
    state.staff.map(st=>{
      const doneForStaff=state.bookings.filter(b=>Number(b.staff_id)===Number(st.id)&&b.status==='انجام‌شده');
      const gross=doneForStaff.reduce((sum,b)=>sum+Number(serviceObj(b.service_id)?.price||0),0);
      const commission=Math.round(gross*(Number(st.share_percent||0)/100));
      const settled=Number(st.settled_total||0);
      const remaining=Math.max(0,commission-settled);
      return `<tr>
        <td><strong>${esc(st.name)}</strong></td>
        <td>${esc(st.role||'—')}</td>
        <td class="num"><span class="badge b-soft">${fa(st.share_percent)}٪</span></td>
        <td class="num">${fa(doneForStaff.length)} نوبت</td>
        <td class="num">${money(commission)}</td>
        <td class="num" style="color:var(--muted)">${money(settled)}</td>
        <td class="num"><strong style="color:${remaining>0?'#1A6B49':'var(--muted)'}">${money(remaining)}</strong></td>
        <td>
          <div style="display:flex;gap:6px">
            <button class="btn success small settleStaff" data-id="${Number(st.id)}" data-name="${esc(st.name)}" data-rem="${remaining}">تسویه پورسانت</button>
            <button class="btn danger small delStaff" data-id="${Number(st.id)}">حذف</button>
          </div>
        </td>
      </tr>`;
    })
  );

  $('inventoryTable').innerHTML=table(
    ['کالا','واحد','موجودی فعلی','حد هشدار','وضعیت','قیمت واحد','شارژ'],
    state.inventory.map(x=>{
      const low=Number(x.stock)<=Number(x.min_stock);
      return `<tr>
        <td><strong>${esc(x.name)}</strong></td>
        <td>${esc(x.unit)}</td>
        <td class="num"><strong>${fa(x.stock)}</strong></td>
        <td class="num">${fa(x.min_stock)}</td>
        <td>${low?'<span class="badge b-low">کمبود موجودی</span>':'<span class="badge b-ok">مناسب</span>'}</td>
        <td class="num">${money(x.unit_cost)}</td>
        <td><button class="btn light small restock" data-id="${Number(x.id)}">+ افزایش موجودی</button></td>
      </tr>`;
    })
  );

  // Fill settings form
  const f=$('settingsForm');
  const settingKeys=['salon_name','salon_tagline','work_start','work_end','slot_step','cancel_hours','sms_enabled','sms_provider','sms_sender','sms_tpl_confirm','sms_tpl_reminder'];
  for(const k of settingKeys){
    if(f.elements[k])f.elements[k].value=state.settings[k]??'';
  }
  f.elements.admin_pass.value='';
  f.elements.sms_api_key.value='';
  if(state.settings.cron_token){
    const baseUrl=window.location.href.split('?')[0].replace(/index\.php$/,'');
    $('cronUrlDisplay').textContent=`${baseUrl}api.php?action=send_reminders&token=${state.settings.cron_token}`;
  }

  // Row event listeners
  document.querySelectorAll('.editService').forEach(el=>el.onclick=()=>{
    const srv=serviceObj(el.dataset.id);
    if(!srv)return;
    const ef=$('editServiceForm');
    ef.elements.id.value=srv.id;
    ef.elements.name.value=srv.name||'';
    ef.elements.duration.value=srv.duration||60;
    ef.elements.buffer.value=srv.buffer||0;
    ef.elements.price.value=srv.price||0;
    ef.elements.deposit.value=srv.deposit||0;
    ef.elements.touchup_weeks.value=srv.touchup_weeks||0;
    ef.elements.mat_id.value=srv.mat_id||'';
    ef.elements.mat_qty.value=srv.mat_qty||0;
    ef.elements.prep_notes.value=srv.prep_notes||'';
    ef.elements.description.value=srv.description||'';
    $('editServiceModal').classList.remove('hidden');
  });

  document.querySelectorAll('.delService,.delStaff').forEach(el=>el.onclick=async()=>{
    if(!confirm('از انجام این عملیات مطمئن هستید؟'))return;
    const action=el.classList.contains('delService')?'delete_service':'delete_staff';
    try{
      await apiCall(action,{id:Number(el.dataset.id)});
      await loadState();
      toast('عملیات با موفقیت انجام شد.');
    }catch(e){toast(e.message,'error');}
  });

  document.querySelectorAll('.settleStaff').forEach(el=>el.onclick=async()=>{
    const defVal=Number(el.dataset.rem||0)>0?String(el.dataset.rem):'';
    const raw=prompt(`مبلغ پرداختی بابت تسویه پورسانت «${el.dataset.name}» را به تومان وارد کنید:`,defVal);
    if(raw===null)return;
    const amount=Math.round(Number(raw));
    if(!Number.isFinite(amount)||amount<=0){toast('مبلغ واردشده معتبر نیست.','error');return;}
    try{
      await apiCall('settle_staff',{id:Number(el.dataset.id),amount});
      await loadState();
      toast('تسویه پورسانت ثبت و به هزینه‌های مالی اضافه شد.');
    }catch(e){toast(e.message,'error');}
  });

  document.querySelectorAll('.restock').forEach(el=>el.onclick=async()=>{
    const qty=prompt('مقدار افزایش موجودی را وارد کنید:');
    if(qty===null)return;
    if(!Number.isFinite(Number(qty))||Number(qty)<=0){toast('مقدار واردشده معتبر نیست.','error');return;}
    try{
      await apiCall('restock_inventory',{id:Number(el.dataset.id),qty:Number(qty)});
      await loadState();
      toast('موجودی انبار به‌روزرسانی شد.');
    }catch(e){toast(e.message,'error');}
  });
}

// Search & Filter listeners
$('bkSearch').addEventListener('input',renderBookingsTableOnly);
$('bkStatusFilter').addEventListener('change',renderBookingsTableOnly);
$('bkStaffFilter').addEventListener('change',renderBookingsTableOnly);
$('finSearch').addEventListener('input',renderFinanceTableOnly);
$('finTypeFilter').addEventListener('change',renderFinanceTableOnly);

// CSV Export buttons
$('exportBookingsCsv').onclick=()=>{
  const serviceName=id=>state.services.find(x=>Number(x.id)===Number(id))?.name||'';
  const staffName=id=>state.staff.find(x=>Number(x.id)===Number(id))?.name||'';
  const rows=getFilteredBookings().map(b=>[
    b.id, b.client_name, b.client_phone, serviceName(b.service_id), staffName(b.staff_id),
    ymdToJalaliShort(b.booking_date), b.booking_date, b.start_time, b.status, b.notes||''
  ]);
  downloadCsv('salon_bookings.csv',['کد نوبت','نام مشتری','شماره تماس','خدمت','متخصص','تاریخ شمسی','تاریخ میلادی','ساعت','وضعیت','توضیحات'],rows);
};

$('exportFinanceCsv').onclick=()=>{
  const rows=getFilteredFinance().map(f=>[
    f.id, f.title, f.f_type==='income'?'درآمد':'هزینه', f.amount, f.created_at
  ]);
  downloadCsv('salon_finance.csv',['شناسه','شرح تراکنش','نوع','مبلغ (تومان)','زمان ثبت'],rows);
};

// SMS Reminder & Test SMS actions
$('sendRemindersBtn').onclick=async()=>{
  if(!confirm('آیا پیامک یادآوری برای تمام نوبت‌های تاییدشده فردا ارسال شود؟'))return;
  try{
    const res=await apiCall('send_reminders',{});
    toast(`ارسال انجام شد: ${fa(res.sent_count)} پیامک یادآور برای تاریخ ${res.target_date} ارسال گردید.`);
    await loadState();
  }catch(e){toast(e.message,'error');}
};

$('testSmsBtn').onclick=async()=>{
  const phone=$('testSmsPhone').value.trim();
  if(!phone){toast('شماره موبایل تست را وارد کنید.','error');return;}
  try{
    await apiCall('test_sms',{phone});
    toast('پیامک آزمایشی با موفقیت ارسال شد.');
  }catch(e){toast(e.message,'error');}
};

// Auth & Navigation
$('adminOpen').onclick=()=>{
  if(isAdminLoggedIn){
    $('clientView').classList.add('hidden');
    $('adminView').classList.remove('hidden');
    $('adminOpen').classList.add('hidden');
    return;
  }
  $('loginModal').classList.remove('hidden');$('adminPassword').focus();
};
$('closeLogin').onclick=()=>$('loginModal').classList.add('hidden');
$('closeEditService').onclick=()=>$('editServiceModal').classList.add('hidden');

$('viewPublicBtn').onclick=()=>{
  $('adminView').classList.add('hidden');
  $('clientView').classList.remove('hidden');
  $('adminOpen').textContent='بازگشت به مدیریت';
  $('adminOpen').classList.remove('hidden');
};

$('loginForm').onsubmit=async e=>{
  e.preventDefault();
  try{
    await apiCall('login',{password:$('adminPassword').value});
    $('adminPassword').value='';
    $('loginModal').classList.add('hidden');
    await loadState();
    if(!isAdminLoggedIn)throw new Error('ورود مدیر تأیید نشد.');
    $('clientView').classList.add('hidden');
    $('adminView').classList.remove('hidden');
    $('adminOpen').classList.add('hidden');
    toast('با موفقیت وارد پنل مدیریت شدید.');
  }catch(err){toast(err.message,'error');}
};

$('logoutBtn').onclick=async()=>{
  try{await apiCall('logout',{});}catch(e){}
  isAdminLoggedIn=false;
  state.bookings=[];state.inventory=[];state.finance=[];
  $('adminView').classList.add('hidden');
  $('clientView').classList.remove('hidden');
  $('adminOpen').textContent='ورود مدیریت';
  $('adminOpen').classList.remove('hidden');
  await loadState();
  toast('از حساب مدیریت خارج شدید.');
};

document.querySelectorAll('.tab').forEach(b=>b.onclick=()=>{
  document.querySelectorAll('.tab').forEach(x=>x.classList.toggle('active',x===b));
  document.querySelectorAll('.panel').forEach(x=>x.classList.toggle('active',x.id==='panel-'+b.dataset.tab));
});

async function submitForm(form,action,mapper,onSuccess=null){
  form.addEventListener('submit',async e=>{
    e.preventDefault();
    const data=mapper?mapper(new FormData(form)):Object.fromEntries(new FormData(form));
    try{
      await apiCall(action,data);
      if(action!=='save_settings')form.reset();
      if(onSuccess)onSuccess();
      await loadState();
      toast('اطلاعات با موفقیت ذخیره شد.');
    }catch(err){toast(err.message,'error');}
  });
}

submitForm($('serviceForm'),'add_service',fd=>Object.fromEntries(fd));
submitForm($('editServiceForm'),'update_service',fd=>Object.fromEntries(fd),()=>$('editServiceModal').classList.add('hidden'));
submitForm($('staffForm'),'add_staff',fd=>Object.fromEntries(fd));
submitForm($('inventoryForm'),'add_inventory',fd=>Object.fromEntries(fd));
submitForm($('financeForm'),'add_finance',fd=>Object.fromEntries(fd));
submitForm($('settingsForm'),'save_settings',fd=>{
  const o=Object.fromEntries(fd);
  if(!o.admin_pass)delete o.admin_pass;
  if(!o.sms_api_key)delete o.sms_api_key;
  return o;
});

(async()=>{
  try{
    await loadState();
    if(isAdminLoggedIn){
      $('clientView').classList.add('hidden');
      $('adminView').classList.remove('hidden');
      $('adminOpen').classList.add('hidden');
    }
  }catch(e){toast(e.message,'error');}
})();
</script>
</body>
</html>

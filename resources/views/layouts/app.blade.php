<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Art Class — Premium Art Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root{
            --ivory:#F7F3EC;
            --beige:#E8DFD0;
            --white:#FFFFFF;
            --charcoal:#2B2B2B;
            --charcoal-soft:#4A4A4A;
            --accent:#8B7355;
        }
        body{font-family:'Inter',sans-serif;background:var(--ivory);color:var(--charcoal);overflow-x:hidden;}
        h1,h2,h3,.serif{font-family:'Cormorant Garamond',serif;font-weight:600;letter-spacing:.3px;}
        .navbar{background:rgba(247,243,236,.85);backdrop-filter:blur(10px);border-bottom:1px solid rgba(43,43,43,.08);}
        .navbar-brand{font-family:'Cormorant Garamond',serif;font-size:1.6rem;font-weight:700;color:var(--charcoal);}
        .nav-link{color:var(--charcoal-soft)!important;font-weight:500;transition:.3s;}
        .nav-link:hover{color:var(--accent)!important;}
        .btn-art{background:var(--charcoal);color:var(--ivory);border:none;border-radius:0;padding:12px 34px;font-weight:500;letter-spacing:.5px;transition:.3s;}
        .btn-art:hover{background:var(--accent);color:#fff;}
        .btn-outline-art{border:1px solid var(--charcoal);color:var(--charcoal);border-radius:0;padding:11px 33px;background:transparent;transition:.3s;}
        .btn-outline-art:hover{background:var(--charcoal);color:var(--ivory);}
        .hero{min-height:92vh;background:linear-gradient(120deg,rgba(43,43,43,.55),rgba(43,43,43,.25)),url('https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;display:flex;align-items:center;color:#fff;}
        .hero h1{font-size:clamp(2.6rem,6vw,5rem);line-height:1.05;}
        .section{padding:90px 0;}
        .section-title{font-size:clamp(2rem,4vw,3rem);margin-bottom:14px;}
        .section-sub{color:var(--charcoal-soft);max-width:620px;margin:0 auto 50px;}
        .card-art{background:var(--white);border:none;border-radius:0;box-shadow:0 8px 30px rgba(43,43,43,.06);transition:.4s;overflow:hidden;}
        .card-art:hover{transform:translateY(-6px);box-shadow:0 16px 40px rgba(43,43,43,.12);}
        .card-art img{height:240px;object-fit:cover;transition:.5s;}
        .card-art:hover img{transform:scale(1.05);}
        .gallery img{height:300px;object-fit:cover;width:100%;transition:.5s;filter:grayscale(.15);}
        .gallery img:hover{filter:grayscale(0);transform:scale(1.03);}
        .quote{font-family:'Cormorant Garamond',serif;font-size:1.35rem;font-style:italic;}
        .footer{background:var(--charcoal);color:var(--beige);padding:60px 0 30px;}
        .footer a{color:var(--beige);text-decoration:none;}
        .footer a:hover{color:#fff;}
        .divider{width:60px;height:2px;background:var(--accent);margin:18px auto;}
        .badge-art{background:var(--beige);color:var(--charcoal);font-weight:500;border-radius:0;}
        .stat{font-family:'Cormorant Garamond',serif;font-size:2.6rem;font-weight:700;}
    </style>
</head>
<body>
    @include('partials.nav')
    @yield('content')
    @include('partials.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>

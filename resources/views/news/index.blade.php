<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tin Tức</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Fonts (tùy chọn) -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Roboto', sans-serif;
    }

    .navbar {
      background: white;
      border-radius: 0 0 20px 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .navbar-brand img {
      height: 50px;
    }

    .nav-link {
      color: #333 !important;
      font-weight: 500;
      margin-right: 15px;
    }

    .nav-link.active, .nav-link:hover {
      color: #0d6efd !important;
    }

    .btn-primary, .btn-outline-secondary {
      border-radius: 999px;
    }

    .carousel-caption h1 {
      font-size: 2.5rem;
      font-weight: bold;
    }

    .carousel-caption p {
      font-size: 1.2rem;
    }

    @media (max-width: 768px) {
      .carousel-caption {
        bottom: 20%;
      }

      .carousel-caption h1 {
        font-size: 1.5rem;
      }

      .carousel-caption p {
        font-size: 1rem;
      }
    }
  
    body {
      background-color: #f8f9fa;
    }

    .card-hover:hover {
      transform: scale(1.02);
      transition: all 0.3s ease-in-out;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .tag {
      position: absolute;
      top: 15px;
      left: 15px;
      background-color: #28a745;
      color: #fff;
      font-size: 0.8rem;
      padding: 4px 10px;
      border-radius: 20px;
      font-weight: 600;
    }

    .card-img-top {
      height: 200px;
      object-fit: cover;
    }

    .meta {
      font-size: 0.85rem;
      color: #6c757d;
    }

    .read-more {
      color: #0d6efd;
      text-decoration: none;
      font-weight: 500;
    }

    .read-more:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<!-- HEADER / NAVBAR -->
<nav class="navbar navbar-expand-lg py-3 px-3 sticky-top">
  <div class="container-fluid">
    <!-- Logo -->
    <a class="navbar-brand" href="#">
      <img src="images/logo.png" alt="Logo">
    </a>

    <!-- Toggler for mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu items -->
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link " href="#">Trang chủ</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Giới thiệu</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Dịch vụ</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Tư vấn</a></li>
            <li><a class="dropdown-item" href="#">Kết nối đầu tư</a></li>
            <li><a class="dropdown-item" href="#">Không gian làm việc</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="#">Tin tức</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Liên hệ</a>
        </li>
      </ul>
      <!-- Nút đăng ký & đăng nhập -->
      <div class="d-flex gap-2">
        <a href="#" class="btn btn-primary"><i class="bi bi-person-plus"></i> Đăng ký ngay</a>
        <a href="#" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-in-right"></i> Đăng nhập</a>
      </div>
    </div>
  </div>
</nav>

<!-- CAROUSEL -->
 <section>
    <div id="mainCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="images/slideshow.jpg" class="d-block w-100" alt="...">
                <div class="carousel-caption d-none d-md-block text-start">
                    <h1><span class="text-warning ">Tin Tức</span></h1>
                    <p>Khám phá những giải pháp nhân sự tiên tiến giúp doanh nghiệp nâng cao hiệu suất và thu hút nhân tài.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="images/slideshow2.jpg" class="d-block w-100" alt="...">
                <div class="carousel-caption d-none d-md-block text-start" style="text-align: center;">
                    <h1>Sự kiện</h1>
                    <p>Thúc đẩy đổi mới sáng tạo với sự hỗ trợ từ nhiều đối tác trong và ngoài nước.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
  <section id="news-section" class="py-5 bg-white border-bottom">
    <div class="container">
      <div class="d-flex justify-content-center gap-3 flex-wrap">
        
        <a href="{{ route('news.index', ['type' => 'all']) }}"
          class="btn {{ $type === 'all' ? 'btn-primary text-white' : 'btn-light text-dark' }} rounded-pill px-4 py-2 fw-semibold shadow-sm">
          Tất cả
        </a>

        <a href="{{ route('news.index', ['type' => 'news']) }}"
          class="btn {{ $type === 'news' ? 'btn-primary text-white' : 'btn-light text-dark' }} rounded-pill px-4 py-2 fw-semibold shadow-sm">
          Tin tức
        </a>

        <a href="{{ route('news.index', ['type' => 'activity']) }}"
          class="btn {{ $type === 'activity' ? 'btn-primary text-white' : 'btn-light text-dark' }} rounded-pill px-4 py-2 fw-semibold shadow-sm">
          Hoạt động
        </a>

      </div>
    </div>
  </section>

  <section>
  <div class="container py-5">
    <div class="row g-4">
      
      <!-- Card 1 -->
      <div class="col-md-4">
        <div class="card position-relative card-hover">
          <span class="tag"><i class="fa-solid fa-bolt"></i> Hoạt động</span>
          <img src="images/tin-tuc-1.webp" class="card-img-top" alt="...">
          <div class="card-body">
            <div class="meta mb-2"><i class="fa-solid fa-calendar-days me-1"></i>31/08/2025 &nbsp; <i class="fa-solid fa-circle-dot me-1"></i> content</div>
            <h5 class="card-title">Giao lưu CIRCO Hub: Chung tay xây dựng hệ sinh thái kinh tế…</h5>
            <p class="card-text">Ngày 29/8/2025, tại Trung tâm Khởi nghiệp sáng tạo Thành phố Hồ Chí Minh (SIHUB)...</p>
            <a href="#" class="read-more">Đọc thêm →</a>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="card position-relative card-hover">
          <span class="tag"><i class="fa-solid fa-bolt"></i> Hoạt động</span>
          <img src="images/tin-tuc-1.webp" class="card-img-top" alt="...">
          <div class="card-body">
            <div class="meta mb-2"><i class="fa-solid fa-calendar-days me-1"></i>01/09/2025 &nbsp; <i class="fa-solid fa-circle-dot me-1"></i> content</div>
            <h5 class="card-title">TP.HCM thúc đẩy hệ sinh thái khởi nghiệp nông nghiệp bằng…</h5>
            <p class="card-text">Sáng 29/8/2025, Hội thảo “Đổi mới sáng tạo cùng nông nghiệp” năm 2025 diễn ra tại SIHUB...</p>
            <a href="#" class="read-more">Đọc thêm →</a>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="card position-relative card-hover">
          <span class="tag"><i class="fa-solid fa-bolt"></i> Hoạt động</span>
          <img src="images/tin-tuc-1.webp" class="card-img-top" alt="...">
          <div class="card-body">
            <div class="meta mb-2"><i class="fa-solid fa-calendar-days me-1"></i>30/08/2025 &nbsp; <i class="fa-solid fa-circle-dot me-1"></i> content</div>
            <h5 class="card-title">Chuỗi huấn luyện khởi nghiệp đổi mới sáng tạo: Bước khởi đầ…</h5>
            <p class="card-text">Từ ngày 20 đến 29/8/2025, Trung tâm SIHUB phối hợp với các chuyên gia tổ chức...</p>
            <a href="#" class="read-more">Đọc thêm →</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card position-relative card-hover">
          <span class="tag"><i class="fa-solid fa-bolt"></i> Hoạt động</span>
          <img src="images/tin-tuc-1.webp" class="card-img-top" alt="...">
          <div class="card-body">
            <div class="meta mb-2"><i class="fa-solid fa-calendar-days me-1"></i>31/08/2025 &nbsp; <i class="fa-solid fa-circle-dot me-1"></i> content</div>
            <h5 class="card-title">Giao lưu CIRCO Hub: Chung tay xây dựng hệ sinh thái kinh tế…</h5>
            <p class="card-text">Ngày 29/8/2025, tại Trung tâm Khởi nghiệp sáng tạo Thành phố Hồ Chí Minh (SIHUB)...</p>
            <a href="#" class="read-more">Đọc thêm →</a>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="card position-relative card-hover">
          <span class="tag"><i class="fa-solid fa-bolt"></i> Hoạt động</span>
          <img src="images/tin-tuc-1.webp" class="card-img-top" alt="...">
          <div class="card-body">
            <div class="meta mb-2"><i class="fa-solid fa-calendar-days me-1"></i>01/09/2025 &nbsp; <i class="fa-solid fa-circle-dot me-1"></i> content</div>
            <h5 class="card-title">TP.HCM thúc đẩy hệ sinh thái khởi nghiệp nông nghiệp bằng…</h5>
            <p class="card-text">Sáng 29/8/2025, Hội thảo “Đổi mới sáng tạo cùng nông nghiệp” năm 2025 diễn ra tại SIHUB...</p>
            <a href="#" class="read-more">Đọc thêm →</a>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="card position-relative card-hover">
          <span class="tag"><i class="fa-solid fa-bolt"></i> Hoạt động</span>
          <img src="images/tin-tuc-1.webp" class="card-img-top" alt="...">
          <div class="card-body">
            <div class="meta mb-2"><i class="fa-solid fa-calendar-days me-1"></i>30/08/2025 &nbsp; <i class="fa-solid fa-circle-dot me-1"></i> content</div>
            <h5 class="card-title">Chuỗi huấn luyện khởi nghiệp đổi mới sáng tạo: Bước khởi đầ…</h5>
            <p class="card-text">Từ ngày 20 đến 29/8/2025, Trung tâm SIHUB phối hợp với các chuyên gia tổ chức...</p>
            <a href="#" class="read-more">Đọc thêm →</a>
          </div>
        </div>
      </div>

    </div>
  </div>
  </section>

<!-- === FOOTER === -->
<footer style="background-color: #0f172a; color: white; padding: 40px 0; position: relative;">
  <div class="container">
    <div class="row g-4">
      <!-- Logo + Thông tin -->
      <div class="col-md-4 text-center text-md-start">
        <img src="images/logo.png" alt="SIHUB" style="height: 60px;">
        <h6 class="mt-3 text-success">CÔNG TY CỔ PHẦN GIẢI PHÁP NHÂN SỰ TTD</h6>
        <p><i class="bi bi-geo-alt-fill text-success me-2"></i>Địa chỉ: 32A Trương Định, Phường Võ Thị Sáu, Quận 3, Thành phố Hồ Chí Minh, Việt Nam 72118</p>
        <p><i class="bi bi-telephone-fill text-success me-2"></i> Mr. Lâm Quý Trọng Di động: (+84) 938 86 86 22 </br>Ms. Nguyễn Thị Bích Hải Di động: (+84) 937 33 50 77</p>
        <p><i class="bi bi-telephone-fill text-success me-2"></i> Ms. Nguyễn Thị Bích Hải Di động: (+84) 937 33 50 77</p>
        <p><i class="bi bi-envelope-fill text-success me-2"></i>Email: contact@ttdvietnam.vn</p>
      </div>

      <!-- Google Map -->
      <div class="col-md-4">
        <iframe src="https://www.google.com/maps?q=123%20Trương%20Định,%20Hồ%20Chí%20Minh&output=embed"
                width="100%" height="200" style="border:0; border-radius: 8px;" allowfullscreen="" loading="lazy"></iframe>
      </div>

      <!-- Các liên kết -->
      <div class="col-md-4">
        <div class="row">
          <div class="col-6 col-lg-6">
            <h6 class="fw-bold">Giới thiệu</h6>
            <ul class="list-unstyled">
              <li><a href="#" class="text-white text-decoration-none">Về chúng tôi</a></li>
              <li><a href="#" class="text-white text-decoration-none">Liên hệ</a></li>
              <li><a href="#" class="text-white text-decoration-none">Tầm nhìn</a></li>
              <li><a href="#" class="text-white text-decoration-none">Sứ mệnh</a></li>
            </ul>
            <h6 class="fw-bold mt-3">Đào tạo</h6>
            <ul class="list-unstyled">
              <li><a href="#" class="text-white text-decoration-none">Khóa đào tạo</a></li>
              <li><a href="#" class="text-white text-decoration-none">Khóa học của tôi</a></li>
              <li><a href="#" class="text-white text-decoration-none">Đăng ký khóa học</a></li>
              <li><a href="#" class="text-white text-decoration-none">Chứng chỉ</a></li>
            </ul>
          </div>
          <div class="col-6 col-lg-6">
            <h6 class="fw-bold">Dịch vụ</h6>
            <ul class="list-unstyled">
              <li><a href="#" class="text-white text-decoration-none">Truyền thông</a></li>
              <li><a href="#" class="text-white text-decoration-none">Đào tạo</a></li>
              <li><a href="#" class="text-white text-decoration-none">Tư vấn</a></li>
              <li><a href="#" class="text-white text-decoration-none">Kết nối đầu tư</a></li>
            </ul>
            <h6 class="fw-bold mt-3">Tin tức</h6>
            <ul class="list-unstyled">
              <li><a href="#" class="text-white text-decoration-none">Tin tức</a></li>
              <li><a href="#" class="text-white text-decoration-none">Sự kiện</a></li>
              <li><a href="#" class="text-white text-decoration-none">Lịch sự kiện</a></li>
              <li><a href="#" class="text-white text-decoration-none">Hoạt động</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom -->
    <div class="d-flex justify-content-between align-items-center mt-4 border-top pt-3">
      <div>Kết nối với chúng tôi:
        <a href="#" class="ms-2 text-white"><i class="bi bi-facebook fs-4"></i></a>
        <a href="#" class="ms-2 text-white"><i class="bi bi-youtube fs-4"></i></a>
        <a href="#" class="ms-2 text-white"><i class="bi bi-linkedin fs-4"></i></a>
        <a href="#" class="ms-2 text-white"><i class="bi bi-twitter fs-4"></i></a>
        <a href="#" class="ms-2 text-white"><i class="bi bi-instagram fs-4"></i></a>
      </div>
      <div class="text-end">
        © 2025 TTD. All Rights Reserved.
      </div>
    </div>
  </div>

  <!-- Nút nổi bên phải -->
  <div class="position-fixed end-0 bottom-0 me-4 mb-4 d-flex flex-column align-items-end gap-2">

    <a href="#" class="btn btn-primary rounded-circle shadow" style="width: 50px; height: 50px;">Zalo</a>
    <a href="tel:02812345678" class="btn btn-success rounded-circle shadow" style="width: 50px; height: 50px;">
      <i class="bi bi-telephone-fill"></i>
    </a>
  </div>
</footer>



<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Optional: Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</body>
</html>

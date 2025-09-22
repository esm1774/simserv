@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
  <!-- الهيرو -->
 <section class="hero position-relative text-white text-center" 
         style="background: url('{{ asset('images/hero.png') }}') center/cover no-repeat; height: 100vh;">

    <!-- طبقة شفافة فوق الخلفية -->
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>

    <!-- المحتوى -->
    <div class="position-relative d-flex flex-column justify-content-center align-items-center h-100">
        <h1 class="display-3 fw-bold">خدمات طلابية لدعم نجاحك</h1>
        <p class="lead">نرافقك بخدمات تساعدك على التميز الأكاديمي</p>
        <a href="/services" class="btn btn-primary-custom btn-lg mt-3">اكتشف خدماتنا</a>
    </div>
</section>


   <!-- الخدمات -->
  <section id="services" class="py-5">
    <div class="container text-center">
      <h2 class="mb-4 fw-bold">خدماتنا</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card service-card shadow-sm p-3 ">
            <i class="fa-solid fa-print fa-3x text-primary mb-3"></i>
            <h5>الطباعة والنسخ</h5>
            <p>طباعة ونسخ المستندات بسرعة وجودة عالية.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card service-card shadow-sm p-3">
            <i class="fa-solid fa-book-open fa-3x text-success mb-3"></i>
            <h5>إعداد الأبحاث</h5>
            <p>مساعدة في كتابة الأبحاث والتقارير الجامعية.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card service-card shadow-sm p-3">
            <i class="fa-solid fa-laptop-code fa-3x text-danger mb-3"></i>
            <h5>خدمات البرمجة</h5>
            <p>برمجة مشاريع الطلاب وحلول برمجية متميزة.</p>
          </div>
        </div>
      

        <div class="col-md-4">
            <div class="card service-card shadow-sm p-3">
                <div class="service-icon">
                    <i class="fas fa-palette fa-3x text-warning mb-3"></i>
                </div>
                <h4>خدمات التصميم</h4>
                <p>تصميم جرافيك، شعارات، وعروض تقديمية احترافية</p>
                {{-- <a href="#" class="btn btn-primary-custom mt-3">اطلب الآن</a> --}}
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card service-card shadow-sm p-3">
                <div class="service-icon">
                    <i class="fas fa-book fa-3x text-Secondary mb-3"></i>
                </div>
                <h4>مساعدة دراسية</h4>
                <p>مساعدة في إنجاز الواجبات، الأبحاث، والمشاريع </p>
                {{-- <a href="#" class="btn btn-primary-custom mt-3">اطلب الآن</a> --}}
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card service-card shadow-sm p-3">
                <div class="service-icon">
                    <i class="fas fa-globe fa-solid  fa-3x text-info mb-3"></i>
                </div>
                <h4>خدمات الإنترنت</h4>
                <p>خدمات ناجز، بنك التنمية، جميع المواقع</p>
                {{-- <a href="#" class="btn btn-primary-custom mt-3">اطلب الآن</a> --}}
            </div>
        </div>
        
    </div>
  </section>
<!-- من نحن -->
  <section id="about" class="py-5 bg-light">
    <div class="container text-center">
      <h2 class="fw-bold mb-4">من نحن</h2>
      <p class="lead">نحن مكتب خدمات الطالب، نعمل على توفير جميع ما يحتاجه الطلاب من حلول وخدمات تعليمية متكاملة في مكان واحد.
نقدم خدمات الطباعة والنسخ، إعداد الأبحاث والتقارير، المساعدة في حل الواجبات، تصميم العروض التقديمية، وخدمات البرمجة، وذلك بجودة عالية وأسعار مناسبة.
هدفنا أن نكون السند الموثوق لكل طالب يسعى للتميز والنجاح، من خلال سرعة الإنجاز، الدقة في العمل، والالتزام بالمواعيد.</p>
    </div>
  </section>
   <!-- تواصل معنا -->
<section id="contact" class="py-5">
  <div class="container text-center">
    <h2 class="fw-bold mb-4">تواصل معنا</h2>
    <p>يسعدنا تواصلك معنا في أي وقت، سواء للاستفسار عن خدماتنا أو لطلب خدمة جديدة:</p>

    <div class="row justify-content-center mt-4">
      <div class="col-md-4">
        <div class="contact-box p-4 shadow-sm rounded mb-3">
          <i class="fa-solid fa-phone fa-2x text-primary mb-2"></i>
          <p class="mb-0">0507949591</p>
        </div>
      </div>
      <div class="col-md-4">
  <div class="contact-box p-4 shadow-sm rounded mb-3">
    <a href="https://wa.me/966507949591" target="_blank" class="text-success text-decoration-none">
      <i class="fa-brands fa-whatsapp fa-2x mb-2"></i>
      <p class="mb-0">0507949591</p>
    </a>
  </div>
</div>
      <div class="col-md-4">
        <div class="contact-box p-4 shadow-sm rounded mb-3">
          <i class="fa-solid fa-envelope fa-2x text-danger mb-2"></i>
          <p class="mb-0">
            <a href="mailto:esm1774@gmail.com" class="text-decoration-none text-dark">
              esm1774@gmail.com
            </a>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@extends('layouts.app')

@section('title', 'اتصل بنا')

@section('content')
<div class="container section-padding">
    <div class="section-title">
        <h2>اتصل بنا</h2>
        <p>نحن هنا لمساعدتك. تواصل معنا لأي استفسار أو طلب خدمة</p>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="contact-form bg-white p-4 rounded-custom shadow-custom">
                <form id="contactForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" class="form-label">الاسم الكامل</label>
                                <input type="text" class="form-control" id="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject" class="form-label">الموضوع</label>
                        <input type="text" class="form-control" id="subject" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message" class="form-label">الرسالة</label>
                        <textarea class="form-control" id="message" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary-custom btn-lg">
                        <i class="fas fa-paper-plane me-2"></i>إرسال الرسالة
                    </button>
                </form>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="contact-info">
                <div class="info-item mb-4">
                    <div class="d-flex align-items-center">
                        <div class="icon bg-primary-custom text-white rounded-circle p-3 me-3">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h5>العنوان</h5>
                            <p class="text-muted mb-0">جامعة المدينة، الرياض</p>
                        </div>
                    </div>
                </div>
                
                <div class="info-item mb-4">
                    <div class="d-flex align-items-center">
                        <div class="icon bg-success text-white rounded-circle p-3 me-3">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h5>الهاتف</h5>
                            <p class="text-muted mb-0">+966 50 000 0000</p>
                        </div>
                    </div>
                </div>
                
                <div class="info-item mb-4">
                    <div class="d-flex align-items-center">
                        <div class="icon bg-warning text-white rounded-circle p-3 me-3">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h5>البريد الإلكتروني</h5>
                            <p class="text-muted mb-0">info@student-services.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // محاكاة إرسال النموذج
    const formData = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        subject: document.getElementById('subject').value,
        message: document.getElementById('message').value
    };
    
    console.log('بيانات الاتصال:', formData);
    alert('شكراً لتواصلك! سنرد عليك في أقرب وقت ممكن.');
    
    // تنظيف النموذج
    this.reset();
});
</script>
@endsection
@endsection
